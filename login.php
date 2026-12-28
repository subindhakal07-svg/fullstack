<?php
require 'session_config.php';
require 'connect.php';
require 'blade.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // find the user
    $stmt = $pdo->prepare('SELECT * FROM accounts WHERE username = ?');
    $stmt->execute([trim($_POST['username'] ?? '')]);
    $account = $stmt->fetch();

    // correct password? then log in
    if ($account && password_verify($_POST['password'] ?? '', $account['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id']  = $account['id'];
        $_SESSION['username'] = $account['username'];
        header('Location: index.php');
        exit;
    }
    $error = 'Incorrect username or password.';
}
echo $blade->run('login', [
    'error' => $error,
    'typed' => trim($_POST['username'] ?? ''),
]);
