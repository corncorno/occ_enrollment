<?php
session_start();
if (!isset($_SESSION['registrar_logged_in'])) {
    header("Location: login.php");
    exit();
}

require_once '../config/database.php';
$database = new Database();
$db = $database->connect();

$query = "SELECT * FROM faculty ORDER BY professor_name ASC";
$stmt = $db->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty List</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; display: flex; }
        
        /* Copy existing sidenav styles */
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
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }
        th { background-color: #f5f5f5; }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding: 20px;
            background: #f5f5f5;
        }
        .btn-add {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 3px;
        }
    </style>
</head>
<body>
    <div class="sidenav">
        <h2>OCC Registrar</h2>
        <a href="dashboard.php">Enrollment List</a>
        <a href="old_students.php">Old Students</a>
        <a href="faculty_list.php" class="active">Faculty</a>
        <a href="subject_list.php">Subjects</a>
        <a href="course_list.php">Courses</a>
        <a href="logout.php" style="margin-top: auto;">Logout</a>
    </div>

    <div class="main-content">
        <div class="header">
            <h2>Faculty List</h2>
            <a href="add_faculty.php" class="btn-add">Add New Faculty</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Name of Professor</th>
                    <th>Department</th>
                    <th>Specialization</th>
                    <th>Date Added</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $counter = 1;
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): 
                ?>
                <tr>
                    <td><?php echo $counter++; ?></td>
                    <td><?php echo htmlspecialchars($row['professor_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['department']); ?></td>
                    <td><?php echo htmlspecialchars($row['specialization']); ?></td>
                    <td><?php echo $row['created_at']; ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
