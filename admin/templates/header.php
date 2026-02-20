<?php
// Every secured page should start with a session check
session_start();
if (!isset($_SESSION["admin_loggedin"]) || $_SESSION["admin_loggedin"] !== true) {
    header("location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Admin Dashboard - ERS'; ?></title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f0f2f5; margin: 0; }
        .header { background-color: #fff; padding: 0 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); display: flex; justify-content: space-between; align-items: center; height: 60px; position: fixed; top: 0; left: 220px; right: 0; z-index: 100; }
        .sidebar { height: 100%; width: 220px; position: fixed; top: 0; left: 0; background-color: #343a40; padding-top: 20px; color: #fff; z-index: 200; }
        .sidebar h3 { text-align: center; font-size: 22px; margin-bottom: 20px; color: #fff; }
        .sidebar a { padding: 12px 20px; text-decoration: none; font-size: 16px; color: #cda45e; display: block; transition: background-color 0.3s; }
        .sidebar a.active, .sidebar a:hover { background-color: #495057; color: #fff; }
        .main-content { margin-left: 220px; padding: 80px 20px 20px 20px; }
        .page-title { font-size: 24px; color: #333; margin: 0; }
        .header-right { display: flex; align-items: center; }
        .header-right span { margin-right: 15px; }
        .logout-btn { background-color: #dc3545; color: white; padding: 8px 16px; border: none; border-radius: 4px; text-decoration: none; font-weight: bold; }
        .logout-btn:hover { background-color: #c82333; }

        /* Alert Styles */
        .alert { padding: 15px; margin-bottom: 20px; border: 1px solid transparent; border-radius: 4px; }
        .alert-success { color: #155724; background-color: #d4edda; border-color: #c3e6cb; }
        .alert-danger { color: #721c24; background-color: #f8d7da; border-color: #f5c6cb; }
        .alert-warning { color: #856404; background-color: #fff3cd; border-color: #ffeeba; }

        /* Form and Table Styles */
        .form-container, .table-container { background-color: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-bottom: 20px; }
        h2 { border-bottom: 2px solid #eee; padding-bottom: 10px; margin-top: 0; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="email"], input[type="password"], select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #f2f2f2; }
        .actions a { margin-right: 10px; text-decoration: none; }
        .btn { background-color: #007bff; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; font-size: 14px; text-decoration: none; display: inline-block; }
        .btn:hover { background-color: #0056b3; }
        .btn-danger { background-color: #dc3545; }
        .btn-danger:hover { background-color: #c82333; }
    </style>
</head>
<body>

<div class="sidebar">
    <h3>ERS Admin Panel</h3>
    <a href="dashboard.php" class="<?php echo ($page_title == 'Dashboard') ? 'active' : ''; ?>">Dashboard</a>
    <a href="manage_departments.php" class="<?php echo ($page_title == 'Manage Departments') ? 'active' : ''; ?>">Manage Departments</a>
    <a href="manage_users.php" class="<?php echo ($page_title == 'Manage Users') ? 'active' : ''; ?>">Manage Users</a>
    <a href="manage_categories.php" class="<?php echo ($page_title == 'Manage Categories') ? 'active' : ''; ?>">Manage Categories</a>
    <a href="#" class="<?php echo ($page_title == 'View Reports') ? 'active' : ''; ?>">View All Reports</a>
    <a href="#" class="<?php echo ($page_title == 'System Analytics') ? 'active' : ''; ?>">System Analytics</a>
</div>

<div class="header">
    <h1 class="page-title"><?php echo $page_title ?? 'Dashboard'; ?></h1>
    <div class="header-right">
        <span>Welcome, <b><?php echo htmlspecialchars($_SESSION["admin_username"]); ?></b></span>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>
</div>

<div class="main-content">
