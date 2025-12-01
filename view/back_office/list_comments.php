<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Manage Comments - Back Office</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="../css/style.css" rel="stylesheet" />
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php?action=back_office">Back Office</a>
            <div class="navbar-nav">
                <a class="nav-link" href="index.php">Front Office</a>
                <a class="nav-link" href="index.php?action=list_articles">Articles</a>
                <a class="nav-link" href="index.php?action=manage_categories">Categories</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h1>Comments Management</h1>
        <?php if (!empty($comments)): ?>
            <table class="table table-striped table-dark">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Article</th>
                        <th>User Name</th>
                        <th>Content</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($comments as $comment): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($comment['id']); ?></td>
                        <td><?php echo htmlspecialchars($comment['article_title']); ?></td>
                        <td><?php echo htmlspecialchars($comment['user_name']); ?></td>
                        <td><?php echo nl2br(htmlspecialchars($comment['content'])); ?></td>
                        <td><?php echo htmlspecialchars($comment['created_at']); ?></td>
                        <td>
                            <a href="index.php?action=edit_comment&id=<?php echo $comment['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="index.php?action=delete_comment&id=<?php echo $comment['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this comment?');">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No comments found.</p>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
