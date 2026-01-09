<?php
session_start();
include 'db.php'; 

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION['username'];
$query = "SELECT profile_img, display_name FROM user WHERE username = ?"; 
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "s", $user);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$userData = mysqli_fetch_assoc($result);

if (!$userData) {
    $userData = [
        'profile_img' => null,
        'display_name' => null
    ];
}
$current_img = $userData['profile_img']; 
// ใช้ Display Name ถ้ามี ถ้าไม่มีให้ใช้ Username จาก Session
$displayName = !empty($userData['display_name']) ? $userData['display_name'] : $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile - Pick Your Best</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="profile.css">
    <style>
        /* Animation Logic */
        @keyframes springShow {
            0% { transform: scale(0.5); opacity: 0; }
            60% { transform: scale(1.1); opacity: 1; }
            100% { transform: scale(1); opacity: 1; }
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        /* Modal classes */
        .modal-overlay {
            display: none; 
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.85);
            align-items: center;
            justify-content: center;
            z-index: 9999;
            backdrop-filter: blur(5px);
        }

        .modal-active {
            display: flex !important;
            animation: fadeIn 0.3s ease-out;
        }

        .modal-active .modal-card-content {
            animation: springShow 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .has-image .upload-content {
            display: none;
        }

        .btn-modal-ok:hover {
            background: #26b963 !important;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="nav-container">
            <h1 class="logo" onclick="window.location.href='index.php'">Pick Your Best</h1>
        </div>
    </nav>

    <div class="container">
        <h1 class="page-title">User Profile</h1>

        <div class="profile-grid">
            <div class="profile-info">
                <div class="input-section">
                <label>Username</label>
                <div class="input-wrapper">
                    <input type="text" id="username_display" value="<?php echo htmlspecialchars($displayName); ?>" readonly style="background: #222; color: #888;">
                    <span class="status-tag">Verified</span>
                </div>
            </div>

                <div class="input-section">
                    <label>Display Name</label>
                    <input type="text" value="<?php echo htmlspecialchars($displayName); ?>" id="display_name">
                    <button class="btn-save" onclick="updateField('display_name')">Save Name</button>
                </div>

                <div class="input-section">
                    <label>Change Password</label>
                    <input type="password" placeholder="New Password" id="new_password">
                    <button class="btn-save" onclick="updateField('password')">Save Password</button>
                </div>
            </div>

            <div class="profile-image-section">
                <label>Profile Image</label>
                <form action="update_profile.php" method="POST" enctype="multipart/form-data" id="profileForm">
                    <div class="image-upload-box <?php echo $current_img ? 'has-image' : ''; ?>" onclick="document.getElementById('fileInput').click();">
                        <div class="upload-content">
                            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
                                <rect width="18" height="18" x="3" y="3" rx="2" ry="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/>
                            </svg>
                            <p>Upload an image</p>
                        </div>
                        <img id="imagePreview" 
                             src="<?php echo $current_img ? 'uploads/'.$current_img : ''; ?>" 
                             style="<?php echo $current_img ? 'display:block;' : 'display:none;'; ?> width:100%; height:100%; object-fit:cover; border-radius: 15px;">
                    </div>
                    <input type="file" name="profile_img" id="fileInput" style="display: none;" accept="image/*" onchange="previewImage(this)">
                </form>
            </div>
        </div>
    </div>

    <div id="updateSuccessModal" class="modal-overlay">
        <div class="modal-card-content" style="background:#1a1a1a; padding:40px; border-radius:30px; text-align:center; border:1px solid #333; max-width:380px; width:90%; box-shadow: 0 20px 40px rgba(0,0,0,0.4);">
            <div style="color:#2ed573; font-size:60px; margin-bottom:20px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>
                </svg>
            </div>
            <h2 style="color:white; margin-bottom:12px; font-family:'Inter', sans-serif; font-weight: 800;">อัปเดตสำเร็จ!</h2>
            <p id="modalMessage" style="color:#aaa; margin-bottom:25px; line-height:1.5;">ข้อมูลของคุณถูกบันทึกเรียบร้อยแล้ว</p>
            <button class="btn-modal-ok" onclick="closeUpdateModal()" style="background:#2ed573; color:white; border:none; padding:14px 40px; border-radius:15px; cursor:pointer; font-weight:800; width:100%; font-size:16px; transition: 0.3s; box-shadow: 0 4px 15px rgba(46, 213, 115, 0.3);">ตกลง</button>
        </div>
    </div>

    <script>
    function previewImage(input) {
        const preview = document.getElementById('imagePreview');
        const box = document.querySelector('.image-upload-box');
        
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
                box.classList.add('has-image'); 
                setTimeout(() => {
                    input.form.submit();
                }, 800); 
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function showModal(message) {
        document.getElementById('modalMessage').innerText = message;
        document.getElementById('updateSuccessModal').classList.add('modal-active');
    }

    function closeUpdateModal() {
        document.getElementById('updateSuccessModal').classList.remove('modal-active');
        window.location.reload(); 
    }

    function updateField(type) {
        const value = type === 'display_name' 
            ? document.getElementById('display_name').value 
            : document.getElementById('new_password').value;

        if (!value) {
            alert('Please enter a value');
            return;
        }

        fetch('update_info.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `type=${type}&value=${encodeURIComponent(value)}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                if (type === 'display_name') {
                    document.getElementById('username_display').value = value;
                }
                const msg = type === 'display_name' ? 'เปลี่ยนชื่อเรียกใหม่สำเร็จแล้ว!' : 'เปลี่ยนรหัสผ่านใหม่สำเร็จแล้ว!';
                showModal(msg);
                if(type === 'password') document.getElementById('new_password').value = '';
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(err => {
            console.error("Fetch Error:", err);
            alert("เกิดข้อผิดพลาดในการเชื่อมต่อเซิร์ฟเวอร์");
        });
    }
    </script>
</body>
</html>