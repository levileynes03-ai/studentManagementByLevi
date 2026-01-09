<?php
// seed_fake_students_courses.php
// Insert 20 fake students and a few courses. Safe to run multiple times (won't duplicate exact emails/course codes).
include 'db.php';

function get_last_sequence($conn, $prefix = '0414') {
    $like = $conn->real_escape_string($prefix) . '-%';
    $res = $conn->query("SELECT student_code FROM students WHERE student_code LIKE '" . $like . "' ORDER BY student_code DESC LIMIT 1");
    if ($res && $row = $res->fetch_assoc()) {
        $parts = explode('-', $row['student_code']);
        if (count($parts) === 3) {
            return ['yy' => intval($parts[1]), 'seq' => intval($parts[2])];
        }
    }
    return ['yy' => (int)date('y'), 'seq' => 0];
}

$firstLast = [
    ['Emma','Smith'],['Olivia','Johnson'],['Liam','Williams'],['Noah','Brown'],['Ava','Jones'],
    ['Sophia','Garcia'],['Isabella','Miller'],['Mia','Davis'],['Charlotte','Rodriguez'],['Amelia','Martinez'],
    ['William','Hernandez'],['James','Lopez'],['Benjamin','Gonzalez'],['Lucas','Wilson'],['Henry','Anderson'],
    ['Alexander','Thomas'],['Michael','Taylor'],['Daniel','Moore'],['Matthew','Jackson'],['Joseph','Martin']
];

$prefix = '0414';
$last = get_last_sequence($conn, $prefix);
$yy = $last['yy'];
$seq = $last['seq'];

$inserted = [];
foreach ($firstLast as $pair) {
    $seq++;
    $yyStr = str_pad($yy,2,'0',STR_PAD_LEFT);
    $seqStr = str_pad($seq,4,'0',STR_PAD_LEFT);
    $student_code = sprintf('%s-%s-%s',$prefix,$yyStr,$seqStr);
    $first = $pair[0];
    $lastn = $pair[1];
    $email = strtolower($first) . '.' . strtolower($lastn) . '@example.com';
    $dob = date('Y-m-d', strtotime('-' . rand(18,30) . ' years -' . rand(0,365) . ' days'));

    // skip if email exists
    $chk = $conn->prepare('SELECT id FROM students WHERE email = ? LIMIT 1');
    $chk->bind_param('s', $email);
    $chk->execute();
    $chk->store_result();
    if ($chk->num_rows > 0) { $chk->close(); continue; }
    $chk->close();

    $sql = 'INSERT INTO students (first_name, last_name, email, date_of_birth, student_code, created_at) VALUES (?, ?, ?, ?, ?, NOW())';
    $stmt = $conn->prepare($sql);
    if (!$stmt) { echo json_encode(['success'=>false,'error'=>$conn->error]); exit; }
    $stmt->bind_param('sssss', $first, $lastn, $email, $dob, $student_code);
    $ok = $stmt->execute();
    if ($ok) $inserted[] = ['student_code'=>$student_code,'first_name'=>$first,'last_name'=>$lastn,'email'=>$email,'date_of_birth'=>$dob];
    $stmt->close();
}

// Insert sample courses
$courses = [ ['Mathematics','MATH101'], ['English Literature','ENG201'], ['Physics','PHYS150'], ['Computer Science','CS101'], ['History','HIST210'] ];
$addedCourses = [];
foreach ($courses as $c) {
    [$name,$code] = $c;
    // check exists
    $chk = $conn->prepare('SELECT id FROM courses WHERE course_code = ? LIMIT 1');
    $chk->bind_param('s',$code);
    $chk->execute(); $chk->store_result();
    if ($chk->num_rows > 0) { $chk->close(); continue; }
    $chk->close();
    $ins = $conn->prepare('INSERT INTO courses (course_name, course_code) VALUES (?, ?)');
    $ins->bind_param('ss',$name,$code);
    if ($ins->execute()) $addedCourses[] = ['course_name'=>$name,'course_code'=>$code];
    $ins->close();
}

header('Content-Type: application/json');
echo json_encode(['success'=>true,'inserted_students'=>count($inserted),'students'=>$inserted,'added_courses'=>$addedCourses]);

?>
