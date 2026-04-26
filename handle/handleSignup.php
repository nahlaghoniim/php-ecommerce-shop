<?php
session_start();
require 'SignUpValidation.php';

if (isset($_POST['signup'])) {

    $errors = [];

    foreach ($validation as $key => $value) {

        $input = $_POST[$key] ?? null;

        if ($input === null || trim($input) === '') {
            $errors[$key] = ucfirst($key) . " is required";
            continue;
        }

        $check = filter_input(INPUT_POST, $key, $value['filter_type'], $value['options']);

        if ($check === false || $check === null) {
            $errors[$key] = $value['error'];
        }
    }

    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        $_SESSION['old'] = $_POST;
        header("location: ../signup.php");
        exit();
    }

    if (!isset($_SESSION['users'])) {
        $_SESSION['users'] = [];
    }

    $_SESSION['users'][] = [
        'username' => $_POST['username'],
        'email' => $_POST['email'],
        'password' => password_hash($_POST['password'], PASSWORD_DEFAULT),
        'phone' => $_POST['phone'],
        'address' => $_POST['address']
    ];

    header("location: ../login.php");
    exit();
}