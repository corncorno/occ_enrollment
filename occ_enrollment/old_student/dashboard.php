<?php
session_start();
if (!isset($_SESSION['student_logged_in'])) {
    header("Location: login.php");
    exit();
}

require_once '../config/database.php';
$database = new Database();
$db = $database->connect();

$query = "SELECT * FROM old_students WHERE student_id = :student_id";
$stmt = $db->prepare($query);
$stmt->bindParam(':student_id', $_SESSION['student_id']);
$stmt->execute();
$student = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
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
        .section {
            border: 1px solid #ddd;
            padding: 20px;
            margin-bottom: 20px;
        }
        .section h3 {
            margin-bottom: 15px;
            color: #333;
            border-bottom: 2px solid #4CAF50;
            padding-bottom: 5px;
        }
        .info-row {
            margin-bottom: 12px;
            padding: 5px 0;
        }
        .label {
            font-weight: bold;
            display: inline-block;
            width: 200px;
            color: #555;
        }
    </style>
</head>
<body>
    <div class="sidenav">
        <h2>Student Portal</h2>
        <a href="dashboard.php" class="active">Profile</a>
        <a href="checklist.php">Documents Checklist</a>
        <a href="enrollment.php">Enrollment</a>
        <a href="logout.php" style="margin-top: auto;">Logout</a>
    </div>

    <div class="main-content">
        <div class="section">
            <h2>Academic Information</h2>
            <div class="info-row">
                <span class="label">Student ID:</span>
                <?php echo htmlspecialchars($student['student_id']); ?>
            </div>
            <div class="info-row">
                <span class="label">Course:</span>
                <?php echo htmlspecialchars($student['course']); ?>
            </div>
            <div class="info-row">
                <span class="label">Year Level:</span>
                <?php echo htmlspecialchars($student['year_level']); ?>
            </div>
            <div class="info-row">
                <span class="label">Section:</span>
                <?php echo htmlspecialchars($student['section']); ?>
            </div>
            <div class="info-row">
                <span class="label">Current Semester:</span>
                <?php echo htmlspecialchars($student['current_semester']); ?>
            </div>
            <div class="info-row">
                <span class="label">School Year:</span>
                <?php echo htmlspecialchars($student['school_year']); ?>
            </div>
            <div class="info-row">
                <span class="label">Units Earned:</span>
                <?php echo htmlspecialchars($student['units_earned']); ?>
            </div>
            <div class="info-row">
                <span class="label">GPA:</span>
                <?php echo htmlspecialchars($student['gpa']); ?>
            </div>
            <div class="info-row">
                <span class="label">Status:</span>
                <?php echo htmlspecialchars($student['status']); ?>
            </div>
        </div>

        <div class="section">
            <h3>Personal Information</h3>
            <div class="info-row">
                <span class="label">Full Name:</span>
                <?php echo htmlspecialchars($student['lastname'] . ', ' . $student['firstname'] . ' ' . $student['middlename']); ?>
            </div>
            <div class="info-row">
                <span class="label">Email:</span>
                <?php echo htmlspecialchars($student['email']); ?>
            </div>
            <div class="info-row">
                <span class="label">LRN:</span>
                <?php echo htmlspecialchars($student['lrn']); ?>
            </div>
            <div class="info-row">
                <span class="label">Address:</span>
                <?php echo htmlspecialchars($student['address']); ?>
            </div>
            <div class="info-row">
                <span class="label">Gender:</span>
                <?php echo ($student['gender'] == 'M') ? 'Male' : 'Female'; ?>
            </div>
            <div class="info-row">
                <span class="label">Date of Birth:</span>
                <?php echo htmlspecialchars($student['date_of_birth']); ?>
            </div>
            <div class="info-row">
                <span class="label">Age:</span>
                <?php echo htmlspecialchars($student['age']); ?>
            </div>
            <div class="info-row">
                <span class="label">Civil Status:</span>
                <?php echo htmlspecialchars($student['civil_status']); ?>
            </div>
            <div class="info-row">
                <span class="label">Contact Number:</span>
                <?php echo htmlspecialchars($student['contact_no']); ?>
            </div>
        </div>

        <div class="section">
            <h3>Educational Background</h3>
            <div class="info-row">
                <span class="label">Last School Attended:</span>
                <?php echo htmlspecialchars($student['last_school']); ?>
            </div>
            <div class="info-row">
                <span class="label">School Address:</span>
                <?php echo htmlspecialchars($student['school_address']); ?>
            </div>
            <div class="info-row">
                <span class="label">Strand:</span>
                <?php echo htmlspecialchars($student['strand']); ?>
            </div>
        </div>

        <div class="section">
            <h3>Employment Information</h3>
            <div class="info-row">
                <span class="label">Working Student:</span>
                <?php echo ($student['is_working'] == 'Y') ? 'Yes' : 'No'; ?>
            </div>
            <?php if($student['is_working'] == 'Y'): ?>
            <div class="info-row">
                <span class="label">Employer:</span>
                <?php echo htmlspecialchars($student['employer']); ?>
            </div>
            <div class="info-row">
                <span class="label">Position:</span>
                <?php echo htmlspecialchars($student['position']); ?>
            </div>
            <div class="info-row">
                <span class="label">Working Hours:</span>
                <?php echo htmlspecialchars($student['working_hours']); ?>
            </div>
            <?php endif; ?>
            <div class="info-row">
                <span class="label">Preferred Schedule:</span>
                <?php echo htmlspecialchars($student['preferred_schedule']); ?>
            </div>
        </div>

        <div class="section">
            <h3>Family Information</h3>
            <div class="info-row">
                <span class="label">Father's Name:</span>
                <?php echo htmlspecialchars($student['father_name']); ?>
            </div>
            <div class="info-row">
                <span class="label">Father's Occupation:</span>
                <?php echo htmlspecialchars($student['father_occupation']); ?>
            </div>
            <div class="info-row">
                <span class="label">Father's Contact:</span>
                <?php echo htmlspecialchars($student['father_contact']); ?>
            </div>
            <div class="info-row">
                <span class="label">Mother's Name:</span>
                <?php echo htmlspecialchars($student['mother_name']); ?>
            </div>
            <div class="info-row">
                <span class="label">Mother's Occupation:</span>
                <?php echo htmlspecialchars($student['mother_occupation']); ?>
            </div>
            <div class="info-row">
                <span class="label">Mother's Contact:</span>
                <?php echo htmlspecialchars($student['mother_contact']); ?>
            </div>
            <div class="info-row">
                <span class="label">Guardian's Name:</span>
                <?php echo htmlspecialchars($student['guardian_name']); ?>
            </div>
            <div class="info-row">
                <span class="label">Guardian's Contact:</span>
                <?php echo htmlspecialchars($student['guardian_contact']); ?>
            </div>
            <div class="info-row">
                <span class="label">Number of Brothers:</span>
                <?php echo htmlspecialchars($student['num_brothers']); ?>
            </div>
            <div class="info-row">
                <span class="label">Number of Sisters:</span>
                <?php echo htmlspecialchars($student['num_sisters']); ?>
            </div>
            <div class="info-row">
                <span class="label">Family Income:</span>
                ₱<?php echo number_format($student['family_income'], 2); ?>
            </div>
        </div>
    </div>
</body>
</html>
