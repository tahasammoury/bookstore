<?php session_start();
require_once dirname(dirname(dirname(__FILE__))) . "/config/config.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Admin Panel | Bookstore</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Custom CSS -->
    <link href="<?php echo ADMINURL; ?>/styles/style.css?v=<?php echo time(); ?>" rel="stylesheet" type="text/css">
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Segoe+UI:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>

<?php if(isset($_SESSION['adminname'])) : ?>
    <!-- Sidebar -->
    <nav id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-brand">
                <i class="fas fa-book-open"></i> BOOKSTORE
            </div>
        </div>
        <ul class="sidebar-nav">
            <li>
                <a href="<?php echo ADMINURL; ?>" class="nav-link">
                    <i class="fas fa-tachometer-alt mr-2"></i> <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="<?php echo ADMINURL; ?>/products-admins/show-products.php" class="nav-link">
                    <i class="fas fa-book mr-2"></i> <span>Products</span>
                </a>
            </li>
            <li>
                <a href="<?php echo ADMINURL; ?>/categories-admins/show-categories.php" class="nav-link">
                    <i class="fas fa-list mr-2"></i> <span>Categories</span>
                </a>
            </li>
            <li>
                <a href="<?php echo ADMINURL; ?>/orders-admins/orders-statistics.php" class="nav-link">
                    <i class="fas fa-chart-line mr-2"></i> <span>Orders Statistics</span>
                </a>
            </li>
            <li>
                <a href="<?php echo ADMINURL; ?>/admins/admins.php" class="nav-link">
                    <i class="fas fa-user-shield mr-2"></i> <span>Admins</span>
                </a>
            </li>
        </ul>
        <div class="sidebar-footer">
            <a href="<?php echo ADMINURL;?>/admins/logout.php" class="nav-link text-danger">
                <i class="fas fa-sign-out-alt mr-2"></i> <span>Logout</span>
            </a>
        </div>
    </nav>
<?php endif; ?>

    <!-- Main Content Wrapper -->
    <div id="content" <?php if(!isset($_SESSION['adminname'])) { echo 'style="margin-left:0; width:100%;"'; } ?>>
        
        <?php if(isset($_SESSION['adminname'])) : ?>
        <!-- Top Navbar -->
        <div class="top-navbar">
            <div class="toggle-btn">
                <!-- Optional: Add toggle functionality for mobile later -->
            </div>
            <div class="user-dropdown">
                <div class="admin-profile">
                    <i class="fas fa-user-circle fa-lg"></i>
                    <span><?php echo $_SESSION['adminname']; ?></span>
                    <i class="fas fa-chevron-down ml-2" style="font-size: 0.8em;"></i>
                </div>
                <div class="dropdown-content">
                    <a href="<?php echo ADMINURL;?>/admins/logout.php">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Main Page Content -->
        <div class="main-container">