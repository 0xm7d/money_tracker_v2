<?php
require_once "includes/auth.php";
require_once "config/db.php";

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare('SELECT * FROM categories WHERE user_id = ?');
$stmt->execute([$user_id]);
$categories = $stmt->fetchAll();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories | Money Tracker</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <main class="container">
        <h1>Categories</h1>
        <?php if (isset($_SESSION['error'])): ?>
        <p class="error">
        <?= htmlspecialchars($_SESSION['error']) ?>
        </p>
        <?php unset($_SESSION['error']); ?>
        <?php endif; ?>
        <a href="dashboard.php">Dashboard</a>
        <a href="category_form.php">+ Add Category</a>
        <?php if (empty($categories)): ?>
            <p>No categories found.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $category): ?>
                        <tr>
                            <td>
                                <?= htmlspecialchars($category['name']) ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($category['description'] ?? '') ?>
                            </td>
                            <td>
                                <a href="category_form.php?id=<?= (int) $category['id'] ?>">
                                    Edit
                                </a>
                                <form action="category_delete.php"
                                      method="POST"
                                      style="display:inline"
                                      onsubmit="return confirm('Delete this category?')">
                                    <input type="hidden" name="id"
                                           value="<?= (int) $category['id'] ?>">
                                    <button type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </main>
</body>
</html>