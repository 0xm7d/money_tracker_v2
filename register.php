
<?php
require_once "config/db.php";

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($fullname == '' || $email == '' || $password == '') {
        $error = "All fields are required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email address";
    } elseif (strlen($password) < 8 || strlen($password) > 72) {
        $error = "Password must contain between 8 and 72 bytes";
    } else {
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user) {
            $error = 'Email already registered';
        } else {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare('INSERT INTO users(full_name, email, password_hash) VALUES (?, ?, ?)');
            $stmt->execute([$fullname, $email, $password_hash]);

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

            <h2 class="text-2xl font-bold">Create an account</h2>

            <p class="text-slate-400 text-sm mt-2 mb-8">
                Start managing your money today.
            </p>

            <?php if ($error !== ""): ?>
                <div class="bg-red-950/50 border border-red-900 text-red-400 rounded-lg p-4 mb-6 text-sm">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form action="register.php" method="POST" class="space-y-5">

                <div>
                    <label for="name" class="block text-sm font-medium mb-2">
                        Full name
                    </label>

                    <input type="text"
                           id="name"
                           name="name"
                           placeholder="Enter your full name"
                           autocomplete="name"
                           maxlength="100"
                           required
                           class="w-full bg-slate-950 border border-slate-700 rounded-lg px-4 py-3 outline-none focus:border-emerald-500 transition">
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium mb-2">
                        Email address
                    </label>

                    <input type="email"
                           id="email"
                           name="email"
                           placeholder="Enter your email"
                           autocomplete="email"
                           maxlength="100"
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
                           minlength="8"
                           autocomplete="new-password"
                           required
                           class="w-full bg-slate-950 border border-slate-700 rounded-lg px-4 py-3 outline-none focus:border-emerald-500 transition">

                    <p class="text-xs text-slate-500 mt-2">
                        Use at least 8 characters.
                    </p>
                </div>

                <button type="submit"
                        class="w-full bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-semibold rounded-lg py-3 transition cursor-pointer">
                    Create account
                </button>

            </form>

            <p class="text-center text-sm text-slate-400 mt-6">
                Already have an account?

                <a href="login.php"
                   class="text-emerald-400 hover:text-emerald-300 font-medium">
                    Sign in
                </a>
            </p>

        </div>

        <footer class="text-center text-xs text-slate-600 mt-8">
            Money Tracker 2.0
        </footer>

    </main>

</body>
</html>
