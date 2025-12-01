<?php if (!empty($errors)): ?>
<div class="alert alert-danger">
    <ul>
        <?php foreach ($errors as $error): ?>
            <li><?php echo htmlspecialchars($error); ?></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<h4>Edit Comment</h4>
<form method="post" action="index.php?action=update_comment&id=<?php echo $comment['id']; ?>">
    <input type="hidden" name="article_id" value="<?php echo htmlspecialchars($comment['article_id']); ?>">
    <div class="mb-3">
        <label for="user_name" class="form-label">Your Name</label>
        <input type="text" class="form-control" id="user_name" name="user_name" value="<?php echo htmlspecialchars($comment['user_name']); ?>" required>
    </div>
    <div class="mb-3">
        <label for="content" class="form-label">Comment</label>
        <textarea class="form-control" id="content" name="content" rows="3" required><?php echo htmlspecialchars($comment['content']); ?></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Update Comment</button>
</form>
