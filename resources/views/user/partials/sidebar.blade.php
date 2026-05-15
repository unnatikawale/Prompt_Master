<div class="sidebar-wrapper">
    <!-- Mobile Toggle Button -->
    <button class="sidebar-toggle" onclick="toggleSidebar(event)">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M3 12H21M3 6H21M3 18H21" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </button>
    
    <div class="sidebar">
        <div class="logo">PromptMaster</div>

        <!-- Navigation Menu -->
        <nav class="nav-menu">
            <a href="{{ route('user.dashboard') }}" class="nav-item {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                <div class="nav-icon">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M3 10L5 8M5 8L10 3L15 8M5 8V17H15V8M15 8L17 10M13 17V11H7V17" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <span>Dashboard</span>
            </a>
            
            <a href="{{ route('user.plan-purchased') }}" class="nav-item {{ request()->routeIs('user.plan-purchased') ? 'active' : '' }}">
                <div class="nav-icon">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M16.6667 5H3.33333C2.41286 5 1.66666 5.74619 1.66666 6.66667V15C1.66666 15.9205 2.41286 16.6667 3.33333 16.6667H16.6667C17.5871 16.6667 18.3333 15.9205 18.3333 15V6.66667C18.3333 5.74619 17.5871 5 16.6667 5Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M13.3333 5V3.33333C13.3333 2.44928 12.9821 1.60143 12.357 0.976311C11.7319 0.351189 10.884 0 10 0C9.11594 0 8.26809 0.351189 7.64297 0.976311C7.01785 1.60143 6.66666 2.44928 6.66666 3.33333V5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <span>Prompts Purchased</span>
            </a>

            <a href="{{ route('user.prompts.used') }}" class="nav-item {{ request()->routeIs('user.prompts.used') ? 'active' : '' }}">
                <div class="nav-icon">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M16.6667 5H3.33333C2.41286 5 1.66666 5.74619 1.66666 6.66667V15C1.66666 15.9205 2.41286 16.6667 3.33333 16.6667H16.6667C17.5871 16.6667 18.3333 15.9205 18.3333 15V6.66667C18.3333 5.74619 17.5871 5 16.6667 5Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M5 5V3.33333C5 2.44928 5.35119 1.60143 5.97631 0.976311C6.60143 0.351189 7.44928 0 8.33333 0H11.6667C12.5507 0 13.3986 0.351189 14.0237 0.976311C14.6488 1.60143 15 2.44928 15 3.33333V5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M10 8.33333V13.3333" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M8.33334 11.6667H11.6667" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <span>Prompts Used</span>
            </a>

            <a href="{{ route('user.plans') }}" class="nav-item {{ request()->routeIs('user.plans') ? 'active' : '' }}">
                <div class="nav-icon">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M10 17.5C14.1421 17.5 17.5 14.1421 17.5 10C17.5 5.85786 14.1421 2.5 10 2.5C5.85786 2.5 2.5 5.85786 2.5 10C2.5 14.1421 5.85786 17.5 10 17.5Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M10 5V10L13.3333 11.6667" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <span>Plans</span>
            </a>

            <a href="{{ route('user.profile') }}" class="nav-item {{ request()->routeIs('user.profile') ? 'active' : '' }}">
                <div class="nav-icon">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M16.6667 17.5V15.8333C16.6667 14.9493 16.3155 14.1014 15.6904 13.4763C15.0652 12.8512 14.2174 12.5 13.3333 12.5H6.66668C5.78262 12.5 4.93478 12.8512 4.30965 13.4763C3.68453 14.1014 3.33334 14.9493 3.33334 15.8333V17.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M10 9.16667C11.8409 9.16667 13.3333 7.67428 13.3333 5.83333C13.3333 3.99238 11.8409 2.5 10 2.5C8.15905 2.5 6.66666 3.99238 6.66666 5.83333C6.66666 7.67428 8.15905 9.16667 10 9.16667Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <span>Profile</span>
            </a>
        </nav>

        <!-- User Profile Section -->
        @if(session('user'))
            <div class="user-profile">
                <div class="user-avatar">{{ strtoupper(substr(session('user')['name'] ?? 'US', 0, 2)) }}</div>
                <div class="user-info">
                    <div class="user-name">{{ session('user')['name'] ?? 'User' }}</div>
                    <div class="user-email">{{ session('user')['email'] ?? '' }}</div>
                </div>
            </div>

            <!-- Logout Form -->
            <!-- <form method="POST" action="{{ route('user.logout') }}" class="mt-2">
                @csrf
                <button type="submit" class="btn btn-link text-decoration-none p-0 text-muted">
                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                </button>
            </form> -->
        @else
            <div class="user-profile">
                <div class="user-avatar">GU</div>
                <div class="user-info">
                    <div class="user-name">Guest User</div>
                    <div class="user-email">guest@example.com</div>
                </div>
            </div>
            <div class="mt-2">
                <a href="{{ route('user.login') }}" class="btn btn-link text-decoration-none p-0 text-muted">
                    <i class="fas fa-sign-in-alt me-2"></i> Login
                </a>
            </div>
        @endif
    </div>
    <div class="sidebar-overlay" onclick="toggleSidebar()"></div>
</div>

<style>
    .logo {
        font-size: 1.8rem;
        font-weight: 700;
        background-color: rgb(91, 85, 255);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        letter-spacing: -1px;
        padding: 12px 0 24px 0;
        text-align: center;
    }

    :root {
        --primary-blue: #0066ff;
        --secondary-blue: #0052cc;
        --light-blue: #e6f0ff;
        --white: #ffffff;
        --gray-light: #f5f7fa;
        --gray-dark: #1a1f36;
        --text-primary: #1a1f36;
        --text-secondary: #6b7c99;
        --shadow-sm: 0 2px 8px rgba(0, 102, 255, 0.08);
        --shadow-md: 0 4px 16px rgba(0, 102, 255, 0.12);
        --gradient-primary: linear-gradient(135deg, #0066ff 0%, #0052cc 100%);
    }

    .sidebar-wrapper {
        position: relative;
    }

    .sidebar {
        width: 280px;
        height: 100vh;
        background-color: #F9FAFB;
        display: flex;
        flex-direction: column;
        padding: 20px 16px;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
        position: fixed;
        left: 0;
        top: 0;
        bottom: 0;
        z-index: 1001;
        border-right: 1px solid #E5E7EB;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        overflow-y: auto;
        -webkit-overflow-scrolling: touch;
        transform: translateX(-100%);
        box-sizing: border-box; /* include border in width to avoid 1px overflow */
    }

    .nav-menu {
        display: flex;
        flex-direction: column;
        gap: 4px;
        flex: 1;
    }

    .nav-item {
        display: flex;
        align-items: center;
        padding: 12px 16px;
        color: var(--text-secondary);
        text-decoration: none;
        border-radius: 8px;
        transition: all 0.2s ease;
    }

    .nav-item:hover {
        background-color: #F3F4F6;
        color: var(--primary-blue);
    }

    .nav-item.active {
        background-color: var(--light-blue);
        color: var(--primary-blue);
        font-weight: 500;
    }

    .nav-icon {
        margin-right: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .nav-icon svg {
        width: 20px;
        height: 20px;
    }

    .user-profile {
        margin-top: auto;
        padding: 16px;
        background-color: #FFFFFF;
        border-radius: 8px;
        display: flex;
        align-items: center;
        gap: 12px;
        border: 1px solid #E5E7EB;
        margin-bottom: 16px;
    }

    .user-avatar {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        background-color: #E5E7EB;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        color: #4B5563;
    }

    .user-info {
        flex: 1;
        overflow: hidden;
    }

    .user-name {
        font-weight: 500;
        color: var(--text-primary);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .user-email {
        font-size: 0.75rem;
        color: var(--text-secondary);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .sidebar-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        z-index: 1000;
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    
    .sidebar-overlay.sidebar-mobile-open {
        opacity: 1;
    }

    .main-content {
        margin-left: 280px;
        width: calc(100% - 280px);
        box-sizing: border-box;
        overflow-x: hidden;
        transition: margin-left 0.3s ease, width 0.3s ease;
    }

    /* Mobile Toggle Button */
    .sidebar-toggle {
        display: none;
        position: fixed;
        top: 16px;
        left: 16px;
        z-index: 1100;
        background: #fff;
        border: 1px solid #E5E7EB;
        border-radius: 8px;
        width: 40px;
        height: 40px;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    /* Desktop styles */
    @media (min-width: 1025px) {
        .sidebar {
            transform: translateX(0);
        }
        
        .main-content {
            margin-left: 280px;
            width: calc(100% - 280px);
        }
        
        .sidebar-toggle {
            display: none;
        }
    }

    /* Tablet and mobile styles */
    @media (max-width: 1024px) {
        .sidebar-toggle {
            display: flex;
        }

        .sidebar {
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
        }

        .sidebar.sidebar-mobile-open {
            transform: translateX(0);
            box-shadow: 2px 0 15px rgba(0, 0, 0, 0.15);
        }

        .sidebar-overlay.sidebar-mobile-open {
            display: block;
        }

        .main-content {
            margin-left: 0;
            padding-top: 72px;
            width: 100%;
        }
    }
    
    /* Small mobile devices */
    @media (max-width: 480px) {
        .sidebar {
            width: 260px;
        }
        
        .sidebar-toggle {
            top: 12px;
            left: 12px;
        }
    }
</style>

<script>
   function toggleSidebar(e) {
    if (e) e.stopPropagation(); // ⬅️ VERY IMPORTANT

    const sidebar = document.querySelector('.sidebar');
    const overlay = document.querySelector('.sidebar-overlay');
    const isOpen = sidebar.classList.contains('sidebar-mobile-open');

    if (isOpen) {
        sidebar.classList.remove('sidebar-mobile-open');
        overlay.classList.remove('sidebar-mobile-open');
        overlay.style.display = 'none';
        document.body.style.overflow = '';
    } else {
        overlay.style.display = 'block';
        void overlay.offsetHeight; // force reflow
        sidebar.classList.add('sidebar-mobile-open');
        overlay.classList.add('sidebar-mobile-open');
        document.body.style.overflow = 'hidden';
    }
}

    
    // Close sidebar when clicking outside on mobile
    document.addEventListener('click', function(event) {
        const sidebar = document.querySelector('.sidebar');
        const toggleButton = document.querySelector('.sidebar-toggle');
        const isClickInside = sidebar.contains(event.target) || (toggleButton && toggleButton.contains(event.target));
        
        if (!isClickInside && window.innerWidth <= 1024) {
            const overlay = document.querySelector('.sidebar-overlay');
            sidebar.classList.remove('sidebar-mobile-open');
            overlay.classList.remove('sidebar-mobile-open');
            document.body.style.overflow = '';
        }
    });
    
    // Close sidebar when window is resized to desktop
    window.addEventListener('resize', function() {
        if (window.innerWidth > 1024) {
            const sidebar = document.querySelector('.sidebar');
            const overlay = document.querySelector('.sidebar-overlay');
            sidebar.classList.remove('sidebar-mobile-open');
            overlay.classList.remove('sidebar-mobile-open');
            document.body.style.overflow = '';
        }
    });
</script>
