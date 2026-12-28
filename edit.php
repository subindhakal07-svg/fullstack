<?php
require 'auth_check.php';
require __DIR__ . '/load.php';
require __DIR__ . '/blade.php';

$errors = [];
$title = $record['CourseTitle'];
$description = $record['CourseDescription'];
$level = $record['CourseLevel'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $level = $_POST['level'] ?? '';
    $errors = validateCourse($title, $description, $level);
    $image = uploadImage($errors);

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE courses
                 SET CourseTitle = :title, CourseDescription = :description,
                     CourseLevel = :level, CourseImage = COALESCE(:image, CourseImage)
                 WHERE CourseID = :id'
            );
            $stmt->execute(['title' => $title, 'description' => $description, 'level' => $level, 'image' => $image, 'id' => $id]);
            if ($image !== null) {
                deleteImage($record['CourseImage']);
            }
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
    'heading' => 'Edit Course',
    'button' => 'Save changes',
    'errors' => $errors,
    'title' => $title,
    'description' => $description,
    'level' => $level,
    'levels' => LEVELS,
]);
