<?php
session_start();
require_once '../config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    try {
        $database = new Database();
        $db = $database->connect();

        $query = "SELECT * FROM old_students WHERE username = :username LIMIT 1";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $student = $stmt->fetch(PDO::FETCH_ASSOC);
            // For testing: password is 'student123' for all students
            if ($password === 'student123') {
                $_SESSION['student_logged_in'] = true;
                $_SESSION['student_id'] = $student['student_id'];
                $_SESSION['student_name'] = $student['firstname'] . ' ' . $student['lastname'];
                header("Location: dashboard.php");
                exit();
            }
        }
        
        header("Location: login.php?error=1");
        exit();
        
    } catch(PDOException $e) {
        header("Location: login.php?error=2");
        exit();
    }
}

header("Location: login.php");
exit();
