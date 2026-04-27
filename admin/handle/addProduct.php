<?php
session_start();

if (isset($_POST['addProduct'])) {

    // -----------------------
    // SANITIZE INPUTS
    // -----------------------
    $cat      = trim(htmlspecialchars($_POST['cat'] ?? ''));
    $title    = trim(htmlspecialchars($_POST['title'] ?? ''));
    $desc     = trim(htmlspecialchars($_POST['desc'] ?? ''));
    $price    = trim(htmlspecialchars($_POST['price'] ?? ''));
    $quantity = trim(htmlspecialchars($_POST['quantity'] ?? ''));

    $img         = $_FILES['img'];
    $imgName     = $img['name'];
    $imgTempName = $img['tmp_name'];
    $imgError    = $img['error'];
    $ext         = strtolower(pathinfo($imgName, PATHINFO_EXTENSION));
    $extension   = ['jpeg', 'jpg', 'png', 'webp'];

    $errors = [];

    // -----------------------
    // VALIDATE FIELDS
    // -----------------------
    if (empty($cat))      $errors[] = "Category is required.";
    if (empty($title))    $errors[] = "Title is required.";
    if (empty($desc))     $errors[] = "Description is required.";
    if (empty($price))    $errors[] = "Price is required.";
    if (empty($quantity)) $errors[] = "Quantity is required.";

    if (!is_numeric($price) || $price <= 0)   $errors[] = "Price must be a positive number.";
    if (!is_numeric($quantity) || $quantity < 0) $errors[] = "Quantity must be a non-negative number.";

    // -----------------------
    // VALIDATE IMAGE
    // -----------------------
    if (empty($imgName)) {
        $errors[] = "Image is required.";
    } elseif ($imgError !== 0) {
        $errors[] = "Image upload failed.";
    } elseif (!in_array($ext, $extension)) {
        $errors[] = "File type must be jpeg, jpg, png, or webp.";
    } elseif ($img['size'] > 2 * 1024 * 1024) {
        $errors[] = "Image size must not exceed 2MB.";
    }

    // -----------------------
    // IF ERRORS, REDIRECT BACK
    // -----------------------
    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        header("Location: ../view/addProduct.php");
        exit();
    }

    // -----------------------
    // SAVE IMAGE
    // -----------------------
    $imgNewName = uniqid() . '.' . $ext;
    move_uploaded_file($imgTempName, "../upload/" . $imgNewName);

    // -----------------------
    // SAVE TO SESSION
    // -----------------------
    $_SESSION['products'][] = [
        'cat'      => $cat,
        'title'    => $title,
        'desc'     => $desc,
        'price'    => $price,
        'quantity' => $quantity,
        'img'      => $imgNewName,
    ];

    $_SESSION['success'] = "Product Created Successfully";
    header("Location: ../view/addProduct.php");
    exit();
}
?>