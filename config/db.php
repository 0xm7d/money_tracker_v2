<?php
$host = '172.17.0.2';
$port = 3306;
$dbname = 'money_tracker_v2';
$username = 'root';
$password = 'local_lab_pass';
$dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";
try{
    $pdo = new PDO($dsn,$username,$password , [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]);
}
catch(PDOexeption $err) {
    error_log($err-> getMessage());
    http_response_code(500);
    exit('Connection failed');
}


