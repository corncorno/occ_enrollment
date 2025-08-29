<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OCC Enrollment Form</title>
    <style>
        .form-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        .form-section {
            margin-bottom: 20px;
            padding: 15px;
            border: 1px solid #ddd;
        }
        .form-group {
            margin-bottom: 10px;
        }
        label {
            display: block;
            margin-bottom: 5px;
        }
        input[type="text"],
        input[type="email"],
        input[type="date"],
        input[type="number"],
        select {
            width: 100%;
            padding: 8px;
            margin-bottom: 10px;
        }
        .alert {
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        .alert-success {
            background-color: #d4edda;
            color: #155724;
        }
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>OCC Enrollment Form</h2>
        <?php if (isset($_GET['status'])): ?>
            <div class="alert <?php echo $_GET['status'] === 'success' ? 'alert-success' : 'alert-danger'; ?>">
                <?php 
                if ($_GET['status'] === 'success') {
                    echo "Enrollment form submitted successfully!";
                } else {
                    echo "Error submitting form. Please try again. " . (isset($_GET['message']) ? $_GET['message'] : '');
                }
                ?>
            </div>
        <?php endif; ?>
        <form action="process.php" method="POST">
            <!-- Personal Information -->
            <div class="form-section">
                <h3>Personal Information</h3>
                <div class="form-group">
                    <label>Email:</label>
                    <input type="email" name="email" required>
                </div>
                <div class="form-group">
                    <label>Last Name:</label>
                    <input type="text" name="lastname" required>
                </div>
                <div class="form-group">
                    <label>First Name:</label>
                    <input type="text" name="firstname" required>
                </div>
                <div class="form-group">
                    <label>Middle Name:</label>
                    <input type="text" name="middlename">
                </div>
                <div class="form-group">
                    <label>LRN:</label>
                    <input type="text" name="lrn" required>
                </div>
                <div class="form-group">
                    <label>Address:</label>
                    <input type="text" name="address" required>
                </div>
                <div class="form-group">
                    <label>Gender:</label>
                    <select name="gender" required>
                        <option value="">Select Gender</option>
                        <option value="M">Male</option>
                        <option value="F">Female</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Date of Birth:</label>
                    <input type="date" name="dob" required>
                </div>
                <div class="form-group">
                    <label>Age:</label>
                    <input type="number" name="age" required>
                </div>
                <div class="form-group">
                    <label>Civil Status:</label>
                    <select name="civil_status" required>
                        <option value="">Select Status</option>
                        <option value="Single">Single</option>
                        <option value="Married">Married</option>
                        <option value="Widowed">Widowed</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Contact No.:</label>
                    <input type="text" name="contact" required>
                </div>
            </div>

            <!-- Educational Information -->
            <div class="form-section">
                <h3>Educational Information</h3>
                <div class="form-group">
                    <label>Name of School Last Attended:</label>
                    <input type="text" name="last_school" required>
                </div>
                <div class="form-group">
                    <label>Address of School Last Attended:</label>
                    <input type="text" name="school_address" required>
                </div>
                <div class="form-group">
                    <label>Senior High School Strand:</label>
                    <input type="text" name="strand" required>
                </div>
                <div class="form-group">
                    <label>Preferred Bachelor's Program:</label>
                    <select name="program" required>
                        <option value="">Select Program</option>
                        <option value="BSE">BSE</option>
                        <option value="BSIS">BSIS</option>
                        <option value="BTVTED">BTVTED</option>
                    </select>
                </div>
            </div>

            <!-- Work Information -->
            <div class="form-section">
                <h3>Work Information</h3>
                <div class="form-group">
                    <label>Are you a Working Student?</label>
                    <select name="is_working" required>
                        <option value="Y">Yes</option>
                        <option value="N">No</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>If working, who is your employer?</label>
                    <input type="text" name="employer" placeholder="N/A if not working">
                </div>
                <div class="form-group">
                    <label>If working, what is your position?</label>
                    <input type="text" name="position" placeholder="N/A if not working">
                </div>
                <div class="form-group">
                    <label>If working, indicate your working hours:</label>
                    <input type="text" name="working_hours" placeholder="N/A if not working">
                </div>
                <div class="form-group">
                    <label>Choose your preferred schedule:</label>
                    <select name="preferred_schedule" required>
                        <option value="">Select Schedule</option>
                        <option value="Morning">Morning</option>
                        <option value="Afternoon">Afternoon</option>
                        <option value="Evening">Evening</option>
                    </select>
                </div>
            </div>

            <!-- Family Information -->
            <div class="form-section">
                <h3>Family Information</h3>
                <div class="form-group">
                    <label>Father's Name:</label>
                    <input type="text" name="father_name" required>
                </div>
                <div class="form-group">
                    <label>Father's Occupation:</label>
                    <input type="text" name="father_occupation">
                </div>
                <div class="form-group">
                    <label>Father's Highest Educational Attainment:</label>
                    <input type="text" name="father_education">
                </div>
                <div class="form-group">
                    <label>Father's Contact No.:</label>
                    <input type="text" name="father_contact">
                </div>
                <div class="form-group">
                    <label>Number of Brothers:</label>
                    <input type="number" name="num_brothers" min="0">
                </div>
                <div class="form-group">
                    <label>Combined Family Income:</label>
                    <input type="number" name="family_income" required>
                </div>
                <div class="form-group">
                    <label>Mother's Maiden Name:</label>
                    <input type="text" name="mother_name" required>
                </div>
                <div class="form-group">
                    <label>Mother's Occupation:</label>
                    <input type="text" name="mother_occupation">
                </div>
                <div class="form-group">
                    <label>Mother's Highest Educational Attainment:</label>
                    <input type="text" name="mother_education">
                </div>
                <div class="form-group">
                    <label>Mother's Contact No.:</label>
                    <input type="text" name="mother_contact">
                </div>
                <div class="form-group">
                    <label>Number of Sisters:</label>
                    <input type="number" name="num_sisters" min="0">
                </div>
                <div class="form-group">
                    <label>Name of Guardian:</label>
                    <input type="text" name="guardian_name" required>
                </div>
                <div class="form-group">
                    <label>Contact No. of Guardian:</label>
                    <input type="text" name="guardian_contact" required>
                </div>
            </div>

            <button type="submit">Submit Application</button>
        </form>
    </div>
</body>
</html>
