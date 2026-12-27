<?php
require 'session_config.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where = [];
$params = [];
if ($search !== '') {
    $where[] = 'CourseTitle LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($filter !== '') {
    $where[] = 'CourseLevel = :filter';
    $params['filter'] = $filter;
}
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

$count = $pdo->prepare('SELECT COUNT(*) FROM courses' . $whereSql);
$count->execute($params);
$totalPages = max(1, (int) ceil((int) $count->fetchColumn() / $perPage));
$page = min($page, $totalPages);

$stmt = $pdo->prepare('SELECT * FROM courses' . $whereSql . ' ORDER BY CourseID DESC LIMIT :limit OFFSET :offset');
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', ($page - 1) * $perPage, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Herald Student Learning Resource Platform</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header class="site-header" id="head">
    <div>
      <h1>Herald College Kathmandu</h1>
      <p>"Your Daily Academic & Coding Companion"</p>
    </div>
    <img class="logo"
         src="https://heraldcollege.edu.np/images/footer/footer-logo-dark.svg"
         alt="Herald College Kathmandu logo">
  </header>

  <nav>
    <ul class="nav-links">
      <li><a href="#about">About</a></li>
      <li><a href="#courses">Courses</a></li>
      <li><a href="#resources">Resources</a></li>
      <li><a href="#media">Media</a></li>
      <li><a href="#contact">Contact</a></li>
      <li><a href="add.php">Add Course</a></li>
      <?php if (isset($_SESSION['user_id'])): ?>
        <li><a href="logout.php">Logout</a></li>
      <?php else: ?>
        <li><a href="login.php">Login</a></li>
        <li><a href="register.php">Register</a></li>
      <?php endif; ?>
    </ul>
  </nav>

  <div class="page-layout">

    <main>
      <section id="about">
        <h2>About Us</h2>
        <p>Herald College was founded in 1999. We provide a high standard of education in Nepal.
           Students can earn a UK degree from the University of Wolverhampton while studying in Nepal.
           We are located in Naxal, Kathmandu.</p>
      </section>

      <section id="courses">
        <h2>Our Courses</h2>

        <form method="get" action="index.php" class="search-form">
          <input type="search" name="q" placeholder="Search" value="<?= e($search) ?>">
          <select name="filter">
            <option value="">All</option>
            <?php foreach (LEVELS as $option): ?>
              <option <?= $option === $filter ? 'selected' : '' ?>><?= $option ?></option>
            <?php endforeach; ?>
          </select>
          <button type="submit">Search</button>
          <a href="index.php">Reset</a>
        </form>

        <?php if (!$rows): ?><p>No records found.</p><?php endif; ?>
        <div class="card-group">
          <?php foreach ($rows as $row): ?>
            <article class="card">
              <?php if (!empty($row['CourseImage'])): ?>
                <img src="uploads/<?= rawurlencode($row['CourseImage']) ?>" alt="<?= e($row['CourseTitle']) ?>">
              <?php endif; ?>
              <h3><?= e($row['CourseTitle']) ?></h3>
              <p><?= e($row['CourseDescription']) ?></p>
              <p><?= e($row['CourseLevel']) ?></p>
              <a href="edit.php?id=<?= (int) $row['CourseID'] ?>">Edit</a>
              <a href="delete.php?id=<?= (int) $row['CourseID'] ?>">Delete</a>
            </article>
          <?php endforeach; ?>
        </div>

        <p class="pages">
          <?php for ($i = 1; $i <= $totalPages; $i++):
              $query = http_build_query(array_filter(['q' => $search, 'filter' => $filter, 'page' => $i], 'strlen')); ?>
            <a href="index.php?<?= e($query) ?>"><?= $i ?></a>
          <?php endfor; ?>
        </p>
      </section>

      <section id="resources">
        <h2>Study Resources</h2>
        <ul>
          <li><a href="https://developer.mozilla.org" target="_blank">MDN Web Docs</a> - HTML and CSS guides</li>
          <li><a href="https://www.w3schools.com" target="_blank">W3Schools</a> - web tutorials</li>
          <li><a href="https://www.freecodecamp.org" target="_blank">freeCodeCamp</a> - free coding lessons</li>
        </ul>
      </section>

      <section id="media">
        <h2>Multimedia</h2>
        <figure>
          <img src="https://picsum.photos/id/1/800/400" alt="Student studying on a laptop">
          <figcaption>Students learn best with practice and the right resources.</figcaption>
        </figure>

        <h3>Video</h3>
        <video controls>
          <source src="wowww.mp4" type="video/mp4">
          Your browser does not support the video tag.
        </video>

        <h3>Study Music</h3>
        <audio controls>
          <source src="be-my-baby.mp3" type="audio/mpeg">
          Your browser does not support the audio tag.
        </audio>
      </section>
    </main>

    <aside>
      <h2>Announcements</h2>
      <ul>
        <li>Week 5 workshop is due soon</li>
        <li>Library open until 6 PM</li>
        <li>New coding club starts Friday</li>
      </ul>
      <h3>Quick Links</h3>
      <ul>
        <li><a href="#courses">Courses</a></li>
        <li><a href="#resources">Resources</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
    </aside>

  </div>

  <footer id="contact">
    <h2>Contact Us</h2>
    <p>Naxal, Kathmandu, Nepal</p>
    <p><a href="mailto:info@heraldcollege.edu.np">info@heraldcollege.edu.np</a></p>
    <p>&copy; 2026 Herald College Kathmandu | Student Learning Resource Platform</p>
  </footer>

</body>
</html>