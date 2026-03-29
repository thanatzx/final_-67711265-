<?php
require_once '../config/db.php';

// รับค่า action ที่ส่งมาจาก AJAX
$action = isset($_POST['action']) ? $_POST['action'] : '';

if ($action == 'read') {
    // ดึงข้อมูลทั้งหมด
    $stmt = $conn->prepare("SELECT * FROM members ORDER BY id DESC");
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($result);
} 
elseif ($action == 'create') {
    // เพิ่มข้อมูลใหม่
    $member_id = $_POST['member_id'];
    $fullname = $_POST['fullname'];
    $faculty = $_POST['faculty'];

    $stmt = $conn->prepare("INSERT INTO members (member_id, fullname, faculty) VALUES (:member_id, :fullname, :faculty)");
    if($stmt->execute([':member_id' => $member_id, ':fullname' => $fullname, ':faculty' => $faculty])){
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error']);
    }
} 
elseif ($action == 'get_single') {
    // ดึงข้อมูลรายบุคคลเพื่อนำไปแสดงใน Modal แก้ไข
    $id = $_POST['id'];
    $stmt = $conn->prepare("SELECT * FROM members WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo json_encode($result);
} 
elseif ($action == 'update') {
    // อัปเดตข้อมูล
    $id = $_POST['id'];
    $member_id = $_POST['member_id'];
    $fullname = $_POST['fullname'];
    $faculty = $_POST['faculty'];

    $stmt = $conn->prepare("UPDATE members SET member_id = :member_id, fullname = :fullname, faculty = :faculty WHERE id = :id");
    if($stmt->execute([':member_id' => $member_id, ':fullname' => $fullname, ':faculty' => $faculty, ':id' => $id])){
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error']);
    }
} 
elseif ($action == 'delete') {
    // ลบข้อมูล
    $id = $_POST['id'];
    $stmt = $conn->prepare("DELETE FROM members WHERE id = :id");
    if($stmt->execute([':id' => $id])){
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error']);
    }
}
?>