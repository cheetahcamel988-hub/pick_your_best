<?php
session_start();
include 'db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['username'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}
$user = $_SESSION['username']; 
$type = $_POST['type'] ?? '';
$value = $_POST['value'] ?? ''; 

if ($type === 'display_name') {
    $sql = "UPDATE user SET username = ?, display_name = ? WHERE username = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sss", $value, $value, $user);

    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['username'] = $value; 
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => mysqli_error($conn)]);
    }
} 
else if ($type === 'password') {
    $hashed_password = password_hash($value, PASSWORD_DEFAULT);
    $sql = "UPDATE user SET password = ? WHERE username = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $hashed_password, $user);

    if (mysqli_stmt_execute($stmt)) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => mysqli_error($conn)]);
    }
}
?>