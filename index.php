<?php
include 'db.php';
// Require login to access main page
if (!isset($_SESSION['user_id'])) {
    header('Location: login.html');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Student Management System</h1>
    <p style="text-align:center; margin-top:10px;">Welcome, <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'User'); ?></p>
    <section>
        <h2>Add Student</h2>
        <form id="studentForm">
            <input type="text" name="first_name" placeholder="First Name" required>
            <input type="text" name="last_name" placeholder="Last Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="date" name="date_of_birth" required>
            <button type="submit">Add Student</button>
        </form>
        <h2>Student List</h2>
        <table id="studentsTable">
            <thead>
                <tr>
                    <th>Student Code</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Email</th>
                    <th>Date of Birth</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </section>
    <section>
        <h2>Add Course</h2>
        <form id="courseForm">
            <input type="text" name="course_name" placeholder="Course Name" required>
            <input type="text" name="course_code" placeholder="Course Code" required>
            <button type="submit">Add Course</button>
        </form>
        <h2>Course List</h2>
        <table id="coursesTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Course Name</th>
                    <th>Course Code</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </section>
    <section>
        <h2>Enroll Student in Course</h2>
        <form id="enrollForm">
            <select name="student_id" id="studentSelect" required>
                <option value="">Select Student</option>
            </select>
            <select name="course_id" id="courseSelect" required>
                <option value="">Select Course</option>
            </select>
            <input type="date" name="enrollment_date" required>
            <button type="submit">Enroll</button>
        </form>
        <h2>Enrollments</h2>
        <table id="enrollmentsTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Student Code</th>
                    <th>Course ID</th>
                    <th>Enrollment Date</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </section>
    <section>
        <h2>Add Grade</h2>
        <form id="gradeForm">
            <select name="enrollment_id" id="enrollmentSelect" required>
                <option value="">Select Enrollment</option>
            </select>
            <input type="text" name="grade" placeholder="Grade (e.g. A+)" required>
            <button type="submit">Add Grade</button>
        </form>
        <h2>Grades</h2>
        <table id="gradesTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Enrollment ID</th>
                    <th>Grade</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </section>
    <section id="settings">
        <h2>Settings</h2>
        <div class="settings-buttons">
            <button id="backupBtn" class="btn-backup">📥 Download Backup</button>
            <button id="clearBtn" class="btn-clear">🗑️ Clear All Data</button>
            <button id="editBtn" class="btn-edit">Edit</button>
            <a href="logout.php" class="btn-logout-inline">Log out</a>
        </div>
        <div class="restore-section">
            <h3>Restore from Backup</h3>
            <form id="restoreForm" enctype="multipart/form-data">
                <input type="file" name="backup_file" id="backupFile" accept=".sql,.txt" required>
                <button type="submit" class="btn-restore">📤 Restore Data</button>
            </form>
        </div>
        <p class="settings-note">⚠️ Clear Data creates an automatic backup. Use Restore to recover deleted data.</p>
    </section>
    <script src="script.js"></script>
</body>
</html>
