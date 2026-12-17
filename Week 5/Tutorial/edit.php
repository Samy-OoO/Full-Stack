<?php
require 'auth_check.php'; // sends logged out users to login
require 'connect.php';
require_once "functions.php";
require __DIR__ . "/connect.php";

$id = filter_var($_GET['id'] ?? "", FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
	header("Location: index.php");
	exit;
}

$stmt = $pdo->prepare("SELECT Title, Description, LevelID, ModuleCount, DurationWeeks, Link FROM Course WHERE CourseID = :id");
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

	if (!$errors) {
		$stmt = $pdo->prepare(
			"UPDATE Course SET Title = :title, Description = :description, LevelID = :level, ModuleCount = :modules, DurationWeeks = :weeks, Link = :link
			WHERE CourseID = :id"
		);
		$stmt->execute($course + ["id" => $id]);
		header("Location: index.php");
		exit;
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