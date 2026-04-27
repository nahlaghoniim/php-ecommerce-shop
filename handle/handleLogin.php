<?php
session_start();

if (isset($_POST['login'])) {

    $login = trim($_POST['username_email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    $errors = [];

    if ($login === '') {
        $errors['username_email'] = "Email or username is required";
    }

    if ($password === '') {
        $errors['password'] = "Password is required";
    }

    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        $_SESSION['old'] = $_POST;
        header("Location: ../login.php");
        exit();
    }

 
    if ($login === "admin@email.com" && $password === "admin123") {
        $_SESSION['login'] = true;
        $_SESSION['role'] = 'admin';
        $_SESSION['userName'] = "Admin";
        $_SESSION['email'] = "admin@email.com";

        header("Location: ../admin/view/layout.php");
        exit(); 
    }

    if (empty($_SESSION['users'])) {
        $_SESSION['errors']['general'] = "No users found";
        header("Location: ../login.php");
        exit();
    }

    $foundUser = null;

    foreach ($_SESSION['users'] as $user) {
        if ($user['email'] === $login || $user['username'] === $login) {
            $foundUser = $user;
            break;
        }
    }

    if (!$foundUser) {
        $_SESSION['errors']['general'] = "Invalid credentials";
        header("Location: ../login.php");
        exit();
    }

    if (!password_verify($password, $foundUser['password'])) {
        $_SESSION['errors']['general'] = "Invalid credentials";
        header("Location: ../login.php");
        exit();
    }

    $_SESSION['login'] = true;
    $_SESSION['role'] = 'user';
    $_SESSION['userName'] = $foundUser['username'];
    $_SESSION['email'] = $foundUser['email'];

    $_SESSION['success'] = "Welcome back " . $foundUser['username'] . "!";

    header("Location: ../shop.php");
    exit();
}