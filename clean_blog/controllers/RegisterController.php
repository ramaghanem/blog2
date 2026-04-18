<?php
if (!checkRequestMethod("POST")) {
    header("Location: ../index.php?page=register");
    exit;
}


$name = sanitizeInput($_POST['name']);
$email = sanitizeInput($_POST['email']);
$phone = sanitizeInput($_POST['phone']);
$password = sanitizeInput($_POST['password']);


$error = validateRegister($name, $email, $password, $phone);

if ($error) {
    setMessage("danger", $error);
    header("Location: index.php?page=register");
    exit;
}


$result = registerUser($name, $email, $phone, $password);

if (is_numeric($result))  {

  
    $_SESSION['user'] = [
        'id' => $result,
        'name' => $name,
        'email' => $email
    ];
    var_dump($_SESSION);
    exit;

    setMessage("success", "Registered successfully");
    header("Location:index.php?page=home");
    exit;

} else {
    setMessage("danger", $result);
    header("Location: index.php?page=register");
    exit;
}