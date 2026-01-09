<?php
// students.php - CRUD operations for students
include 'db.php';

// Ensure student_code column exists
$check = $conn->query("SHOW COLUMNS FROM students LIKE 'student_code'");
if (!$check || $check->num_rows === 0) {
    $conn->query("ALTER TABLE students ADD COLUMN student_code VARCHAR(20) UNIQUE AFTER created_at");
}

function generate_student_code($conn, $prefix = '0414') {
    $like = $conn->real_escape_string($prefix) . '-%';
    $sql = "SELECT student_code FROM students WHERE student_code LIKE '" . $like . "' ORDER BY student_code DESC LIMIT 1";
    $res = $conn->query($sql);
    $currentYear = (int)date('y');
    $nextYear = $currentYear;
    $nextSeq = 1;

    if ($res && $row = $res->fetch_assoc()) {
        $last = $row['student_code'];
        $parts = explode('-', $last);
        if (count($parts) === 3) {
            $yy = intval($parts[1]);
            $seq = intval($parts[2]);
            if ($seq >= 999) {
                $nextSeq = 1;
                $nextYear = ($yy + 1) % 100;
            } else {
                $nextSeq = $seq + 1;
                $nextYear = $yy;
            }
        }
    } else {
        $nextYear = (int)date('y');
        $nextSeq = 1;
    }

    $yyStr = str_pad($nextYear, 2, '0', STR_PAD_LEFT);
    $seqStr = str_pad($nextSeq, 4, '0', STR_PAD_LEFT);
    return sprintf('%s-%s-%s', $prefix, $yyStr, $seqStr);
}

// Handle Create student
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Action-based operations (update/delete)
    if (isset($_POST['action'])) {
        $action = $_POST['action'];
        if ($action === 'delete') {
            $id = intval($_POST['id'] ?? 0);
            if ($id <= 0) fail_request('Invalid id', 400);
            $stmt = $conn->prepare('DELETE FROM students WHERE id = ?');
            $stmt->bind_param('i', $id);
            if ($stmt->execute()) { echo json_encode(['success'=>true,'message'=>'Student deleted']); } else { fail_request('Delete failed',500,$conn->error); }
            exit;
        }
        if ($action === 'update') {
            $id = intval($_POST['id'] ?? 0);
            if ($id <= 0) fail_request('Invalid id', 400);
            $student_code = trim($_POST['student_code'] ?? '');
            $first_name = trim($_POST['first_name'] ?? '');
            $last_name = trim($_POST['last_name'] ?? '');
            $email = strtolower(trim($_POST['email'] ?? ''));
            $date_of_birth = trim($_POST['date_of_birth'] ?? '');
            $sql = 'UPDATE students SET student_code=?, first_name=?, last_name=?, email=?, date_of_birth=? WHERE id=?';
            $stmt = $conn->prepare($sql);
            if (!$stmt) fail_request('Prepare failed',500,$conn->error);
            $stmt->bind_param('sssssi', $student_code, $first_name, $last_name, $email, $date_of_birth, $id);
            if ($stmt->execute()) { echo json_encode(['success'=>true,'message'=>'Student updated']); } else { fail_request('Update failed',500,$conn->error); }
            exit;
        }
    }
    $required = ['first_name', 'last_name', 'email', 'date_of_birth'];
    foreach ($required as $field) {
        if (empty($_POST[$field])) {
            fail_request('Missing field: ' . $field, 400);
        }
    }
    if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        fail_request('Invalid email format', 400);
    }
    $dob = DateTime::createFromFormat('Y-m-d', $_POST['date_of_birth']);
    if (!$dob || $dob->format('Y-m-d') !== $_POST['date_of_birth']) {
        fail_request('Invalid date_of_birth (use YYYY-MM-DD)', 400);
    }

    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $email = strtolower(trim($_POST['email']));
    $dobStr = $_POST['date_of_birth'];

    $prefix = '0414';
    $attempts = 0;
    while ($attempts < 6) {
        $candidate = generate_student_code($conn, $prefix);
        $sql = "INSERT INTO students (first_name, last_name, email, date_of_birth, student_code) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            fail_request('Failed to prepare statement', 500, $conn->error);
        }
        $stmt->bind_param('sssss', $first_name, $last_name, $email, $dobStr, $candidate);
        if ($stmt->execute()) {
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'message' => 'Student added', 'student_code' => $candidate]);
            $stmt->close();
            exit;
        } else {
            $err = $conn->error;
            $stmt->close();
            if (stripos($err, 'Duplicate') !== false && stripos($err, 'student_code') !== false) {
                // collision, try next
                $attempts++;
                usleep(10000);
                continue;
            }
            if (stripos($err, 'Duplicate') !== false && stripos($err, 'email') !== false) {
                fail_request('Email already exists', 400, $err);
            }
            fail_request('Error inserting student', 500, $err);
        }
    }
    fail_request('Too many attempts generating student code', 500);
}

// Read students
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $result = $conn->query('SELECT * FROM students');
    $students = array();
    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
    }
    header('Content-Type: application/json');
    echo json_encode($students);
    exit;
}

?>

