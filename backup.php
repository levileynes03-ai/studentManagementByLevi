<?php
// backup.php - Export all data as SQL file
include 'db.php';

header('Content-Type: application/sql');
header('Content-Disposition: attachment; filename="student_management_backup_' . date('Y-m-d_His') . '.sql"');

$tables = ['students', 'courses', 'enrollments', 'grades'];
$output = "-- Student Management System Backup\n";
$output .= "-- Generated: " . date('Y-m-d H:i:s') . "\n\n";
$output .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

foreach ($tables as $table) {
    // Get table structure
    $result = $conn->query("SHOW CREATE TABLE `$table`");
    if ($result && $row = $result->fetch_assoc()) {
        $output .= "-- Table: $table\n";
        $output .= "DROP TABLE IF EXISTS `$table`;\n";
        $output .= $row['Create Table'] . ";\n\n";
    }
    
    // Get table data
    $result = $conn->query("SELECT * FROM `$table`");
    if ($result && $result->num_rows > 0) {
        $output .= "-- Data for table: $table\n";
        while ($row = $result->fetch_assoc()) {
            $columns = array_keys($row);
            $values = array_map(function($val) use ($conn) {
                if ($val === null) return 'NULL';
                return "'" . $conn->real_escape_string($val) . "'";
            }, array_values($row));
            
            $output .= "INSERT INTO `$table` (`" . implode('`, `', $columns) . "`) VALUES (" . implode(', ', $values) . ");\n";
        }
        $output .= "\n";
    }
}

$output .= "SET FOREIGN_KEY_CHECKS=1;\n";
echo $output;
