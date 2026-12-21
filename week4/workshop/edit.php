<?php
require __DIR__ . '/connect.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT CourseID, CourseName, Description, CourseImage FROM Course WHERE CourseID = :id'
);
$stmt->execute(['id' => $id]);
$record = $stmt->fetch();

if (!$record) {
    exit('Record not found.');
}

$name = $record['CourseName'];
$description = $record['Description'] ?? '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['CourseName'] ?? '');
    $description = trim($_POST['Description'] ?? '');

    if ($name === '') {
        $errors[] = 'Course name is required.';
    } elseif (mb_strlen($name) > 100) {
        $errors[] = 'Course name must be 100 characters or less.';
    }

    // ---- Image upload checks ----
    $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];
    $imageFile = null;
    $imagePath = null;
    $mime = null;
    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    // ---- Move the file ----
    if (!$errors && $mime !== null) {
        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;

        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    // ---- Save to the database ----
    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE Course
                 SET CourseName = :name,
                     Description = :description,
                     CourseImage = COALESCE(:image, CourseImage)
                 WHERE CourseID = :id'
            );
            $stmt->execute([
                'name' => $name,
                'description' => $description,
                'image' => $imageFile, // NULL keeps the current image
                'id' => $id,
            ]);

            // Remove the old file after the new one is saved
            if ($imageFile !== null && !empty($record['CourseImage'])) {
                $oldPath = __DIR__ . '/uploads/' . basename($record['CourseImage']);
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Course</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Edit Course</h1>

<p><a href="index.php">Back to Courses</a></p>

<?php foreach ($errors as $error): ?>
    <p style="color:red;"><?= htmlspecialchars($error) ?></p>
<?php endforeach; ?>

<form method="post" enctype="multipart/form-data">

    <p>
        <label>Course Name<br>
            <input type="text" name="CourseName" maxlength="100"
                   value="<?= htmlspecialchars($name) ?>">
        </label>
    </p>

    <p>
        <label>Description<br>
            <textarea name="Description" rows="5" cols="40"><?= htmlspecialchars($description) ?></textarea>
        </label>
    </p>

    <?php if (!empty($record['CourseImage'])): ?>
        <p>Current image:<br>
            <img src="uploads/<?= rawurlencode($record['CourseImage']) ?>" alt="" width="150">
        </p>
    <?php endif; ?>

    <p>
        <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label><br>
        <input type="file" id="file" name="file"
               accept="image/jpeg,image/png,image/webp">
    </p>

    <button type="submit">Save changes</button>

</form>

</body>
</html>