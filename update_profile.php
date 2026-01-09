<?php
session_start();
include 'db.php';

if (isset($_FILES['profile_img']) && isset($_SESSION['username'])) {
    $user = $_SESSION['username'];
    $file = $_FILES['profile_img'];

    // 1. ดึงชื่อไฟล์รูปภาพเก่าจากฐานข้อมูลมาก่อน
    $query_old = "SELECT profile_img FROM user WHERE username = ?";
    $stmt_old = mysqli_prepare($conn, $query_old);
    mysqli_stmt_bind_param($stmt_old, "s", $user);
    mysqli_stmt_execute($stmt_old);
    $result_old = mysqli_stmt_get_result($stmt_old);
    $row_old = mysqli_fetch_assoc($result_old);
    $oldFileName = $row_old['profile_img'] ?? '';

    // 2. ตั้งชื่อไฟล์ใหม่
    $fileName = time() . '_' . $file['name'];
    $fileTmpName = $file['tmp_name'];
    $uploadDir = 'uploads/';

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $fileDestination = $uploadDir . $fileName;
    if (move_uploaded_file($fileTmpName, $fileDestination)) {

        if (!empty($oldFileName)) {
            $oldFilePath = $uploadDir . $oldFileName;
            if (file_exists($oldFilePath) && is_file($oldFilePath)) {
                unlink($oldFilePath); // ลบไฟล์เก่าทิ้งทันที
            }
        }

        // 4. อัปเดตชื่อไฟล์ใหม่ลงในฐานข้อมูล
        $sql = "UPDATE user SET profile_img = ? WHERE username = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ss", $fileName, $user);

        if (mysqli_stmt_execute($stmt)) {
            header("Location: confirm.php?success=1");
            exit;
        } else {
            header("Location: confirm.php?error=db_update_failed");
            exit;
        }
    } else {
        header("Location: confirm.php?error=move_file_failed");
        exit;
    }
} else {
    // ถ้าไม่มีไฟล์หรือไม่ได้ Login
    header("Location: login.php");
    exit;
}
