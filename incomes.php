<?php
require_once "includes/auth.php";
require_once "config/db.php";
$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT t.*, c.name AS category_name FROM transactions AS t JOIN categories AS c ON c.id = t.category_id AND t.user_id = c.user_id WHERE type = 'income' AND t.user_id = ? ORDER BY t.transaction_date DESC");
$stmt->execute([$user_id]);
$transactions = $stmt->fetchAll();


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Incomes | MoneyTracker</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="min-h-screen bg-slate-950 text-slate-100">

<header class="border-b border-slate-800 bg-slate-900">
    <nav class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-5 px-6 py-5">
        <a href="dashboard.php" class="text-xl font-bold">
            Money<span class="text-emerald-400">Tracker</span>
        </a>
        <div class="flex flex-wrap gap-6 text-sm text-slate-400">
            <a href="dashboard.php" class="hover:text-white">Dashboard</a>
            <a href="incomes.php" class="font-semibold text-emerald-400">Incomes</a>
            <a href="expenses.php" class="hover:text-white">Expenses</a>
            <a href="categories.php" class="hover:text-white">Categories</a>
        </div>
    </nav>
</header>

<main class="mx-auto max-w-7xl px-6 py-10">

    <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-emerald-400">
                Transactions
            </p>
            <h1 class="mt-2 text-4xl font-bold">Incomes</h1>
            <p class="mt-2 text-slate-400">Manage and track your earnings.</p>
        </div>

        <a href="transaction_form.php?type=income"
           class="rounded-xl bg-emerald-500 px-5 py-3 font-semibold text-slate-950 hover:bg-emerald-400">
            + Add Income
        </a>
    </div>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="mb-6 rounded-xl border border-red-500/30 bg-red-500/10 p-4 text-red-400">
            <?= htmlspecialchars($_SESSION['error']) ?>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <div class="mb-8 grid gap-5 sm:grid-cols-2">
        <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6">
            <p class="text-sm text-slate-400">Total Incomes</p>
            <p class="mt-3 text-3xl font-bold text-emerald-400">
                <?= number_format(array_sum(array_column($transactions, 'amount')), 2) ?> MAD
            </p>
        </div>

        <div class="rounded-2xl border border-slate-800 bg-slate-900 p-6">
            <p class="text-sm text-slate-400">Total transactions</p>
            <p class="mt-3 text-3xl font-bold"><?= count($transactions) ?></p>
        </div>
    </div>

    <section class="overflow-hidden rounded-2xl border border-slate-800 bg-slate-900">
        <div class="border-b border-slate-800 p-6">
            <h2 class="text-lg font-semibold">Income history</h2>
            <p class="mt-1 text-sm text-slate-500">Your latest incomes</p>
        </div>

        <?php if (empty($transactions)): ?>

            <div class="py-20 text-center">
                <h3 class="text-lg font-semibold">No incomes yet</h3>
                <p class="mt-2 text-sm text-slate-400">Add your first income to get started.</p>
            </div>

        <?php else: ?>

            <div class="overflow-x-auto">
                <table class="w-full whitespace-nowrap text-left text-sm">
                    <thead class="bg-slate-800/50 text-xs uppercase text-slate-400">
                        <tr>
                            <th class="px-6 py-4">Description</th>
                            <th class="px-6 py-4">Category</th>
                            <th class="px-6 py-4">Date</th>
                            <th class="px-6 py-4">Amount</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-800">
                    <?php foreach ($transactions as $transaction): ?>
                        <tr class="hover:bg-slate-800/30">
                            <td class="px-6 py-5 font-medium">
                                <?= htmlspecialchars($transaction['description']) ?>
                            </td>

                            <td class="px-6 py-5">
                                <span class="rounded-lg bg-slate-800 px-3 py-1.5 text-xs">
                                    <?= htmlspecialchars($transaction['category_name']) ?>
                                </span>
                            </td>

                            <td class="px-6 py-5 text-slate-400">
                                <?= htmlspecialchars($transaction['transaction_date']) ?>
                            </td>

                            <td class="px-6 py-5 font-semibold text-emerald-400">
                                +<?= number_format($transaction['amount'], 2) ?> MAD
                            </td>

                            <td class="px-6 py-5">
                                <div class="flex justify-end gap-3">
                                    <a href="transaction_form.php?id=<?= (int)$transaction['id'] ?>&amp;type=income"
                                       class="rounded-lg bg-slate-800 px-3 py-2 hover:bg-slate-700">
                                        Edit
                                    </a>

                                    <form action="transaction_delete.php" method="POST"
                                          onsubmit="return confirm('Delete this income?')">
                                        <input type="hidden" name="id" value="<?= (int)$transaction['id'] ?>">
                                        <input type="hidden" name="type" value="income">

                                        <button type="submit"
                                                class="cursor-pointer rounded-lg bg-rose-500/10 px-3 py-2 text-rose-400 hover:bg-rose-500/20">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        <?php endif; ?>
    </section>

    <footer class="mt-10 text-center text-xs text-slate-600">
        MoneyTracker 2.0 &middot; Personal finance workspace
    </footer>

</main>
</body>
</html>
