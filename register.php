<?php
require_once "config/db.php";
$error = "";
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $fullname = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    if($fullname == '' || $email == '' || $password == ''){
        $error = "All fields are required";
    }
    elseif(!filter_var($email,FILTER_VALIDATE_EMAIL)){
        $error = "Invalid email address";
    }
    elseif(strlen($password) < 8 || strlen($password) > 72){
        $error = "Password must contain between 8 and 72 bytes";
    }
    else{
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
        $stmt -> execute([$email]);
        $user = $stmt -> fetch();
        if($user){
            $error = 'Email already registered';
        }
        else{
            $password_hash = password_hash($password,PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO users(full_name, email, password_hash)VALUES (?,?,?)');
            $stmt->execute([$fullname,$email,$password_hash]);
            header('location: login.php');
            exit;
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Money Tracker</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <main class="auth-container">
        <h1>Create an account</h1>
        <p>Start managing your money today.</p>
        <?php if ($error !== ""): ?>
            <p class="error">
                <?= htmlspecialchars($error) ?>
            </p>
        <?php endif; ?>
        <form action="register.php" method="POST">
            <div class="form-group">
                <label for="name">Full name</label>
                <input type="text" id="name" name="name"
                       placeholder="Enter your full name"
                       maxlength="100" required>
            </div>
            <div class="form-group">
                <label for="email">Email address</label>
                <input type="email" id="email" name="email"
                       placeholder="Enter your email"
                       maxlength="100" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password"
                       placeholder="Enter your password"
                       minlength="8" autocomplete="new-password" required>
            </div>
            <button type="submit">Create account</button>
        </form>
        <p>
            Already have an account?
            <a href="login.php">Sign in</a>
        </p>
    </main>
</body>
</html>