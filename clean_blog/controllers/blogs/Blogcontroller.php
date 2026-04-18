<?php

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    
if ( $_GET['action'] == "store") {
      
       
        $title = $_POST['title'];
        $content = $_POST['content'];
        $image = $_FILES['image'];

       
        $error = validateStoreBlog($title, $content, $image);

        if (!empty($error)) {
            setMessage("danger", $error);
            header("Location: index.php?page=creat-blogs");
            exit;
        }

     
        if (storeBlog($title, $content, $image)) {

            setMessage("success", "Blog Created Successfully");
            header("Location: index.php?page=blogs");
            exit;

        } else {

            setMessage("danger", "Fail create blog");
            header("Location: index.php?page=creat-blogs");
            exit;
        }
    }
elseif( $_GET['action'] == "delete"){

        $id=$_POST['id'];
        if(deleteBlog($id)){
        setMessage("success", "Blog Deleted Successfully");

        } else {
            setMessage("danger", "Failed to delete blog");
        }
        header("Location: index.php?page=blogs");
        exit;
        }

elseif (isset($_GET['action']) && $_GET['action'] == "update") {

    $id = $_POST['id'];
    $title = $_POST['title'];
    $content = $_POST['content'];
    $image = $_FILES['image'];

    if (updateBlog($id, $title, $content, $image)) {

        setMessage("success", "Blog Updated Successfully");
        header("Location: index.php?page=blogs");

    } else {

        setMessage("danger", "Failed to update blog");
        header("Location: index.php?page=edit-blog&id=" . $id);
    }

    exit;
}
}