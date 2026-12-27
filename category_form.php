<?php
require_once "includes/auth.php";
require_once "config/db.php";
$user_id = $_SESSION['user_id'];
$error = "";
$name = '';
$description = '';
$id = $_GET['id'] ?? null;
if($id !== null){
    if(filter_var($id,FILTER_VALIDATE_INT,["options" =>["min_range" => 1]]) === false){
        header('location: categories.php');
        exit;
    }
    $stmt = $pdo->prepare('SELECT * FROM categories WHERE id = ? AND user_id = ?');
    $stmt->execute([$id,$user_id]);
    $category = $stmt->fetch();
    if(!$category){
        header('location: categories.php');
        exit;
        }
        else{
            $name = $category['name'];
            $description = $category['description'] ?? '';
            }
}
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = $_POST['name'] ?? '';
    $description = $_POST['description'] ?? '';
    if(is_string($name) && is_string($description) && trim($name) !== '' && strlen($name) <= 100){
        $name = trim($name);
        $description = trim($description);
        if ($id !== null) {
            $stmt = $pdo->prepare('SELECT id FROM categories WHERE name = ? AND user_id = ? AND id != ?');
            $stmt->execute([$name, $user_id, $id]);
        } else {
            $stmt = $pdo->prepare('SELECT id FROM categories WHERE name = ? AND user_id = ?');
            $stmt->execute([$name, $user_id]);
        }
        $user = $stmt->fetch();
        if(!$user){
            if($id !== null){
                $stmt = $pdo->prepare('UPDATE categories SET name = ?, description = ? WHERE id = ? AND user_id = ?');                
                $stmt->execute([$name,$description,$id,$user_id]);
            }
            else{
                $stmt = $pdo->prepare('INSERT INTO categories(name,description,user_id)VALUES(?,?,?)');
                $stmt->execute([$name,$description,$user_id]);
            }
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
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $id !== null ? 'Edit Category' : 'Add Category' ?> | MoneyTracker</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="min-h-screen bg-slate-950 text-slate-100 antialiased">

    <header class="border-b border-slate-800 bg-slate-900/50">
        <nav class="mx-auto flex max-w-6xl items-center justify-between px-6 py-5">
            <a href="dashboard.php" class="flex items-center gap-3">
                <div class="rounded-xl bg-emerald-500 p-2.5 text-slate-950">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor"
                         stroke-width="2" viewBox="0 0 24 24">
                        <rect x="3" y="5" width="18" height="14" rx="3"/>
                        <path d="M21 10h-6a2 2 0 0 0 0 4h6"/>
                    </svg>
                </div>
                <div>
                    <span class="text-xl font-bold tracking-tight">
                        Money<span class="text-emerald-400">Tracker</span>
                    </span>
                    <p class="text-xs text-slate-500">Personal finance workspace</p>
                </div>
            </a>

            <a href="dashboard.php"
               class="text-sm text-slate-400 transition hover:text-white">
                Dashboard
            </a>
        </nav>
    </header>

    <main class="mx-auto max-w-2xl px-5 py-12">

        <a href="categories.php"
           class="mb-8 inline-flex items-center gap-2 text-sm text-slate-400 transition hover:text-emerald-400">
            &larr; Back to categories
        </a>

        <div class="mb-8">
            <span class="text-xs font-semibold uppercase tracking-widest text-emerald-400">
                Categories
            </span>
            <h1 class="mt-2 text-3xl font-bold tracking-tight sm:text-4xl">
                <?= $id !== null ? 'Edit category' : 'Add category' ?>
            </h1>
            <p class="mt-3 text-slate-400">
                Organize your finances, your way.
            </p>
        </div>

        <?php if ($error !== ""): ?>
            <div role="alert"
                 class="mb-6 rounded-xl border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-red-400">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <section class="rounded-2xl border border-slate-800 bg-slate-900 p-6 shadow-2xl sm:p-8">

            <div class="mb-7 flex items-center gap-4 border-b border-slate-800 pb-6">
                <div class="rounded-xl bg-emerald-500/10 p-3 text-emerald-400">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor"
                         stroke-width="1.8" viewBox="0 0 24 24">
                        <path d="M3 3h8l10 10-8 8L3 11V3Z"/>
                        <circle cx="7.5" cy="7.5" r="1"/>
                    </svg>
                </div>
                <div>
                    <h2 class="font-semibold">Category details</h2>
                    <p class="mt-1 text-sm text-slate-400">
                        Manage your category information.
                    </p>
                </div>
            </div>

            <form action="category_form.php<?= $id !== null ? '?id=' . (int)$id : '' ?>"
                  method="POST" class="space-y-6">

                <div>
                    <label for="name" class="mb-2 block text-sm font-medium text-slate-300">
                        Category name <span class="text-emerald-400">*</span>
                    </label>

                    <input type="text" id="name" name="name"
                           value="<?= htmlspecialchars(is_string($name) ? $name : '') ?>"
                           placeholder="e.g. Food, Transport, Salary"
                           maxlength="100" required
                           class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm outline-none transition placeholder:text-slate-600 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20">

                    <p class="mt-2 text-xs text-slate-500">
                        Maximum 100 characters.
                    </p>
                </div>

                <div>
                    <label for="description" class="mb-2 block text-sm font-medium text-slate-300">
                        Description
                        <span class="font-normal text-slate-500">(optional)</span>
                    </label>

                    <textarea id="description" name="description"
                              rows="4" placeholder="Describe this category..."
                              class="w-full resize-y rounded-xl border border-slate-700 bg-slate-950 px-4 py-3 text-sm outline-none transition placeholder:text-slate-600 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20"><?= htmlspecialchars(is_string($description) ? $description : '') ?></textarea>
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-slate-800 pt-6 sm:flex-row sm:justify-end">

                    <a href="categories.php"
                       class="rounded-xl border border-slate-700 px-5 py-3 text-center text-sm font-medium text-slate-300 transition hover:bg-slate-800">
                        Cancel
                    </a>

                    <button type="submit"
                            class="cursor-pointer rounded-xl bg-emerald-500 px-6 py-3 text-sm font-semibold text-slate-950 transition hover:bg-emerald-400 active:scale-95">
                        <?= $id !== null ? 'Update category' : 'Save category' ?>
                    </button>

                </div>
            </form>
        </section>

        <footer class="mt-10 text-center text-xs text-slate-600">
            MoneyTracker 2.0 &middot; Take control of your finances.
        </footer>

    </main>
</body>
</html>
