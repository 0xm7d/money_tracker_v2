<?php
require_once "includes/auth.php";
require_once "config/db.php";
$user_id = $_SESSION['user_id'];
$error = "";
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = $_POST['name'] ?? '';
    $description = $_POST['description'] ?? '';
    if(is_string($name) && is_string($description) && trim($name) !== '' && strlen($name) <= 100){
        $name = trim($name);
        $description = trim($description);
        $stmt = $pdo->prepare('SELECT id FROM categories WHERE name = ? AND user_id = ?');
        $stmt->execute([$name,$user_id]);
        $user = $stmt->fetch();
        if(!$user){
            $stmt = $pdo->prepare('INSERT INTO categories(name,description,user_id)VALUES(?,?,?)');
            $stmt->execute([$name,$description,$user_id]);
            header('location: categories.php');
            exit;
        }
        else {
            $error = "Category already exists";
        }
    }
    else {
    $error = "Invalid category data";
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Category | Money Tracker</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <main class="container">
        <h1>Add Category</h1>
        <?php if ($error !== ""): ?>
            <p class="error">
                <?= htmlspecialchars($error) ?>
            </p>
        <?php endif; ?>
        <form action="category_form.php" method="POST">
            <div class="form-group">
                <label for="name">Category name</label>
                <input type="text" id="name" name="name"
                       placeholder="Enter category name"
                       maxlength="100" required>
            </div>
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description"
                          placeholder="Enter description"
                          rows="4"></textarea>
            </div>
            <button type="submit">Save Category</button>
            <a href="categories.php">Cancel</a>
        </form>
    </main>
</body>
</html>