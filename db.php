<?php 
session_start();

$host = 'localhost';
$db   = 'student_management';
$user = 'root';
$pass = '';

function log_db_error($message) {
  $file = __DIR__ . '/db_error.log';
  $timestamp = date('c');
  @file_put_contents($file, "[$timestamp] $message\n", FILE_APPEND);
}

function fail_request($message, $status = 400, $sqlError = null) {
  if ($sqlError) {
    log_db_error($message . ' | ' . $sqlError);
  }
  http_response_code($status);
  exit($message);
}

function ensure_database($host, $user, $pass, $dbName) {
  // Connect without selecting a database
  $rootConn = @new mysqli($host, $user, $pass);
  if ($rootConn->connect_error) {
    fail_request('Database server connection error', 500, $rootConn->connect_error);
  }
  // Create DB if missing
  $create = $rootConn->query("CREATE DATABASE IF NOT EXISTS `" . $rootConn->real_escape_string($dbName) . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
  if (!$create) {
    log_db_error('Failed to create database: ' . $rootConn->error);
  }
  // Load schema file if present
  $schemaPath = __DIR__ . '/student_management_schema.sql';
  if (file_exists($schemaPath)) {
    $schema = file_get_contents($schemaPath);
    // Replace DB name occurrences to be safe
    $schema = str_replace('student_management', $dbName, $schema);
    // Execute schema statements; allow USE to switch DB
    if (!$rootConn->multi_query($schema)) {
      log_db_error('Schema import error (initial): ' . $rootConn->error);
    }
    // Flush remaining results
    while ($rootConn->more_results()) {
      $rootConn->next_result();
      // Optionally read result to move forward
      if ($res = $rootConn->store_result()) { $res->free(); }
    }
  } else {
    // Fallback minimal schema
    $minimal = "CREATE DATABASE IF NOT EXISTS `{$dbName}`;\n" .
               "USE `{$dbName}`;\n" .
               "CREATE TABLE IF NOT EXISTS students (\n" .
               "  id INT AUTO_INCREMENT PRIMARY KEY,\n" .
               "  first_name VARCHAR(50) NOT NULL,\n" .
               "  last_name VARCHAR(50) NOT NULL,\n" .
               "  email VARCHAR(100) UNIQUE NOT NULL,\n" .
               "  date_of_birth DATE NOT NULL,\n" .
               "  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP\n" .
               ");\n" .
               "CREATE TABLE IF NOT EXISTS courses (\n" .
               "  id INT AUTO_INCREMENT PRIMARY KEY,\n" .
               "  course_name VARCHAR(100) NOT NULL,\n" .
               "  course_code VARCHAR(20) UNIQUE NOT NULL\n" .
               ");\n" .
               "CREATE TABLE IF NOT EXISTS enrollments (\n" .
               "  id INT AUTO_INCREMENT PRIMARY KEY,\n" .
               "  student_id INT NOT NULL,\n" .
               "  course_id INT NOT NULL,\n" .
               "  enrollment_date DATE DEFAULT CURRENT_DATE,\n" .
               "  FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,\n" .
               "  FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,\n" .
               "  UNIQUE(student_id, course_id)\n" .
               ");\n" .
               "CREATE TABLE IF NOT EXISTS grades (\n" .
               "  id INT AUTO_INCREMENT PRIMARY KEY,\n" .
               "  enrollment_id INT NOT NULL,\n" .
               "  grade ENUM('A+','A','A-','B+','B','B-','C+','C','C-','D+','D','F') NOT NULL,\n" .
               "  graded_date DATE DEFAULT CURRENT_DATE,\n" .
               "  FOREIGN KEY (enrollment_id) REFERENCES enrollments(id) ON DELETE CASCADE\n" .
               ");";
    if (!$rootConn->multi_query($minimal)) {
      log_db_error('Minimal schema import error: ' . $rootConn->error);
    }
    while ($rootConn->more_results()) {
      $rootConn->next_result();
      if ($res = $rootConn->store_result()) { $res->free(); }
    }
  }
  $rootConn->close();
}

// Connect to server without selecting database first
$testConn = @new mysqli($host, $user, $pass);
if ($testConn->connect_error) {
  fail_request('Database server connection error', 500, $testConn->connect_error);
}

// Check if database exists using a query
$result = $testConn->query("SHOW DATABASES LIKE '" . $testConn->real_escape_string($db) . "'");
$dbExists = ($result && $result->num_rows > 0);
if ($result) {
  $result->free();
}
$testConn->close();

// If database doesn't exist, create it and apply schema
if (!$dbExists) {
  ensure_database($host, $user, $pass, $db);
}

// Now connect to the app database
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
  fail_request('Database connection error after creation attempt', 500, $conn->connect_error);
}

// Ensure UTF-8 encoding
if (!$conn->set_charset('utf8mb4')) {
  log_db_error('Failed to set charset: ' . $conn->error);
}
