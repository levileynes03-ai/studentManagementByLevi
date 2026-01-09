<?php
// install.php - manual trigger to create DB and schema, with result output
include 'db.php';
header('Content-Type: application/json');

$response = [
  'created' => false,
  'connected' => false,
  'database' => 'student_management',
  'time' => date('c'),
];

// If we reached here, db.php attempted auto-create and connection
if ($conn && $conn->ping()) {
  $response['connected'] = true;
}

// Try a lightweight verification: check for core tables
$tables = ['students','courses','enrollments','grades'];
$missing = [];
foreach ($tables as $t) {
  $q = $conn->query("SHOW TABLES LIKE '" . $conn->real_escape_string($t) . "'");
  if (!$q || $q->num_rows === 0) {
    $missing[] = $t;
  }
}

if (empty($missing)) {
  $response['created'] = true;
} else {
  $response['missingTables'] = $missing;
  log_db_error('Installer missing tables: ' . implode(',', $missing));
}

echo json_encode($response);
