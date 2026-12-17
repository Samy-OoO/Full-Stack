<?php
// functions.php: functions only. No HTML, no data, no page output.

// Turns a number into text: 1 -> "1 week", 6 -> "6 weeks".
function formatDuration($weeks) {
    return $weeks === 1 ? "1 week" : $weeks . " weeks";
}

// Keeps only the courses at one level (array_filter = "keep some").
function getCoursesByLevel($courses, $level) {
    return array_filter(
        $courses,
        fn($course) => $course["LevelName"] === $level
    );
}

// Builds the "Title (Length)" lines (array_map = "change each one").
function getCourseSummaries($courses) {
    return array_map(
        fn($course) => $course["Title"] . " (" . formatDuration($course["DurationWeeks"]) . ")",
        $courses
    );
}

// Adds up every course length (array_reduce = "add them up into one value").
function getTotalWeeks($courses) {
    return array_reduce(
        $courses,
        fn($total, $course) => $total + (int) $course["DurationWeeks"],
        0
    );
}

// Adds up the weeks of every learning path step (array_column = "pull one key out", array_sum = "add them up").
function getPathWeeks($steps) {
    return array_sum(array_column($steps, "weeks"));
}

// Makes text safe to print inside HTML (stops quotes or < > breaking the page).
function e($text) {
    return htmlspecialchars($text, ENT_QUOTES, "UTF-8");
}

// Returns a list of error messages for the add and edit forms. An empty list means valid.
function validateCourse($course, $levels) {
    $errors = [];

    if ($course["title"] === "" || mb_strlen($course["title"]) > 150) {
        $errors[] = "Title is required (up to 150 characters).";
    }
    if ($course["description"] === "" || mb_strlen($course["description"]) > 500) {
        $errors[] = "Description is required (up to 500 characters).";
    }
    // the chosen level must be a real row in the Level table
    if (!in_array($course["level"], array_column($levels, "LevelID"))) {
        $errors[] = "Choose a level.";
    }
    if (filter_var($course["modules"], FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]) === false) {
        $errors[] = "Modules must be a whole number, 1 or more.";
    }
    if (filter_var($course["weeks"], FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]) === false) {
        $errors[] = "Duration must be a whole number of weeks, 1 or more.";
    }
    // optional, but if given it must be a web address
    if ($course["link"] !== "" && (mb_strlen($course["link"]) > 255 || !preg_match("#^https?://#i", $course["link"]))) {
        $errors[] = "Link must start with http:// or https:// (up to 255 characters).";
    }

    return $errors;
}