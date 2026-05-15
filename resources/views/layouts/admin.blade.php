<!DOCTYPE html>
@inject('authUser', 'Illuminate\Support\Facades\Auth')
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - @yield('title', 'Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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
            overflow-x: hidden;
        }

        body.overflow-hidden {
            overflow: hidden;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            margin: 0;
            padding: calc(var(--header-height) + 30px) 0 0 0;
            width: 100vw;
            min-height: 100vh;
            transition: all 0.3s ease;
            background-color: #ffffff;
            position: relative;
            overflow-x: hidden;
            overflow-y: auto; /* allow vertical scrolling */
           
        }

        .content-wrapper {
            padding: 24px 24px 24px calc(var(--sidebar-width) + 24px);
            width: 100%;
            max-width: 100vw;
            margin: 0;
            position: relative;
            right: 0;
        }

        /* Global admin content spacing responsive to sidebar */
        .admin-content {
            padding-left: var(--sidebar-width);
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
        @media (max-width: 991px) {
            .main-content {
                padding-left: 0;
                margin-left: 0;
                width: 100%;
                overflow-y: auto; /* ensure vertical scroll on small screens */
            }

            .content-wrapper {
                padding: 24px !important;
            }

            .admin-content {
                padding-left: 0;
                padding-right: 0;
            }

            /* On small screens, table containers should scroll horizontally */
            .main-content .table-responsive {
                overflow-x: auto !important;
                -webkit-overflow-scrolling: touch;
            }
            .main-content .table {
                min-width: 700px; /* force horizontal scroll if columns overflow */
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
    </style>
    @stack('styles')
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>
    @include('admin.partials.sidebar')

    @include('admin.partials.topbar')
    
    <main class="main-content">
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
        });
    </script>
    @stack('scripts')
</body>
</html>
