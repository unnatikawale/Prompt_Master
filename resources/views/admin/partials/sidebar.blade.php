<div class="sidebar-wrapper">
    <div class="sidebar">

        <div class="logo">PromptMaster</div>


    <!-- Navigation Menu -->
    <nav class="nav-menu">
        <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <div class="nav-icon">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M3 10L5 8M5 8L10 3L15 8M5 8V17H15V8M15 8L17 10M13 17V11H7V17" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <span>Prompter List</span>
        </a>
        
        <a href="{{ route('admin.userlist') }}" class="nav-item {{ request()->routeIs('admin.userlist') ? 'active' : '' }}">
            <div class="nav-icon">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M16.6667 17.5V15.8333C16.6667 14.9493 16.3155 14.1014 15.6904 13.4763C15.0652 12.8512 14.2174 12.5 13.3333 12.5H6.66668C5.78262 12.5 4.93478 12.8512 4.30965 13.4763C3.68453 14.1014 3.33334 14.9493 3.33334 15.8333V17.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M10 9.16667C11.8409 9.16667 13.3333 7.67428 13.3333 5.83333C13.3333 3.99238 11.8409 2.5 10 2.5C8.15905 2.5 6.66666 3.99238 6.66666 5.83333C6.66666 7.67428 8.15905 9.16667 10 9.16667Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <span>Logged In</span>
        </a>

        <div class="nav-item has-submenu">
            <div class="nav-item-content" onclick="toggleSubMenu('master')">
                <div class="nav-icon">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M16.6667 6.66667C16.6667 5.34058 16.1399 4.06881 15.2022 3.13113C14.2645 2.19345 12.9928 1.66667 11.6667 1.66667C10.3406 1.66667 9.06883 2.19345 8.13115 3.13113C7.19347 4.06881 6.66669 5.34058 6.66669 6.66667C6.66669 7.99276 7.19347 9.26453 8.13115 10.2022C9.06883 11.1399 10.3406 11.6667 11.6667 11.6667" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M3.33331 18.3333C3.33331 15.5717 7.11831 13.3333 11.6666 13.3333C12.2209 13.3333 12.7624 13.3742 13.2833 13.4525" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M18.3333 15.8333L16.6667 14.1667" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M16.6667 15.8333L15 14.1667" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <span>Master</span>
                <div class="dropdown-arrow">
                    <svg width="12" height="7" viewBox="0 0 12 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M1 1L6 6L11 1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
            </div>
            <div id="master-sub" class="sub-menu">
                <a href="{{ route('admin.categories.index') }}" class="sub-option">Category</a>
                <a href="{{ route('admin.locations.index') }}" class="sub-option">Add Location</a>
                <a href="{{ route('admin.country-codes.index') }}" class="sub-option">Country Code Master</a>
                <a href="{{ route('admin.currencies.index') }}" class="sub-option">Currency Master</a>
                <a href="{{ route('admin.levels.index') }}" class="sub-option">Level Master</a>
                <a href="{{ route('admin.features.index') }}" class="sub-option">Features</a>
                <a href="{{ route('admin.video-categories.index') }}" class="sub-option">Video Category</a>
                <a href="{{ route('admin.plans.index') }}" class="sub-option">Plans</a>
            </div>
        </div>

         <a href="{{ route('admin.promptinglist') }}" class="nav-item {{ request()->routeIs('admin.promptinglist') ? 'active' : '' }}">
                <div class="nav-icon">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M10 17.5C14.1421 17.5 17.5 14.1421 17.5 10C17.5 5.85786 14.1421 2.5 10 2.5C5.85786 2.5 2.5 5.85786 2.5 10C2.5 14.1421 5.85786 17.5 10 17.5Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M6.66669 10.8333H13.3334" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M10 7.5V14.1667" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <span>Prompting List</span>
          </a>

        <a href="{{ route('admin.displayprompts') }}" class="nav-item {{ request()->routeIs('admin.displayprompts') ? 'active' : '' }}">
            <div class="nav-icon">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M10 17.5C14.1421 17.5 17.5 14.1421 17.5 10C17.5 5.85786 14.1421 2.5 10 2.5C5.85786 2.5 2.5 5.85786 2.5 10C2.5 14.1421 5.85786 17.5 10 17.5Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M10 5V10L13.3333 11.6667" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <span>Prompt</span>
        </a>

        <a href="{{ route('admin.prompt.index') }}" class="nav-item {{ request()->routeIs('admin.prompt.index') ? 'active' : '' }}">
            <div class="nav-icon">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M10 17.5C14.1421 17.5 17.5 14.1421 17.5 10C17.5 5.85786 14.1421 2.5 10 2.5C5.85786 2.5 2.5 5.85786 2.5 10C2.5 14.1421 5.85786 17.5 10 17.5Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M10 5V10L13.3333 11.6667" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <span>Manage Prompts</span>
        </a>

        <a href="{{ route('admin.prompter-payments.index') }}" class="nav-item {{ request()->routeIs('admin.prompter-payments.*') ? 'active' : '' }}">
            <div class="nav-icon">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M16.6667 5.83333H3.33334C2.41286 5.83333 1.66667 6.57952 1.66667 7.5V15.8333C1.66667 16.7538 2.41286 17.5 3.33334 17.5H16.6667C17.5872 17.5 18.3333 16.7538 18.3333 15.8333V7.5C18.3333 6.57952 17.5872 5.83333 16.6667 5.83333Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M5.83331 5.83333V4.16667C5.83331 3.72464 6.00891 3.30072 6.32147 2.98816C6.63403 2.67559 7.05795 2.5 7.49998 2.5H12.5C12.942 2.5 13.3659 2.67559 13.6785 2.98816C13.9911 3.30072 14.1666 3.72464 14.1666 4.16667V5.83333" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M10 9.16667V13.75" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M8.33331 12.0833H11.6666" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <span>Prompter Payments</span>
        </a>
    </nav>

   
        
        @if(session('admin'))
            <div class="user-profile">
                <div class="user-avatar">{{ strtoupper(substr(session('admin')['name'] ?? '', 0, 2)) }}</div>
                <div class="user-info">
                    <div class="user-name">{{ session('admin')['name'] ?? 'Admin' }}</div>
                    <div class="user-email">{{ session('admin')['email'] ?? '' }}</div>
                </div>
            </div>

            <!-- Logout Form -->
            <form method="POST" action="{{ route('admin.logout') }}" class="mt-2">
                @csrf
                
            </form>
        @else
            <div class="user-profile">
                <div class="user-avatar">GU</div>
                <div class="user-info">
                    <div class="user-name">Guest User</div>
                    <div class="user-email">guest@example.com</div>
                </div>
            </div>
            <div class="mt-2">
                <a href="{{ route('admin.login') }}" class="btn btn-link text-decoration-none p-0 text-muted">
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
            padding-bottom: 12px;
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
            --shadow-lg: 0 8px 32px rgba(0, 102, 255, 0.16);
            --gradient-primary: linear-gradient(135deg, #0066ff 0%, #0052cc 100%);
            --gradient-light: linear-gradient(135deg, #e6f0ff 0%, #f0f5ff 100%);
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
    transition: transform 0.3s ease;
}

.sidebar-mobile-open {
    transform: translateX(0);
}

.sidebar-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    background: rgba(0, 0, 0, 0.5);
    display: none;
    z-index: 1000;
}

/* Company Selector */
.company-selector {
    display: flex;
    align-items: center;
    padding: 12px 16px;
    background: #FFFFFF;
    border: 1px solid #E5E7EB;
    border-radius: 8px;
    margin-bottom: 24px;
    cursor: pointer;
    transition: all 0.2s ease;
}

.company-selector:hover {
    background-color: #F3F4F6;
}

.company-avatar {
    width: 32px;
    height: 32px;
    background-color: #E5E7EB;
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 14px;
    color: #374151;
    margin-right: 12px;
}

.company-name {
    font-weight: 500;
    font-size: 14px;
    color: #111827;
    flex-grow: 1;
}

.dropdown-arrow {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 20px;
    height: 20px;
    transition: transform 0.2s ease;
}

.dropdown-arrow.rotate-180 {
    transform: rotate(180deg);
}

/* Navigation Menu */
.nav-menu {
    display: flex;
    flex-direction: column;
    gap: 2px;
    flex-grow: 1;
    overflow-y: auto;
    padding-right: 4px;
}

.nav-item {
    display: flex;
    align-items: center;
    padding: 10px 12px;
    border-radius: 6px;
    text-decoration: none;
    color: #374151;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.2s ease;
    position: relative;
    margin-bottom: 2px;
}

.nav-item:hover {
    background-color: #F3F4F6;
    color: #111827;
}

.nav-item.active {
    background-color: rgba(235, 234, 252, 1);
    color: black;
    font-weight: 600;
}

.nav-item.active .nav-icon {
    color: rgb(91, 85, 255);
}

.nav-icon {
    width: 20px;
    height: 20px;
    margin-right: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #6B7280;
    position: relative;
    flex-shrink: 0;
}

/* Submenu styles */
.nav-item.has-submenu {
    flex-direction: column;
    align-items: stretch;
    padding: 0;
}

.nav-item-content {
    display: flex;
    align-items: center;
    padding: 10px 12px;
    cursor: pointer;
    border-radius: 6px;
}

.nav-item-content:hover {
    background-color: #F3F4F6;
}

.sub-menu {
    padding-left: 32px;
    margin-top: 4px;
    display: none;
}

.sub-option {
    display: block;
    padding: 8px 12px;
    color: #3B82F6;
    font-size: 13px;
    text-decoration: none;
    border-radius: 4px;
    margin-bottom: 2px;
    transition: all 0.2s;
}

.sub-option:hover {
    background-color: #EFF6FF;
    color: #2563EB;
}

/* Bottom Section */
.bottom-section {
    margin-top: auto;
    padding-top: 8px;
    border-top: 1px solid #E5E7EB;
    padding-top: 16px;
}

.divider {
    height: 1px;
    background-color: #E5E7EB;
    margin: 16px 0;
}

/* User Profile */
.user-profile {
    display: flex;
    align-items: center;
    padding: 12px 8px;
    border-radius: 8px;
    transition: all 0.2s ease;
    cursor: pointer;
}

.user-profile:hover {
    background-color: #F3F4F6;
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
    font-size: 14px;
    color: #374151;
    margin-right: 12px;
    flex-shrink: 0;
}

.user-info {
    display: flex;
    flex-direction: column;
    flex-grow: 1;
    min-width: 0;
}

.user-name {
    font-weight: 500;
    font-size: 14px;
    color: #111827;
    line-height: 1.4;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.user-email {
    font-size: 12px;
    color: #6B7280;
    line-height: 1.4;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* Scrollbar styling */
.nav-menu::-webkit-scrollbar {
    width: 4px;
}

.nav-menu::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 4px;
}

.nav-menu::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 4px;
}

.nav-menu::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}

/* Mobile responsiveness */
@media (max-width: 991px) {
    .sidebar {
        width: 280px;
        transform: translateX(-100%);
    }

    .sidebar-mobile-open {
        width: 80vw;
        transform: translateX(0);
    }

    .sidebar-wrapper .sidebar-mobile-open ~ .sidebar-overlay {
        left: 80vw;
        width: 20vw;
    }

    .sub-menu {
        padding-left: 20px;
    }

    .nav-menu {
        gap: 1px;
    }

    .sidebar {
        padding: 20px 16px;
    }

    .logo {
        font-size: 1.6rem;
    }

    .nav-item {
        font-size: 13px;
        padding: 12px 10px;
    }

    .user-avatar {
        width: 36px;
        height: 36px;
        font-size: 12px;
    }

    .user-name {
        font-size: 13px;
    }

    .user-email {
        font-size: 11px;
    }
}
</style>