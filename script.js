// Navigasi Antar Halaman
const loginForm = document.getElementById('loginForm');
const loginPage = document.getElementById('loginPage');
const mainPage = document.getElementById('mainPage');

loginForm.addEventListener('submit', (e) => {
    e.preventDefault();
    
    // Simulasi login (bisa isi apa saja)
    loginPage.style.display = 'none';
    mainPage.style.display = 'block';
});

// Fitur Dark Mode / Light Mode
const themeToggle = document.getElementById('themeToggle');
const body = document.body;

themeToggle.addEventListener('click', () => {
    body.classList.toggle('dark-theme');
    
    // Ubah teks tombol
    if (body.classList.contains('dark-theme')) {
        themeToggle.textContent = 'Light Mode';
        themeToggle.style.background = '#f1f1f1';
        themeToggle.style.color = '#333';
    } else {
        themeToggle.textContent = 'Dark Mode';
        themeToggle.style.background = '#007bff';
        themeToggle.style.color = '#fff';
    }
});