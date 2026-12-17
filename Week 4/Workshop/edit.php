<?php
require_once "functions.php";
require __DIR__ . "/connect.php";

$id = filter_var($_GET['id'] ?? "", FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
	header("Location: index.php");
	exit;
}

$stmt = $pdo->prepare("SELECT Title, Description, LevelID, ModuleCount, DurationWeeks, Link, ImagePath FROM Course WHERE CourseID = :id");
$stmt->execute(["id" => $id]);
$record = $stmt->fetch();
if (!$record) {
	exit("Record not found.");
}

$stmt = $pdo->prepare("SELECT LevelID, LevelName FROM Level ORDER BY LevelID");
$stmt->execute();
$levels = $stmt->fetchAll();

$errors = [];
$course = [
	"title" => $record["Title"],
    "description" => $record["Description"],
    "level" => $record["LevelID"],
    "modules" => $record["ModuleCount"],
    "weeks" => $record["DurationWeeks"],
    "link" => $record["Link"] ?? ""
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
	foreach ($course as $field => $value) {
		$course[$field] = trim($_POST[$field] ?? "");
	}
	$errors = validateCourse($course, $levels);

	// Secure image upload
	$maxSize = 2 * 1024 * 1024; // 2 MB
	$allowed = [
		"image/jpeg" => "jpg",
		"image/png"  => "png",
		"image/webp" => "webp",
	];
	$imageFile = null;
	$imagePath = null;
	$mime = null;
	$file = $_FILES["file"] ?? null;

	if ($file !== null && $file["error"] !== UPLOAD_ERR_NO_FILE) {
		if ($file["error"] !== UPLOAD_ERR_OK) {
			$errors[] = "The upload failed. Please try again.";
		} elseif ($file["size"] > $maxSize) {
			$errors[] = "File is too large (maximum 2 MB).";
		} else {
			$finfo = new finfo(FILEINFO_MIME_TYPE);
			$mime = $finfo->file($file["tmp_name"]);
			if (!isset($allowed[$mime])) {
				$errors[] = "Only JPG, PNG or WEBP images are allowed.";
				$mime = null;
			}
		}
	}

	if (!$errors && $mime !== null) {
		$imageFile = bin2hex(random_bytes(16)) . "." . $allowed[$mime];
		$imagePath = __DIR__ . "/uploads/" . $imageFile;
		if (!move_uploaded_file($file["tmp_name"], $imagePath)) {
			$errors[] = "The image could not be saved.";
			$imageFile = null;
			$imagePath = null;
		}
	}

	// Course.ImagePath stores the path used by <img src>; NULL means "no new image"
	$imageValue = $imageFile !== null ? "uploads/" . $imageFile : null;

	if (!$errors) {
		try {
			$stmt = $pdo->prepare(
				"UPDATE Course SET Title = :title, Description = :description, LevelID = :level, ModuleCount = :modules,
				DurationWeeks = :weeks, Link = :link, ImagePath = COALESCE(:image, ImagePath)
				WHERE CourseID = :id"
			);
			$stmt->execute($course + ["image" => $imageValue, "id" => $id]); // NULL keeps the current image

			if ($imageFile !== null && !empty($record["ImagePath"])) {
				$oldPath = __DIR__ . "/uploads/" . basename($record["ImagePath"]);
				if (is_file($oldPath)) {
					unlink($oldPath);
				}
			}
			header("Location: index.php");
			exit;
		} catch (PDOException $e) {
			if ($imagePath !== null && is_file($imagePath)) {
				unlink($imagePath);
			}
			error_log($e->getMessage());
			$errors[] = "The record could not be saved. Please try again.";
		}
	}
}

$pageTitle = "Edit Course";
$buttonText = "Save changes";
require "header.php";
?>
	<main class="form-page">
		<section>
			<h2>Edit Course</h2>
			<?php require "course-form.php" ?>
		</section>
	</main>
</body>
</html>