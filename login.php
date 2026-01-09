<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Pick Your Best</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="csslogin.css">
</head>
<body>
    <div class="login-wrapper">
        <a href="index.php" class="back-home">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
            Back
        </a>
        <div class="login-container">
            <h1 class="logo-text">Pick Your Best</h1>
            <h2>Login</h2>
            
            <form id="loginForm" onsubmit="login(event)">
                <div class="input-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" placeholder="Enter your username" required>
                </div>
                <div class="input-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter your password" required>
                </div>
                <button type="submit" class="login-btn">Login</button>
            </form>

            <div id="error-message" class="error-text" style="margin-top: 15px; min-height: 20px;"></div>
            
            <p class="footer-text">Don't have an account? <a href="regian.php">Sign Up</a></p>
        </div>
    </div>

    <script>
    // เพิ่ม parameter 'event' เพื่อหยุดการรีเฟรชหน้า
    function login(event) {
        event.preventDefault(); // หยุดฟอร์มไม่ให้รีเฟรชหน้า

        const user = document.getElementById('username').value;
        const pass = document.getElementById('password').value;
        const msg = document.getElementById('error-message'); // แก้เป็น error-message ให้ตรงกับ HTML

        msg.innerText = "กำลังตรวจสอบ...";
        msg.style.color = "#888";

        fetch('login_process.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                username: user,
                password: pass
            })
        })
        .then(response => response.text())
        .then(data => {
            console.log("Response:", data); // ดูคำตอบจาก PHP ใน Console (F12)
            
            if (data.trim() === 'success') {
                msg.style.color = "#00ffcc";
                msg.innerText = "เข้าสู่ระบบสำเร็จ! กำลังไปต่อ...";
                setTimeout(() => {
                    window.location.href = 'confirm.php';
                }, 1500);
            } else {
                msg.style.color = "#ff4d4d";
                msg.innerText = data; 
            }
        })
        .catch(error => {
            msg.innerText = "เชื่อมต่อเซิร์ฟเวอร์ไม่ได้";
            console.error("Error:", error);
        });
    }
    </script>
</body>
</html>