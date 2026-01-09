<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Create Account - Pick Your Best</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="create.css">
</head>
<body>

  <div class="register-wrapper">
    <a href="index.php" class="back-home">
      <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
      Back
    </a>
    <div class="form-box">
      <h1 class="logo-text">Pick Your Best</h1>
      <h2>Create Account</h2>

      <div class="input-group">
        <label>Username</label>
        <input type="text" id="username" placeholder="Choose a username">
      </div>

      <div class="input-group">
        <label>Password</label>
        <input type="password" id="password" placeholder="Create a password">
      </div>

      <div class="input-group">
        <label>Confirm Password</label>
        <input type="password" id="confirm" placeholder="Confirm your password">
      </div>

      <button class="register-btn" onclick="register()">Register</button>

      <p id="msg" class="error-text"></p>
      <p class="footer-text">Already have an account? <a href="loginpage.php">Login</a></p>
    </div>
  </div>

<script>
function register() {
    const user = document.getElementById('username').value;
    const pass = document.getElementById('password').value;
    const conf = document.getElementById('confirm').value;
    const msg = document.getElementById('msg');

    // ส่งข้อมูลไปที่ไฟล์ PHP ด้วย Fetch API
    fetch('register_process.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            username: user,
            password: pass,
            confirm: conf
        })
    })
    .then(response => response.text())
    .then(data => {
        if (data === 'success') {
            msg.style.color = "#00ffcc";
            msg.innerText = "สมัครสมาชิกสำเร็จ!";
            setTimeout(() => {
                window.location.href = 'index.php'; 
            }, 2000);
        } else {
            msg.style.color = "#ff4d4d";
            msg.innerText = data; 
        }
    });
}
</script>
</body>
</html>