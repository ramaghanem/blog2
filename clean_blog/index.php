 <?php
include "config/db.php";
include "core/validation.php";
include "core/function.php";
include "views/layouts/header.php";

$page = isset($_GET['page']) ? $_GET['page'] : 'home';

showMessage();
switch ($page) {

    case 'home':
        include "views/home.php";
        break;

    case 'about':
        include "views/about.php";
        break;

    case 'contact':
        include "views/contact.php";
        break;

    case 'post':
        include "views/post.php";
        break;

   
    case 'login':
        include "views/auth/login.php";
        break;

    case 'register':
        include "views/auth/register.php";
        break;
    
    case 'sign-in':
        include "controllers/RegisterController.php";
        break;
    
    case 'log-in':
        include "controllers/LoginController.php";
        break;
    
     
    case 'blogs':
        include "views/blogs/index.php";
        break;
    case 'logout':

        session_unset();
        session_destroy();

        header("Location: index.php?page=home");
        exit;

    case 'creat-blogs':
        include 'views/blogs/CreatBlog.php';
        break;
    case 'store-blog':
        include "controllers/blogs/BlogController.php";
        break;
    
    case 'delete-blog':
        include "controllers/blogs/BlogController.php";
        break;
    case 'edit-blog':
        include "views/blogs/editBlog.php";
        break;
    case 'update-blog':
        include "controllers/blogs/BlogController.php";
        break;
    default:
        include "views/layouts/404.php";
        break;
}




include "views/layouts/footer.php";