<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($heading) ?></title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="form-page">
  <section>
    <h2><?= htmlspecialchars($heading) ?></h2>
    <?php if ($error): ?><p class="errors"><?= htmlspecialchars($error) ?></p><?php endif; ?>
    <form method="post" class="course-form">
      <input type="text" name="username" placeholder="Username" maxlength="50">
      <input type="password" name="password" placeholder="Password">
      <button type="submit"><?= htmlspecialchars($heading) ?></button>
    </form>
    <p><a href="login.php">Login</a> | <a href="register.php">Register</a> | <a href="index.php">Home</a></p>
  </section>
</main>
</body>
</html>
