// Centralized Admin JavaScript for Decoupled HTML Architecture

const API_BASE = 'api/';

// Immediately warn if opened via file://
if (window.location.protocol === 'file:') {
    document.addEventListener('DOMContentLoaded', () => {
        Swal.fire({
            icon: 'error',
            title: 'Local Server Required',
            html: 'You are opening this file directly from your computer (<code>file:///</code>). <br><br><b>The Admin Dashboard requires a PHP Server to function.</b><br><br>Please move this project folder to your XAMPP <code>htdocs</code> folder and open it via <code>http://localhost/Danki/</code>.',
            confirmButtonText: 'Understood',
            allowOutsideClick: false
        });
    });
}

// Check Authentication Status
async function checkAuth() {
    const isLoginPage = window.location.pathname.includes('login.html');
    
    if (window.location.protocol === 'file:') return; // Stop auth check if on file://

    try {
        const response = await fetch(API_BASE + 'auth_api.php?action=check');
        const data = await response.json();
        
        if (data.authenticated) {
            if (isLoginPage) {
                window.location.href = 'dashboard.html';
            } else {
                initLayout(data.user);
            }
        } else {
            if (!isLoginPage) {
                window.location.href = 'login.html';
            }
        }
    } catch (e) {
        if (!isLoginPage) window.location.href = 'login.html';
    }
}

// Initialize Sidebar and Top Navigation dynamically
function initLayout(user) {
    const sidebarHTML = `
    <div class="sidebar">
        <h4 class="text-center fw-bold mb-4">Dankit-Pro Admin</h4>
        <ul class="nav flex-column">
            <li class="nav-item"><a class="nav-link" href="dashboard.html" data-page="dashboard.html"><i class="fa-solid fa-chart-pie"></i> Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="projects.html" data-page="projects.html"><i class="fa-solid fa-briefcase"></i> Portfolio</a></li>
            <li class="nav-item"><a class="nav-link" href="videos.html" data-page="videos.html"><i class="fa-solid fa-video"></i> Videos</a></li>
            <li class="nav-item"><a class="nav-link" href="media-library.html" data-page="media-library.html"><i class="fa-solid fa-photo-film"></i> Media Library</a></li>
            <li class="nav-item"><a class="nav-link" href="tutorials.html" data-page="tutorials.html"><i class="fa-solid fa-book"></i> Tutorials</a></li>
            <li class="nav-item"><a class="nav-link" href="clients.html" data-page="clients.html"><i class="fa-solid fa-users"></i> Clients</a></li>
            <li class="nav-item"><a class="nav-link" href="settings.html" data-page="settings.html"><i class="fa-solid fa-gear"></i> Settings</a></li>
            <li class="nav-item"><a class="nav-link" href="users.html" data-page="users.html"><i class="fa-solid fa-user-shield"></i> Users</a></li>
        </ul>
    </div>`;

    const topnavHTML = `
    <div class="top-navbar mb-4">
        <div>
            <h5 class="mb-0 fw-bold">Admin Panel</h5>
        </div>
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-light rounded-circle shadow-sm" id="darkModeToggle"><i class="fa-solid fa-moon"></i></button>
            <a href="../index.html" target="_blank" class="btn btn-outline-primary rounded-pill"><i class="fa-solid fa-globe me-2"></i>View Site</a>
            <div class="dropdown">
                <button class="btn btn-secondary dropdown-toggle rounded-pill" type="button" data-bs-toggle="dropdown">
                    <i class="fa-solid fa-user me-2"></i>${user.username}
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow">
                    <li><a class="dropdown-item" href="profile.html"><i class="fa-solid fa-id-card me-2"></i>Profile</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="#" onclick="logout()"><i class="fa-solid fa-right-from-bracket me-2"></i>Logout</a></li>
                </ul>
            </div>
        </div>
    </div>`;

    document.getElementById('layout-sidebar').innerHTML = sidebarHTML;
    document.getElementById('layout-topnav').innerHTML = topnavHTML;

    // Set active nav link
    const currentPage = window.location.pathname.split('/').pop();
    document.querySelectorAll('.sidebar .nav-link').forEach(link => {
        if (link.getAttribute('data-page') === currentPage) {
            link.classList.add('active');
        }
    });

    setupDarkMode();
}

function setupDarkMode() {
    const toggleBtn = document.getElementById('darkModeToggle');
    const htmlElement = document.documentElement;
    
    if (localStorage.getItem('adminTheme') === 'dark') {
        htmlElement.setAttribute('data-bs-theme', 'dark');
        toggleBtn.innerHTML = '<i class="fa-solid fa-sun text-warning"></i>';
    }

    toggleBtn.addEventListener('click', () => {
        if (htmlElement.getAttribute('data-bs-theme') === 'dark') {
            htmlElement.setAttribute('data-bs-theme', 'light');
            localStorage.setItem('adminTheme', 'light');
            toggleBtn.innerHTML = '<i class="fa-solid fa-moon"></i>';
        } else {
            htmlElement.setAttribute('data-bs-theme', 'dark');
            localStorage.setItem('adminTheme', 'dark');
            toggleBtn.innerHTML = '<i class="fa-solid fa-sun text-warning"></i>';
        }
    });
}

async function logout() {
    await fetch(API_BASE + 'auth_api.php?action=logout');
    window.location.href = 'login.html';
}

function showToast(icon, title) {
    const Toast = Swal.mixin({
        toast: true, position: 'top-end', showConfirmButton: false, timer: 3000, timerProgressBar: true
    });
    Toast.fire({ icon: icon, title: title });
}

// Run auth check on load
document.addEventListener('DOMContentLoaded', checkAuth);
