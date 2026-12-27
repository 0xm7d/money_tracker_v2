<?php
require_once "includes/auth.php";
echo "Welcome". htmlspecialchars($_SESSION['fullname']);