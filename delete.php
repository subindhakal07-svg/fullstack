<?php
require 'auth_check.php';
require __DIR__ . '/load.php';
require __DIR__ . '/blade.php';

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

echo $blade->run('delete', [
    'error' => $error,
    'title' => $record['CourseTitle'],
]);
