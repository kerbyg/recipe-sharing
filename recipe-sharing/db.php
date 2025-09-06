<?php
// Database connection
$host = "localhost";
$db   = "recipe_db";   // change if your DB name is different
$user = "root";        // change if you use another user
$pass = "";            // change if you have a password

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
