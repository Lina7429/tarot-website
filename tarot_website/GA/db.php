<?php

$conn = new mysqli(
    "localhost",
    "root",
    "",
    "tarot"
);

$conn->set_charset("utf8mb4");

?>
<?php
$host = '127.0.0.1';
$db   = 'tarot';
$user = 'root';
$pass = ''; // Default XAMPP MariaDB password is empty
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     echo json_encode(['error' => 'Database connection failed: ' . $e->getMessage()]);
     exit;
}
?>