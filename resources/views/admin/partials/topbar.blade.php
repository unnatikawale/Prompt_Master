<div class="topbar">
    <div class="topbar-content">
        <button class="sidebar-toggle" onclick="toggleSidebar()">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M3 12H21M3 6H21M3 18H21" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </button>
        <div class="user-menu">
            <div class="user-icon" onclick="toggleUserMenu()">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M20 21V19C20 17.9391 19.5786 16.9217 18.8284 16.1716C18.0783 15.4214 17.0609 15 16 15H8C6.93913 15 5.92172 15.4214 5.17157 16.1716C4.42143 16.9217 4 17.9391 4 19V21" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M12 11C14.2091 11 16 9.20914 16 7C16 4.79086 14.2091 3 12 3C9.79086 3 8 4.79086 8 7C8 9.20914 9.79086 11 12 11Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <div id="user-dropdown" class="user-dropdown">
                <a href="{{ route('admin.logout') }}" class="dropdown-item">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M6 12L10 8L6 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M10 8H2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Logout
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    .topbar {
        position: fixed;
        top: 0;
        left: var(--sidebar-width);
        right: 0;
        height: var(--header-height);
        background-color: #ffffff;
        border-bottom: 1px solid var(--border-color);
        z-index: 100;
        display: flex;
        align-items: center;
        padding: 0 24px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
    }

    .topbar-content {
        width: 100%;
        display: flex;
        justify-content: flex-end;
        align-items: center;
    }

    .user-menu {
        position: relative;
    }

    .user-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: linear-gradient(135deg, #f3f4f6, #e5e7eb);
        border: 1px solid rgba(0, 0, 0, 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        color: var(--text-muted);
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .user-icon:hover {
        background: linear-gradient(135deg, #e5e7eb, #d1d5db);
        color: var(--text-color);
        transform: scale(1.05);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
    }

    .user-dropdown {
        position: absolute;
        top: 100%;
        right: 0;
        background-color: #ffffff;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
        min-width: 150px;
        display: none;
        z-index: 1000;
        margin-top: 8px;
    }

    .dropdown-item {
        display: flex;
        align-items: center;
        padding: 12px 16px;
        text-decoration: none;
        color: var(--text-color);
        font-size: 14px;
        font-weight: 500;
        transition: all 0.2s ease;
        border-radius: 6px;
        margin: 4px 8px;
    }

    .dropdown-item:hover {
        background-color: var(--bg-light);
        color: var(--primary-color);
    }

    .dropdown-item svg {
        margin-right: 8px;
        flex-shrink: 0;
    }

    .sidebar-toggle {
        display: none !important;
        width: 40px;
        height: 40px;
        border-radius: 8px;
        background: linear-gradient(135deg, #f3f4f6, #e5e7eb);
        border: 1px solid rgba(0, 0, 0, 0.1);
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        color: var(--text-muted);
        margin-right: 16px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .sidebar-toggle:hover {
        background: linear-gradient(135deg, #e5e7eb, #d1d5db);
        color: var(--text-color);
        transform: scale(1.05);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
    }

    @media (max-width: 991px) {
        .sidebar-toggle {
            display: flex !important;
        }

        .topbar {
            left: 0;
        }
    }
</style>

<script>
    function toggleUserMenu() {
        const dropdown = document.getElementById('user-dropdown');
        dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
    }

    // Close dropdown when clicking outside
    document.addEventListener('click', function(event) {
        const userMenu = document.querySelector('.user-menu');
        const dropdown = document.getElementById('user-dropdown');
        if (!userMenu.contains(event.target)) {
            dropdown.style.display = 'none';
        }
    });

    function toggleSidebar() {
        const sidebar = document.querySelector('.sidebar');
        const overlay = document.querySelector('.sidebar-overlay');
        const body = document.body;

        if (sidebar.classList.contains('sidebar-mobile-open')) {
            sidebar.classList.remove('sidebar-mobile-open');
            overlay.style.left = '0';
            overlay.style.width = '100vw';
            overlay.style.display = 'none';
            body.classList.remove('overflow-hidden');
        } else {
            sidebar.classList.add('sidebar-mobile-open');
            overlay.style.display = 'block';
            if (window.innerWidth <= 991) {
                overlay.style.left = '80vw';
                overlay.style.width = '20vw';
            }
            body.classList.add('overflow-hidden');
        }
    }

    // Close sidebar on Escape key
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            const sidebar = document.querySelector('.sidebar');
            const overlay = document.querySelector('.sidebar-overlay');
            const body = document.body;

            if (sidebar.classList.contains('sidebar-mobile-open')) {
                sidebar.classList.remove('sidebar-mobile-open');
                overlay.style.display = 'none';
                body.classList.remove('overflow-hidden');
            }
        }
    });
</script>
