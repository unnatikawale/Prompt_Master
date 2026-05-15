<!DOCTYPE html>
@inject('authUser', 'Illuminate\Support\Facades\Auth')
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - @yield('title', 'Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --sidebar-width: 280px;
            --header-height: 60px;
            --primary-color: #4F46E5;
            --success-color: #10B981;
            --danger-color: #EF4444;
            --text-color: #1F2937;
            --text-muted: #6B7280;
            --border-color: #E5E7EB;
            --bg-light: #F9FAFB;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background-color: #F9FAFB;
            color: var(--text-color);
            line-height: 1.5;
            min-height: 100vh;
            display: flex;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 0;
            width: 100%;
            min-height: 100vh;
            transition: all 0.3s ease;
            background-color: #ffffff;
            position: relative;
            padding-left: var(--sidebar-width);
            padding-top: 0; /* ensure topbar sits flush to the top */
        }

        .content-wrapper {
            padding: 24px;
            width: 100%;
            max-width: 100%;
            margin: 0;
        }

        /* Cards */
        .card {
            border: none;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            margin-bottom: 24px;
        }

        .card-header {
            background-color: #fff;
            border-bottom: 1px solid var(--border-color);
            padding: 16px 24px;
            border-top-left-radius: 8px !important;
            border-top-right-radius: 8px !important;
        }

        .card-body {
            padding: 24px;
        }

        /* Tables */
        .table {
            margin-bottom: 0;
        }

        .table thead th {
            background-color: #F9FAFB;
            color: var(--text-muted);
            font-weight: 500;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            border-bottom: 1px solid var(--border-color);
            padding: 12px 16px;
        }

        .table tbody td {
            padding: 16px;
            vertical-align: middle;
            border-color: var(--border-color);
        }

        /* Buttons */
        .btn {
            font-weight: 500;
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 0.875rem;
            line-height: 1.5;
        }

        .btn-sm {
            padding: 4px 12px;
            font-size: 0.75rem;
        }

        .btn-success {
            background-color: var(--success-color);
            border-color: var(--success-color);
        }

        .btn-danger {
            background-color: var(--danger-color);
            border-color: var(--danger-color);
        }

        /* Responsive */
        @media (max-width: 992px) {
            .main-content {
                padding-left: 0;
                margin-left: 0;
                width: 100%;
            }
            /* When sidebar is open on mobile, prevent background scroll */
            body.sidebar-open {
                overflow: hidden;
            }
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .fade-in {
            animation: fadeIn 0.3s ease-out;
        }

        /* Sidebar mobile/off-canvas behavior */
        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
                position: fixed;
                top: 0; bottom: 0; left: 0;
                height: 100vh;
                width: var(--sidebar-width);
                z-index: 1040; /* above content, below overlay if needed */
            }
            body.sidebar-open .sidebar {
                transform: translateX(0);
            }
            /* Backdrop overlay */
            .sidebar-backdrop {
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,0.4);
                z-index: 1035;
                opacity: 0;
                pointer-events: none;
                transition: opacity 0.3s ease;
            }
            body.sidebar-open .sidebar-backdrop {
                opacity: 1;
                pointer-events: auto;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    @include('prompter.partials.promptersidebar')
    
    <main class="main-content">
        @include('prompter.partials.promptertopbar')
        @yield('content')
    </main>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleSubMenu(menuId) {
            const subMenu = document.getElementById(menuId + '-sub');
            const arrow = document.querySelector(`[onclick="toggleSubMenu('${menuId}')"] .dropdown-arrow`);
            
            if (subMenu) {
                subMenu.style.display = subMenu.style.display === 'block' ? 'none' : 'block';
                if (arrow) {
                    arrow.classList.toggle('rotate-180');
                }
            }
        }
        
        // Initialize submenus
        document.addEventListener('DOMContentLoaded', function() {
            // Close all submenus by default
            document.querySelectorAll('.sub-menu').forEach(menu => {
                menu.style.display = 'none';
            });

            // Add fade-in animation to alerts
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                alert.classList.add('fade-in');
            });

            // Inject backdrop element for mobile sidebar
            const backdrop = document.createElement('div');
            backdrop.className = 'sidebar-backdrop';
            backdrop.addEventListener('click', () => {
                document.body.classList.remove('sidebar-open');
            });
            document.body.appendChild(backdrop);

            // Close sidebar if resizing back to desktop
            window.addEventListener('resize', () => {
                if (window.innerWidth > 992) {
                    document.body.classList.remove('sidebar-open');
                }
            });
        });

        // Toggle sidebar for mobile
        function toggleSidebar() {
            document.body.classList.toggle('sidebar-open');
        }
    </script>
    @stack('scripts')
</body>
</html>
