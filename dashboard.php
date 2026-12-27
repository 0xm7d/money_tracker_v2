<?php
require_once "includes/auth.php";
?>
<h1>Dashboard</h1>
<p>Welcome, <?= htmlspecialchars($_SESSION['fullname']) ?></p>
<form action="logout.php" method="POST">
    <button type="submit">Logout</button>
</form>