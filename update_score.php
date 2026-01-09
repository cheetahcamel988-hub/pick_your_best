<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $winner_id = $_POST['winner_id']; 
    $loser_id = $_POST['loser_id'];   

    $sql_win = "UPDATE game_choices SET win_count = win_count + 1, total_appearances = total_appearances + 1 WHERE id = ?";
    $stmt1 = $conn->prepare($sql_win);
    $stmt1->bind_param("i", $winner_id);
    $stmt1->execute();
    $sql_loss = "UPDATE game_choices SET total_appearances = total_appearances + 1 WHERE id = ?";
    $stmt2 = $conn->prepare($sql_loss);
    $stmt2->bind_param("i", $loser_id);
    $stmt2->execute();

    echo json_encode(['status' => 'success']);
}
?>