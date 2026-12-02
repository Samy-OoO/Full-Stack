<?php
require_once "functions.php";
require_once "data.php";

$levels = ["Beginner", "Intermediate", "Advanced"];

$levelOptions = [
    "All" => "All levels",
    "Beginner" => "Beginner",
    "Intermediate" => "Intermediate",
    "Advanced" => "Advanced"
];

$selectedLevel = $_GET["level"] ?? "All";

if (!in_array($selectedLevel, $levels, true)) {
    $selectedLevel = "All";
}

$visibleCourses = $selectedLevel === "All"
    ? $courses
    : getCoursesByLevel($courses, $selectedLevel);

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
          <li><a href="#announcements">Announcements</a></li>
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

        <form class="filter-bar" method="get" action="#courses">
          <label for="level">Level</label>
          <select id="level" name="level" onchange="this.form.submit()">
            <?php foreach ($levelOptions as $value => $label): ?>
              <?php if ($selectedLevel === $value): ?>
                <option value="<?= e($value) ?>" selected><?= e($label) ?></option>
              <?php else: ?>
                <option value="<?= e($value) ?>"><?= e($label) ?></option>
              <?php endif; ?>
            <?php endforeach; ?>
          </select>
          <button class="btn btn-dark" type="submit">Apply filter</button>
          <?php if ($selectedLevel !== "All"): ?>
            <a class="btn btn-raised" href="index.php#courses">Clear filter</a>
          <?php endif; ?>
        </form>

        <p class="result-count" role="status">
          Showing <?= count($visibleCourses) ?> of <?= count($courses) ?> courses<?= $selectedLevel !== "All" ? " at " . e($selectedLevel) . " level" : "" ?>.
        </p>

        <?php if (empty($visibleCourses)): ?>
          <p>No courses match this level yet. Choose another level or clear the filter.</p>
        <?php else: ?>
          <div class="card-grid">
            <?php foreach ($visibleCourses as $course): ?>
              <article class="card">
                <div class="card-media">
                  <img src='<?= e($course["image"]) ?>' alt='<?= e($course["alt"]) ?>'>
                  <span class="badge"><?= e($course["category"]["Level"]) ?></span>
                </div>
                <h3><?= e($course["title"]) ?></h3>
                <p><?= e($course["description"]) ?></p>
                <ul class="chips">
                  <?php foreach ($course["details"] as $detail): ?>
                    <li><?= e($detail) ?></li>
                  <?php endforeach; ?>
                </ul>
                <div class="card-footer">
                  <span class="duration"><?= formatDuration($course["category"]["Length"]) ?></span>
                  <a class="btn btn-dark" href='<?= e($course["link"]) ?>' target="_blank" rel="noopener noreferrer">Start learning</a>
                </div>
              </article>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </section>

      <!-- BEGINNER COURSES: the same cards, but only the ones array_filter keeps -->
      <section id="beginner">
        <h2>Beginner Courses</h2>
        <p>New to this? These courses need no experience.</p>

        <div class="card-grid">
          <?php foreach ($beginnerCourses as $course): ?>
            <article class="card">
              <div class="card-media">
                <img src='<?= e($course["image"]) ?>' alt='<?= e($course["alt"]) ?>'>
                <span class="badge"><?= e($course["category"]["Level"]) ?></span>
              </div>
              <h3><?= e($course["title"]) ?></h3>
              <p><?= e($course["description"]) ?></p>
              <ul class="chips">
                <?php foreach ($course["details"] as $detail): ?>
                  <li><?= e($detail) ?></li>
                <?php endforeach; ?>
              </ul>
              <div class="card-footer">
                <span class="duration"><?= formatDuration($course["category"]["Length"]) ?></span>
                <a class="btn btn-dark" href='<?= e($course["link"]) ?>' target="_blank" rel="noopener noreferrer">Start learning</a>
              </div>
            </article>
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
                <a class="resource" href='<?= e($resource["url"]) ?>' target="_blank" rel="noopener noreferrer">
                  <span class="resource-type"><?= e($resource["type"]) ?></span>
                  <span class="resource-name">
                    <?= e($resource["name"]) ?>
                    <span class="visually-hidden">(opens in a new tab)</span>
                  </span>
                  <span class="resource-desc"><?= e($resource["description"]) ?></span>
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
          <video controls preload="metadata" poster="images/video-poster.jpg">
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
    <p>&copy; 2026 StudyHub. Built for 5CS045 Week 2 Workshop.</p>
    <p><a href="#top">Back to top</a></p>
  </footer>
</body>
</html>