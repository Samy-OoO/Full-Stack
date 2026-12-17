<?php if ($errors): ?>
  <ul class="errors">
    <?php foreach ($errors as $error): ?>
      <li><?= e($error) ?></li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>

<form class="course-form" method="post" enctype="multipart/form-data">
  <label for="title">Title</label>
  <input type="text" id="title" name="title" value='<?= e($course["title"]) ?>'>

  <label for="description">Description</label>
  <textarea id="description" name="description" rows="4"><?= e($course["description"]) ?></textarea>

  <label for="level">Level</label>
  <select id="level" name="level">
    <option value="">Choose a level</option>
    <?php foreach ($levels as $level): ?>
      <option value='<?= (int) $level["LevelID"] ?>' <?= $course["level"] == $level["LevelID"] ? "selected" : "" ?>><?= e($level["LevelName"]) ?></option>
    <?php endforeach; ?>
  </select>

  <label for="modules">Modules</label>
  <input type="number" id="modules" name="modules" value='<?= e($course["modules"]) ?>'>

  <label for="weeks">Duration (weeks)</label>
  <input type="number" id="weeks" name="weeks" value='<?= e($course["weeks"]) ?>'>

  <label for="link">Link (optional)</label>
  <input type="text" id="link" name="link" value='<?= e($course["link"]) ?>'>

  <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
  <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">

  <button class="btn btn-dark" type="submit"><?= e($buttonText) ?></button>
  <a href="index.php">Cancel</a>
</form>
