<?php
session_start(); 
include 'db.php';

// รับข้อมูลจาก JavaScript (กรณีส่งมาเป็น JSON)
$data = json_decode(file_get_contents('php://input'), true);

// ตรวจสอบว่ามีข้อมูลส่งมาไหม ถ้าไม่มีให้ลองรับแบบ $_POST ปกติ
$user = mysqli_real_escape_string($conn, $data['username'] ?? ($_POST['username'] ?? ''));
$pass = $data['password'] ?? ($_POST['password'] ?? '');

if (empty($user) || empty($pass)) {
    echo "กรุณากรอกข้อมูลให้ครบ";
    exit;
}

// 1. ค้นหาชื่อผู้ใช้ในฐานข้อมูล
$sql = "SELECT * FROM user WHERE username = '$user'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) === 1) {
    $row = mysqli_fetch_assoc($result);
    
    // 2. ตรวจสอบรหัสผ่านที่ Hashed ไว้ (ใช้ $pass ให้ตรงกับด้านบน)
    if (password_verify($pass, $row['password'])) {
        
        // 3. ถ้าถูกต้อง ให้เก็บข้อมูลลงใน Session
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['role'] = $row['role']; // เก็บสิทธิ์ admin/member

        // ส่งค่า success กลับไปให้ JavaScript จัดการต่อ (เช่นสั่ง window.location)
        echo "success";
        exit;
    } else {
        echo "รหัสผ่านไม่ถูกต้อง";
    }
} else {
    echo "ไม่พบชื่อผู้ใช้นี้ในระบบ";
}
// --- ลบโค้ดส่วนที่เกินมาด้านล่างออกทั้งหมด ---
?>