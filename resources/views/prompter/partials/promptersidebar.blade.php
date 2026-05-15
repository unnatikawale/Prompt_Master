<div class="sidebar">
    <div class="logo">PromptMaster</div>

    <!-- Navigation Menu -->
    <nav class="nav-menu">
        <a href="{{ route('prompter.prompt.create') }}"
            class="nav-item {{ request()->routeIs('prompter.prompt.*') ? 'active' : '' }}">
            <div class="nav-icon">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M3 10L5 8M5 8L10 3L15 8M5 8V17H15V8M15 8L17 10M13 17V11H7V17" stroke="currentColor"
                        stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </div>
            <span>Prompt</span>
        </a>

        <a href="{{ route('prompter.earning') }}" class="nav-item">
            <div class="nav-icon">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M4 4H16V8H4V4Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                        stroke-linejoin="round" />
                    <path d="M4 12H16V16H4V12Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </div>
            <span>Earning</span>
        </a>

        <a href="{{ route('razorpay.prompterpayment') }}"
            class="nav-item {{ request()->routeIs('razorpay.*') ? 'active' : '' }}">
            <div class="nav-icon">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M10 2.5L12.061 7.43934L17.5 7.96954L13.25 11.5607L14.3873 16.9695L10 14.25L5.6127 16.9695L6.75 11.5607L2.5 7.96954L7.939 7.43934L10 2.5Z"
                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </div>
            <span>Payment</span>
        </a>

        <a href="#" class="nav-item">
            <div class="nav-icon">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M5 3.33334H15C15.9205 3.33334 16.6667 4.07953 16.6667 5.00001V15C16.6667 15.9205 15.9205 16.6667 15 16.6667H5C4.07953 16.6667 3.33334 15.9205 3.33334 15V5.00001C3.33334 4.07953 4.07953 3.33334 5 3.33334Z"
                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M6.66666 8.33334H13.3333" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                        stroke-linejoin="round" />
                    <path d="M6.66666 11.6667H10.8333" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </div>
            <span>Option 4</span>
        </a>
    </nav>

    <!-- Logged-in Prompter Info -->
    @php
        $user = session('prompter') ?? Auth::user();
    @endphp

    @if($user)
        <div class="user-profile">
            <div class="user-avatar">{{ strtoupper(substr($user->name, 0, 2)) }}</div>
            <div class="user-info">
                <div class="user-name">{{ $user->name }}</div>
                <div class="user-email">{{ $user->email }}</div>
            </div>
        </div>
    @else
        <div class="user-profile">
            <div class="user-avatar">GU</div>
            <div class="user-info">
                <div class="user-name">Guest User</div>
                <div class="user-email">guest@example.com</div>
            </div>
        </div>
    @endif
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
        z-index: 1000;
        border-right: 1px solid #E5E7EB;
    }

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

    /* User Profile block */
    .user-profile {
        display: flex;
        align-items: center;
        padding: 12px 8px;
        border-radius: 8px;
        transition: all 0.2s ease;
        cursor: default;
        margin-top: 8px;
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

    @media (max-width: 992px) {

        /* Off-canvas styles are defined in layout. Only adjust sizing here */
        .sidebar {
            width: 80vw;
            max-width: 320px;
            border-right: 1px solid #E5E7EB;
            z-index: 1050;
        }

        .nav-menu {
            flex-direction: column;
            overflow-x: hidden;
        }

        .nav-item {
            white-space: normal;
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