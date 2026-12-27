<?php

require_once "config/db.php";
session_start();
$error = "";
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    if(is_string($email) && is_string($password) && $email !== "" && $password !== ""){
        $stmt  = $pdo->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if($user && password_verify($password,$user['password_hash'])){
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['fullname'] = $user['full_name'];
            header('location: dashboard.php');
            exit;
        }
        else
            $error = "Invalid email or password";
    }
    else
        $error = "Invalid email or password";  
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Money Tracker</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <main class="auth-container">
        <h1>Welcome back</h1>
        <p>Sign in to manage your money.</p>
        <?php if ($error !== ""): ?>
            <p class="error">
                <?= htmlspecialchars($error) ?>
            </p>
        <?php endif; ?>
        <form action="login.php" method="POST">
            <div class="form-group">
                <label for="email">Email address</label>
                <input type="email" id="email" name="email"
                       placeholder="Enter your email"
                       autocomplete="email" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password"
                       placeholder="Enter your password"
                       autocomplete="current-password" required>
            </div>
            <button type="submit">Sign in</button>
        </form>
        <p>Don't have an account?
            <a href="register.php">Create an account</a>
        </p>
    </main>
</body>
</html>