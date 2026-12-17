<?php
require_once "functions.php";
require __DIR__ . "/connect.php";

$id = filter_var($_GET["id"] ?? "", FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
	header("Location: index.php");
	exit;
}

$stmt = $pdo->prepare("SELECT Title, ImagePath FROM Course WHERE CourseID = :id");
$stmt->execute(["id" => $id]);
$record = $stmt->fetch();
if (!$record) {
	exit("Record not found.");
}

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
	try {
		$del = $pdo->prepare("DELETE FROM Course WHERE CourseID = :id");
		$del->execute(["id" => $id]);

		if (!empty($record["ImagePath"])) {
			$path = __DIR__ . "/uploads/" . basename($record["ImagePath"]);
			if (is_file($path)) {
				unlink($path);
			}
		}

		header("Location: index.php");
		exit;
	} catch (PDOException $e) {
		error_log($e->getMessage());
		$error = "This record could not be deleted.";
	}
}

$pageTitle = "Delete Course";
require "header.php";
?>
	<main class="form-page">
		<section>
			<h2>Delete Course</h2>
			<?php if ($error): ?>
				<p class="errors"><?= e($error) ?></p>
			<?php endif; ?>
			<p>Are you sure you want to delete <strong><?= e($record["Title"]) ?></strong>?</p>
			<form class="course-form" method="post">
				<button class="btn btn-dark" type="submit">Yes, delete</button>
				<a href="index.php">Cancel</a>
			</form>
		</section>
	</main>
</body>
</html>