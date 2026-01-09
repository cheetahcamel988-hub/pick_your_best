<?php
session_start();
include 'db.php'; 

if (!isset($_SESSION['username']) || !isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}
$game_id = intval($_GET['id']);
$username = $_SESSION['username'];
$user_res = mysqli_query($conn, "SELECT id, role FROM user WHERE username = '$username'");
$user = mysqli_fetch_assoc($user_res);
$current_user_id = $user['id'];
$is_admin = ($user['role'] === 'admin');
$game_res = mysqli_query($conn, "SELECT user_id, cover_image FROM games WHERE id = $game_id");
$game = mysqli_fetch_assoc($game_res);

if ($game && ($is_admin || $current_user_id == $game['user_id'])) {
    $choices_res = mysqli_query($conn, "SELECT image_url FROM game_choices WHERE game_id = $game_id");
    while ($choice = mysqli_fetch_assoc($choices_res)) {
        $img_path = $choice['image_url'];

        if (!filter_var($img_path, FILTER_VALIDATE_URL)) {
            $filename = basename($img_path);
            $target_file = "uploads/" . $filename;
            if (file_exists($target_file)) {
                unlink($target_file); 
            }
        }
    }

    // B. ลบรูปปกเกม (cover_image)
    if (!empty($game['cover_image']) && !filter_var($game['cover_image'], FILTER_VALIDATE_URL)) {
        $cover_filename = basename($game['cover_image']);
        $target_cover = "uploads/" . $cover_filename;
        if (file_exists($target_cover)) {
            unlink($target_cover); // สั่งลบไฟล์ปกจริง
        }
    }

    mysqli_query($conn, "DELETE FROM game_choices WHERE game_id = $game_id");
    
    mysqli_query($conn, "DELETE FROM games WHERE id = $game_id");
    
    header("Location: index.php?delete=success");
    exit();
} else {
    die("คุณไม่มีสิทธิ์ลบหัวข้อนี้ หรือไม่พบข้อมูลเกม");
}
?>