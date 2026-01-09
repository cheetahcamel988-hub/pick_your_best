<?php
$conn = new mysqli("localhost", "root", "", "pick_your_best");

// 1. ดึงรายชื่อไฟล์รูปภาพทั้งหมดจากฐานข้อมูลมาพักไว้ใน Array
$db_images = [];

// ดึงจากตาราง games (รูปปก)
$res1 = $conn->query("SELECT cover_image FROM games");
while($row = $res1->fetch_assoc()) {
    if(!empty($row['cover_image'])) $db_images[] = basename($row['cover_image']);
}

// ดึงจากตาราง game_choices (รูปตัวเลือก)
$res2 = $conn->query("SELECT image_url FROM game_choices");
while($row = $res2->fetch_assoc()) {
    // แยกเฉพาะชื่อไฟล์ออกมาเผื่อเป็น path เต็ม
    if(!empty($row['image_url'])) $db_images[] = basename($row['image_url']);
}

// ดึงจากตาราง user (รูปโปรไฟล์)
$res3 = $conn->query("SELECT profile_img FROM user");
while($row = $res3->fetch_assoc()) {
    if(!empty($row['profile_img'])) $db_images[] = basename($row['profile_img']);
}

// 2. สแกนไฟล์จริงๆ ที่อยู่ในโฟลเดอร์ uploads
$directory = "uploads/";
$files_in_folder = array_diff(scandir($directory), array('..', '.'));

$deleted_count = 0;

foreach ($files_in_folder as $file) {
    // ถ้าไฟล์ในโฟลเดอร์ "ไม่อยู่ใน" รายชื่อไฟล์ที่ดึงมาจากฐานข้อมูล
    if (!in_array($file, $db_images)) {
        $full_path = $directory . $file;
        if (is_file($full_path)) {
            unlink($full_path); // สั่งลบไฟล์จริง
            echo "ลบไฟล์ขยะ: $file <br>";
            $deleted_count++;
        }
    }
}

echo "--- ลบเสร็จสิ้นทั้งหมด $deleted_count ไฟล์ ---";
?>