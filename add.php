<?php
require 'auth_check.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';
require __DIR__ . '/blade.php';

$errors = [];
$title = $description = '';
$level = 'Beginner';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $level = $_POST['level'] ?? '';
    $errors = validateCourse($title, $description, $level);
    $image = uploadImage($errors);

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO courses (CourseTitle, CourseDescription, CourseLevel, CourseImage)
                 VALUES (:title, :description, :level, :image)'
            );
            $stmt->execute(['title' => $title, 'description' => $description, 'level' => $level, 'image' => $image]);
            header('Location: index.php');
            exit;
        } catch (PDOException $ex) {
            deleteImage($image);
            error_log($ex->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

echo $blade->run('course-form', [
    'heading' => 'Add Course',
    'button' => 'Add',
    'errors' => $errors,
    'title' => $title,
    'description' => $description,
    'level' => $level,
    'levels' => LEVELS,
]);
