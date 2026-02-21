<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?= $pageTitle ?? APP_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #198754;
            --secondary-color: #6c757d;
            --sidebar-width: 250px;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }
        
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background: linear-gradient(135deg, #198754 0%, #157347 100%);
            color: white;
            padding: 20px 0;
            overflow-y: auto;
        }
        
        .sidebar-brand {
            font-size: 1.5rem;
            font-weight: bold;
            padding: 15px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 20px;
        }
        
        .sidebar-brand i {
            margin-right: 10px;
        }
        
        .sidebar-nav {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .sidebar-nav li a {
            display: block;
            padding: 12px 20px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: all 0.3s;
            border-left: 3px solid transparent;
        }
        
        .sidebar-nav li a:hover,
        .sidebar-nav li a.active {
            background: rgba(255,255,255,0.1);
            color: white;
            border-left-color: white;
        }
        
        .sidebar-nav li a i {
            width: 25px;
            margin-right: 10px;
        }
        
        .sidebar-nav .submenu {
            display: none;
            background: rgba(0,0,0,0.1);
        }
        
        .sidebar-nav .submenu.show {
            display: block;
        }
        
        .sidebar-nav .submenu li a {
            padding-left: 55px;
            font-size: 0.9rem;
        }
        
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 20px;
        }
        
        .topbar {
            background: white;
            padding: 15px 20px;
            margin: -20px -20px 20px -20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .breadcrumb {
            margin: 0;
        }
        
        .user-menu .dropdown-toggle::after {
            display: none;
        }
        
        .user-menu .user-avatar {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: var(--primary-color);
            color: white;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
        }
        
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        
        .card-header {
            background: white;
            border-bottom: 1px solid #eee;
            font-weight: 600;
        }
        
        .stat-card {
            border-radius: 10px;
            padding: 20px;
            color: white;
        }
        
        .stat-card.bg-primary { background: linear-gradient(135deg, #198754 0%, #157347 100%); }
        .stat-card.bg-success { background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%); }
        .stat-card.bg-warning { background: linear-gradient(135deg, #ffc107 0%, #d39e00 100%); }
        .stat-card.bg-danger { background: linear-gradient(135deg, #dc3545 0%, #bd2130 100%); }
        
        .stat-card .stat-icon {
            font-size: 2.5rem;
            opacity: 0.3;
        }
        
        .table-responsive {
            overflow-x: auto;
        }
        
        .btn-primary {
            background: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .btn-primary:hover {
            background: #157347;
            border-color: #157347;
        }
        
        .alert {
            border: none;
            border-radius: 10px;
        }
        
        .page-header {
            margin-bottom: 20px;
        }
        
        .page-header h1 {
            font-size: 1.75rem;
            margin: 0;
        }
        
        .breadcrumb-item a {
            color: var(--primary-color);
            text-decoration: none;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <?php if (isset($_SESSION['user_id'])): ?>
    <div class="sidebar">
        <div class="sidebar-brand">
            <i class="fas fa-hand-holding-heart"></i>
            Sombhabona
        </div>
        <ul class="sidebar-nav">
            <li>
                <a href="<?= BASE_URL ?>/dashboard" class="<?= basename($_SERVER['PHP_SELF']) == 'index.php' && strpos($_SERVER['REQUEST_URI'], 'dashboard') !== false ? 'active' : '' ?>">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="<?= BASE_URL ?>/funds" class="<?= strpos($_SERVER['REQUEST_URI'], 'funds') !== false ? 'active' : '' ?>">
                    <i class="fas fa-piggy-bank"></i> Funds
                </a>
            </li>
            <li>
                <a href="<?= BASE_URL ?>/donations" class="<?= strpos($_SERVER['REQUEST_URI'], 'donations') !== false ? 'active' : '' ?>">
                    <i class="fas fa-donate"></i> Donations
                </a>
            </li>
            <li>
                <a href="<?= BASE_URL ?>/expenses" class="<?= strpos($_SERVER['REQUEST_URI'], 'expenses') !== false ? 'active' : '' ?>">
                    <i class="fas fa-file-invoice-dollar"></i> Expenses
                </a>
            </li>
            <li>
                <a href="<?= BASE_URL ?>/donors" class="<?= strpos($_SERVER['REQUEST_URI'], 'donors') !== false ? 'active' : '' ?>">
                    <i class="fas fa-users"></i> Donors
                </a>
            </li>
            <li>
                <a href="<?= BASE_URL ?>/events" class="<?= strpos($_SERVER['REQUEST_URI'], 'events') !== false ? 'active' : '' ?>">
                    <i class="fas fa-calendar-alt"></i> Events
                </a>
            </li>
            <li>
                <a href="#reportsSubmenu" data-bs-toggle="collapse" class=" <?= strpos($_SERVER['REQUEST_URI'], 'reports') !== false ? 'active' : '' ?>">
                    <i class="fas fa-chart-bar"></i> Reports
                    <i class="fas fa-chevron-down float-end"></i>
                </a>
                <ul class="collapse <?= strpos($_SERVER['REQUEST_URI'], 'reports') !== false ? 'show' : '' ?>" id="reportsSubmenu">
                    <li><a href="<?= BASE_URL ?>/reports/fund-summary">Fund Summary</a></li>
                    <li><a href="<?= BASE_URL ?>/reports/income-expenditure">Income & Expenditure</a></li>
                    <li><a href="<?= BASE_URL ?>/reports/receipt-payment">Receipt & Payment</a></li>
                    <li><a href="<?= BASE_URL ?>/reports/donor">Donor Report</a></li>
                    <li><a href="<?= BASE_URL ?>/reports/fund-wise">Fund-wise Report</a></li>
                    <li><a href="<?= BASE_URL ?>/reports/cash-book">Cash Book</a></li>
                    <li><a href="<?= BASE_URL ?>/reports/bank-book">Bank Book</a></li>
                    <li><a href="<?= BASE_URL ?>/reports/general-ledger">General Ledger</a></li>
                    <li><a href="<?= BASE_URL ?>/reports/audit-trail">Audit Trail</a></li>
                </ul>
            </li>
            <?php if ($_SESSION['user']['role'] == 'admin'): ?>
            <li>
                <a href="<?= BASE_URL ?>/users" class="<?= strpos($_SERVER['REQUEST_URI'], 'users') !== false ? 'active' : '' ?>">
                    <i class="fas fa-user-cog"></i> Users
                </a>
            </li>
            <li>
                <a href="<?= BASE_URL ?>/settings" class="<?= strpos($_SERVER['REQUEST_URI'], 'settings') !== false ? 'active' : '' ?>">
                    <i class="fas fa-cogs"></i> Settings
                </a>
            </li>
            <?php endif; ?>
        </ul>
    </div>
    
    <div class="main-content">
        <div class="topbar">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/dashboard">Home</a></li>
                    <?= isset($breadcrumbs) ? $breadcrumbs : '' ?>
                </ol>
            </nav>
            <div class="user-menu dropdown">
                <a href="#" class="dropdown-toggle" role="button" data-bs-toggle="dropdown">
                    <span class="user-avatar"><?= strtoupper(substr($_SESSION['user']['full_name'], 0, 1)) ?></span>
                    <span class="d-none d-md-inline"><?= $_SESSION['user']['full_name'] ?></span>
                    <span class="badge bg-primary ms-2"><?= ucfirst($_SESSION['user']['role']) ?></span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="<?= BASE_URL ?>/dashboard/profile"><i class="fas fa-user me-2"></i> Profile</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="<?= BASE_URL ?>/auth/logout"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
                </ul>
            </div>
        </div>
        
        <?php if (isset($_SESSION['flash'])): ?>
        <div class="alert alert-<?= $_SESSION['flash']['type'] ?> alert-dismissible fade show" role="alert">
            <?= $_SESSION['flash']['message'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['flash']); endif; ?>
        
        <?= $content ?>
    </div>
    <?php else: ?>
    <?= $content ?>
    <?php endif; ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
    <script>
        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    </script>
</body>
</html>
