<?php
// Ensure no output before this
if (!defined('DB_HOST')) {
    require_once '../config.php';
}

requireLogin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?><?php echo APP_NAME; ?></title>
    
    <!-- Enhanced CSS Libraries -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.32/dist/sweetalert2.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #667eea;
            --primary-dark:rgb(90, 103, 216);
            --secondary-color:rgb(118, 75, 162);
            --success-color: #48bb78;
            --danger-color: #f56565;
            --warning-color: #ed8936;
            --info-color: #4299e1;
            --dark-color: #2d3748;
            --light-color:rgb(255, 255, 255);
            --border-radius: 12px;
            --shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            --shadow-hover: 0 20px 40px rgba(0, 0, 0, 0.15);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        * {
            box-sizing: border-box;
        }
        
        body {
            background: linear-gradient(135deg,rgb(241, 241, 241) 0%, #c3cfe2 100%);
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: var(--dark-color);
            overflow-x: hidden;
        }
        
        /* Enhanced Navigation */
        .navbar {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            box-shadow: var(--shadow);
            backdrop-filter: blur(20px);
            border: none;
            transition: var(--transition);
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }
        
        .navbar-nav .nav-link {
            color: rgba(255, 255, 255, 0.9) !important;
            font-weight: 500;
            transition: var(--transition);
            border-radius: 8px;
            margin: 0 2px;
            padding: 8px 16px !important;
        }
        
        .navbar-nav .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
        }
        
        .dropdown-menu {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            border: none;
            box-shadow: var(--shadow);
            border-radius: var(--border-radius);
            margin-top: 10px;
        }
        
        .dropdown-item {
            padding: 12px 20px;
            transition: var(--transition);
        }
        
        .dropdown-item:hover {
            background-color: rgba(102, 126, 234, 0.1);
            color: var(--primary-color);
        }
        
        /* Modern Sidebar */
        .sidebar {
            background: white;
            min-height: calc(100vh - 76px);
            box-shadow: var(--shadow);
            border-radius: 0 var(--border-radius) var(--border-radius) 0;
            position: sticky;
            top: 76px;
            z-index: 1000;
        }
        
        .sidebar .nav-link {
            color: var(--dark-color);
            padding: 16px 24px;
            margin: 4px 12px;
            border-radius: var(--border-radius);
            transition: var(--transition);
            font-weight: 500;
            position: relative;
            overflow: hidden;
        }
        
        .sidebar .nav-link::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 4px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            transform: scaleY(0);
            transition: var(--transition);
        }
        
        .sidebar .nav-link:hover, 
        .sidebar .nav-link.active {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
            color: var(--primary-color);
            transform: translateX(8px);
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.2);
        }
        
        .sidebar .nav-link:hover::before,
        .sidebar .nav-link.active::before {
            transform: scaleY(1);
        }
        
        .sidebar .nav-link i {
            width: 20px;
            margin-right: 12px;
            transition: var(--transition);
        }
        
        .sidebar .nav-link:hover i {
            transform: scale(1.1);
        }
        
        /* Enhanced Cards */
        .card {
            border: none;
            box-shadow: var(--shadow);
            border-radius: var(--border-radius);
            transition: var(--transition);
            overflow: hidden;
            background: white;
        }
        
        .card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-hover);
        }
        
        .card-header {
            background: linear-gradient(135deg,rgb(37, 58, 175), #e6e9ff);
            border-bottom: 1px solidrgb(97, 100, 104);
            padding: 20px;
            font-weight: 600;
        }
        
        /* Fixed Stat Cards */
        .stat-card {
            --stat-bg: white;
            --stat-text: #2d3748;
            --stat-label: #718096;
            --stat-border: var(--primary-color);
            
            background: var(--stat-bg);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            transition: var(--transition);
            overflow: hidden;
            position: relative;
            border-top: 4px solid var(--stat-border);
        }
        
        .stat-card.primary {
            --stat-border: var(--primary-color);
        }
        
        .stat-card.success {
            --stat-border: var(--success-color);
        }
        
        .stat-card.warning {
            --stat-border: var(--warning-color);
        }
        
        .stat-card.danger {
            --stat-border: var(--danger-color);
        }
        
        .stat-card.info {
            --stat-border: var(--info-color);
        }
        
        .stat-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: var(--shadow-hover);
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 0;
            color: var(--stat-text);
        }
        
        .stat-card.primary .stat-number {
            color: var(--primary-color);
        }
        
        .stat-card.success .stat-number {
            color: var(--success-color);
        }
        
        .stat-card.warning .stat-number {
            color: var(--warning-color);
        }
        
        .stat-card.danger .stat-number {
            color: var(--danger-color);
        }
        
        .stat-card.info .stat-number {
            color: var(--info-color);
        }
        
        .stat-label {
            font-size: 0.875rem;
            color: var(--stat-label);
            margin-bottom: 0;
            font-weight: 500;
        }
        
        .stat-icon {
            font-size: 3rem;
            opacity: 0.15;
            transition: var(--transition);
        }
        
        .stat-card:hover .stat-icon {
            opacity: 0.25;
            transform: scale(1.1);
        }
        
        /* Enhanced Top Products Card */
        .top-products-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            box-shadow: var(--shadow-hover);
            overflow: hidden;
        }
        
        .top-products-header {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.9), rgba(118, 75, 162, 0.9));
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .top-products-card .card-body {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }
        
        /* Enhanced Buttons */
        .btn {
            border-radius: var(--border-radius);
            font-weight: 600;
            padding: 12px 24px;
            transition: var(--transition);
            border: none;
            position: relative;
            overflow: hidden;
        }
        
        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: var(--transition);
        }
        
        .btn:hover::before {
            left: 100%;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, var(--primary-dark), #4c51bf);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }
        
        .btn-success {
            background: linear-gradient(135deg, var(--success-color), #38a169);
        }
        
        .btn-success:hover {
            background: linear-gradient(135deg, #38a169, #2f855a);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(72, 187, 120, 0.4);
        }
        
        .btn-danger {
            background: linear-gradient(135deg, var(--danger-color), #e53e3e);
        }
        
        .btn-danger:hover {
            background: linear-gradient(135deg, #e53e3e, #c53030);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(245, 101, 101, 0.4);
        }
        
        .btn-warning {
            background: linear-gradient(135deg, var(--warning-color), #dd6b20);
        }
        
        .btn-warning:hover {
            background: linear-gradient(135deg, #dd6b20, #c05621);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(237, 137, 54, 0.4);
        }
        
        .btn-info {
            background: linear-gradient(135deg, var(--info-color), #3182ce);
        }
        
        .btn-info:hover {
            background: linear-gradient(135deg, #3182ce, #2c5282);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(66, 153, 225, 0.4);
        }
        
        .btn-sm {
            padding: 8px 16px;
            font-size: 0.875rem;
        }
        
        .btn-lg {
            padding: 16px 32px;
            font-size: 1.125rem;
        }
        
        /* Enhanced Tables */
        .table {
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow);
            background: white;
        }
        
        .table thead th {
            background: linear-gradient(135deg, #f8f9ff, #e6e9ff);
            border-top: none;
            border-bottom: 2px solid #e2e8f0;
            font-weight: 600;
            color: var(--dark-color);
            padding: 20px;
        }
        
        .table tbody tr {
            transition: var(--transition);
        }
        
        .table tbody tr:hover {
            background-color: rgba(102, 126, 234, 0.05);
            transform: scale(1.01);
        }
        
        .table tbody td {
            padding: 16px 20px;
            border-color: #f1f5f9;
        }
        
        /* Enhanced Forms */
        .form-control, .form-select {
            border: 2px solid #e2e8f0;
            border-radius: var(--border-radius);
            padding: 12px 16px;
            font-weight: 500;
            transition: var(--transition);
            background-color: white;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
            transform: translateY(-2px);
        }
        
        .input-group-text {
            background: linear-gradient(135deg, #f8f9ff, #e6e9ff);
            border: 2px solid #e2e8f0;
            border-right: none;
            font-weight: 600;
        }
        
        /* Enhanced Badges */
        .badge {
            font-weight: 600;
            padding: 8px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
        }
        
        /* Enhanced Alerts */
        .alert {
            border: none;
            border-radius: var(--border-radius);
            padding: 20px;
            font-weight: 500;
            box-shadow: var(--shadow);
        }
        
        .alert-success {
            background: linear-gradient(135deg, rgba(72, 187, 120, 0.1), rgba(56, 161, 105, 0.1));
            border-left: 4px solid var(--success-color);
        }
        
        .alert-danger {
            background: linear-gradient(135deg, rgba(245, 101, 101, 0.1), rgba(229, 62, 62, 0.1));
            border-left: 4px solid var(--danger-color);
        }
        
        .alert-warning {
            background: linear-gradient(135deg, rgba(237, 137, 54, 0.1), rgba(221, 107, 32, 0.1));
            border-left: 4px solid var(--warning-color);
        }
        
        .alert-info {
            background: linear-gradient(135deg, rgba(66, 153, 225, 0.1), rgba(49, 130, 206, 0.1));
            border-left: 4px solid var(--info-color);
        }
        
        /* Mobile Responsiveness */
        @media (max-width: 991px) {
            .navbar-nav {
                background: rgba(102, 126, 234, 0.95);
                backdrop-filter: blur(10px);
                border-radius: var(--border-radius);
                margin-top: 1rem;
                padding: 1rem;
            }
            
            .dropdown-menu {
                background: rgba(255, 255, 255, 0.95);
                backdrop-filter: blur(10px);
                border: 1px solid rgba(255, 255, 255, 0.2);
                box-shadow: var(--shadow);
            }
        }
        
        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                left: -100%;
                top: 76px;
                width: 280px;
                height: calc(100vh - 76px);
                z-index: 1050;
                transition: var(--transition);
                border-radius: 0;
                box-shadow: var(--shadow-hover);
            }
            
            .sidebar.show {
                left: 0;
            }
            
            .sidebar-overlay {
                position: fixed;
                top: 76px;
                left: 0;
                width: 100%;
                height: calc(100vh - 76px);
                background: rgba(0, 0, 0, 0.5);
                z-index: 1040;
                opacity: 0;
                visibility: hidden;
                transition: var(--transition);
            }
            
            .sidebar-overlay.show {
                opacity: 1;
                visibility: visible;
            }
            
            .main-content {
                margin-left: 0;
                padding: 20px 15px;
            }
            
            .stat-number {
                font-size: 2rem;
            }
            
            .card-body {
                padding: 15px;
            }
            
            .table-responsive {
                border-radius: var(--border-radius);
                box-shadow: var(--shadow);
            }
            
            .btn {
                width: 100%;
                margin-bottom: 8px;
            }
            
            .btn-group .btn {
                width: auto;
                margin-bottom: 0;
            }
        }
        
        @media (max-width: 576px) {
            .navbar-brand {
                font-size: 1rem;
            }
            
            .navbar-toggler {
                padding: 0.25rem 0.5rem;
                font-size: 0.875rem;
            }
            
            .stat-number {
                font-size: 1.8rem;
            }
            
            .card-header {
                padding: 15px;
            }
            
            .sidebar .nav-link {
                padding: 14px 20px;
                margin: 3px 10px;
            }
        }
        
        /* Enhanced Loading States */
        .loading {
            position: relative;
            pointer-events: none;
            opacity: 0.6;
        }
        
        .loading::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 20px;
            height: 20px;
            margin: -10px 0 0 -10px;
            border: 2px solid var(--primary-color);
            border-top: 2px solid transparent;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border-radius: 4px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, var(--primary-dark), var(--secondary-color));
        }
        
        /* Animation Classes */
        .fade-in {
            animation: fadeIn 0.6s ease-out;
        }
        
        .slide-up {
            animation: slideUp 0.6s ease-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        @keyframes slideUp {
            from { 
                opacity: 0; 
                transform: translateY(30px); 
            }
            to { 
                opacity: 1; 
                transform: translateY(0); 
            }
        }
        
        /* Enhanced Modal */
        .modal-content {
    border: none;
    border-radius: var(--border-radius);
    box-shadow: var(--shadow-hover);
    background:rgb(59, 63, 66);
    overflow: hidden;
}
        
        .modal-header {
            background: linear-gradient(135deg,rgba(71, 83, 196, 0.6),rgba(80, 44, 165, 0.69));
            border-bottom: 1px solid #e2e8f0;
        }
        
        /* Print Styles */
        @media print {
            .sidebar, .navbar, .btn, .modal, .alert {
                display: none !important;
            }
            
            .main-content {
                margin-left: 0 !important;
                padding: 0 !important;
            }
            
            .card {
                box-shadow: none !important;
                border: 1px solid #ddd !important;
            }
        }

        /* Dark Mode Support */
        @media (prefers-color-scheme: dark) {
            :root {
                --dark-color: #f7fafc;
                --light-color: #2d3748;
            }
            
            body {
                background: linear-gradient(135deg, #2d3748 0%, #4a5568 100%);
                color: var(--dark-color);
            }
            
            .card, .sidebar {
                background: #4a5568;
                color: var(--dark-color);
            }
            
            .form-control, .form-select {
                background-color: #4a5568;
                border-color: #718096;
                color: var(--dark-color);
            }
            
            .table {
                background: #4a5568;
                color: var(--dark-color);
            }
            
            .table thead th {
                background: #2d3748;
            }
        }
    </style>
</head>
<body>
    <!-- Enhanced Navigation with Mobile Fix -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand animate__animated animate__fadeInLeft" href="dashboard.php">
            <img src="assets/logo.png" alt="Logo" width="35" class="me-2"></i><?php echo APP_NAME; ?>
            </a>
            
            <!-- Mobile Toggle Button -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <!-- Sidebar Toggle for Mobile -->
            <button class="btn btn-outline-light d-lg-none me-2" type="button" id="sidebarToggle">
                <i class="fas fa-bars"></i>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto animate__animated animate__fadeInRight">
                    <li class="nav-item d-none d-md-block">
                        <span class="navbar-text me-3">
                            <i class="fas fa-clock me-1"></i>
                            <span id="currentTime"></span>
                        </span>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="navbarDropdown" 
                           role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-user me-2"></i>
                            <span class="d-none d-md-inline"><?php echo $_SESSION['full_name']; ?></span>
                            <span class="d-md-none">Menu</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li class="d-md-none">
                                <h6 class="dropdown-header">
                                    <i class="fas fa-user me-2"></i><?php echo $_SESSION['full_name']; ?>
                                </h6>
                            </li>
                            <li><a class="dropdown-item" href="profile.php">
                                <i class="fas fa-user-edit me-2"></i>Profile
                            </a></li>
                            <?php if (hasPermission('admin')): ?>
<li><a class="dropdown-item" href="settings.php">
    <i class="fas fa-cogs me-2"></i>Settings
</a></li>
<?php endif; ?>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="logout.php">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Enhanced Sidebar -->
            <div class="col-lg-2 d-none d-lg-block p-0">
                <div class="sidebar">
                    <nav class="nav flex-column py-4">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>" 
                           href="dashboard.php" data-aos="fade-right" data-aos-delay="100">
                            <i class="fas fa-tachometer-alt"></i>Dashboard
                        </a>
                        <a class="nav-link <?php echo strpos($_SERVER['PHP_SELF'], 'product') !== false ? 'active' : ''; ?>" 
                           href="products.php" data-aos="fade-right" data-aos-delay="150">
                            <i class="fas fa-boxes"></i>Products
                            <?php if ($_SESSION['role'] == 'staff'): ?>
                                <span class="badge bg-info" style="font-size: 0.65rem;">Add Only</span>
                            <?php endif; ?>
                        </a>
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'categories.php' ? 'active' : ''; ?>" 
                           href="categories.php" data-aos="fade-right" data-aos-delay="200">
                            <i class="fas fa-tags"></i>Categories
                            <?php if ($_SESSION['role'] == 'staff'): ?>
                                <span class="badge bg-info" style="font-size: 0.65rem;">Add Only</span>
                            <?php endif; ?>
                        </a>
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'suppliers.php' ? 'active' : ''; ?>" 
                           href="suppliers.php" data-aos="fade-right" data-aos-delay="250">
                            <i class="fas fa-truck"></i>Suppliers
                            <?php if ($_SESSION['role'] == 'staff'): ?>
                                <span class="badge bg-info" style="font-size: 0.65rem;">Add Only</span>
                            <?php endif; ?>
                        </a>
                        <a class="nav-link <?php echo strpos($_SERVER['PHP_SELF'], 'stock') !== false ? 'active' : ''; ?>" 
                           href="stock-movement.php" data-aos="fade-right" data-aos-delay="300">
                            <i class="fas fa-exchange-alt"></i>Stock Movement
                        </a>
                        <a class="nav-link <?php echo strpos($_SERVER['PHP_SELF'], 'sales') !== false ? 'active' : ''; ?>" 
                           href="sales.php" data-aos="fade-right" data-aos-delay="350">
                            <i class="fas fa-cash-register"></i>Sales
                        </a>
                        <a class="nav-link <?php echo strpos($_SERVER['PHP_SELF'], 'report') !== false ? 'active' : ''; ?>" 
                           href="reports-inventory.php" data-aos="fade-right" data-aos-delay="400">
                            <i class="fas fa-chart-bar"></i>Reports
                        </a>
                        <?php if (hasPermission('admin')): ?>
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : ''; ?>" 
                           href="users.php" data-aos="fade-right" data-aos-delay="450">
                            <i class="fas fa-users"></i>Users
                        </a>
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'activity-logs.php' ? 'active' : ''; ?>" 
                           href="activity-logs.php" data-aos="fade-right" data-aos-delay="500">
                            <i class="fas fa-history"></i>Activity Logs
                        </a>
                        <?php endif; ?>
                    </nav>
                </div>
            </div>

            <!-- Mobile Sidebar -->
            <div class="sidebar d-lg-none" id="mobileSidebar">
                <nav class="nav flex-column py-4">
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>" 
                       href="dashboard.php">
                        <i class="fas fa-tachometer-alt"></i>Dashboard
                    </a>
                    <a class="nav-link <?php echo strpos($_SERVER['PHP_SELF'], 'product') !== false ? 'active' : ''; ?>" 
                       href="products.php">
                        <i class="fas fa-boxes"></i>Products
                    </a>
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'categories.php' ? 'active' : ''; ?>" 
                       href="categories.php">
                        <i class="fas fa-tags"></i>Categories
                    </a>
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'suppliers.php' ? 'active' : ''; ?>" 
                       href="suppliers.php">
                        <i class="fas fa-truck"></i>Suppliers
                    </a>
                    <a class="nav-link <?php echo strpos($_SERVER['PHP_SELF'], 'stock') !== false ? 'active' : ''; ?>" 
                       href="stock-movement.php">
                        <i class="fas fa-exchange-alt"></i>Stock Movement
                    </a>
                    <a class="nav-link <?php echo strpos($_SERVER['PHP_SELF'], 'sales') !== false ? 'active' : ''; ?>" 
                       href="sales.php">
                        <i class="fas fa-cash-register"></i>Sales
                    </a>
                    <a class="nav-link <?php echo strpos($_SERVER['PHP_SELF'], 'report') !== false ? 'active' : ''; ?>" 
                       href="reports-inventory.php">
                        <i class="fas fa-chart-bar"></i>Reports
                    </a>
                    <?php if (hasPermission('admin')): ?>
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : ''; ?>" 
                       href="users.php">
                        <i class="fas fa-users"></i>Users
                    </a>
                    <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'activity-logs.php' ? 'active' : ''; ?>" 
                       href="activity-logs.php">
                        <i class="fas fa-history"></i>Activity Logs
                    </a>
                    <?php endif; ?>
                </nav>
            </div>
            <div class="sidebar-overlay d-lg-none" id="sidebarOverlay"></div>

            <!-- Enhanced Main Content -->
            <div class="col-lg-10 main-content py-4">