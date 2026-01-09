<?php
include 'db_connect.php'; // ไฟล์เชื่อมต่อฐานข้อมูล
$game_id = isset($_GET['game_id']) ? intval($_GET['game_id']) : 0;

// ดึงข้อมูลเกมเพื่อแสดงหัวข้อ
$res = $conn->query("SELECT title FROM games WHERE id = $game_id");
$game = $res->fetch_assoc();

// นับจำนวนตัวเลือกทั้งหมดที่มีในเกมนี้
$count_res = $conn->query("SELECT COUNT(*) as total FROM game_choices WHERE game_id = $game_id");
$total_choices = $count_res->fetch_assoc()['total'];

// รายการจำนวนที่สามารถเลือกได้ (ต้องไม่เกินจำนวนที่มีจริง)
$options = [4, 8, 16, 32, 64, 128];
?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <style>
        body {
            background: #0d0d0d;
            color: white;
            font-family: sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }

        .setup-box {
            background: #161616;
            padding: 40px;
            border-radius: 10px;
            text-align: center;
            width: 400px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.5);
        }

        h2 {
            margin-bottom: 20px;
        }

        select {
            width: 100%;
            padding: 12px;
            background: #222;
            color: white;
            border: 1px solid #333;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 18px;
        }

        button {
            background: #e50914;
            color: white;
            border: none;
            padding: 12px 40px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            font-size: 16px;
            width: 100%;
        }

        button:hover {
            background: #ff0a16;
        }
    </style>
</head>

<body>
    <div class="setup-box">
        <h2>No. of Choices</h2>
        <form action="play_game.php" method="GET">
            <input type="hidden" name="game_id" value="<?php echo $game_id; ?>">
            <select name="limit">
                <?php foreach ($options as $opt): ?>
                    <?php if ($opt <= $total_choices): ?>
                        <option value="<?php echo $opt; ?>"><?php echo $opt; ?></option>
                    <?php endif; ?>
                <?php endforeach; ?>
                <option value="<?php echo $total_choices; ?>">All (<?php echo $total_choices; ?>)</option>
            </select>
            <button type="submit">Start</button>
        </form>
    </div>
</body>

</html>