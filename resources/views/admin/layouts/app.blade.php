<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>@yield('title', 'Admin Diskominfo')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-2.png') }}">

    <!-- Custom fonts for this template-->
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="{{ asset('css/sb-admin-2.min.css') }}" rel="stylesheet">

    <!-- Custom styles for this page -->
    <!-- DataTables CSS -->
    <link href="{{ asset('vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">
    
    <!-- Modern Admin Styles -->
    <style>
        :root {
            --primary-color: #4f46e5;
            --primary-dark: #3730a3;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
            --info-color: #3b82f6;
            --light-gray: #f8fafc;
            --dark-gray: #64748b;
            --border-color: #e2e8f0;
            --text-primary: #1e293b;
            --text-secondary: #64748b;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: #f1f5f9;
            color: var(--text-primary);
        }

        .sidebar {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            box-shadow: var(--shadow-lg);
        }

        .sidebar-brand {
            padding: 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-brand-text {
            font-weight: 600;
            font-size: 1.1rem;
        }

        .nav-item .nav-link {
            padding: 0.65rem 1.25rem;
            margin: 0.25rem 0.75rem;
            border-radius: 0.45rem;
            transition: background 0.2s, color 0.2s, box-shadow 0.2s;
            position: relative;
            z-index: 1;
            overflow: hidden;
        }

        .nav-item .nav-link::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(255,255,255,0.13);
            opacity: 0;
            border-radius: 0.45rem;
            transition: opacity 0.2s;
            z-index: -1;
        }

        .nav-item .nav-link:hover::before {
            opacity: 1;
        }

        .nav-item .nav-link:hover {
            color: #fff;
            transform: none;
        }

        .nav-item.active .nav-link {
            background: rgba(255,255,255,0.18);
            color: #fff;
            box-shadow: 0 2px 8px rgba(79,70,229,0.10);
        }

        .nav-item.active .nav-link::before {
            opacity: 0;
        }

        .sidebar {
            background-color: #7B1FA2 !important;
        }
        .footer {
            background-color: #4A0072 !important;
        }

        .sidebar-heading {
            font-size: 0.85rem;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.6);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 1rem 1.5rem 0.5rem;
        }

        .topbar {
            background: #ffffff;
            box-shadow: var(--shadow);
            border-bottom: 1px solid var(--border-color);
        }

        .card {
            border: none;
            border-radius: 0.75rem;
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
        }

        .card:hover {
            box-shadow: var(--shadow-lg);
            transform: translateY(-2px);
        }

        .card-header {
            background: linear-gradient(135deg, var(--light-gray) 0%, #ffffff 100%);
            border-bottom: 1px solid var(--border-color);
            border-radius: 0.75rem 0.75rem 0 0 !important;
            padding: 1.25rem;
        }

        .card-header h6, .card-header h5 {
            color: var(--text-primary);
            font-weight: 600;
            margin: 0;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            border: none;
            border-radius: 0.5rem;
            padding: 0.75rem 1.5rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(79, 70, 229, 0.3);
        }

        .btn-secondary {
            background: var(--dark-gray);
            border: none;
            border-radius: 0.5rem;
            padding: 0.75rem 1.5rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            background: #475569;
            transform: translateY(-2px);
        }

        .badge {
            font-weight: 500;
            padding: 0.5rem 0.75rem;
            border-radius: 0.375rem;
            font-size: 0.8rem;
        }

        .badge-success {
            background: var(--success-color);
            color: white;
        }

        .badge-warning {
            background: var(--warning-color);
            color: white;
        }

        .badge-info {
            background: var(--info-color);
            color: white;
        }

        .badge-secondary {
            background: var(--dark-gray);
            color: white;
        }

        .table {
            border-radius: 0.5rem;
            overflow: hidden;
            border: 1px solid var(--border-color);
        }

        .table th {
            background: var(--light-gray);
            border: 1px solid var(--border-color);
            font-weight: 600;
            color: var(--text-primary);
            padding: 0.75rem;
            font-size: 0.9rem;
            text-align: center;
            vertical-align: middle;
        }

        .table td {
            border: 1px solid var(--border-color);
            padding: 0.75rem;
            vertical-align: middle;
            text-align: center;
        }

        .table-striped tbody tr:nth-of-type(odd) {
            background-color: rgba(0, 0, 0, 0.02);
        }

        .table-hover tbody tr:hover {
            background-color: rgba(79, 70, 229, 0.05);
        }

        /* Pagination Styling */
        .pagination {
            margin: 0;
            justify-content: center;
        }

        .pagination .page-item {
            margin: 0 2px;
        }

        .pagination .page-link {
            border: 1px solid var(--border-color);
            color: var(--text-primary);
            padding: 0.5rem 0.75rem;
            font-size: 0.85rem;
            border-radius: 0.375rem;
            transition: all 0.2s ease;
            min-width: 38px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .pagination .page-link:hover {
            background-color: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
            transform: translateY(-1px);
        }

        .pagination .page-item.active .page-link {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: white;
            box-shadow: 0 2px 4px rgba(79, 70, 229, 0.3);
        }

        .pagination .page-item.disabled .page-link {
            color: var(--text-secondary);
            background-color: transparent;
            border-color: var(--border-color);
        }

        /* Hide large navigation arrows */
        .pagination .page-link .fa-5x,
        .pagination .page-link .fa-4x,
        .pagination .page-link .fa-3x,
        .pagination .page-link .fa-2x,
        .pagination-arrow,
        .big-arrow {
            display: none !important;
        }

        /* Custom pagination arrows */
        .pagination .page-link[rel="prev"]::before {
            content: "‹";
            font-size: 1.2rem;
            font-weight: bold;
        }

        .pagination .page-link[rel="next"]::before {
            content: "›";
            font-size: 1.2rem;
            font-weight: bold;
        }

        /* DataTables specific styling */
        .dataTables_wrapper {
            padding: 1rem;
        }

        .dataTables_wrapper .dataTables_paginate {
            margin-top: 1rem;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            padding: 0.5rem 0.75rem !important;
            margin: 0 2px !important;
            border-radius: 0.375rem !important;
            border: 1px solid var(--border-color) !important;
            font-size: 0.85rem !important;
            min-width: 36px !important;
            height: 36px !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            text-decoration: none !important;
            transition: all 0.2s ease !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: var(--primary-color) !important;
            color: white !important;
            border-color: var(--primary-color) !important;
            transform: translateY(-1px) !important;
            box-shadow: 0 2px 4px rgba(79, 70, 229, 0.3) !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: var(--primary-color) !important;
            color: white !important;
            border-color: var(--primary-color) !important;
            box-shadow: 0 2px 4px rgba(79, 70, 229, 0.3) !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.disabled {
            background: transparent !important;
            color: #cbd5e1 !important;
            border-color: #e2e8f0 !important;
            cursor: not-allowed !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.disabled:hover {
            background: transparent !important;
            color: #cbd5e1 !important;
            border-color: #e2e8f0 !important;
            transform: none !important;
            box-shadow: none !important;
        }

        .dataTables_wrapper .dataTables_length select,
        .dataTables_wrapper .dataTables_filter input {
            border: 1px solid var(--border-color);
            border-radius: 0.375rem;
            padding: 0.5rem 0.75rem;
            font-size: 0.9rem;
        }

        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter {
            margin-bottom: 1rem;
        }

        .dataTables_wrapper .dataTables_info {
            margin-top: 1rem;
            color: var(--text-secondary);
            font-size: 0.9rem;
        }

        /* Enhanced table styling for all admin tables */
        .admin-table {
            border: 1px solid var(--border-color);
            border-radius: 0.5rem;
            overflow: hidden;
            background: white;
            box-shadow: var(--shadow);
        }

        .admin-table th {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border: 1px solid var(--border-color);
            font-weight: 600;
            color: var(--text-primary);
            padding: 0.75rem;
            font-size: 0.9rem;
            text-align: center;
            vertical-align: middle;
        }

        .admin-table td {
            border: 1px solid var(--border-color);
            padding: 0.75rem;
            vertical-align: middle;
            text-align: center;
            background: white;
        }

        .admin-table.table-striped tbody tr:nth-of-type(odd) {
            background-color: rgba(248, 250, 252, 0.5);
        }

        .admin-table.table-striped tbody tr:nth-of-type(odd) td {
            background-color: rgba(248, 250, 252, 0.5);
        }

        .admin-table.table-hover tbody tr:hover {
            background-color: rgba(79, 70, 229, 0.05);
        }

        .admin-table.table-hover tbody tr:hover td {
            background-color: rgba(79, 70, 229, 0.05);
        }

        @media (max-width: 768px) {
            .dataTables_wrapper .dataTables_length,
            .dataTables_wrapper .dataTables_filter {
                text-align: center;
                margin-bottom: 0.5rem;
            }
            
            .dataTables_wrapper .dataTables_paginate .paginate_button {
                padding: 0.375rem 0.5rem !important;
                font-size: 0.8rem !important;
                min-width: 32px !important;
                height: 32px !important;
            }
        }

        .breadcrumb {
            background: transparent;
            padding: 0;
            margin: 0;
        }

        .breadcrumb-item + .breadcrumb-item::before {
            content: "/";
            color: var(--text-secondary);
        }

        .breadcrumb-item a {
            color: var(--primary-color);
            text-decoration: none;
        }

        .breadcrumb-item.active {
            color: var(--text-secondary);
        }

        .img-profile {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 2px solid var(--border-color);
        }

        .dropdown-menu {
            border: none;
            box-shadow: var(--shadow-lg);
            border-radius: 0.5rem;
        }

        .dropdown-item {
            padding: 0.75rem 1.25rem;
            border-radius: 0.375rem;
            margin: 0.25rem;
        }

        .dropdown-item:hover {
            background: var(--light-gray);
        }

        .container-fluid {
            padding: 2rem;
        }

        .text-gray-800 {
            color: var(--text-primary) !important;
        }

        .text-gray-600 {
            color: var(--text-secondary) !important;
        }

        .bg-gradient-primary {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%) !important;
        }

        .shadow {
            box-shadow: var(--shadow) !important;
        }

        .mb-4 {
            margin-bottom: 2rem !important;
        }

        .modern-info-card {
            background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
            border-left: 4px solid var(--primary-color);
        }

        .modern-stat-card {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            color: white;
        }

        .modern-stat-card .card-body {
            padding: 2rem;
        }

        .modern-stat-icon {
            font-size: 3rem;
            opacity: 0.7;
        }

        @media (max-width: 768px) {
            .container-fluid {
                padding: 1rem;
            }
            
            .card {
                margin-bottom: 1rem;
            }
        }
    </style>
    @stack('styles')
</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        @include('admin.partials.sidebar')

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                @include('admin.partials.topbar')

                <!-- Begin Page Content -->
                <div class="container-fluid">
                    @yield('content')
                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->
             
        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->



    <!-- Logout Modal-->
    @include('admin.partials.logout-modal')

    <!-- Bootstrap core JavaScript-->
    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Core plugin JavaScript-->
    <script src="{{ asset('vendor/jquery-easing/jquery.easing.min.js') }}"></script>

    <!-- Custom scripts for all pages-->
    <script src="{{ asset('js/sb-admin-2.min.js') }}"></script>

    <!-- Page level plugins -->
    <script src="{{ asset('vendor/chart.js/Chart.min.js') }}"></script>

    <!-- Page level custom scripts - only load if chart elements exist -->
    <script>
        // Check if chart elements exist before loading chart scripts
        document.addEventListener('DOMContentLoaded', function() {
            if (document.getElementById('myAreaChart') || 
                document.getElementById('myPieChart') || 
                document.getElementById('myBarChart')) {
                
                // Load chart demo scripts only if needed
                var scripts = [
                    '{{ asset('js/demo/chart-area-demo.js') }}',
                    '{{ asset('js/demo/chart-pie-demo.js') }}',
                    '{{ asset('js/demo/chart-bar-demo.js') }}'
                ];
                
                scripts.forEach(function(src) {
                    var script = document.createElement('script');
                    script.src = src;
                    document.head.appendChild(script);
                });
            }
        });
    </script>

    <!-- Page level plugins -->
    <script src="{{ asset('vendor/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>
    @stack('scripts')

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
    document.addEventListener("DOMContentLoaded", function () {
        var alertBox = document.getElementById("auth-alert");
        if (alertBox && window.Swal) {
            var type = alertBox.dataset.type;
            var message = alertBox.dataset.message;
            if (type && message) {
                Swal.fire({
                    icon: type,
                    title: message,
                    showConfirmButton: false,
                    timer: 1800,
                });
            }
        }
    });
    </script>
</body>

</html>
