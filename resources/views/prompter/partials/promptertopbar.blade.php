<div class="topbar">
    <div class="topbar-content">
        <button class="menu-toggle" aria-label="Toggle menu" onclick="toggleSidebar()">
            <span class="menu-bar"></span>
            <span class="menu-bar"></span>
            <span class="menu-bar"></span>
        </button>
        <div class="user-menu">
            <div class="user-icon" onclick="togglePrompterUserMenu()" title="Account">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M20 21V19C20 17.9391 19.5786 16.9217 18.8284 16.1716C18.0783 15.4214 17.0609 15 16 15H8C6.93913 15 5.92172 15.4214 5.17157 16.1716C4.42143 16.9217 4 17.9391 4 19V21" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M12 11C14.2091 11 16 9.20914 16 7C16 4.79086 14.2091 3 12 3C9.79086 3 8 4.79086 8 7C8 9.20914 9.79086 11 12 11Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <div id="prompter-user-dropdown" class="user-dropdown">
                <form method="POST" action="{{ route('prompter.logout') }}">
                    @csrf
                    <button type="submit" class="dropdown-item w-100 text-start">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M6 12L10 8L6 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M10 8H2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
    <div class="topbar-shadow"></div>
    
</div>

<style>
    .topbar { position: sticky; top: 0; z-index: 100; background: #fff; box-shadow: 0 2px 12px rgba(0,0,0,0.08); border-bottom: 1px solid #e5e7eb; }
    .topbar-shadow { height: 1px; box-shadow: 0 4px 8px rgba(0,0,0,0.06); }
    .topbar-content { height: 56px; display: flex; align-items: center; justify-content: flex-end; padding: 0 16px; }
    .menu-toggle { display: none; width: 40px; height: 40px; border-radius: 8px; border: 1px solid #e5e7eb; background: #f9fafb; align-items: center; justify-content: center; gap: 4px; flex-direction: column; cursor: pointer; }
    .menu-bar { width: 20px; height: 2px; background: #374151; display: block; }
    .user-menu { position: relative; }
    .user-icon { width: 38px; height: 38px; border-radius: 50%; background: #f3f4f6; border: 1px solid #e5e7eb; display: flex; align-items: center; justify-content: center; color: #6b7280; cursor: pointer; transition: .2s; }
    .user-icon:hover { background: #e5e7eb; color: #111827; }
    .user-dropdown { position: absolute; top: 110%; right: 0; background: #fff; border: 1px solid #e5e7eb; border-radius: 10px; box-shadow: 0 10px 20px rgba(0,0,0,0.12); min-width: 160px; display: none; overflow: hidden; }
    .dropdown-item { display: flex; gap: 8px; align-items: center; padding: 10px 14px; background: transparent; border: none; cursor: pointer; font-size: 14px; color: #374151; }
    .dropdown-item:hover { background: #f9fafb; color: #111827; }

    @media (max-width: 992px) {
        .menu-toggle { display: inline-flex; }
        .topbar-content { justify-content: space-between; }
    }
</style>

<script>
    function togglePrompterUserMenu(){
        const dd = document.getElementById('prompter-user-dropdown');
        dd.style.display = dd.style.display === 'block' ? 'none' : 'block';
    }
    document.addEventListener('click', function(e){
        const menu = document.querySelector('.user-menu');
        const dd = document.getElementById('prompter-user-dropdown');
        if (menu && dd && !menu.contains(e.target)) dd.style.display = 'none';
    });
</script>
