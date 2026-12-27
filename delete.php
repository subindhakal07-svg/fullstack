<?php
require 'auth_check.php';
require __DIR__ . '/load.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare('DELETE FROM courses WHERE CourseID = :id');
        $del->execute(['id' => $id]);
        deleteImage($record['CourseImage']);
        header('Location: index.php');
        exit;
    } catch (PDOException $ex) {
        error_log($ex->getMessage());
        $error = 'This record could not be deleted.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Delete Course</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="form-page">
  <section>
    <p><a href="logout.php">Logout</a></p>
    <?php if ($error): ?><p class="errors"><?= e($error) ?></p><?php endif; ?>
    <p>Are you sure you want to delete <strong><?= e($record['CourseTitle']) ?></strong>?</p>
    <form method="post" class="course-form">
      <button type="submit">Yes, delete</button>
      <a href="index.php">Cancel</a>
    </form>
  </section>
</main>
</body>
</html>
