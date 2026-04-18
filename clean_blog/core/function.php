<?php 
session_start();

function checkRequestMethod($method){
    if ($_SERVER['REQUEST_METHOD'] === "POST"){
        return true;
    }return false;
}
function  checkPostInput($input){
    if (isset($_POST[$input])){
          return true;
    }return false;
}
function sanitizeInput($input){
    return trim(htmlspecialchars(trim($input)));
}



function setMessage($type, $message)
{
    $_SESSION['message'] = [
        "type" => $type,
        "text" => $message,
    ];
}
function showMessage()
{
    if (isset($_SESSION['message'])) {
        $type = $_SESSION['message']['type'];
        $text = $_SESSION['message']['text'];
        echo "<div class='alert alert-$type'>$text</div>";
        unset($_SESSION['message']);
    }
}

function registerUser($name, $email, $phone, $password)
{
    $conn = $GLOBALS['conn'];
  
    if (emailExists($email)) {
        return "Email already exists";
    }
  
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $query = "INSERT INTO users (name, email, phone, password) 
              VALUES ('$name', '$email', '$phone', '$hashedPassword')";

       if (mysqli_query($conn, $query)) {
      
        $user_id = mysqli_insert_id($conn);
      
        return $user_id;
    }

    return "Something went wrong";
}
function emailExists($email)
{
    $conn = $GLOBALS['conn'];

    $sql = "SELECT id FROM users WHERE email = '$email' ";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        return true; 
    }

    return false; 
}

function getUserByEmail($email)
{
    $conn = $GLOBALS['conn'];

    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);

    return mysqli_fetch_assoc($result);
}
function loginUser($email, $password)
{
    $user = getUserByEmail($email);

    
    if (!$user) {
        return "Invalid email or password";
    }

   
    if (!password_verify($password, $user['password'])) {
        return "Invalid email or password";
    }

 
    return $user;
}

function storeBlog($title, $content, $image)
{
    $conn = $GLOBALS['conn'];

    $realPath = realpath(__DIR__ . '/../assets/img');

   
    $pathName = $realPath . "/" . $image['name'];

   
    $newPath = "assets/img/" . $image['name'];

   
    move_uploaded_file($image['tmp_name'], $pathName);

    
    $user_id = $_SESSION['user']['id'];

   
    $query = "INSERT INTO posts (title, content, image, user_id)
              VALUES ('$title', '$content', '$newPath', '$user_id')";

    return mysqli_query($conn, $query);
}


function getBlogs()
{
    $conn = $GLOBALS['conn'];

    $sql = "SELECT * FROM posts";

    $res = mysqli_query($conn, $sql);

    $blogs = mysqli_fetch_all($res, MYSQLI_ASSOC);

    return $blogs;
}


function findBlog($id)
{
    $conn = $GLOBALS['conn'];

    $sql = "SELECT * FROM posts WHERE id = $id";
    $res = mysqli_query($conn, $sql);

    $blog = mysqli_fetch_assoc($res);
   
    if (!$blog) {
        setMessage("danger", "Blog not found");
        header("Location: index.php?page=blogs");
        exit;
    }

    return $blog;
}

function deleteBlog($id)
{
    $conn = $GLOBALS['conn'];
    $blog = findBlog($id);
    
    if (!empty($blog['image']) && file_exists($blog['image'])) {
        unlink($blog['image']);
    }

    $sql = "DELETE FROM posts WHERE id = $id";

    return mysqli_query($conn, $sql);
}

function updateBlog($id, $title, $content, $image)
{
    $conn = $GLOBALS['conn'];
    $blog = findBlog($id);
        if ($image['error'] != 0) {
    
        $path = $blog['image'];

    } else {
        $oldImagePath = realpath(__DIR__ . '/../' . $blog['image']);

        if ($oldImagePath && file_exists($oldImagePath)) {
            unlink($oldImagePath);
        }

        $realPath = realpath(__DIR__ . '/../assets/img');
        $pathName = $realPath . "/" . $image['name'];
        $path = "assets/img/" . $image['name'];

        move_uploaded_file($image['tmp_name'], $pathName);
    }
    $sql = "UPDATE posts 
            SET title = '$title', content = '$content', image = '$path' 
            WHERE id = $id";

    return mysqli_query($conn, $sql);
}