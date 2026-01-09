<?php
// restore.php - Import SQL backup file to restore data
include 'db.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'POST method required']);
    exit;
}

if (!isset($_FILES['backup_file']) || $_FILES['backup_file']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['success' => false, 'message' => 'No file uploaded or upload error']);
    exit;
}

$file = $_FILES['backup_file'];
$tmpPath = $file['tmp_name'];

// Validate file extension
$filename = $file['name'];
if (!preg_match('/\.(sql|txt)$/i', $filename)) {
    echo json_encode(['success' => false, 'message' => 'Invalid file type. Only .sql files allowed']);
    exit;
}

// Read SQL content
$sqlContent = file_get_contents($tmpPath);
if ($sqlContent === false) {
    echo json_encode(['success' => false, 'message' => 'Could not read file']);
    exit;
}

// Disable foreign key checks
$conn->query('SET FOREIGN_KEY_CHECKS=0');

// Execute multi-query
$success = true;
$errors = [];

if ($conn->multi_query($sqlContent)) {
    // Clear all results
    do {
        if ($result = $conn->store_result()) {
            $result->free();
        }
    } while ($conn->more_results() && $conn->next_result());
} else {
    $success = false;
    $errors[] = $conn->error;
    log_db_error('Restore failed: ' . $conn->error);
}

// Re-enable foreign key checks
$conn->query('SET FOREIGN_KEY_CHECKS=1');

if ($success) {
    echo json_encode([
        'success' => true,
        'message' => 'Data restored successfully from ' . htmlspecialchars($filename)
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Error restoring data',
        'errors' => $errors
    ]);
}
