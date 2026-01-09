<?php
// reset_db_to_student.php
// Backup students/courses/enrollments/grades to JSON, clear them, and insert a single student record.
include 'db.php';

// Safety confirmation
if (!isset($_GET['confirm']) || $_GET['confirm'] !== '1') {
    echo "<h2>Reset database to single student</h2>";
    echo "<p>This will back up current tables and then DELETE all students, courses, enrollments and grades.</p>";
    echo "<p>To proceed, open this URL with <code>?confirm=1</code>.</p>";
    echo "<p>Example: <a href=\"reset_db_to_student.php?confirm=1\">reset_db_to_student.php?confirm=1</a></p>";
    exit;
}

// Defaults for the single student to insert
$student_code = $_GET['student_code'] ?? '0414-26-0001';
$first_name = $_GET['first_name'] ?? 'tester';
$last_name = $_GET['last_name'] ?? 'one';
$email = $_GET['email'] ?? 'one@email.com';
$dob = $_GET['date_of_birth'] ?? '2025-12-31';

// Create backups directory
$backupDir = __DIR__ . DIRECTORY_SEPARATOR . 'backups';
if (!is_dir($backupDir)) mkdir($backupDir, 0755, true);
$ts = date('Y-m-d_His');

$tables = ['students','courses','enrollments','grades'];
$backupFiles = [];
foreach ($tables as $t) {
    $res = $conn->query("SELECT * FROM `" . $conn->real_escape_string($t) . "`");
    $rows = [];
    if ($res) {
        while ($r = $res->fetch_assoc()) $rows[] = $r;
    }
    $fname = "$backupDir/{$t}_backup_{$ts}.json";
    file_put_contents($fname, json_encode($rows, JSON_PRETTY_PRINT));
    $backupFiles[$t] = $fname;
}

// Clear tables (disable FK checks for safety)
$conn->query('SET FOREIGN_KEY_CHECKS=0');
$conn->query('DELETE FROM grades');
$conn->query('DELETE FROM enrollments');
$conn->query('DELETE FROM courses');
$conn->query('DELETE FROM students');
$conn->query('SET FOREIGN_KEY_CHECKS=1');

// Insert the single student with provided student_code
$sql = "INSERT INTO students (first_name, last_name, email, date_of_birth, student_code, created_at) VALUES (?, ?, ?, ?, ?, NOW())";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    header('Content-Type: application/json');
    echo json_encode(['success'=>false,'message'=>'Prepare failed','error'=>$conn->error]);
    exit;
}
$stmt->bind_param('sssss', $first_name, $last_name, $email, $dob, $student_code);
if (!$stmt->execute()) {
    header('Content-Type: application/json');
    echo json_encode(['success'=>false,'message'=>'Insert failed','error'=>$conn->error]);
    exit;
}
$stmt->close();

header('Content-Type: application/json');
echo json_encode([
    'success' => true,
    'message' => 'Database reset and single student inserted',
    'student' => [ 'student_code'=>$student_code, 'first_name'=>$first_name, 'last_name'=>$last_name, 'email'=>$email, 'date_of_birth'=>$dob ],
    'backups' => $backupFiles
]);

?>
