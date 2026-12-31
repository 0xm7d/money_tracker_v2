<?php
require_once "config/db.php";
session_start();

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (is_string($email) && is_string($password) && $email !== "" && $password !== "") {
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['fullname'] = $user['full_name'];

            header('location: dashboard.php');
            exit;
        } else {
            $error = "Invalid email or password";
        }
    } else {
        $error = "Invalid email or password";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Money Tracker</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="min-h-screen bg-slate-950 text-slate-100 flex items-center justify-center px-6 py-12">

    <main class="w-full max-w-md">

        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-emerald-400">
                MoneyTracker<span class="text-slate-400">.02</span>
            </h1>
            <p class="text-slate-500 text-sm mt-2">
                Take control of your finances.
            </p>
        </div>

        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-8 shadow-xl">

            <h2 class="text-2xl font-bold">Welcome back</h2>

            <p class="text-slate-400 text-sm mt-2 mb-8">
                Sign in to manage your money.
            </p>

            <?php if ($error !== ""): ?>
                <div class="bg-red-950/50 border border-red-900 text-red-400 rounded-lg p-4 mb-6 text-sm">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form action="login.php" method="POST" class="space-y-5">

                <div>
                    <label for="email" class="block text-sm font-medium mb-2">
                        Email address
                    </label>

                    <input type="email"
                           id="email"
                           name="email"
                           placeholder="Enter your email"
                           autocomplete="email"
                           required
                           class="w-full bg-slate-950 border border-slate-700 rounded-lg px-4 py-3 outline-none focus:border-emerald-500 transition">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium mb-2">
                        Password
                    </label>

                    <input type="password"
                           id="password"
                           name="password"
                           placeholder="Enter your password"
                           autocomplete="current-password"
                           required
                           class="w-full bg-slate-950 border border-slate-700 rounded-lg px-4 py-3 outline-none focus:border-emerald-500 transition">
                </div>

                <button type="submit"
                        class="w-full bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-semibold rounded-lg py-3 transition cursor-pointer">
                    Sign in
                </button>

            </form>

            <p class="text-center text-sm text-slate-400 mt-6">
                Don't have an account?
                <a href="register.php"
                   class="text-emerald-400 hover:text-emerald-300 font-medium">
                    Create an account
                </a>
            </p>

        </div>

        <footer class="text-center text-xs text-slate-600 mt-8">
            Money Tracker 2.0
        </footer>

    </main>

</body>
</html>
