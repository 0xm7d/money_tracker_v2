<?php
require_once "includes/auth.php";
require_once "config/db.php";
$user_id = $_SESSION['user_id'];
$error = "";
$amount = '';
$description = '';
$date = date('Y-m-d');
$category_id = null;
$type = $_GET['type'] ?? null;
if($type === 'income' || $type === 'expense'){
    $stmt = $pdo->prepare('SELECT * FROM categories WHERE user_id = ?');
    $stmt->execute([$user_id]);
    $categories = $stmt->fetchAll();
}
else{
    header('location: dashboard.php');
    exit;
}
$id = $_GET['id'] ?? null;

if ($id !== null) {
    if (filter_var($id, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1]
    ]) === false) {
        header('location: dashboard.php');
        exit;
    }

    $stmt = $pdo->prepare('SELECT * FROM transactions WHERE id = ? AND user_id = ? AND type = ?');
    $stmt->execute([$id, $user_id, $type]);
    $transaction = $stmt->fetch();

    if (!$transaction) {
        header('location: dashboard.php');
        exit;
    } else {
        $amount = $transaction['amount'];
        $description = $transaction['description'];
        $date = $transaction['transaction_date'];
        $category_id = $transaction['category_id'];
    }
}
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $amount = $_POST['amount'] ?? '';
    $description = $_POST['description'] ?? '';
    $date = $_POST['transaction_date'] ?? '';
    $category_id = $_POST['category_id'] ?? null;
    $dateCheck = is_string($date) ? DateTime::createFromFormat('Y-m-d', $date): false;
    if (!is_string($amount) || !preg_match('/^\d{1,8}(\.\d{1,2})?$/D', $amount) || $amount <= 0) {
        $error = "Invalid amount";
    }
    elseif(!is_string($description) || trim($description) === ""){
        $error = 'Invalid Description';
    }
    elseif (!$dateCheck || $dateCheck->format('Y-m-d') !== $date || $date < '1000-01-01') {
        $error = "Invalid date";
    }
    elseif (!filter_var($category_id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])) {
        $error = "Invalid category";
    }
    else{
        $stmt = $pdo->prepare('SELECT id FROM categories WHERE id = ? AND user_id = ?');
        $stmt->execute([$category_id,$user_id]);
        $category = $stmt->fetch();
        if(!$category)
            $error = 'Invalid Categorie';
        else{
            if ($id !== null) {
                $stmt = $pdo->prepare('UPDATE transactions SET amount = ?, description = ?, transaction_date = ?, category_id = ? WHERE id = ? AND user_id = ? AND type = ?');
                $stmt->execute([$amount, $description, $date, $category_id, $id, $user_id, $type]);
            } else {
                $stmt = $pdo->prepare('INSERT INTO transactions(amount, description, type, transaction_date, category_id, user_id) VALUES (?, ?, ?, ?, ?, ?)');
                $stmt->execute([$amount, $description, $type, $date, $category_id, $user_id]);
            }
            if($type == 'income'){
                header('location: incomes.php');
                exit;
            }
            elseif($type == 'expense'){
                header('location: expenses.php');
                exit;
            }
        }
    }

}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $id !== null ? 'Edit' : 'Add' ?> Transaction | Money Tracker</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="min-h-screen bg-slate-950 text-slate-100">
    <header class="border-b border-slate-800 bg-slate-900">
        <nav class="max-w-6xl mx-auto px-6 py-5 flex items-center justify-between">
            <a href="dashboard.php" class="text-xl font-bold text-emerald-400">
                MoneyTracker<span class="text-slate-400">.02</span>
            </a>
            <a href="<?= $type === 'income' ? 'incomes.php' : 'expenses.php' ?>"
               class="text-sm text-slate-400 hover:text-white">
                &larr; Back to transactions
            </a>
        </nav>
    </header>
    <main class="max-w-xl mx-auto px-6 py-12">
        <div class="mb-8">
            <p class="text-sm uppercase tracking-widest text-slate-500 mb-2">
                Transactions / <?= $id !== null ? 'Edit' : 'New' ?>
            </p>
            <h1 class="text-3xl font-bold">
                <?= $id !== null ? 'Edit' : 'Add' ?> <?= ucfirst($type) ?>
            </h1>
            <p class="text-slate-400 mt-2">
                <?= $id !== null
    ? 'Update your transaction details.'
    : 'Record a new transaction in your personal account.' ?>
            </p>
        </div>
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-8">
            <?php if ($error !== ''): ?>
                <div class="mb-6 rounded-lg border border-red-900 bg-red-950/50 p-4 text-sm text-red-400">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>
            <form method="POST"
                  action="transaction_form.php?type=<?= $type ?><?= $id !== null ? '&amp;id=' . (int)$id : '' ?>"
                  class="space-y-6">
                <div>
                    <label for="amount" class="block text-sm font-medium mb-2">
                        Amount (MAD)
                    </label>
                    <input type="number"
                           id="amount"
                           name="amount"
                           min="0.01"
                           max="99999999.99"
                           step="0.01"
                           placeholder="0.00"
                           value="<?= htmlspecialchars(is_string($amount) ? $amount : '') ?>"
                           required
                           class="w-full bg-slate-950 border border-slate-700 rounded-lg px-4 py-3 outline-none focus:border-emerald-500">
                </div>
                <div>
                    <label for="description" class="block text-sm font-medium mb-2">
                        Description
                    </label>
                    <textarea id="description"
                              name="description"
                              rows="3"
                              placeholder="What is this transaction for?"
                              required
                              class="w-full bg-slate-950 border border-slate-700 rounded-lg px-4 py-3 outline-none focus:border-emerald-500"><?= htmlspecialchars(is_string($description) ? $description : '') ?></textarea>
                </div>
                <div>
                    <label for="transaction_date" class="block text-sm font-medium mb-2">
                        Transaction date
                    </label>
                    <input type="date"
                           id="transaction_date"
                           name="transaction_date"
                           min="1000-01-01"
                           max="9999-12-31"
                           value="<?= htmlspecialchars(is_string($date) ? $date : '') ?>"
                           required
                           class="w-full bg-slate-950 border border-slate-700 rounded-lg px-4 py-3 outline-none focus:border-emerald-500 scheme-dark">
                </div>
                <div>
                    <label for="category_id" class="block text-sm font-medium mb-2">
                        Category
                    </label>
                    <select id="category_id"
                            name="category_id"
                            required
                            class="w-full bg-slate-950 border border-slate-700 rounded-lg px-4 py-3 outline-none focus:border-emerald-500">
                        <option value="">Select a category</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= (int)$category['id'] ?>"
                                <?= is_scalar($category_id) && (string)$category_id === (string)$category['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($category['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (empty($categories)): ?>
                        <p class="text-sm text-amber-400 mt-2">
                            No categories available.
                            <a href="category_form.php" class="underline">
                                Create a category first.
                            </a>
                        </p>
                    <?php endif; ?>
                </div>
                <button type="submit"
                        <?= empty($categories) ? 'disabled' : '' ?>
                        class="w-full rounded-lg py-3 font-semibold transition disabled:opacity-40 disabled:cursor-not-allowed
                        <?= $type === 'income'
                            ? 'bg-emerald-500 hover:bg-emerald-400 text-slate-950'
                            : 'bg-rose-500 hover:bg-rose-400 text-white' ?>">

                    <?= $id !== null ? 'Save Changes' : 'Add ' . ucfirst($type) ?>
                </button>
                <a href="<?= $type === 'income' ? 'incomes.php' : 'expenses.php' ?>"
                   class="block text-center text-sm text-slate-400 hover:text-white">
                    Cancel
                </a>

            </form>
        </div>

    </main>

</body>
</html>
