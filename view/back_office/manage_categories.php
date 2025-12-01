<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Categories - Back Office</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/style.css" rel="stylesheet">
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
        <h1>Manage Categories</h1>

        <!-- Add Category Form -->
        <h3>Add New Category</h3>
        <form action="index.php?action=create_category" method="post" class="mb-4">
            <div class="input-group">
                <input type="text" class="form-control" name="name" placeholder="Category Name" required>
                <button class="btn btn-success" type="submit">Add</button>
            </div>
        </form>

        <!-- Categories List -->
        <h3>Existing Categories</h3>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categories as $category): ?>
                    <tr>
                        <td><?php echo $category['id']; ?></td>
                        <td>
                            <form action="index.php?action=update_category&id=<?php echo $category['id']; ?>" method="post" class="d-inline">
                                <input type="text" class="form-control d-inline w-auto" name="name" value="<?php echo htmlspecialchars($category['name']); ?>" required>
                                <button type="submit" class="btn btn-warning btn-sm">Update</button>
                            </form>
                        </td>
                        <td>
                            <a href="index.php?action=delete_category&id=<?php echo $category['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
