// ฟังก์ชันสำหรับดึงข้อมูลเกมจากฐานข้อมูลมาแสดงผล
async function fetchGames() {
    try {
        // ดึงข้อมูลจากไฟล์ PHP ที่คืนค่าเป็น JSON (เช่น get_games.php)
        // หรือถ้าคุณใช้การ Render จาก PHP ในหน้า index ตรงๆ ฟังก์ชันนี้จะช่วยจัดการ Search
        const response = await fetch('get_games.php'); 
        const games = await response.json();
        displayGames(games);
    } catch (error) {
        console.error('Error fetching games:', error);
    }
}

// ฟังก์ชันสำหรับกรองข้อมูล (Search & Filter)
function filterGames() {
    const searchTerm = document.getElementById('search').value.toLowerCase().trim();
    const categoryTerm = document.getElementById('category').value.toLowerCase();
    const cards = document.querySelectorAll('.game-card');

    cards.forEach(card => {
        // ดึงชื่อเกมจาก tag <h3>
        const titleElement = card.querySelector('h3');
        // ดึงหมวดหมู่จาก badge ที่เราซ่อนไว้ (class="category-badge")
        const categoryElement = card.querySelector('.category-badge');

        if (titleElement && categoryElement) {
            const title = titleElement.innerText.toLowerCase();
            const category = categoryElement.innerText.toLowerCase().trim();

            // เงื่อนไข: คำค้นหาต้องตรง และ (เลือก All หรือ หมวดหมู่ต้องตรง)
            const matchesSearch = title.includes(searchTerm);
            const matchesCategory = (categoryTerm === 'all' || category === categoryTerm);

            if (matchesSearch && matchesCategory) {
                card.style.display = 'flex'; // แสดงการ์ด
            } else {
                card.style.display = 'none'; // ซ่อนการ์ด
            }
        }
    });
}

// ฟังก์ชันสำหรับจัดเรียง (Sort) - เสริมให้ตามความต้องการในหน้าเว็บ
function sortGames() {
    const sortValue = document.getElementById('sort').value;
    const grid = document.querySelector('.games-grid');
    const cards = Array.from(grid.querySelectorAll('.game-card'));

    if (sortValue === 'Popular') {
        // ตัวอย่างการเรียงตามจำนวนการเล่น (ถ้ามีข้อมูล)
        // cards.sort((a, b) => ...); 
    } else {
        // เรียงตามล่าสุด (ค่าเริ่มต้น)
        location.reload(); 
    }
}

// ผูกเหตุการณ์ (Event Listeners) เมื่อโหลดหน้าเว็บเสร็จ
document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('search');
    const categorySelect = document.getElementById('category');
    const sortSelect = document.getElementById('sort');

    if (searchInput) {
        searchInput.addEventListener('input', filterGames);
    }

    if (categorySelect) {
        categorySelect.addEventListener('change', filterGames);
    }

    if (sortSelect) {
        sortSelect.addEventListener('change', sortGames);
    }
    
});
function filterGames() {
    const sort = document.getElementById('sortDate').value;
    const category = document.getElementById('filterCategory').value;
    const search = document.getElementById('search').value;
    const grid = document.getElementById('grid');

    // ใช้ Fetch API เพื่อดึงข้อมูลจากไฟล์ PHP แยก
    fetch(`filter_games.php?sort=${sort}&category=${category}&search=${encodeURIComponent(search)}`)
        .then(response => response.text())
        .then(html => {
            grid.innerHTML = html; // นำ HTML ที่ได้มาเขียนทับใน Grid เดิม
        })
        .catch(err => console.warn('Something went wrong.', err));
}