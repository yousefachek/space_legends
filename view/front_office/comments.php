<?php if (!empty($errors)): ?>
<div class="alert alert-danger">
    <ul>
        <?php foreach ($errors as $error): ?>
            <li><?php echo htmlspecialchars($error); ?></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<h4>Comments</h4>

<?php if (!empty($comments)): ?>
    <?php foreach ($comments as $comment): ?>
        <div class="card mb-3">
            <div class="card-body">
                <h6 class="card-subtitle mb-2 text-muted"><?php echo htmlspecialchars($comment['user_name']); ?> - <?php echo $comment['created_at']; ?></h6>
            <p class="card-text"><?php echo nl2br(htmlspecialchars($comment['content'])); ?></p>
            <a href="index.php?action=edit_comment&id=<?php echo $comment['id']; ?>&article_id=<?php echo $comment['article_id']; ?>" class="btn btn-sm btn-warning">Edit</a>
            <a href="index.php?action=delete_comment&id=<?php echo $comment['id']; ?>&article_id=<?php echo $comment['article_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this comment?');">Delete</a>
            <div class="mt-2">
                <small>Likes: <?php echo $comment['likes'] ?? 0; ?></small>
                <a href="index.php?action=like_comment&id=<?php echo $comment['id']; ?>&article_id=<?php echo $comment['article_id']; ?>" class="btn btn-sm btn-outline-success ms-1">Like</a>
                <small class="ms-3">Dislikes: <?php echo $comment['dislikes'] ?? 0; ?></small>
                <a href="index.php?action=dislike_comment&id=<?php echo $comment['id']; ?>&article_id=<?php echo $comment['article_id']; ?>" class="btn btn-sm btn-outline-danger ms-1">Dislike</a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
<?php else: ?>
    <p>No comments yet. Be the first to comment!</p>
<?php endif; ?>

<h5>Add a Comment</h5>
<form method="post" action="index.php?action=add_comment">
    <input type="hidden" name="article_id" value="<?php echo isset($article_id) ? htmlspecialchars($article_id) : ''; ?>">
    <div class="mb-3">
        <label for="user_name" class="form-label">Your Name</label>
        <input type="text" class="form-control" id="user_name" name="user_name" required>
    </div>
    <div class="mb-3">
        <label for="content" class="form-label">Comment</label>
        <textarea class="form-control" id="content" name="content" rows="3" required></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Submit Comment</button>
</form>
