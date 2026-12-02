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
        fn($course) => $course["category"]["Level"] === $level
    );
}

// Builds the "Title (Length)" lines (array_map = "change each one").
function getCourseSummaries($courses) {
    return array_map(
        fn($course) => $course["title"] . " (" . formatDuration($course["category"]["Length"]) . ")",
        $courses
    );
}

// Adds up every course length (array_reduce = "add them up into one value").
function getTotalWeeks($courses) {
    return array_reduce(
        $courses,
        fn($total, $course) => $total + (int) $course["category"]["Length"],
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