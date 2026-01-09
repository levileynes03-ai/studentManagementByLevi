<?php
// seed.php - populate sample data idempotently
include 'db.php';
header('Content-Type: text/plain');

$students = [
  ['Alice', 'Anderson', 'alice@example.com', '2000-01-10'],
  ['Bob', 'Brown', 'bob@example.com', '1999-05-22'],
  ['Carol', 'Clark', 'carol@example.com', '2001-09-15'],
];

$courses = [
  ['Introduction to Databases', 'DB101'],
  ['Web Development Basics', 'WEB100'],
  ['Data Structures', 'CS201'],
];

$grades = ['A', 'B+', 'A-'];

$studentIds = [];
$courseIds = [];

// Insert students
$stmt = $conn->prepare('INSERT IGNORE INTO students (first_name, last_name, email, date_of_birth) VALUES (?, ?, ?, ?)');
if ($stmt) {
  foreach ($students as $s) {
    $firstName = $s[0];
    $lastName = $s[1];
    $email = strtolower($s[2]);
    $dob = $s[3];
    $stmt->bind_param('ssss', $firstName, $lastName, $email, $dob);
    $stmt->execute();
  }
  $stmt->close();
}

// Fetch student ids
$res = $conn->query('SELECT id, email FROM students');
while ($row = $res->fetch_assoc()) {
  $studentIds[$row['email']] = (int)$row['id'];
}

// Insert courses
$stmt = $conn->prepare('INSERT IGNORE INTO courses (course_name, course_code) VALUES (?, ?)');
if ($stmt) {
  foreach ($courses as $c) {
    $courseName = $c[0];
    $code = strtoupper($c[1]);
    $stmt->bind_param('ss', $courseName, $code);
    $stmt->execute();
  }
  $stmt->close();
}

// Fetch course ids
$res = $conn->query('SELECT id, course_code FROM courses');
while ($row = $res->fetch_assoc()) {
  $courseIds[$row['course_code']] = (int)$row['id'];
}

// Create enrollments
$stmt = $conn->prepare('INSERT IGNORE INTO enrollments (student_id, course_id, enrollment_date) VALUES (?, ?, CURRENT_DATE)');
if ($stmt) {
  $pairs = [
    ['alice@example.com', 'DB101'],
    ['alice@example.com', 'WEB100'],
    ['bob@example.com', 'CS201'],
    ['carol@example.com', 'WEB100'],
  ];
  foreach ($pairs as $p) {
    if (!isset($studentIds[$p[0]]) || !isset($courseIds[$p[1]])) {
      continue;
    }
    $sid = $studentIds[$p[0]];
    $cid = $courseIds[$p[1]];
    $stmt->bind_param('ii', $sid, $cid);
    $stmt->execute();
  }
  $stmt->close();
}

// Fetch enrollment ids
$enrollmentIds = [];
$res = $conn->query('SELECT id, student_id, course_id FROM enrollments');
while ($row = $res->fetch_assoc()) {
  $enrollmentIds[] = (int)$row['id'];
}

// Add sample grades for first few enrollments
$stmt = $conn->prepare('INSERT IGNORE INTO grades (enrollment_id, grade) VALUES (?, ?)');
if ($stmt) {
  $i = 0;
  foreach ($enrollmentIds as $eid) {
    $grade = $grades[$i % count($grades)];
    $stmt->bind_param('is', $eid, $grade);
    $stmt->execute();
    $i++;
  }
  $stmt->close();
}

echo "Seed complete. Students: " . count($studentIds) . ", Courses: " . count($courseIds) . ", Enrollments: " . count($enrollmentIds) . "\n";
