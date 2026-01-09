<?php
session_start();
$conn = new mysqli("localhost", "root", "", "pick_your_best");

$cat = isset($_GET['category']) ? $_GET['category'] : 'all';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'latest';
$search = isset($_GET['search']) ? $_GET['search'] : '';

$userData = null;
if (isset($_SESSION['username'])) {
    $session_user = $_SESSION['username'];
    $query = "SELECT id, username, profile_img, display_name, role FROM user WHERE username = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "s", $session_user);
    mysqli_stmt_execute($stmt);
    $userData = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

$where_clauses = [];

if ($userData) {
    $uid = intval($userData['id']);
    $role = $userData['role'] ?? 'member';
    
    if ($role !== 'admin') {
        $where_clauses[] = "(games.visibility = 'public' OR (games.visibility = 'private' AND games.user_id = $uid))";
    }
} else {
    $where_clauses[] = "games.visibility = 'public'";
}

if ($cat !== 'all') {
    $where_clauses[] = "games.category = '" . $conn->real_escape_string($cat) . "'";
}

if (!empty($search)) {
    $s = $conn->real_escape_string($search);
    $where_clauses[] = "(games.title LIKE '%$s%' OR games.description LIKE '%$s%')";
}

$where_final = (count($where_clauses) > 0) ? implode(" AND ", $where_clauses) : "1=1";

$order = "games.created_at DESC";
if ($sort === 'popular') {
    $order = "games.plays DESC";
}

$sql_games = "SELECT games.*, user.display_name as creator_name, user.profile_img as creator_img,
            (SELECT COUNT(*) FROM game_choices WHERE game_id = games.id) as total_choices 
            FROM games 
            LEFT JOIN user ON games.user_id = user.id 
            WHERE $where_final
            ORDER BY $order";

$games_result = $conn->query($sql_games);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pick Your Best</title>
    <link rel="stylesheet" href="project2.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <header>
        <div class="logo" onclick="window.location.href='index.php'" style="cursor:pointer;">Pick Your Best</div>
        <div class="header-right">
            <?php if ($userData): ?>
            <div class="user-stack">
                <button class="header button create-btn"
                    onclick="window.location.href='creategame/cover.php'">Create</button>
                <div class="profile-gate" onclick="window.location.href='confirm.php'">
                    <div class="avatar-box">
                        <?php
                            $profile_pic = (!empty($userData['profile_img']) && file_exists('uploads/' . $userData['profile_img']))
                                ? 'uploads/' . $userData['profile_img']
                                : 'https://ui-avatars.com/api/?name=' . urlencode($userData['username']) . '&background=00a2ff&color=fff';
                            ?>
                        <img src="<?php echo $profile_pic; ?>" alt="User">
                    </div>
                    <span class="profile-name">
                        <?php echo htmlspecialchars($userData['display_name'] ?? $userData['username']); ?>
                    </span>
                </div>
                <a href="logout.php" class="logout-minimal-btn" title="Logout">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                        <polyline points="16 17 21 12 16 7" />
                        <line x1="21" y1="12" x2="9" y2="12" />
                    </svg>
                </a>
            </div>
            <?php else: ?>
            <div class="auth-stack">
                <button class="header button" onclick="checkLoginBeforeCreate()">Create</button>
                <button class="header button" onclick="window.location.href='login.php'">Login</button>
                <button class="header button" onclick="window.location.href='regian.php'">Sign in</button>
            </div>
            <?php endif; ?>
        </div>
    </header>

    <div class="filter-section">
        <div class="filters">
            <select id="sortDate" onchange="filterGames()">
                <option value="latest" <?php echo ($sort == 'latest') ? 'selected' : ''; ?>>Latest</option>
                <option value="popular" <?php echo ($sort == 'popular') ? 'selected' : ''; ?>>Popular</option>
            </select>
            <select id="filterCategory" onchange="filterGames()">
                <option value="all" <?php echo ($cat == 'all') ? 'selected' : ''; ?>>All Categories</option>
                <option value="animation" <?php echo ($cat == 'animation') ? 'selected' : ''; ?>>🎬 Animation</option>
                <option value="movie" <?php echo ($cat == 'movie') ? 'selected' : ''; ?>>🎥 Movie</option>
                <option value="food" <?php echo ($cat == 'food') ? 'selected' : ''; ?>>🍕 Food</option>
                <option value="game" <?php echo ($cat == 'game') ? 'selected' : ''; ?>>🎮 Game</option>
                <option value="music" <?php echo ($cat == 'music') ? 'selected' : ''; ?>>🎶 music</option>
                <option value="other" <?php echo ($cat == 'other') ? 'selected' : ''; ?>>✨ Other</option>
            </select>
        </div>

        <div class="search-container">
            <input type="text" id="search" placeholder="Search games..." style="width: 100%;"
                value="<?php echo htmlspecialchars($search); ?>" onkeypress="if(event.key === 'Enter') filterGames()">
        </div>
    </div>

    <div class="games-grid" id="grid">
        <?php if ($games_result && $games_result->num_rows > 0): ?>
        <?php while ($row = $games_result->fetch_assoc()): ?>
        <div class="game-card" style="position: relative;">
            <?php if ($userData): ?>
            <?php
                        $uid = $userData['id'] ?? 0;
                        $is_owner = ($uid == $row['user_id']);
                        $is_admin = (($userData['role'] ?? '') === 'admin' || ($userData['username'] ?? '') === 'admin');
                        if ($is_owner || $is_admin):
                        ?>
            <button class="delete-game-btn" onclick="confirmDelete(event, <?php echo $row['id']; ?>)"
                style="position:absolute; top:10px; right:10px; z-index:100; background:rgba(255,0,0,0.8); border:none; color:white; padding:5px 10px; border-radius:5px; cursor:pointer;">
                <i class="fas fa-trash"></i> ลบ
            </button>
            <?php endif; ?>
            <?php endif; ?>

            <div onclick="window.location.href='view_ranking.php?game_id=<?php echo $row['id']; ?>'"
                style="cursor:pointer;">
                <div class="card-image">
                    <?php if (isset($row['visibility']) && $row['visibility'] === 'private'): ?>
                    <div
                        style="position: absolute; top: 10px; left: 10px; background: rgba(0,0,0,0.75); color: #ffcc00; padding: 5px 10px; border-radius: 8px; font-size: 12px; font-weight: bold; z-index: 10; display: flex; align-items: center; gap: 6px; border: 1px solid rgba(255, 204, 0, 0.5); backdrop-filter: blur(4px);">
                        <i class="fas fa-lock"></i> Private
                    </div>
                    <?php endif; ?>

                    <div class="choices-badge">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <rect x="3" y="3" width="18" height="18" rx="2" />
                            <circle cx="8.5" cy="8.5" r="1.5" />
                            <path d="M21 15l-5-5L5 21" />
                        </svg>
                        <?php echo $row['total_choices']; ?>
                    </div>

                    <?php
                            $finalPath = "https://placehold.co/600x400?text=No+Image";
                            if (!empty($row['cover_image'])) {
                                $finalPath = (strpos($row['cover_image'], 'uploads/') === false) ? 'uploads/' . $row['cover_image'] : $row['cover_image'];
                            } else {
                                $g_id = $row['id'];
                                $sub_res = $conn->query("SELECT image_url FROM game_choices WHERE game_id = $g_id LIMIT 1");
                                if ($sub_res && $sub_row = $sub_res->fetch_assoc()) {
                                    $finalPath = $sub_row['image_url'];
                                }
                            }
                            ?>

                    <img src="<?php echo htmlspecialchars($finalPath); ?>"
                        onerror="this.src='https://placehold.co/600x400?text=No+Image'">

                    <div class="play-tag"><?php echo number_format($row['plays'] ?? 0); ?> Plays</div>
                </div>

                <div class="card-info" style="padding: 15px;">
                    <?php if (!empty($row['category'])): ?>
                    <div class="category-tag"
                        style="color: #00bcd4; font-size: 10px; font-weight: 800; text-transform: uppercase; margin-bottom: 2px; letter-spacing: 1px;">
                        <?php echo htmlspecialchars($row['category']); ?>
                    </div>
                    <?php endif; ?>

                    <h3 style="font-size: 24px; font-weight: 800; color: #fff; margin: 0 0 8px 0; line-height: 1.2;">
                        <?php echo htmlspecialchars($row['title']); ?>
                    </h3>

                    <p
                        style="font-size: 14px; color: #aaa; margin-bottom: 15px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                        <?php echo htmlspecialchars($row['description']); ?>
                    </p>

                    <div class="user-meta"
                        style="display: flex; align-items: center; justify-content: flex-end; gap: 8px;">
                        <span style="font-size: 12px; color: #888;">
                            <?php echo htmlspecialchars($row['creator_name'] ?? 'Guest'); ?>
                        </span>
                        <?php
                                $c_pic = (!empty($row['creator_img']))
                                    ? 'uploads/' . $row['creator_img']
                                    : 'https://ui-avatars.com/api/?name=' . urlencode($row['creator_name'] ?? 'G');
                                ?>
                        <img src="<?php echo $c_pic; ?>" alt="Creator"
                            style="width: 24px; height: 24px; border-radius: 50%; object-fit: cover;">
                    </div>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
        <?php else: ?>
        <div style="grid-column: 1/-1; text-align: center; padding: 50px; color: #888;">
            <i class="fas fa-search" style="font-size: 40px; margin-bottom: 15px;"></i>
            <p>No games found with "<strong><?php echo htmlspecialchars($search); ?></strong>"</p>
            <a href="index.php" style="color: #00a2ff; text-decoration: none;">Show all games</a>
        </div>
        <?php endif; ?>
    </div>
    <a href="https://forms.gle/ME3pSYZBS65YNceSA" target="_blank" class="floating-btn">
        <i class="fas fa-external-link-alt"></i>
        <span>ทำแบบประเมินความพึงพอใจ</span>
    </a>

    <script>
    function filterGames() {
        const category = document.getElementById('filterCategory').value;
        const sort = document.getElementById('sortDate').value;
        const search = document.getElementById('search').value;
        window.location.href = `index.php?category=${category}&sort=${sort}&search=${encodeURIComponent(search)}`;
    }

    function checkLoginBeforeCreate() {
        Swal.fire({
            title: 'กรุณาเข้าสู่ระบบ',
            text: "คุณต้องเข้าสู่ระบบก่อนจึงจะสามารถสร้างเกมได้",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#00a2ff',
            cancelButtonColor: '#242222ff',
            confirmButtonText: 'ไปหน้า Login',
            cancelButtonText: 'ยกเลิก',
            background: '#1a1a1a',
            color: '#ffffff'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'login.php';
            }
        });
    }

    function confirmDelete(event, gameId) {
        event.stopPropagation();
        Swal.fire({
            title: 'ยืนยันการลบ?',
            text: "ข้อมูลเกมจะถูกลบถาวร!",
            icon: 'error',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'ลบเลย',
            cancelButtonText: 'ยกเลิก',
            background: '#1a1a1a',
            color: '#fff'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'delete_game.php?id=' + gameId;
            }
        });
    }
    </script>
</body>

</html>