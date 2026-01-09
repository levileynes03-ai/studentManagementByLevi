<?php
// status.php - simple health check
include 'db.php';
header('Content-Type: application/json');

$response = [
  'app' => 'student-database',
  'time' => date('c'),
  'db' => false,
];

if ($conn && $conn->ping()) {
  $response['db'] = true;
} else {
  log_db_error('DB ping failed: ' . $conn->error);
}

echo json_encode($response);
