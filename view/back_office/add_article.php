<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Add New Article - Back Office</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
    <link href="../css/style.css" rel="stylesheet"/>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php?action=back_office">Back Office</a>
        <div class="navbar-nav">
            <a class="nav-link" href="index.php">Front Office</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <h1>Add New Article</h1>

    <?php if (isset($_GET['error']) && $_GET['error'] === 'missing_fields'): ?>
        <div class="alert alert-danger">Please fill in all required fields.</div>
    <?php endif; ?>

    <form action="index.php?action=create_article" method="post">
        <div class="mb-3">
            <label for="title" class="form-label">Title*</label>
            <input type="text" id="title" name="title" class="form-control" required/>
        </div>
        <div class="mb-3">
            <label for="introduction" class="form-label">Introduction*</label>
            <textarea id="introduction" name="introduction" class="form-control" required></textarea>
        </div>
        <div class="mb-3">
            <label for="content" class="form-label">Content*</label>
            <textarea id="content" name="content" class="form-control" required></textarea>
        </div>
        <div class="mb-3">
            <label for="image" class="form-label">Image URL</label>
            <input type="text" id="image" name="image" class="form-control"/>
        </div>
        <div class="mb-3">
            <label for="category_id" class="form-label">Category*</label>
            <select name="category_id" id="category_id" class="form-select" required>
                <option value="">Select Category</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= $category['id'] ?>"><?= htmlspecialchars($category['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="status" class="form-label">Status*</label>
            <select name="status" id="status" class="form-select" required>
                <option value="published">Published</option>
                <option value="draft">Draft</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Add Article</button>
        <a href="index.php?action=list_articles" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
