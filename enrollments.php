<?php
// enrollments.php - CRUD operations for enrollments
include 'db.php';

function validate_enrollment_input($data) {
    $required = ['student_id', 'course_id'];
    foreach ($required as $field) {
        if (!isset($data[$field]) || $data[$field] === '') {
            fail_request('Missing field: ' . $field, 400);
        }
        if (!ctype_digit(strval($data[$field]))) {
            fail_request('Invalid numeric value for ' . $field, 400);
        }
    }
    if (!empty($data['enrollment_date'])) {
        $d = DateTime::createFromFormat('Y-m-d', $data['enrollment_date']);
        if (!$d || $d->format('Y-m-d') !== $data['enrollment_date']) {
            fail_request('Invalid enrollment_date (use YYYY-MM-DD)', 400);
        }
    }
}

// Enroll a student in a course
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // support update/delete via action
    if (isset($_POST['action'])) {
        $action = $_POST['action'];
        if ($action === 'delete') {
            $id = intval($_POST['id'] ?? 0);
            if ($id <= 0) fail_request('Invalid id', 400);
            $stmt = $conn->prepare('DELETE FROM enrollments WHERE id = ?');
            $stmt->bind_param('i', $id);
            if ($stmt->execute()) { echo json_encode(['success'=>true,'message'=>'Enrollment deleted']); } else { fail_request('Delete failed',500,$conn->error); }
            exit;
        }
        if ($action === 'update') {
            $id = intval($_POST['id'] ?? 0);
            if ($id <= 0) fail_request('Invalid id', 400);
            $course_id = intval($_POST['course_id'] ?? 0);
            $enrollment_date = $_POST['enrollment_date'] ?: null;
            $sql = 'UPDATE enrollments SET course_id = ?, enrollment_date = ? WHERE id = ?';
            $stmt = $conn->prepare($sql);
            if (!$stmt) fail_request('Prepare failed',500,$conn->error);
            $stmt->bind_param('isi', $course_id, $enrollment_date, $id);
            if ($stmt->execute()) { echo json_encode(['success'=>true,'message'=>'Enrollment updated']); } else { fail_request('Update failed',500,$conn->error); }
            exit;
        }
    }

    validate_enrollment_input($_POST);

    $student_id = intval($_POST['student_id']);
    $course_id = intval($_POST['course_id']);
    $enrollment_date = $_POST['enrollment_date'] ?: null;
    $sql = "INSERT INTO enrollments (student_id, course_id, enrollment_date) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        fail_request('Failed to prepare statement', 500, $conn->error);
    }
    $stmt->bind_param('iis', $student_id, $course_id, $enrollment_date);
    if ($stmt->execute()) {
        echo json_encode(['success'=>true,'message'=>'Enrollment added']);
    } else {
        $msg = (str_contains($conn->error, 'Duplicate')) ? 'Student already enrolled in this course' : 'Error inserting enrollment';
        fail_request($msg, 400, $conn->error);
    }
    $stmt->close();
    exit;
}

// Read enrollments
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $sql = 'SELECT e.id, e.student_id, e.course_id, e.enrollment_date, s.student_code FROM enrollments e LEFT JOIN students s ON e.student_id = s.id';
    $result = $conn->query($sql);
    $enrollments = array();
    while ($row = $result->fetch_assoc()) {
        $enrollments[] = $row;
    }
    header('Content-Type: application/json');
    echo json_encode($enrollments);
    exit;
}

// Update and Delete can be added similarly
?>
