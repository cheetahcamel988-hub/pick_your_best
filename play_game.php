<?php
session_start();
$conn = new mysqli("localhost", "root", "", "pick_your_best");
$game_id = isset($_GET['game_id']) ? intval($_GET['game_id']) : 0;
$limit = isset($_GET['limit']) ? intval($_GET['limit']) : 0; 
if ($game_id > 0) {
    $conn->query("UPDATE games SET plays = plays + 1 WHERE id = $game_id");
}
$game_res = $conn->query("SELECT title FROM games WHERE id = $game_id");
$game = $game_res->fetch_assoc();
$sql = "SELECT id, image_url, name FROM game_choices WHERE game_id = $game_id";
if ($limit > 0) {
    $sql .= " ORDER BY RAND() LIMIT $limit";
} else {
    $sql .= " ORDER BY RAND()";
}
$all_res = $conn->query($sql);
$all_choices = [];
while ($row = $all_res->fetch_assoc()) {
    $all_choices[] = $row;
}

if (count($all_choices) < 2) {
    die("ต้องมีข้อมูลอย่างน้อย 2 รายการเพื่อเริ่มเกม");
}
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tournament - <?php echo htmlspecialchars($game['title']); ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap');

        body {
            background: #0d0d0d;
            color: white;
            font-family: 'Inter', sans-serif;
            margin: 0;
            overflow: hidden;
        }

        .top-nav {
            padding: 20px 40px;
            display: flex;
            justify-content: flex-start;
        }

        .exit-btn {
            background: rgba(255, 255, 255, 0.1);
            color: #eee;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 50px;
            font-size: 14px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            gap: 8px;
            transition: 0.3s;
        }

        .exit-btn:hover {
            background: rgba(255, 59, 48, 0.2);
            color: #ff3b30;
            border-color: rgba(255, 59, 48, 0.3);
        }

        .game-header {
            text-align: center;
            margin-bottom: 20px;
        }

        .game-header h2 {
            font-size: 2rem;
            font-weight: 900;
            background: linear-gradient(to bottom, #fff, #888);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-transform: uppercase;
            margin: 10px 0;
        }

        .vs-container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 65vh;
            gap: 40px;
            padding: 0 50px;
            transition: opacity 0.3s ease;
        }

        .choice-card {
            width: 45%;
            max-width: 750px;
            text-align: center;
            cursor: pointer;
            transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        /* แก้ไขส่วนการแสดงผล Media ให้รองรับทั้งรูปและวิดีโอ */
        .vs-media-wrapper {
            width: 100%;
            aspect-ratio: 16/9;
            border-radius: 20px;
            overflow: hidden;
            border: 4px solid #222;
            background: #000;
            position: relative;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
        }

        .vs-media-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            /* รูปภาพไม่เบี้ยว ไม่โดนตัด */
            background: #111;
        }

        .vs-media-wrapper iframe {
            width: 100%;
            height: 100%;
            border: none;
        }

        .choice-card:hover {
            transform: translateY(-15px);
        }

        .choice-card:hover .vs-media-wrapper {
            border-color: #ff4b2b;
        }

        .vs-text {
            font-size: 80px;
            font-weight: 900;
            color: #ff4b2b;
            font-style: italic;
            text-shadow: 0 0 20px rgba(255, 75, 43, 0.5);
        }

        .btn-vote {
            background: #ff4b2b;
            color: white;
            border: none;
            padding: 18px;
            width: 100%;
            margin-top: 20px;
            border-radius: 12px;
            font-weight: 800;
            font-size: 20px;
            cursor: pointer;
        }

        .choice-card:last-child .btn-vote {
            background: #00a2ff;
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            z-index: 9999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.95);
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: #161616;
            padding: 40px;
            border-radius: 24px;
            width: 90%;
            max-width: 550px;
            text-align: center;
            border: 1px solid #333;
            position: relative;
        }

        .winner-card {
            background: #222;
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 25px;
            border: 1px solid #444;
        }

        .final-vs-container {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            margin-bottom: 15px;
        }

        .final-img-box {
            width: 45%;
            aspect-ratio: 1/1;
            border-radius: 12px;
            overflow: hidden;
            border: 2px solid #333;
            position: relative;
        }

        .final-img-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .winner-name-text {
            font-size: 28px;
            font-weight: 900;
            color: white;
            margin-top: 15px;
        }

        .share-box {
            display: flex;
            gap: 10px;
            background: #000;
            padding: 5px;
            border-radius: 10px;
            border: 1px solid #333;
        }

        #share-url {
            flex-grow: 1;
            background: transparent;
            border: none;
            color: #888;
            padding: 10px;
            outline: none;
        }

        .copy-btn {
            background: #ff4b2b;
            border: none;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
        }
    </style>
</head>

<body>
    <nav class="top-nav"><a href="index.php" class="exit-btn"><i class="fas fa-sign-out-alt"></i> EXIT GAME</a></nav>
    <div class="game-header">
        <h2><?php echo htmlspecialchars($game['title']); ?></h2>
    </div>

    <div class="vs-container" id="vs-display">
        <div class="choice-card" onclick="vote(0)">
            <div class="vs-media-wrapper" id="media-container-0"></div>
            <button class="btn-vote" id="name0">Loading...</button>
        </div>

        <div class="vs-text">VS</div>

        <div class="choice-card" onclick="vote(1)">
            <div class="vs-media-wrapper" id="media-container-1"></div>
            <button class="btn-vote" id="name1">Loading...</button>
        </div>
    </div>

    <div id="winner-modal" class="modal">
        <div class="modal-content">
            <div class="winner-card">
                <div class="final-vs-container">
                    <div class="final-img-box" id="winner-media-final"></div>
                </div>
                <div class="winner-name-text" id="winner-name">Winner!</div>
            </div>
            <div class="share-box">
                <input type="text" id="share-url" readonly>
                <button class="copy-btn" onclick="copyLink()">Copy</button>
            </div>
            <br>
            <button class="exit-btn" style="margin:auto" onclick="location.href='index.php'">BACK TO HOME</button>
        </div>
    </div>

    <script>
        let pool = <?php echo json_encode($all_choices); ?>;
        let winnersOfRound = [];
        let currentPair = [];

        // ฟังก์ชันดึง ID จากลิงก์ YouTube
        function getYTId(url) {
            const m = url.match(/(?:youtu\.be\/|youtube\.com\/(?:embed\/|v\/|watch\?v=|watch\?.+&v=))([^"&?\/\s]{11})/);
            return (m) ? m[1] : null;
        }

        // ฟังก์ชันสำหรับแสดงผล Media (เลือกรูปหรือวิดีโออัตโนมัติ)
        function renderContent(targetDivId, url, isFinal = false) {
            const container = document.getElementById(targetDivId);
            const ytId = getYTId(url);

            if (ytId) {
                // กรณีเป็นวิดีโอ
                container.innerHTML = `<iframe src="https://www.youtube.com/embed/${ytId}?autoplay=1&mute=1&modestbranding=1" allow="autoplay; encrypted-media"></iframe>`;
            } else {
                // กรณีเป็นรูปภาพ (ใช้ contain เพื่อไม่ให้รูปเบี้ยว)
                container.innerHTML = `<img src="${url}" style="object-fit: ${isFinal ? 'cover' : 'contain'};">`;
            }
        }

        function initGame() {
        nextMatch();
        }

        function nextMatch() {
            const container = document.getElementById('vs-display');

            if (pool.length < 2 && winnersOfRound.length > 0) {
                if (pool.length === 1) winnersOfRound.push(pool[0]);
                pool = [...winnersOfRound];
                winnersOfRound = [];
                pool.sort(() => Math.random() - 0.5);
            }

            currentPair = [pool.shift(), pool.shift()];

            container.style.opacity = '0';
            setTimeout(() => {
                renderContent('media-container-0', currentPair[0].image_url);
                document.getElementById('name0').innerText = currentPair[0].name || 'No Name';

                renderContent('media-container-1', currentPair[1].image_url);
                document.getElementById('name1').innerText = currentPair[1].name || 'No Name';

                container.style.opacity = '1';
                container.style.pointerEvents = 'auto';
            }, 300);
        }

        function vote(index) {
            const container = document.getElementById('vs-display');
            container.style.pointerEvents = 'none';

            const winner = currentPair[index];
            const loser = currentPair[index === 0 ? 1 : 0]; 

            
            fetch(`vote_process.php?winner_id=${winner.id}&loser_id=${loser.id}&game_id=<?php echo $game_id; ?>`)
            .then(response => response.text())
            .then(data => {
                console.log("Vote result:", data);
            });

            if (pool.length === 0 && winnersOfRound.length === 0) {
                showFinalResult(winner);
            } else {
                winnersOfRound.push(winner);
                nextMatch();
            }
        }

        function showFinalResult(winner) {
            renderContent('winner-media-final', winner.image_url, true);
            document.getElementById('winner-name').innerText = winner.name || 'Winner';
            document.getElementById('share-url').value = window.location.href;
            document.getElementById('winner-modal').style.display = 'flex';
        }

        function copyLink() {
            const el = document.getElementById('share-url');
            el.select();
            document.execCommand('copy');
            alert('คัดลอกลิงก์ผลลัพธ์แล้ว!');
        }

        window.onload = initGame;
    </script>
</body>

</html>