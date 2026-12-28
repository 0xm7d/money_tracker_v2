<?php
require_once "includes/auth.php";
require_once "config/db.php";

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    $type = $_POST['type'] ?? null;
    if (filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) !== false && ($type === 'income' || $type === 'expense')) {
        $stmt = $pdo->prepare('DELETE FROM transactions WHERE id = ? AND user_id = ? AND type = ?');
        $stmt->execute([$id, $user_id, $type]);
        if ($stmt->rowCount() === 0) {
            $_SESSION['error'] = "Transaction not found";
        }
        if ($type === 'income') {
            header('Location: incomes.php');
        } else {
            header('Location: expenses.php');
        }
        exit;
    }
}
header('Location: dashboard.php');
exit;