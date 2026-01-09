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

    // 1. Reset Database
    echo "Resetting Database Schema...\n";
    $sqlCreation = file_get_contents('db/creation.sql');
    if ($sqlCreation === false) {
        throw new Exception("Could not read db/creation.sql");
    }

    $pdo->exec($sqlCreation);
    echo "Database schema created.\n";

    // 2. Populate Data
    echo "Populating Default Data...\n";
    $sqlPopulate = file_get_contents('db/populate.sql');
    if ($sqlPopulate === false) {
        throw new Exception("Could not read db/populate.sql");
    }
    $pdo->exec($sqlPopulate);
    echo "Data populated successfully!\n";

    echo "------------------------------------------------\n";
    echo "Users created, password is 'password' for all:\n";
    echo "- admin@unibo.it (Admin)\n";
    echo "- mario.rossi@studio.unibo.it (User)\n";
    echo "- luigi.verdi@studio.unibo.it (User)\n";
    echo "------------------------------------------------\n";

} catch (PDOException $e) {
    echo "Database Error: " . $e->getMessage() . "\n";
    exit(1);
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
?>