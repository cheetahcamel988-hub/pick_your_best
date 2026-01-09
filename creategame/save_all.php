<?php
session_start();
include 'db.php'; // ตรวจสอบว่าในไฟล์นี้มี $conn

// รับค่าจาก FormData
$title = $_POST['title'] ?? 'Untitled';
$desc = $_POST['desc'] ?? '';
$cat = $_POST['cat'] ?? 'other';
$vis = $_POST['vis'] ?? 'public';
$user_id = $_SESSION['user_id'] ?? 1; // ใช้ ID จากระบบ Login

// 1. จัดการรูปปก
$cover_path = 'uploads/default.jpg';
if(isset($_FILES['cover'])) {
    $name = time().'_cover_'.$_FILES['cover']['name'];
    if(move_uploaded_file($_FILES['cover']['tmp_name'], '../uploads/'.$name)) {
        $cover_path = 'uploads/'.$name;
    }
}

// 2. บันทึกลงตาราง games
$sql = "INSERT INTO games (user_id, title, description, cover_image, category, visibility) VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("isssss", $user_id, $title, $desc, $cover_path, $cat, $vis);
$stmt->execute();
$game_id = $conn->insert_id;

// 3. บันทึก Choices
$count = $_POST['choice_count'] ?? 0;
for($i=0; $i<$count; $i++) {
    $c_title = $_POST["choice_title_$i"] ?? "Item $i";
    if(isset($_FILES["choice_img_$i"])) {
        $img_name = time().'_choice_'.$i.'_'.$_FILES["choice_img_$i"]['name'];
        if(move_uploaded_file($_FILES["choice_img_$i"]['tmp_name'], '../uploads/'.$img_name)) {
            $img_path = 'uploads/'.$img_name;
            
            $sql_c = "INSERT INTO game_choices (game_id, item_name, image_url) VALUES (?, ?, ?)";
            $stmt_c = $conn->prepare($sql_c);
            $stmt_c->bind_param("iss", $game_id, $c_title, $img_path);
            $stmt_c->execute();
        }
    }
}

echo "success";
?>