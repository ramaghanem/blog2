<?php

$id = $_GET['id'];

$blog = findBlog($id);

?>

<div class="container mt-5">

    <h3 class="mb-4">Edit Blog</h3>

    <form method="POST" action="index.php?page=update-blog&action=update" enctype="multipart/form-data">

        <input type="hidden" name="id" value="<?= $blog['id'] ?>">

        <div class="mb-3">
            <label class="form-label">Title</label>
            <input 
                type="text" 
                name="title" 
                class="form-control" 
                value="<?= $blog['title'] ?>"
            >
        </div>
        
        <div class="mb-3">
            <label class="form-label">Content</label>
            <textarea 
                name="content" 
                class="form-control" 
                rows="5"
            ><?= $blog['content'] ?></textarea>
        </div>
        
        <div class="mb-3">
            <label class="form-label">Current Image</label><br>
            <img src="<?= $blog['image'] ?>" width="150" style="object-fit: cover;">
        </div>
        
        <div class="mb-3">
            <label class="form-label">Change Image</label>
            <input type="file" name="image" class="form-control">
        </div>

        <button type="submit" class="btn btn-dark w-100">
            Update Blog
        </button>

    </form>

</div>