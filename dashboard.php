<?php
require_once "includes/auth.php";
require_once "config/db.php";

$user_id = $_SESSION['user_id'];

$month_start = date('Y-m-01');
$next_month = date('Y-m-01', strtotime('first day of next month'));

$stmt = $pdo->prepare("
    SELECT
        COALESCE(SUM(CASE WHEN type = 'income'
            THEN amount ELSE 0 END), 0) AS total_income,

        COALESCE(SUM(CASE WHEN type = 'expense'
            THEN amount ELSE 0 END), 0) AS total_expense,

        COALESCE(SUM(CASE WHEN type = 'income'
            AND transaction_date >= ?
            AND transaction_date < ?
            THEN amount ELSE 0 END), 0) AS monthly_income,

        COALESCE(SUM(CASE WHEN type = 'expense'
            AND transaction_date >= ?
            AND transaction_date < ?
            THEN amount ELSE 0 END), 0) AS monthly_expense

    FROM transactions
    WHERE user_id = ?
");

$stmt->execute([$month_start,$next_month,$month_start,$next_month,$user_id]);

$stats = $stmt->fetch();

$total_income = $stats['total_income'];
$total_expense = $stats['total_expense'];
$monthly_income = $stats['monthly_income'];
$monthly_expense = $stats['monthly_expense'];
$balance = $total_income - $total_expense;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Money Tracker</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="min-h-screen bg-slate-950 text-slate-100">

    <header class="bg-slate-900 border-b border-slate-800">
        <nav class="max-w-6xl mx-auto px-6 py-5 flex flex-wrap items-center justify-between gap-4">

            <a href="dashboard.php" class="text-xl font-bold text-emerald-400">
                MoneyTracker<span class="text-slate-400">.02</span>
            </a>

            <div class="flex flex-wrap items-center gap-6 text-sm">
                <a href="dashboard.php" class="text-emerald-400">Dashboard</a>
                <a href="incomes.php" class="text-slate-400 hover:text-white">Incomes</a>
                <a href="expenses.php" class="text-slate-400 hover:text-white">Expenses</a>
                <a href="categories.php" class="text-slate-400 hover:text-white">Categories</a>

                <form action="logout.php" method="POST">
                    <button class="bg-slate-800 hover:bg-slate-700 px-4 py-2 rounded-lg">
                        Logout
                    </button>
                </form>
            </div>

        </nav>
    </header>

    <main class="max-w-6xl mx-auto px-6 py-10">

        <div class="mb-8">
            <h1 class="text-3xl font-bold">Dashboard</h1>
            <p class="text-slate-400 mt-2">
                Welcome back, <?= htmlspecialchars($_SESSION['fullname']) ?>.
            </p>
        </div>

        <section class="bg-slate-900 border border-slate-800 rounded-2xl p-8 mb-6">
            <p class="text-slate-400 text-sm">Current Balance</p>

            <h2 class="text-4xl font-bold mt-3 <?= $balance >= 0 ? 'text-emerald-400' : 'text-rose-400' ?>">
                <?= number_format($balance, 2) ?> MAD
            </h2>
        </section>

        <section class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">

            <div class="bg-slate-900 border border-slate-800 rounded-xl p-6">
                <p class="text-slate-400">Total Income</p>
                <h2 class="text-2xl font-bold text-emerald-400 mt-3">
                    <?= number_format($total_income, 2) ?> MAD
                </h2>
            </div>

            <div class="bg-slate-900 border border-slate-800 rounded-xl p-6">
                <p class="text-slate-400">Total Expenses</p>
                <h2 class="text-2xl font-bold text-rose-400 mt-3">
                    <?= number_format($total_expense, 2) ?> MAD
                </h2>
            </div>

            <div class="bg-slate-900 border border-slate-800 rounded-xl p-6">
                <p class="text-slate-400">Monthly Income</p>
                <h2 class="text-2xl font-bold text-emerald-400 mt-3">
                    <?= number_format($monthly_income, 2) ?> MAD
                </h2>
                <p class="text-xs text-slate-500 mt-2">
                    <?= date('F Y') ?>
                </p>
            </div>

            <div class="bg-slate-900 border border-slate-800 rounded-xl p-6">
                <p class="text-slate-400">Monthly Expenses</p>
                <h2 class="text-2xl font-bold text-rose-400 mt-3">
                    <?= number_format($monthly_expense, 2) ?> MAD
                </h2>
                <p class="text-xs text-slate-500 mt-2">
                    <?= date('F Y') ?>
                </p>
            </div>

        </section>

        <h2 class="text-xl font-bold mb-4">Quick Actions</h2>

        <section class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <a href="transaction_form.php?type=income"
               class="bg-emerald-500 hover:bg-emerald-400 text-slate-950 text-center font-semibold rounded-lg p-4">
                + Add Income
            </a>

            <a href="transaction_form.php?type=expense"
               class="bg-rose-500 hover:bg-rose-400 text-white text-center font-semibold rounded-lg p-4">
                + Add Expense
            </a>

            <a href="category_form.php"
               class="bg-slate-800 hover:bg-slate-700 text-center font-semibold rounded-lg p-4">
                + Add Category
            </a>

        </section>

    </main>

</body>
</html>