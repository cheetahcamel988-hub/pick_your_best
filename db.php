<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "pick_your_best"; // ต้องตรงกับชื่อใน phpMyAdmin เป๊ะๆ

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
// ตั้งค่าให้รองรับภาษาไทย
mysqli_set_charset($conn, "utf8mb4");
?>