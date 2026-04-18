<?php


if (!checkRequestMethod("POST")) {
    header("Location:index.php?page=login");
    exit;
}


$email = sanitizeInput($_POST['email']);
$password = sanitizeInput($_POST['password']);


$error = validateLogin($email, $password);

if ($error) {
    setMessage("danger", $error);
    header("Location:index.php?page=login");
    exit;
}


$result = loginUser($email, $password);

if (is_array($result)) {
    
    $_SESSION['user'] = [
        'id' => $result['id'],
        'name' => $result['name'],
        'email' => $result['email']
    ];

    setMessage("success", "Logged in successfully");
    header("Location:index.php?page=home");
    exit;

} else {
    setMessage("danger", $result);
    header("Location:index.php?page=login");
    exit;
}