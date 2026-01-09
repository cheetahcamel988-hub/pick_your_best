<?php
header('Content-Type: application/json; charset=utf-8');
$conn = new mysqli("localhost", "root", "", "pick_your_best");

// ตรวจสอบการเชื่อมต่อ DB
if ($conn->connect_error) {
    die(json_encode(["error" => "Database Connection Failed"]));
}

$game_id = isset($_GET['game_id']) ? intval($_GET['game_id']) : 0;

// แก้ไข SQL: เอา choice_name ออก เพราะใน DB มีแค่ name
$sql = "SELECT id, image_url, name FROM game_choices WHERE game_id = $game_id ORDER BY RAND() LIMIT 2";
$choices_res = $conn->query($sql);

$new_pair = [];
if ($choices_res) {
    while($c = $choices_res->fetch_assoc()) {
        $new_pair[] = $c;
        // อัปเดตยอดการมองเห็น
        $conn->query("UPDATE game_choices SET total_appearances = total_appearances + 1 WHERE id = ".$c['id']);
    }
}

echo json_encode($new_pair);
exit;
?>