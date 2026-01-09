<?php
session_start();
include '../db.php';

if (!isset($_SESSION['username'])) {
    die("error_auth");
}

// 1. เตรียมข้อมูลพื้นฐาน
$title = $_POST['title'] ?? 'Untitled Game';
$description = $_POST['description'] ?? '';
$category = $_POST['category'] ?? 'other';
$visibility = $_POST['visibility'] ?? 'public';
$user_id = 0;

$user_query = mysqli_query($conn, "SELECT id FROM user WHERE username = '" . $_SESSION['username'] . "'");
if ($row = mysqli_fetch_assoc($user_query)) {
    $user_id = $row['id'];
}

// 2. จัดการรูปภาพหน้าปก (Cover)
$cover_path = "";
if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] == 0) {
    $ext = pathinfo($_FILES['cover_image']['name'], PATHINFO_EXTENSION);
    $filename = time() . "_" . uniqid() . "." . $ext;
    $target = "../uploads/" . $filename;
    if (move_uploaded_file($_FILES['cover_image']['tmp_name'], $target)) {
        $cover_path = "uploads/" . $filename;
    }
}

$sql = "INSERT INTO games (user_id, title, description, cover_image, category, visibility) VALUES (?, ?, ?, ?, ?, ?)";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "isssss", $user_id, $title, $description, $cover_path, $category, $visibility);
if (mysqli_stmt_execute($stmt)) {
    $game_id = mysqli_insert_id($conn);

    $names = $_POST['choice_names'] ?? [];
    $types = $_POST['choice_types'] ?? []; // รับค่าประเภทจาก script.js
    $video_urls = $_POST['choice_videos'] ?? []; // รับลิงก์ YouTube
    $image_files = $_FILES['choice_images'] ?? null;

    $img_count = 0;
    $vid_count = 0;

    for ($i = 0; $i < count($types); $i++) {
        $c_name = $names[$i] ?? 'Choice ' . ($i + 1);
        $c_type = $types[$i];
        $final_url = "";

        if ($c_type === 'image' && isset($image_files['name'][$img_count])) {
            // กรณีเป็นรูปภาพ
            if ($image_files['error'][$img_count] === 0) {
                $ext = pathinfo($image_files['name'][$img_count], PATHINFO_EXTENSION);
                $new_filename = time() . "_choice_" . uniqid() . "." . $ext;
                $target_path = "../uploads/" . $new_filename;

                if (move_uploaded_file($image_files['tmp_name'][$img_count], $target_path)) {
                    $final_url = "uploads/" . $new_filename;
                }
            }
            $img_count++;
        } elseif ($c_type === 'video') {
            // กรณีเป็นวิดีโอ (ดึงจากอาเรย์ choice_videos)
            $final_url = $video_urls[$vid_count] ?? "";
            $vid_count++;
        }

        // บันทึกลงตาราง game_choices (ตรวจสอบว่ามีคอลัมน์ win_count, total_appearances ใน DB หรือยัง)
        if (!empty($final_url)) {
            // เพิ่มคอลัมน์ seen เข้าไปเพื่อให้ตรงกับโครงสร้าง Database ของคุณ
            $sql_choice = "INSERT INTO game_choices (game_id, name, type, image_url, win_count, total_appearances, seen) VALUES (?, ?, ?, ?, 0, 0, 0)";
            $stmt_choice = mysqli_prepare($conn, $sql_choice);
            mysqli_stmt_bind_param($stmt_choice, "isss", $game_id, $c_name, $c_type, $final_url);
            mysqli_stmt_execute($stmt_choice);
            mysqli_stmt_close($stmt_choice);
        }
    }
    echo "success";
} else {
    echo "error: " . mysqli_error($conn);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
error_reporting(E_ALL);
ini_set('display_errors', 1);
