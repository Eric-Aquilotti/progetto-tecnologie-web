<?php
$host = 'localhost';
$db = 'lost_found_db';
$user = 'dev';
$pass = 'DevPassword123!';
$charset = 'utf8mb4';

echo "Connecting to MySQL...\n";

try {
    $dsn = "mysql:host=$host;charset=$charset";
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $sql = file_get_contents('db/creation.sql');

    $pdo->exec($sql);

    echo "Database schema imported successfully via PDO.\n";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
?>