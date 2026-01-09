<?php
// courses.php - CRUD operations for courses
include 'db.php';

function validate_course_input($data) {
    $required = ['course_name', 'course_code'];
    foreach ($required as $field) {
        if (empty($data[$field])) {
            fail_request('Missing field: ' . $field, 400);
        }
    }
}

// Create course
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];
        if ($action === 'delete') {
            $id = intval($_POST['id'] ?? 0);
            if ($id <= 0) fail_request('Invalid id', 400);
            $stmt = $conn->prepare('DELETE FROM courses WHERE id = ?');
            $stmt->bind_param('i', $id);
            if ($stmt->execute()) { echo json_encode(['success'=>true,'message'=>'Course deleted']); } else { fail_request('Delete failed',500,$conn->error); }
            exit;
        }
        if ($action === 'update') {
            $id = intval($_POST['id'] ?? 0);
            if ($id <= 0) fail_request('Invalid id', 400);
            $course_name = trim($_POST['course_name'] ?? '');
            $course_code = strtoupper(trim($_POST['course_code'] ?? ''));
            $sql = 'UPDATE courses SET course_name=?, course_code=? WHERE id=?';
            $stmt = $conn->prepare($sql);
            if (!$stmt) fail_request('Prepare failed',500,$conn->error);
            $stmt->bind_param('ssi', $course_name, $course_code, $id);
            if ($stmt->execute()) { echo json_encode(['success'=>true,'message'=>'Course updated']); } else { fail_request('Update failed',500,$conn->error); }
            exit;
        }
    }

    validate_course_input($_POST);

    $course_name = trim($_POST['course_name']);
    $course_code = strtoupper(trim($_POST['course_code']));
    $sql = "INSERT INTO courses (course_name, course_code) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        fail_request('Failed to prepare statement', 500, $conn->error);
    }
    $stmt->bind_param('ss', $course_name, $course_code);
    if ($stmt->execute()) {
        echo json_encode(['success'=>true,'message'=>'Course added']);
    } else {
        $msg = (str_contains($conn->error, 'Duplicate')) ? 'Course code already exists' : 'Error inserting course';
        fail_request($msg, 400, $conn->error);
    }
    $stmt->close();
    exit;
}

// Read courses
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $result = $conn->query('SELECT * FROM courses');
    $courses = array();
    while ($row = $result->fetch_assoc()) {
        $courses[] = $row;
    }
    header('Content-Type: application/json');
    echo json_encode($courses);
    exit;
}

// Update and Delete can be added similarly
?>
