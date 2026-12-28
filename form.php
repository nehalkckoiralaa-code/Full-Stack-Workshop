<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="styles.css">
  <title><?= e($heading) ?></title>
</head>
<body>
  <main class="form-page">
    <p><a href="index.php">Home</a> | <a href="logout.php">Logout</a></p>
    <h1><?= e($heading) ?></h1>

    <?php if ($errors): ?>
      <ul class="errors">
        <?php foreach ($errors as $error): ?>
          <li><?= e($error) ?></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
      <label for="title">Title</label>
      <input type="text" id="title" name="title" maxlength="100" value="<?= e($course['title']) ?>">

      <label for="description">Description</label>
      <textarea id="description" name="description" maxlength="255" rows="4"><?= e($course['description']) ?></textarea>

      <label for="level">Level</label>
      <select id="level" name="level">
        <?php foreach (LEVELS as $level): ?>
          <option <?= $course['level'] === $level ? 'selected' : '' ?>><?= $level ?></option>
        <?php endforeach; ?>
      </select>

      <label for="length_weeks">Length in weeks</label>
      <input type="number" id="length_weeks" name="length_weeks" min="1" max="52" value="<?= e($course['length_weeks']) ?>">

      <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
      <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">

      <button type="submit" class="btn"><?= e($button) ?></button>
      <a href="index.php">Cancel</a>
    </form>
  </main>
</body>
</html>
