let choices = [];
let currentType = 'image';

// --- Navigation (Stepper) ---
function nav(step) {
    document.querySelectorAll('.step-content').forEach(c => c.style.display = 'none');
    document.querySelectorAll('.step-pill').forEach(p => p.classList.remove('active'));
    
    document.getElementById(`step-${step}-content`).style.display = 'block';
    document.getElementById(`s${step}-label`).classList.add('active');
    window.scrollTo(0,0);
}

// --- Preview Main Cover ---
function previewMainCover(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('mainCoverPreview').src = e.target.result;
            document.getElementById('mainCoverPreview').style.display = 'block';
            document.getElementById('mainCoverStatus').style.display = 'none';
        }
        reader.readAsDataURL(input.files[0]);
    }
}

// --- Mode Selector (Image / Video) ---
function setType(type) {
    currentType = type;
    const imgBtn = document.getElementById('type-image');
    const vidBtn = document.getElementById('type-video');
    const imgArea = document.getElementById('upload-image-area');
    const vidArea = document.getElementById('upload-video-area');

    // Update Buttons UI
    document.querySelectorAll('.type-box').forEach(b => b.classList.remove('active'));
    document.getElementById(`type-${type}`).classList.add('active');

    // Show/Hide Area
    if (type === 'image') {
        imgArea.style.display = 'block';
        vidArea.style.display = 'none';
    } else {
        imgArea.style.display = 'none';
        vidArea.style.display = 'block';
    }
    
    // เคลียร์รายการเก่าถ้าเปลี่ยนประเภท (Optional: ถ้าต้องการให้แยกประเภทกันชัดเจน)
    choices = [];
    renderChoices();
}

// --- Handle Image Choices ---
function handleChoices(input) {
    const files = Array.from(input.files);
    files.forEach(file => {
        const reader = new FileReader();
        reader.onload = (e) => {
            choices.push({ 
                id: Date.now() + Math.random(), 
                file: file, 
                src: e.target.result, 
                title: file.name.split('.')[0],
                type: 'image'
            });
            renderChoices();
        };
        reader.readAsDataURL(file);
    });
}

// --- Handle YouTube Videos ---
function addYoutubeVideo() {
    const urlInput = document.getElementById('youtubeUrl');
    const url = urlInput.value.trim();
    
    if (url === "") return;

    const regExp = /^.*(youtu.be\/|v\/|u\/\w\/|embed\/|watch\?v=|\&v=)([^#\&\?]*).*/;
    const match = url.match(regExp);

    if (match && match[2].length == 11) {
        const videoId = match[2];
        const thumbUrl = `https://img.youtube.com/vi/${videoId}/mqdefault.jpg`;
        
        choices.push({
            id: Date.now() + Math.random(), 
            type: 'video',
            url: url, 
            src: thumbUrl,   
            title: 'YouTube Video', 
            videoId: videoId
        });

        renderChoices();
        urlInput.value = "";
    } else {
        alert("Please enter a valid YouTube URL");
    }
}

// --- Render & UI Helpers ---
function renderChoices() {
    const grid = document.getElementById('choiceGrid');
    if (!grid) return;

    grid.innerHTML = choices.map(c => `
        <div class="choice-item">
            <button class="btn-remove" onclick="removeChoice(${c.id})">&times;</button>
            <div class="preview-container">
                <img src="${c.src}" alt="preview">
                ${c.type === 'video' ? '<span class="video-badge"><i class="fab fa-youtube"></i> YOUTUBE</span>' : ''}
            </div>
            <div class="info">
                <input type="text" value="${c.title || ''}" 
                       onchange="updateTitle(${c.id}, this.value)" 
                       placeholder="Enter title...">
            </div>
        </div>
    `).join('');
}

function removeChoice(id) {
    choices = choices.filter(c => c.id !== id);
    renderChoices();
}

function updateTitle(id, val) {
    const idx = choices.findIndex(c => c.id === id);
    if(idx > -1) choices[idx].title = val;
}

// --- Submit Data ---
async function finish() {
    if(choices.length < 2) {
        showCustomAlert("Please add at least 2 choices!");
        return;
    }

    const fd = new FormData();
    fd.append('title', document.getElementById('gameTitle')?.value || 'Untitled');
    fd.append('description', document.getElementById('gameDesc')?.value || '');
    fd.append('category', document.getElementById('gameCat')?.value || 'other');
    fd.append('visibility', document.getElementById('gameVis')?.value || 'public');
    
    const coverInput = document.getElementById('mainCoverInput'); 
    if(coverInput && coverInput.files[0]) {
        fd.append('cover_image', coverInput.files[0]);
    }

    // วนลูปส่งข้อมูล Choices
    choices.forEach((item) => {
        if(item.type === 'image') {
            // ถ้าเป็นรูปภาพ ส่งไฟล์รูป
            fd.append('choice_images[]', item.file);
            fd.append('choice_names[]', item.title || '');
            fd.append('choice_types[]', 'image'); // บอก PHP ว่าเป็นรูป
        } else if(item.type === 'video') {
            // ถ้าเป็นวิดีโอ ส่ง URL ของ YouTube (สำคัญมาก!)
            fd.append('choice_videos[]', item.url); 
            fd.append('choice_names[]', item.title || item.name || '');
            fd.append('choice_types[]', 'video'); // บอก PHP ว่าเป็นวิดีโอ
        }
    });

    try {
        const res = await fetch('save_game.php', { method: 'POST', body: fd });
        const result = await res.text();
        
        if(result.trim() === "success") {
            document.getElementById('successModal').style.display = 'flex';
        } else {
            alert("Error: " + result); 
        }
    } catch (err) {
        console.error("Fetch Error:", err);
        alert("ไม่สามารถติดต่อเซิร์ฟเวอร์ได้");
    }
}

// ฟังก์ชันสำหรับเปิด Popup แจ้งเตือนกรณีรูปไม่ครบ (สวยๆ)
function showCustomAlert(message) {
    const alertModal = document.getElementById('alertModal');
    document.getElementById('alertMessage').innerText = message;
    alertModal.style.display = 'flex';
}

function closeAlert() {
    document.getElementById('alertModal').style.display = 'none';
}