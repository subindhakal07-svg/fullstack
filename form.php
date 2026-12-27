<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($heading) ?></title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="form-page">
  <section>
    <h2><?= e($heading) ?></h2>
    <?php if ($errors): ?>
      <ul class="errors">
        <?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?>
      </ul>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data" class="course-form">
      <label for="title">Title</label>
      <input type="text" id="title" name="title" maxlength="150" value="<?= e($title) ?>">

      <label for="description">Description</label>
      <textarea id="description" name="description" rows="4" maxlength="500"><?= e($description) ?></textarea>

      <label for="level">Level</label>
      <select id="level" name="level">
        <?php foreach (LEVELS as $option): ?>
          <option <?= $option === $level ? 'selected' : '' ?>><?= $option ?></option>
        <?php endforeach; ?>
      </select>

      <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
      <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">

      <button type="submit"><?= e($button) ?></button>
      <a href="index.php">Cancel</a>
    </form>
  </section>
</main>
</body>
</html>
