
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
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="min-h-screen bg-slate-950 text-slate-100">

    <header class="bg-slate-900 border-b border-slate-800">

        <nav class="max-w-6xl mx-auto px-6 py-5 flex flex-wrap items-center justify-between gap-4">

            <a href="dashboard.php" class="text-xl font-bold text-emerald-400">
                MoneyTracker<span class="text-slate-400">.02</span>
            </a>

            <div class="flex flex-wrap items-center gap-6 text-sm">

                <a href="dashboard.php" class="text-slate-400 hover:text-white">
                    Dashboard
                </a>

                <a href="incomes.php" class="text-slate-400 hover:text-white">
                    Incomes
                </a>

                <a href="expenses.php" class="text-slate-400 hover:text-white">
                    Expenses
                </a>

                <a href="categories.php" class="text-emerald-400">
                    Categories
                </a>

                <form action="logout.php" method="POST">
                    <button class="bg-slate-800 hover:bg-slate-700 px-4 py-2 rounded-lg cursor-pointer">
                        Logout
                    </button>
                </form>

            </div>

        </nav>

    </header>

    <main class="max-w-6xl mx-auto px-6 py-10">

        <div class="flex flex-wrap items-center justify-between gap-4 mb-8">

            <div>
                <h1 class="text-3xl font-bold">Categories</h1>

                <p class="text-slate-400 mt-2">
                    Organize your income and expenses with personal categories.
                </p>
            </div>

            <a href="category_form.php"
               class="bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-semibold px-5 py-3 rounded-lg transition">
                + Add Category
            </a>

        </div>

        <?php if (isset($_SESSION['error'])): ?>

            <div class="bg-red-950/50 border border-red-900 text-red-400 rounded-lg p-4 mb-6">
                <?= htmlspecialchars($_SESSION['error']) ?>
            </div>

            <?php unset($_SESSION['error']); ?>

        <?php endif; ?>

        <section class="bg-slate-900 border border-slate-800 rounded-xl p-6 mb-8">

            <p class="text-sm text-slate-400">
                Total Categories
            </p>

            <h2 class="text-3xl font-bold text-emerald-400 mt-3">
                <?= count($categories) ?>
            </h2>

        </section>

        <section class="bg-slate-900 border border-slate-800 rounded-xl overflow-hidden">

            <div class="px-6 py-5 border-b border-slate-800">
                <h2 class="text-lg font-semibold">Your Categories</h2>
            </div>

            <?php if (empty($categories)): ?>

                <div class="text-center px-6 py-16">

                    <h3 class="text-xl font-semibold">
                        No categories found
                    </h3>

                    <p class="text-slate-400 mt-2">
                        Create your first category to organize your transactions.
                    </p>

                    <a href="category_form.php"
                       class="inline-block mt-6 bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-semibold px-5 py-3 rounded-lg">
                        Create Category
                    </a>

                </div>

            <?php else: ?>

                <div class="overflow-x-auto">

                    <table class="w-full text-left text-sm">

                        <thead class="bg-slate-800/50 text-slate-400">

                            <tr>
                                <th class="px-6 py-4 font-medium">
                                    Name
                                </th>

                                <th class="px-6 py-4 font-medium">
                                    Description
                                </th>

                                <th class="px-6 py-4 font-medium">
                                    Actions
                                </th>
                            </tr>

                        </thead>

                        <tbody class="divide-y divide-slate-800">

                            <?php foreach ($categories as $category): ?>

                                <tr class="hover:bg-slate-800/30 transition">

                                    <td class="px-6 py-5">

                                        <div class="flex items-center gap-3">

                                            <span class="w-9 h-9 rounded-lg bg-emerald-500/10 text-emerald-400 flex items-center justify-center font-bold">
                                                #
                                            </span>

                                            <span class="font-medium">
                                                <?= htmlspecialchars($category['name']) ?>
                                            </span>

                                        </div>

                                    </td>

                                    <td class="px-6 py-5 text-slate-400 break-words">

                                        <?= htmlspecialchars($category['description'] ?? '') ?>

                                    </td>

                                    <td class="px-6 py-5">

                                        <div class="flex items-center gap-3">

                                            <a href="category_form.php?id=<?= (int)$category['id'] ?>"
                                               class="bg-blue-500/10 hover:bg-blue-500/20 text-blue-400 px-4 py-2 rounded-lg transition">
                                                Edit
                                            </a>

                                            <form action="category_delete.php"
                                                  method="POST"
                                                  onsubmit="return confirm('Delete this category?');">

                                                <input type="hidden"
                                                       name="id"
                                                       value="<?= (int)$category['id'] ?>">

                                                <button type="submit"
                                                        class="bg-rose-500/10 hover:bg-rose-500/20 text-rose-400 px-4 py-2 rounded-lg transition cursor-pointer">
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

        <footer class="text-center text-slate-600 text-sm mt-10">
            Money Tracker 2.0
        </footer>

    </main>

</body>
</html>
