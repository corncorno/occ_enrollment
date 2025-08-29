<?php
session_start();
if (!isset($_SESSION['student_logged_in'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Documents Checklist</title>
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
        .checklist-item {
            margin-bottom: 15px;
            padding: 10px;
            border: 1px solid #ddd;
        }
        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 3px;
            color: white;
            font-size: 12px;
        }
        .pending { background-color: #ff9800; }
        .submitted { background-color: #4CAF50; }
    </style>
</head>
<body>
    <div class="sidenav">
        <h2>Student Portal</h2>
        <a href="dashboard.php">Profile</a>
        <a href="checklist.php" class="active">Documents Checklist</a>
        <a href="enrollment.php">Enrollment</a>
        <a href="logout.php" style="margin-top: auto;">Logout</a>
    </div>

    <div class="main-content">
        <h2>Required Documents</h2>
        <div class="checklist-item">
            <h3>Form 137</h3>
            <span class="status pending">Pending</span>
        </div>
        <div class="checklist-item">
            <h3>Form 138 (Report Card)</h3>
            <span class="status pending">Pending</span>
        </div>
        <div class="checklist-item">
            <h3>Birth Certificate</h3>
            <span class="status pending">Pending</span>
        </div>
        <div class="checklist-item">
            <h3>Good Moral Certificate</h3>
            <span class="status pending">Pending</span>
        </div>
        <div class="checklist-item">
            <h3>2x2 ID Picture</h3>
            <span class="status pending">Pending</span>
        </div>
    </div>
</body>
</html>
