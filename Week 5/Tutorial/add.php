<?php
require 'auth_check.php'; // sends logged out users to login
require 'connect.php';
require_once "functions.php";
require __DIR__ . "/connect.php";

$stmt = $pdo->prepare("SELECT LevelID, LevelName FROM Level ORDER BY LevelID");
$stmt->execute();
$levels = $stmt->fetchAll();
$errors = [];
$course = [ "title" => "", 
			"description" => "", 
			"level" => "", 
			"modules" => "", 
			"weeks" => "", 
			"link" => "" ];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
	foreach ($course as $field => $value) {
		$course[$field] = trim($_POST[$field] ?? "");
	}
	$errors = validateCourse($course, $levels);

	if (!$errors) {
		$stmt = $pdo->prepare(
			"INSERT INTO Course (Title, Description, LevelID, ModuleCount, DurationWeeks, Link, ImagePath, ImageAlt)
			VALUES (:title, :description, :level, :modules, :weeks, :link, '', '')"
		);
		$stmt->execute($course);
		header("Location: index.php");
		exit;
	}
}

$pageTitle = "Add Course";
$buttonText = "Add";
require "header.php";
?>
	<main class="form-page">
		<section>
			<h2>Add Course</h2>
			<?php require "course-form.php"; ?>
		</section>
	</main>
</body>
</html>