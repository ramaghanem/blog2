<?php

function validateRequired($value, $fildName)
{
    return empty($value) ? "$fildName is required" : null;
}

function validateName($name)
{
    if (strlen($name) < 3) {
        return "Name must be at least 3 characters";
    }

    if (strlen($name) > 20) {
        return "Name must not exceed 20 characters";
    }

    return null;
}

function validateEmail($email)
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) ? null : "invalid email";
}

function validatePassword($password)
{
    if (strlen($password) < 6) {
        return "Password must be at least 6 characters";
    }

    if (strlen($password) > 30) {
        return "Password must not exceed 30 characters";
    }

    return null;
}

function validatePhone($phone)
{
    if (!preg_match("/^[0-9]{10,15}$/", $phone)) {
        return "Phone must be between 10-15 digits";
    }
    return null;
}



function validateRegister($name, $email, $password,$phone)
{
    $fields = [
        "Name" => $name,
        "Email" => $email,
         "Phone" => $phone,
        "Password" => $password
    ];

    foreach ($fields as $fieldName => $value) {
        if ($error = validateRequired($value, $fieldName)) {
            return $error;
        }
    }

    if ($error = validateName($name)) {
        return $error;
    }

    if ($error = validateEmail($email)) {
        return $error;
    }

    if ($error =validatePhone($phone)) {
        return $error;
    }

    if ($error = validatePassword($password)) {
        return $error;
    }
    return null;
}


function validateLogin( $email, $password){
    $fields = [
        "Email" => $email,
        "Password" => $password
    ];
     foreach ($fields as $fieldName => $value) {
        if ($error = validateRequired($value, $fieldName)) {
            return $error;
        }
    }
    return null;
 }
 function validateStoreBlog($title, $content, $image)
{
    if (empty($title)) {
        return "Title is required";
    }

    if (empty($content)) {
        return "Content is required";
    }

    if (empty($image['name'])) {
        return "Image is required";
    }

    return "";
}