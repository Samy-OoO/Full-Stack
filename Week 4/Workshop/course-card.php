<article class="card">
  <div class="card-media">
    <?php if (!empty($course["ImagePath"])): ?>
      <img src='<?= e($course["ImagePath"]) ?>' alt='<?= e($course["ImageAlt"] ?? "") ?>'>
    <?php endif; ?>
    <span class="badge"><?= e($course["LevelName"]) ?></span>
  </div>
  <h3><?= e($course["Title"]) ?></h3>
  <p><?= e($course["Description"]) ?></p>
  <ul class="chips">
    <li><?= (int) $course["ModuleCount"] ?> modules</li>
    <?php foreach ($featuresByCourse[$course["CourseID"]] ?? [] as $feature): ?>
      <li><?= e($feature) ?></li>
    <?php endforeach; ?>
  </ul>
  <div class="card-footer">
    <span class="duration"><?= formatDuration((int) $course["DurationWeeks"]) ?></span>
    <?php if (!empty($course["Link"])): ?>
      <a class="btn btn-dark" href='<?= e($course["Link"]) ?>' target="_blank" rel="noopener noreferrer">Start learning</a>
    <?php endif; ?>
  </div>
  <div class="card-actions">
    <a href='edit.php?id=<?= (int) $course["CourseID"] ?>'>Edit</a>
    <a href='delete.php?id=<?= (int) $course["CourseID"] ?>'>Delete</a>
  </div>
</article>
