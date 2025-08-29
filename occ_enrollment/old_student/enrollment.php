<?php
session_start();
if (!isset($_SESSION['student_logged_in'])) {
    header("Location: login.php");
    exit();
}

require_once '../config/database.php';
$database = new Database();
$db = $database->connect();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enrollment</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; display: flex; }
        
        .sidenav {
            width: 250px;
            height: 100vh;
            background: #333;
            padding: 20px 0;
            position: fixed;
        }
        .sidenav h2 {
            color: white;
            text-align: center;
            margin-bottom: 20px;
            padding: 0 20px;
        }
        .sidenav a {
            display: block;
            color: white;
            padding: 15px 20px;
            text-decoration: none;
            transition: 0.3s;
        }
        .sidenav a:hover { background: #444; }
        .sidenav a.active { background: #4CAF50; }
        
        .main-content {
            flex: 1;
            margin-left: 250px;
            padding: 20px;
        }
        .enrollment-status {
            padding: 20px;
            margin-bottom: 20px;
            background-color: #f5f5f5;
            border-radius: 5px;
        }
        .btn-enroll {
            display: inline-block;
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 3px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="sidenav">
        <h2>Student Portal</h2>
        <a href="dashboard.php">Profile</a>
        <a href="checklist.php">Documents Checklist</a>
        <a href="enrollment.php" class="active">Enrollment</a>
        <a href="logout.php" style="margin-top: auto;">Logout</a>
    </div>

    <div class="main-content">
        <h2>Enrollment Status</h2>
        <div class="enrollment-status">
            <p>Current Semester: 1st Semester</p>
            <p>School Year: 2023-2024</p>
            <p>Status: Not yet enrolled</p>
            <a href="#" class="btn-enroll">Start Enrollment</a>
        </div>
    </div>
</body>
</html>
