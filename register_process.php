<?php
session_start();
include 'db.php'; 

// รับข้อมูลจาก Fetch API
$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    die("Error: No data received");
}

$user = mysqli_real_escape_string($conn, $data['username']);
$pass = $data['password'];
$conf = $data['confirm'];

// ตรวจสอบค่าว่าง
if (empty($user) || empty($pass) || empty($conf)) {
    die("กรุณากรอกข้อมูลให้ครบทุกช่อง");
}

if ($pass !== $conf) {
    die("รหัสผ่านไม่ตรงกัน");
}

// 1. ตรวจสอบชื่อผู้ใช้ซ้ำ (เช็คทั้งตาราง user และ users เพื่อความชัวร์)
// หมายเหตุ: โปรดดูใน phpMyAdmin ว่าตารางของคุณชื่อ user หรือ users แล้วแก้ให้ตรงกัน
$table_name = "user"; 
$checkQuery = "SELECT id FROM $table_name WHERE username = ?";
$stmtCheck = mysqli_prepare($conn, $checkQuery);

if (!$stmtCheck) {
    die("Error: Table '$table_name' not found. Please check your database.");
}

mysqli_stmt_bind_param($stmtCheck, "s", $user);
mysqli_stmt_execute($stmtCheck);
mysqli_stmt_store_result($stmtCheck);

if (mysqli_stmt_num_rows($stmtCheck) > 0) {
    die("ชื่อผู้ใช้นี้มีคนใช้แล้ว");
}
mysqli_stmt_close($stmtCheck);

// 2. เข้ารหัสรหัสผ่าน
$hashed_password = password_hash($pass, PASSWORD_DEFAULT);

// 3. บันทึกลงฐานข้อมูล
$sql = "INSERT INTO $table_name (username, password, display_name, role) VALUES (?, ?, ?, 'member')";
$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Error: SQL Prepare failed. Check columns: username, password, display_name, role");
}

mysqli_stmt_bind_param($stmt, "sss", $user, $hashed_password, $user);

if (mysqli_stmt_execute($stmt)) {
    // 4. ตั้งค่า Session และส่งผลลัพธ์
    $_SESSION['user_id'] = mysqli_insert_id($conn);
    $_SESSION['username'] = $user;
    $_SESSION['display_name'] = $user;
    echo "success";
} else {
    echo "เกิดข้อผิดพลาด: " . mysqli_error($conn);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>