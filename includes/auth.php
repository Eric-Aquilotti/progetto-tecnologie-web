<?php
session_start();
require_once 'db.php';

function isLoggedIn()
{
    return isset($_SESSION['user_id']);
}

function isAdmin()
{
    return isLoggedIn() && isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function requireLogin()
{
    global $base_path;
    $bp = $base_path ?? '';
    if (!isLoggedIn()) {
        header("Location: " . $bp . "index.php");
        exit();
    }
}

function requireAdmin()
{
    global $base_path;
    $bp = $base_path ?? '';
    if (!isAdmin()) {
        header("Location: " . $bp . "dashboard.php");
        exit();
    }
}

function loginUser($email, $password, $pdo)
{
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['name'] = $user['name'];
        return true;
    }
    return false;
}

function registerUser($name, $email, $password, $pdo)
{
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        return false; // Email already taken
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'user')");
    return $stmt->execute([$name, $email, $hash]);
}

function validatePassword($password)
{
    $min_len = 6;
    if (strlen($password) < $min_len) {
        return "La password deve essere di almeno $min_len caratteri.";
    }
    return true;
}
?>