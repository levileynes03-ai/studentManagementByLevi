<?php
// clear.php - Clear all data from tables (structure remains)
include 'db.php';
header('Content-Type: application/json');

// Create automatic backup before clearing
$backupFile = 'backups/auto_backup_' . date('Y-m-d_His') . '.sql';
$backupDir = __DIR__ . '/backups';
if (!is_dir($backupDir)) {
    @mkdir($backupDir, 0755, true);
}

$tables = ['students', 'courses', 'enrollments', 'grades'];
$backupContent = "-- Auto Backup Before Clear\n-- Generated: " . date('Y-m-d H:i:s') . "\n\n";
$backupContent .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

foreach ($tables as $table) {
    $result = $conn->query("SHOW CREATE TABLE `$table`");
    if ($result && $row = $result->fetch_assoc()) {
        $backupContent .= "DROP TABLE IF EXISTS `$table`;\n";
        $backupContent .= $row['Create Table'] . ";\n\n";
    }
    
    $result = $conn->query("SELECT * FROM `$table`");
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $columns = array_keys($row);
            $values = array_map(function($val) use ($conn) {
                if ($val === null) return 'NULL';
                return "'" . $conn->real_escape_string($val) . "'";
            }, array_values($row));
            
            $backupContent .= "INSERT INTO `$table` (`" . implode('`, `', $columns) . "`) VALUES (" . implode(', ', $values) . ");\n";
        }
    }
}

$backupContent .= "\nSET FOREIGN_KEY_CHECKS=1;\n";
file_put_contents($backupDir . '/' . basename($backupFile), $backupContent);

// Disable foreign key checks temporarily to allow truncation
$conn->query('SET FOREIGN_KEY_CHECKS=0');

$tables = ['grades', 'enrollments', 'courses', 'students'];
$cleared = [];
$errors = [];

foreach ($tables as $table) {
    $result = $conn->query("TRUNCATE TABLE `$table`");
    if ($result) {
        $cleared[] = $table;
    } else {
        $errors[] = $table . ': ' . $conn->error;
        log_db_error("Failed to truncate $table: " . $conn->error);
    }
}

// Re-enable foreign key checks
$conn->query('SET FOREIGN_KEY_CHECKS=1');

echo json_encode([
    'success' => empty($errors),
    'cleared' => $cleared,
    'errors' => $errors,
    'backup' => $backupFile,
    'message' => empty($errors) ? 'All data cleared successfully. Backup saved to: ' . $backupFile : 'Some tables could not be cleared'
]);
