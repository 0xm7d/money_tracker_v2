<?php
require_once "includes/auth.php";
require_once "config/db.php";

$user_id = $_SESSION['user_id'];
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $id = $_POST['id'] ?? null;
    if(filter_var($id,FILTER_VALIDATE_INT,['options' => ['min_range' => 1]])){
        try{
            $stmt = $pdo->prepare('DELETE FROM categories WHERE id = ? AND user_id = ?');
            $stmt->execute([$id,$user_id]);
        }
        catch(PDOException $e){
            if(($e->errorInfo[1] ?? null) == 1451){
                $_SESSION['error'] = "Cannot delete a category used by transactions";
            }
            else
                $_SESSION['error'] = "Unable to delete category";
        }
    }
}
header('location: categories.php');
exit;