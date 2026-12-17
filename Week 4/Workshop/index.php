<?php
require_once __DIR__ . "/connect.php";
require_once __DIR__ . "/functions.php";
require_once __DIR__ . "/data.php";   // only $learningPath is left in here

// 1. Courses, newest first, with the level name joined in from the Level table
$stmt = $pdo->prepare(
    "SELECT c.CourseID, c.Title, c.Description, c.ImagePath, c.ImageAlt,
            c.DurationWeeks, c.ModuleCount, c.Link, l.LevelName
     FROM Course c
     INNER JOIN Level l ON l.LevelID = c.LevelID
     ORDER BY c.CourseID DESC"
);
$stmt->execute();
$courses = $stmt->fetchAll();

// 2. Features, grouped by course: [CourseID => ["feature", "feature"], ...]
$stmt = $pdo->prepare("SELECT CourseID, FeatureText FROM CourseFeature ORDER BY FeatureID");
$stmt->execute();
$featuresByCourse = [];
foreach ($stmt->fetchAll() as $feature) {
    $featuresByCourse[$feature["CourseID"]][] = $feature["FeatureText"];
}

// 3. Resources
$stmt = $pdo->prepare("SELECT Name, Url, Description, ResourceType FROM Resource ORDER BY Name");
$stmt->execute();
$resources = $stmt->fetchAll();


$levels = ["Beginner", "Intermediate", "Advanced"];

// 4. Search, filter and pagination for the Featured Courses grid
$search  = trim($_GET["q"] ?? "");
$filter  = trim($_GET["filter"] ?? "");
$page    = max(1, (int) ($_GET["page"] ?? 1));
$perPage = 10;

$where  = [];
$params = [];

if ($search !== "") {
    $where[] = "c.Title LIKE :search";
    $params["search"] = "%" . $search . "%";
}
if ($filter !== "") {
    $where[] = "l.LevelName = :filter";
    $params["filter"] = $filter;
}

$whereSql = $where ? " WHERE " . implode(" AND ", $where) : "";
$fromSql  = " FROM Course c INNER JOIN Level l ON l.LevelID = c.LevelID";

$count = $pdo->prepare("SELECT COUNT(*)" . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages   = max(1, (int) ceil($totalRecords / $perPage));
$page         = min($page, $totalPages);
$offset       = ($page - 1) * $perPage;

$sql = "SELECT c.CourseID, c.Title, c.Description, c.ImagePath, c.ImageAlt,
               c.DurationWeeks, c.ModuleCount, c.Link, l.LevelName"
     . $fromSql . $whereSql
     . " ORDER BY c.CourseID DESC LIMIT :limit OFFSET :offset";
$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(":" . $key, $value);
}
$stmt->bindValue(":limit", $perPage, PDO::PARAM_INT);
$stmt->bindValue(":offset", $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

$beginnerCourses = getCoursesByLevel($courses, "Beginner");   // array_filter
$courseSummaries = getCourseSummaries($courses);              // array_map
$totalWeeks      = getTotalWeeks($courses);                   // array_reduce

$pathWeeks = getPathWeeks($learningPath);                     // array_column + array_sum
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>StudyHub | Student Learning Resource Platform</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>

<body id="top">

  <header>
    <div class="header-inner">

      <a class="brand" href="#top" aria-label="StudyHub home">
        <span class="brand-mark" aria-hidden="true">S</span>
        <span class="brand-name">StudyHub</span>
      </a>

      <nav aria-label="Main navigation">
        <ul>
          <li><a href="#top">Home</a></li>
          <li><a href="#courses">Courses</a></li>
          <li><a href="#tutorials">Tutorials</a></li>
          <li><a href="#media">Media</a></li>
          <li><a href="#announcements">Announcements</a>
          <li><a href="add.php">Add Course</a></li></li>
        </ul>
      </nav>
    </div>
  </header>

  <!-- HERO -->
  <section class="hero">
    <div class="hero-inner">
      <div class="hero-text">
        <h1>Your one-stop platform for learning resources</h1>
        <p>Pick a course, follow a learning path, and build your skills one level at a time.</p>
        <div class="hero-actions">
          <a class="btn btn-dark" href="#courses">Browse courses</a>
          <a class="btn btn-raised" href="#tutorials">See the learning path</a>
        </div>
      </div>

      <!-- Numbers come straight from PHP: count() and our own getTotalWeeks() -->
      <dl class="stats">
        <div>
          <dt>Courses</dt>
          <dd><?= count($courses) ?></dd>
        </div>
        <div>
          <dt>Levels</dt>
          <dd><?= count($levels) ?></dd>
        </div>
        <div>
          <dt>Weeks of learning</dt>
          <dd><?= $totalWeeks ?></dd>
        </div>
      </dl>
    </div>
  </section>

  <div class="page-layout">
    <main>

      <!-- COURSES: cards printed with foreach, filtered with array_filter -->
      <section id="courses">
        <h2>Featured Courses</h2>
        <p>Pick a course to start building your skills. Every course includes notes, exercises, and a final project.</p>

        <form class="filter-bar" method="get" action="index.php">
          <input type="search" name="q" placeholder="Search"
                 value="<?= e($search) ?>">
          <select name="filter">
            <option value="">All</option>
            <?php foreach ($levels as $level): ?>
              <option value="<?= e($level) ?>" <?= $filter === $level ? "selected" : "" ?>><?= e($level) ?></option>
            <?php endforeach; ?>
          </select>
          <button class="btn btn-dark" type="submit">Search</button>
          <a href="index.php">Reset</a>
        </form>

        <p class="result-count" role="status">
          Showing <?= count($rows) ?> of <?= $totalRecords ?> courses.
        </p>

        <?php if (!$rows): ?>
          <p>No records found.</p>
        <?php endif; ?>

        <div class="card-grid">
          <?php foreach ($rows as $course): ?>
            <?php require "course-card.php"; ?>
          <?php endforeach; ?>
        </div>

        <div class="pagination">
          <?php
          for ($i = 1; $i <= $totalPages; $i++) {
              $linkParams = ["page" => $i];
              if ($search !== "") {
                  $linkParams["q"] = $search;
              }
              if ($filter !== "") {
                  $linkParams["filter"] = $filter;
              }
              $url = "index.php?" . http_build_query($linkParams);
              echo '<a href="' . e($url) . '">' . $i . '</a> ';
          }
          ?>
        </div>
      </section>

      <!-- BEGINNER COURSES: the same cards, but only the ones array_filter keeps -->
      <section id="beginner">
        <h2>Beginner Courses</h2>
        <p>New to this? These courses need no experience.</p>

        <div class="card-grid">
          <?php foreach ($beginnerCourses as $course): ?>
            <?php require "course-card.php"; ?>
          <?php endforeach; ?>
        </div>
      </section>

      <!-- TUTORIALS: the learning path and the resources are both printed from arrays in data.php -->
      <section id="tutorials">
        <h2>Tutorials</h2>

        <article class="panel">
          <h3>Suggested Learning Path</h3>
          <p>
            Not sure where to begin? Follow these <?= count($learningPath) ?> steps in order.
            Together they take about <?= formatDuration($pathWeeks) ?>.
          </p>
          <ol class="steps">
            <?php foreach ($learningPath as $step): ?>
              <li>
                <div class="step-body">
                  <div class="step-head">
                    <strong class="step-title"><?= e($step["title"]) ?></strong>
                    <span class="step-time"><?= formatDuration($step["weeks"]) ?></span>
                  </div>
                  <p class="step-text"><?= e($step["description"]) ?></p>
                </div>
              </li>
            <?php endforeach; ?>
          </ol>
        </article>

        <article class="panel">
          <h3>Recommended Resources</h3>
          <ul class="resources">
            <?php foreach ($resources as $resource): ?>
              <li>
                <a class="resource" href='<?= e($resource["Url"]) ?>' target="_blank" rel="noopener noreferrer">
                  <span class="resource-type"><?= e($resource["ResourceType"]) ?></span>
                  <span class="resource-name">
                    <?= e($resource["Name"]) ?>
                    <span class="visually-hidden">(opens in a new tab)</span>
                  </span>
                  <span class="resource-desc"><?= e($resource["Description"]) ?></span>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        </article>
      </section>

    </main>

    <!-- SIDEBAR: secondary info -->
    <aside>
      <!-- COURSE AT A GLANCE: built with array_map, total built with array_reduce -->
      <section id="glance">
        <h2>Course at a glance</h2>
        <ul>
          <?php foreach ($courseSummaries as $summary): ?>
            <li><?= e($summary) ?></li>
          <?php endforeach; ?>
        </ul>
        <p class="total">Total study time: <?= formatDuration($totalWeeks) ?></p>
      </section>

      <section id="announcements">
        <h2>Announcements</h2>
        <ul>
          <li><strong>Week 1:</strong> Welcome to the platform. Workshops are open.</li>
          <li><strong>Week 4:</strong> First assignment submission deadline.</li>
          <li><strong>Reminder:</strong> Commit your work to GitHub every week.</li>
        </ul>
      </section>

      <!-- MEDIA: figure + video + audio -->
      <section id="media">
        <h2>Watch and Listen</h2>

        <figure>
          <img src="images/campus-library.webp" alt="Quiet study area with desks and bookshelves">
          <figcaption>Figure 1: A good study space helps you stay focused.</figcaption>
        </figure>

        <article class="media-item">
          <h3>Video: Introduction to Responsive Design</h3>
          <video controls preload="metadata" poster="images/web-dev.webp">
            <source src="media/responsive-intro.mp4" type="video/mp4">
            Your browser does not support the video tag.
          </video>
        </article>

        <article class="media-item">
          <h3>Audio: Study Focus Playlist</h3>
          <p>Calm background audio to help you concentrate while you code or revise.</p>
          <audio controls>
            <source src="media/Lukrembo - Rainy Day.mp3" type="audio/mpeg">
            Your browser does not support the audio element.
          </audio>
        </article>
      </section>

      <section>
        <h2>Quick Links</h2>
        <ul>
          <li><a href="#courses">Browse courses</a></li>
          <li><a href="#beginner">Beginner courses</a></li>
          <li><a href="#tutorials">Learning path</a></li>
          <li><a href="#media">Videos and audio</a></li>
        </ul>
      </section>

      <section>
        <h2>Study Tip</h2>
        <p>Study in 25-minute focused blocks with 5-minute breaks. Short sessions stick better than marathons.</p>
      </section>
    </aside>
  </div>

  <footer>
    <p>&copy; 2026 StudyHub. Built for 5CS045 Week 4 Workshop.</p>
    <p><a href="#top">Back to top</a></p>
  </footer>
</body>
</html>