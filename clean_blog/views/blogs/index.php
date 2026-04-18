<?php showMessage(); ?>
<?php $blogs =getblogs();?>  
<div class="container mt-5">

    <h3 class="mb-3">Blogs</h3>

    <a href="index.php?page=creat-blogs" class="btn btn-dark mb-3">
        Add Blog
    </a>

    <table class="table table-bordered text-center">

        <tr>
            <th>#</th>
            <th>Title</th>
            <th>Image</th>
            <th>content</th>
            <th>Date</th>
            <th>Actions</th>
        </tr>

        <?php if (!empty($blogs)): ?>

            <?php foreach ($blogs as  $blog): ?>

                <tr>

                    <td><?= $blog['id'] ?></td>

                    <td><?= $blog['title'] ?></td>

                    <td>
                        <img src="<?= $blog['image'] ?>" width="100">
                    </td>
                    <td><?= $blog['content'] ?></td>
                    <td><?= $blog['created_at'] ?></td>
                    <td>
                        <a href="index.php?page=edit-blog&id=<?= $blog['id'] ?>" class="btn btn-sm btn-warning">
                            Edit
                        </a>
                       
                        <form method="POST" action="index.php?page=delete-blog&action=delete" style="display:inline;">
                            <input type="hidden" name="id" value="<?= $blog['id'] ?>">
                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                        </form>

                    </td>

                </tr>

            <?php endforeach; ?>

        <?php else: ?>

            <tr>
                <td colspan="4">No Blogs Found</td>
            </tr>

        <?php endif; ?>

    </table>

</div>