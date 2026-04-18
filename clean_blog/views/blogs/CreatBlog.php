<div class="container mt-5">
    <div class="card p-4 shadow">
   <?php showMessage();?>
        <h3 class="mb-4 text-center">Add New Blog</h3>

        <form method="POST" action="index.php?page=store-blog&action=store" enctype="multipart/form-data">

            <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text" name="title" class="form-control" placeholder="Enter title">
            </div>

            <div class="mb-3">
                <label class="form-label">Image</label>
                <input type="file" name="image" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Content</label>
                <textarea name="content" class="form-control" rows="5" placeholder="Write your blog..."></textarea>
            </div>

            <button type="submit" class="btn btn-dark w-100">
                Add Blog
            </button>

        </form>

    </div>
</div>