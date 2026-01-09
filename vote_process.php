<?php
$conn = new mysqli("localhost", "root", "", "pick_your_best");

// รับค่าจาก URL (GET)
$winner_id = isset($_GET['winner_id']) ? intval($_GET['winner_id']) : 0;
$loser_id = isset($_GET['loser_id']) ? intval($_GET['loser_id']) : 0;
$game_id = isset($_GET['game_id']) ? intval($_GET['game_id']) : 0;

if ($winner_id > 0 && $loser_id > 0) {
    $conn->query("UPDATE game_choices SET win_count = win_count + 1, total_appearances = total_appearances + 1 WHERE id = $winner_id");
    $conn->query("UPDATE game_choices SET total_appearances = total_appearances + 1 WHERE id = $loser_id");
    
    echo "success";
} else {
    echo "error: missing data";
}
?>