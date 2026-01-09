<?php
session_start();
$conn = new mysqli("localhost", "root", "", "pick_your_best");

$game_id = isset($_GET['game_id']) ? intval($_GET['game_id']) : 0;

// --- ส่วนที่เพิ่มใหม่: ระบบแบ่งหน้า (Pagination) ---
$items_per_page = 10; // กำหนดจำนวนรายการต่อหน้า (เช่น 10 รายการ)
$current_page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($current_page - 1) * $items_per_page;

// นับจำนวนรายการทั้งหมดเพื่อหาจำนวนหน้า
$total_res = $conn->query("SELECT COUNT(*) as total FROM game_choices WHERE game_id = $game_id");
$total_items = $total_res->fetch_assoc()['total'] ?? 0;
$total_pages = ceil($total_items / $items_per_page);
// ------------------------------------------

$game_res = $conn->query("SELECT title FROM games WHERE id = $game_id");
$game_data = $game_res->fetch_assoc();

// แก้ไข SQL ให้มี LIMIT และ OFFSET
$sql = "SELECT *, 
        (CASE WHEN total_appearances > 0 THEN (win_count / total_appearances) * 100 ELSE 0 END) as win_ratio
        FROM game_choices 
        WHERE game_id = $game_id 
        ORDER BY win_ratio DESC, win_count DESC, id ASC
        LIMIT $items_per_page OFFSET $offset";
$result = $conn->query($sql);

// ฟังก์ชันอื่นๆ คงเดิม...
function is_youtube($url)
{
    return (preg_match('/youtube\.com|youtu\.be/i', $url));
}
function get_yt_thumb($url)
{
    $pattern = '/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i';
    if (preg_match($pattern, $url, $matches)) {
        return "https://img.youtube.com/vi/{$matches[1]}/mqdefault.jpg";
    }
    return $url;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Ranking - <?php echo htmlspecialchars($game_data['title'] ?? 'Game'); ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: #0d0d0d;
            color: white;
            font-family: 'Inter', sans-serif;
            margin: 0;
        }

        .container {
            max-width: 800px;
            margin: 50px auto;
            background: #1a1a1a;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
        }

        .play-action-btn {
            background: linear-gradient(135deg, #00a2ff 0%, #00ff88 100%);
            color: white;
            border: none;
            padding: 14px 35px;
            border-radius: 30px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            margin-bottom: 20px;
        }

        .play-action-btn:hover {
            transform: scale(1.05);
            filter: brightness(1.1);
        }

        .rank-item {
            display: flex;
            align-items: center;
            padding: 15px;
            border-bottom: 1px solid #333;
            gap: 20px;
        }

        /* สไตล์สื่อ (วิดีโอ/รูปภาพ) */
        .rank-media-wrapper {
            position: relative;
            width: 100px;
            height: 75px;
            flex-shrink: 0;
        }

        .rank-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #444;
            background: #000;
        }

        /* ป้าย VIDEO สีแดง */
        .badge-video {
            position: absolute;
            top: 4px;
            left: 4px;
            background: #ff0000;
            color: white;
            font-size: 10px;
            padding: 2px 5px;
            border-radius: 3px;
            font-weight: bold;
            z-index: 5;
        }

        .progress-container {
            flex-grow: 1;
        }

        .bar {
            background: #333;
            height: 10px;
            border-radius: 5px;
            margin-top: 8px;
            overflow: hidden;
        }

        .fill {
            background: linear-gradient(90deg, #00a2ff, #00ff88);
            height: 100%;
            transition: width 1s ease;
        }

        .back-btn {
            display: inline-block;
            margin-bottom: 20px;
            color: #aaa;
            text-decoration: none;
            font-size: 14px;
        }

        .header-box {
            text-align: center;
            margin-bottom: 30px;
        }

        /* เพิ่มเติมจาก style เดิม */
        .pagination {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 30px;
            padding-bottom: 20px;
        }

        .page-link {
            padding: 8px 16px;
            background: #262626;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            transition: 0.3s;
            border: 1px solid #333;
        }

        .page-link:hover {
            background: #444;
        }

        .page-link.active {
            background: #00a2ff;
            border-color: #00a2ff;
        }
    </style>
</head>

<body>
    <div class="container">
        <a href="index.php" class="back-btn">← Back to Home</a>
        <div class="header-box">
            <h1><?php echo htmlspecialchars($game_data['title'] ?? 'Rankings'); ?></h1>

            <a href="javascript:void(0)" class="play-action-btn" onclick="openSetupModal()">
                <i class="fas fa-play"></i> Play This Game
            </a>
        </div>

        <?php
        $rank = $offset + 1; // กำหนดลำดับเริ่มต้นตามหน้าปัจจุบัน
        if ($result->num_rows > 0):
            while ($row = $result->fetch_assoc()):
        ?>
                <div class="rank-item">
                    <div style="font-size: 18px; font-weight: bold; width: 35px; color: <?php echo ($rank <= 3) ? '#00ff88' : '#666'; ?>">
                        #<?php echo $rank++; ?>
                    </div>

                    <div class="rank-media-wrapper">
                        <?php if (is_youtube($row['image_url'])): ?>
                            <span class="badge-video">Video</span>
                            <img src="<?php echo htmlspecialchars(get_yt_thumb($row['image_url'])); ?>" class="rank-img">
                        <?php else: ?>
                            <img src="<?php echo htmlspecialchars($row['image_url']); ?>" class="rank-img">
                        <?php endif; ?>
                    </div>

                    <div class="progress-container">
                        <div style="display: flex; justify-content: space-between; font-size: 14px;">
                            <span style="font-weight: bold;"><?php echo htmlspecialchars($row['name'] ?? 'Choice'); ?></span>
                            <span style="color: #00ff88; font-weight: bold;"><?php echo number_format($row['win_ratio'], 1); ?>%</span>
                        </div>
                        <div class="bar">
                            <div class="fill" style="width: <?php echo $row['win_ratio']; ?>%"></div>
                        </div>
                        <div style="font-size: 11px; color: #666; margin-top: 4px;">
                            Wins: <?php echo $row['win_count']; ?> | Seen: <?php echo $row['total_appearances']; ?>
                        </div>
                    </div>
                </div>
        <?php
            endwhile;
        else:
            echo "<p style='text-align:center; color:#666;'>No data found for this game.</p>";
        endif;
        ?>
        <?php if ($total_pages > 1): ?>
            <div class="pagination">
                <?php if ($current_page > 1): ?>
                    <a href="?game_id=<?php echo $game_id; ?>&page=<?php echo $current_page - 1; ?>" class="page-link">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <a href="?game_id=<?php echo $game_id; ?>&page=<?php echo $i; ?>"
                        class="page-link <?php echo ($i == $current_page) ? 'active' : ''; ?>">
                        <?php echo $i; ?>
                    </a>
                <?php endfor; ?>

                <?php if ($current_page < $total_pages): ?>
                    <a href="?game_id=<?php echo $game_id; ?>&page=<?php echo $current_page + 1; ?>" class="page-link">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        <div id="setupModal" style="display:none; position:fixed; z-index:9999; left:0; top:0; width:100%; height:100%; background:rgba(0,0,0,0.85); align-items:center; justify-content:center; backdrop-filter: blur(5px);">
            <div style="background:#1a1a1a; padding:35px; border-radius:20px; width:90%; max-width:400px; text-align:center; border:1px solid #333; box-shadow: 0 20px 50px rgba(0,0,0,0.5);">
                <h2 style="margin-top:0; color:#fff; font-size: 24px; font-family: 'Inter', sans-serif;">จำนวนตัวเลือก</h2>
                <p style="color:#aaa; margin-bottom:25px; font-size: 14px;">เลือกจำนวนที่ต้องการเล่น</p>

                <form action="play_game.php" method="GET">
                    <input type="hidden" name="game_id" value="<?php echo $game_id; ?>">

                    <select name="limit" style="width:100%; padding:15px; background:#262626; color:white; border:1px solid #444; border-radius:12px; font-size:18px; margin-bottom:25px; outline:none; cursor:pointer; text-align: center;">
                        <?php
                        // 1. นับจำนวนตัวเลือกทั้งหมดที่มีจริงในฐานข้อมูลของเกมนี้
                        $count_res = $conn->query("SELECT COUNT(*) as total FROM game_choices WHERE game_id = $game_id");
                        $total_items = $count_res->fetch_assoc()['total'] ?? 0;

                        // 2. วนลูปสร้างตัวเลือก 2, 4, 6, 8, 10... ตามจำนวนที่มีอยู่จริง
                        for ($i = 2; $i <= $total_items; $i += 2) {
                            echo "<option value='$i'>$i</option>";
                        }

                        // 3. เพิ่มตัวเลือก "All" สำหรับดึงข้อมูลทั้งหมด
                        if ($total_items > 0) {
                            // ตรวจสอบว่าถ้าจำนวนทั้งหมดไม่ใช่เลขคู่ที่เพิ่งแสดงไป ให้เพิ่มตัวเลือกนี้เข้าไปด้วย
                            echo "<option value='$total_items'>All ($total_items)</option>";
                        }

                        if ($total_items < 2) {
                            echo "<option value='0'>Not enough items to play</option>";
                        }
                        ?>
                    </select>

                    <button type="submit" <?php echo ($total_items < 2) ? 'disabled style="opacity:0.5; cursor:not-allowed;"' : ''; ?>
                        style="width:100%; background:linear-gradient(135deg, #00a2ff 0%, #d10000 100%); color:white; border:none; padding:16px; border-radius:12px; font-size:18px; font-weight:bold; cursor:pointer; transition:0.3s; box-shadow: 0 4px 15px rgba(209, 0, 0, 0.3);">
                        Start
                    </button>

                    <div onclick="closeSetupModal()" style="color:#666; margin-top:20px; cursor:pointer; font-size:14px; transition: 0.2s;" onmouseover="this.style.color='#999'" onmouseout="this.style.color='#666'">
                        Cancel
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openSetupModal() {
            document.getElementById('setupModal').style.display = 'flex';
        }

        function closeSetupModal() {
            document.getElementById('setupModal').style.display = 'none';
        }

        window.onclick = function(event) {
            let modal = document.getElementById('setupModal');
            if (event.target == modal) {
                closeSetupModal();
            }
        }
    </script>
</body>

</html>