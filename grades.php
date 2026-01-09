<?php
// grades.php - CRUD operations for grades
include 'db.php';

function validate_grade_input($data) {
    $allowed = ['A+','A','A-','B+','B','B-','C+','C','C-','D+','D','F'];
    if (!isset($data['enrollment_id']) || $data['enrollment_id'] === '' || !ctype_digit(strval($data['enrollment_id']))) {
        fail_request('Invalid enrollment_id', 400);
    }
    if (empty($data['grade'])) {
        fail_request('Missing grade', 400);
    }
    $grade = strtoupper(trim($data['grade']));
    if (!in_array($grade, $allowed, true)) {
        fail_request('Invalid grade. Allowed: ' . implode(', ', $allowed), 400);
    }
    return $grade;
}

// Add grade for an enrollment
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // support update/delete via action
    if (isset($_POST['action'])) {
        $action = $_POST['action'];
        if ($action === 'delete') {
            $id = intval($_POST['id'] ?? 0);
            if ($id <= 0) fail_request('Invalid id', 400);
            $stmt = $conn->prepare('DELETE FROM grades WHERE id = ?');
            $stmt->bind_param('i', $id);
            if ($stmt->execute()) { echo json_encode(['success'=>true,'message'=>'Grade deleted']); } else { fail_request('Delete failed',500,$conn->error); }
            exit;
        }
        if ($action === 'update') {
            $id = intval($_POST['id'] ?? 0);
            if ($id <= 0) fail_request('Invalid id', 400);
            $grade = strtoupper(trim($_POST['grade'] ?? ''));
            $allowed = ['A+','A','A-','B+','B','B-','C+','C','C-','D+','D','F'];
            if (!in_array($grade, $allowed, true)) fail_request('Invalid grade',400);
            $sql = 'UPDATE grades SET grade = ? WHERE id = ?';
            $stmt = $conn->prepare($sql);
            if (!$stmt) fail_request('Prepare failed',500,$conn->error);
            $stmt->bind_param('si', $grade, $id);
            if ($stmt->execute()) { echo json_encode(['success'=>true,'message'=>'Grade updated']); } else { fail_request('Update failed',500,$conn->error); }
            exit;
        }
    }

    $grade = validate_grade_input($_POST);
    $enrollment_id = intval($_POST['enrollment_id']);
    $sql = "INSERT INTO grades (enrollment_id, grade) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        fail_request('Failed to prepare statement', 500, $conn->error);
    }
    $stmt->bind_param('is', $enrollment_id, $grade);
    if ($stmt->execute()) {
        echo json_encode(['success'=>true,'message'=>'Grade added']);
    } else {
        fail_request('Error inserting grade', 400, $conn->error);
    }
    $stmt->close();
    exit;
}

// Read grades
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $result = $conn->query('SELECT * FROM grades');
    $grades = array();
    while ($row = $result->fetch_assoc()) {
        $grades[] = $row;
    }
    header('Content-Type: application/json');
    echo json_encode($grades);
    exit;
}

// Update and Delete can be added similarly
?>
