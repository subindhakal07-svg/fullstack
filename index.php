<?php
require_once 'functions.php';

$featuredCourses = [
  [
    "title" => "Computer Science",
    "description" => "Learn programming, databases and web development.",
    "image" => "https://picsum.photos/id/0/400/250",
    "alt" => "Laptop on a desk",
    "category" => ["Level" => "Beginner", "Length" => "6 weeks"]
  ],
  [
    "title" => "Cyber Security",
    "description" => "Learn how to protect networks and data from attacks.",
    "image" => "https://picsum.photos/id/60/400/250",
    "alt" => "Computer on a desk",
    "category" => ["Level" => "Intermediate", "Length" => "8 weeks"]
  ],
  [
    "title" => "Business",
    "description" => "Learn management, marketing and finance.",
    "image" => "https://picsum.photos/id/180/400/250",
    "alt" => "Laptop and notebook",
    "category" => ["Level" => "Beginner", "Length" => "5 weeks"]
  ]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);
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
        <div class="card-group">
          <?php foreach ($featuredCourses as $course): ?>
            <article class="card">
              <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
              <h3><?= $course["title"] ?></h3>
              <p><?= $course["description"] ?></p>
              <span><?= $course["category"]["Level"] ?></span>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="beginner">
        <h2>Beginner Courses</h2>
        <div class="card-group">
          <?php foreach ($beginnerCourses as $course): ?>
            <article class="card">
              <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
              <h3><?= $course["title"] ?></h3>
              <p><?= $course["description"] ?></p>
              <span><?= $course["category"]["Level"] ?></span>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="glance">
        <h2>Course at a glance</h2>
        <ul>
          <?php foreach ($courseSummaries as $summary): ?>
            <li><?= $summary ?></li>
          <?php endforeach; ?>
        </ul>
        <p>Total study time: <?= formatDuration($totalWeeks) ?></p>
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
        <li>Week 1 workshop is due soon</li>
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