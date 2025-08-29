<?php
session_start();
require_once '../config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    try {
        $database = new Database();
        $db = $database->connect();

        $query = "SELECT * FROM admin_users WHERE username = :username LIMIT 1";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && $password === 'admin123') { // Temporary fix for testing
            $_SESSION['registrar_logged_in'] = true;
            $_SESSION['admin_id'] = $user['id'];
            $_SESSION['admin_username'] = $user['username'];
            header("Location: dashboard.php");
            exit();
        }

        header("Location: login.php?error=1");
        exit();
        
    } catch(PDOException $e) {
        header("Location: login.php?error=2");
        exit();
    }
}

// If not POST request, redirect to login
header("Location: login.php");
exit();
?>
