<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            display: flex;
        }

        .sidebar {
            width: 240px;
            height: 100vh;
            background-color: #0d6efd;
            color: #fff;
            padding-top: 20px;
            position: fixed;
        }

        .sidebar a {
            color: white;
            padding: 10px 20px;
            display: block;
            text-decoration: none;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background-color: #0b5ed7;
        }

        .main-content {
            margin-left: 240px;
            padding: 20px;
            width: calc(100% - 240px);
        }

        .sidebar a.active {
            background-color: #0b5ed7;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <!-- Sidebar -->
    <?php
    $current_page = isset($_GET['page']) ? $_GET['page'] : '';
    ?>
    <div class="sidebar">
        <h4 class="text-center mb-4">Admin Panel</h4>
        <a href="admin_index.php" class="<?= ($current_page == '') ? 'active' : '' ?>">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a href="admin_index.php?page=appointments"
            class="<?= ($current_page == 'appointments') ? 'active' : '' ?>">
            <i class="bi bi-calendar-check"></i> Appointments
        </a>
        <a href="admin_index.php?page=users" class="<?= ($current_page == 'users') ? 'active' : '' ?>">
            <i class="bi bi-people"></i> Users
        </a>
        <a href="admin_index.php?page=messages" class="<?= ($current_page == 'messages') ? 'active' : '' ?>">
            <i class="bi bi-chat-dots"></i> Messages
        </a>
        <a href="admin_index.php?page=services" class="<?= ($current_page == 'services') ? 'active' : '' ?>">
            <i class="bi bi-people-fill"></i> services
        </a>
        <a href="logout.php">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </div>


    <!-- Main Content -->
    <div class="main-content">