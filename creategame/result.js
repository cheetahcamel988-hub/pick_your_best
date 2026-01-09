const allWorldcups = JSON.parse(localStorage.getItem("allWorldcups")) || [];
const latestGame = allWorldcups[allWorldcups.length - 1]; // ดึงตัวล่าสุด

if (latestGame) {
    document.getElementById('displayTitle').innerText = latestGame.title;
    document.getElementById('displayDesc').innerText = latestGame.description;
    
    if (latestGame.cover) {
        const coverImg = document.getElementById('displayCover');
        coverImg.src = latestGame.cover;
        coverImg.style.display = 'block';
    }
}

// 2. โค้ดส่วนการอัปโหลด Choice (ยกมาจากที่คุณเขียนไว้)
let images = []; // สำหรับเก็บรูปในหน้านี้
let mode = "image";

const imageInput = document.getElementById("imageInput");
const previewDiv = document.getElementById("preview");

imageInput.addEventListener("change", () => {
    for (let file of imageInput.files) {
        const reader = new FileReader();
        reader.onload = e => {
            images.push({ type: mode, src: e.target.result });
            renderPreview();
        };
        reader.readAsDataURL(file);
    }
});

function renderPreview() {
    previewDiv.innerHTML = "";
    images.forEach((item, index) => {
        const el = document.createElement(item.type === "image" ? "img" : "video");
        el.src = item.src;
        if (item.type === "video") el.controls = true;
        previewDiv.appendChild(el);
    });
}

// 3. ฟังก์ชันจบการทำงานและบันทึก Choice ลงใน Game ตัวนั้น
function finishGame() {
    if (images.length < 2) {
        alert("Please upload at least 2 choices!");
        return;
    }
    
    // อัปเดตข้อมูล Choice กลับเข้าไปใน Worldcup ล่าสุด
    latestGame.items = images;
    localStorage.setItem("allWorldcups", JSON.stringify(allWorldcups));
    
    alert("Worldcup Created Successfully!");
    window.location.href = "index.html"; // กลับไปหน้าหลักที่มี Card เยอะๆ
}