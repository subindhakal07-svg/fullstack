<?php
require __DIR__ . '/connect.php';

$levels = ['Beginner', 'Intermediate', 'Advanced'];

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
if (!in_array($filter, $levels, true)) {
    $filter = '';
}
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 3; // change to 10 if you want

$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'm.CourseName LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($filter !== '') {
    $where[] = 'm.Level = :filter';
    $params['filter'] = $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM Course m';

$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT m.CourseID, m.CourseName, m.Description, m.CourseImage, m.Level'
     . $fromSql . $whereSql
     . ' ORDER BY m.CourseID DESC LIMIT :limit OFFSET :offset';
$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$courses = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Learning Resource Platform</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header id="top">

    <div align="right">
        <img src="https://heraldcollege.edu.np/images/footer/footer-logo-dark.svg"
             alt="Herald College Logo"
             width="150"
             height="150">
    </div>

    <center style="margin-top:-150px;">
        <h1 style="font-size:50px;">Welcome to My Website</h1>
        <h2 style="font-size:30px;">This is a HTML Page</h2>
    </center>

    <nav>
        <ul>
            <li><a href="#top">Home</a></li>
            <li><a href="#courses">Courses</a></li>
            <li><a href="#resources">Resources</a></li>
            <li><a href="#contact">Contact</a></li>
            <li><a href="add.php">Add Course</a></li>
        </ul>
    </nav>

</header>

<hr>

<main>

    <section id="courses">

        <h2>Courses</h2>

        <form method="get" action="index.php">
            <input type="search" name="q" placeholder="Search"
                   value="<?= htmlspecialchars($search) ?>">

            <select name="filter">
                <option value="">All levels</option>
                <?php foreach ($levels as $level): ?>
                    <option value="<?= htmlspecialchars($level) ?>"
                        <?= $filter === $level ? 'selected' : '' ?>>
                        <?= htmlspecialchars($level) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit">Search</button>
            <a href="index.php">Reset</a>
        </form>

        <br>

        <?php if (!$courses): ?>
            <p>No records found.</p>
        <?php endif; ?>

        <table border="1" cellpadding="15">
            <tr>
                <?php foreach ($courses as $course): ?>
                    <td>
                        <?php if (!empty($course['CourseImage'])): ?>
                            <img src="uploads/<?= rawurlencode($course['CourseImage']) ?>" alt="" width="150">
                        <?php endif; ?>

                        <h3><?= htmlspecialchars($course['CourseName']) ?></h3>

                        <p><?= htmlspecialchars($course['Description'] ?? '') ?></p>

                        <?php if (!empty($course['Level'])): ?>
                            <p><strong>Level:</strong> <?= htmlspecialchars($course['Level']) ?></p>
                        <?php endif; ?>

                        <p>
                            <a href="edit.php?id=<?= (int) $course['CourseID'] ?>">Edit</a>
                            <a href="delete.php?id=<?= (int) $course['CourseID'] ?>">Delete</a>
                        </p>
                    </td>
                <?php endforeach; ?>
            </tr>
        </table>

        <p>
            <?php
            for ($i = 1; $i <= $totalPages; $i++) {
                $linkParams = ['page' => $i];
                if ($search !== '') {
                    $linkParams['q'] = $search;
                }
                if ($filter !== '') {
                    $linkParams['filter'] = $filter;
                }
                $url = 'index.php?' . http_build_query($linkParams);
                echo '<a href="' . htmlspecialchars($url) . '">' . $i . '</a> ';
            }
            ?>
        </p>

    </section>

    <br><br>

    <section id="resources">

        <h2>Resources</h2>

        <ul>
            <li>Lecture Notes</li>
            <li>Practice Questions</li>
            <li>Online Platforms</li>
        </ul>

        <table>
            <tr>
                <td>
                    <figure>
                        <img src="study.jpg"
                             alt="Students Using Learning Resources"
                             width="500">
                        <figcaption>
                            Students using learning resources.
                        </figcaption>
                    </figure>
                </td>

                <td>
                    <h3>Video Tutorial</h3>

                    <video width="400" controls>
                        <source src="video.mp4" type="video/mp4">
                    </video>
                </td>
            </tr>
        </table>

    </section>

</main>

<footer id="contact">

    <h2>Contact</h2>

    <p>Email: info@heraldcollege.edu.np</p>

    <p>Phone: +977 01-5970120</p>

</footer>

</body>
</html>