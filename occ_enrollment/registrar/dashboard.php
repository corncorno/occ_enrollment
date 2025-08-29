<?php
session_start();
if (!isset($_SESSION['registrar_logged_in'])) {
    header("Location: login.php");
    exit();
}

require_once '../config/database.php';
$database = new Database();
$db = $database->connect();

$query = "SELECT id, firstname, lastname, email, preferred_program, created_at FROM enrollees ORDER BY created_at DESC";
$stmt = $db->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Dashboard</title>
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
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: left;
        }
        th {
            background-color: #f5f5f5;
        }
        .btn {
            padding: 5px 10px;
            color: white;
            text-decoration: none;
            border-radius: 3px;
            margin-right: 5px;
        }
        .btn-view { background-color: #4CAF50; }
        .btn-edit { background-color: #2196F3; }
        .btn-delete { background-color: #f44336; }
        .btn-add { 
            background-color: #4CAF50;
            padding: 10px 20px;
            margin-bottom: 20px;
            display: inline-block;
        }
        .action-column {
            min-width: 200px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="sidenav">
        <h2>OCC Registrar</h2>
        <a href="dashboard.php" class="active">Enrollment List</a>
        <a href="old_students.php">Old Students</a>
        <a href="faculty_list.php">Faculty</a>
        <a href="subject_list.php">Subjects</a>
        <a href="course_list.php">Courses</a>
        <a href="logout.php" style="margin-top: auto;">Logout</a>
    </div>

    <div class="main-content">
        <div class="header">
            <h2>Enrollment List</h2>
            <a href="add_student.php" class="btn btn-add">Add New Enrollee</a>
        </div>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Program</th>
                    <th>Date Submitted</th>
                    <th class="action-column">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['lastname'] . ', ' . $row['firstname']; ?></td>
                    <td><?php echo $row['email']; ?></td>
                    <td><?php echo $row['preferred_program']; ?></td>
                    <td><?php echo $row['created_at']; ?></td>
                    <td>
                        <a href="view.php?id=<?php echo $row['id']; ?>" class="btn btn-view">View</a>
                        <a href="edit_student.php?id=<?php echo $row['id']; ?>" class="btn btn-edit">Edit</a>
                        <a href="javascript:void(0)" onclick="confirmDelete(<?php echo $row['id']; ?>)" class="btn btn-delete">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <script>
    function confirmDelete(id) {
        if (confirm('Are you sure you want to delete this student?')) {
            window.location.href = 'delete_student.php?id=' + id;
        }
    }
    </script>
</body>
</html>
</html>
