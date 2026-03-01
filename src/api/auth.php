<?php
header('Content-Type: application/json');
session_start();

// 1. ดึงไฟล์เชื่อมต่อฐานข้อมูล (ใช้ Path ตามโครงสร้างโฟลเดอร์ในรูป)
require_once __DIR__ . '/../config/db.php'; 

$action = $_POST['action'] ?? '';

if ($action === 'login') {
    $user_input = $_POST['username'] ?? '';
    $pass_input = $_POST['password'] ?? '';

    if (empty($user_input) || empty($pass_input)) {
        echo json_encode(['status' => 'error', 'message' => 'กรุณากรอกข้อมูลให้ครบถ้วน']);
        exit;
    }

    // 2. ค้นหาผู้ใช้งาน (ใช้ตัวแปร $conn ตามที่ตั้งไว้ใน db.php)
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$user_input]);
    $user = $stmt->fetch();

    if ($user) {
        // 3. การตรวจสอบรหัสผ่าน 
        // เนื่องจากใน DB คุณเก็บเป็น "1234" (Plain Text) จึงต้องเช็คแบบ == 
        // หากในอนาคตเปลี่ยนไปใช้ password_hash() ให้กลับมาใช้ password_verify() ครับ
        if ($pass_input === $user['password']) {
            
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            echo json_encode([
                'status' => 'success',
                'message' => 'ยินดีต้อนรับคุณ ' . $user['full_name']
            ]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'รหัสผ่านไม่ถูกต้อง']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'ไม่พบชื่อผู้ใช้งานนี้ในระบบ']);
    }
}