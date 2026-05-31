<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>News Management System - Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
        }

        .sidebar {
            width: 250px;
            background-color: #2c3e50;
            color: white;
            height: 100vh;
            padding: 20px;
            box-sizing: border-box;
        }

        .sidebar h3 {
            border-bottom: 1px solid #34495e;
            padding-bottom: 10px;
        }

        .sidebar a {
            color: #ecf0f1;
            text-decoration: none;
            display: block;
            padding: 10px 5px;
            margin: 5px 0;
            border-radius: 4px;
        }

        .sidebar a:hover {
            background-color: #34495e;
        }

        .main-content {
            flex: 1;
            padding: 30px;
            background-color: #f8f9fa;
        }

        .logout-btn {
            background-color: #e74c3c;
            color: white;
            padding: 8px 12px;
            text-decoration: none;
            border-radius: 4px;
            float: right;
        }

        .logout-btn:hover {
            background-color: #c0392b;
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <h3>News System</h3>
        <p>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>! 👋</p>
        <hr>
        <a href="dashboard.php">🏠 Dashboard Home</a>
        <a href="add_category.php">➕ Add Category</a>
        <a href="view_categories.php">📂 View Categories</a>
        <a href="add_news.php">📰 Add News</a>
        <a href="view_news.php">📋 View All News</a>
        <a href="view_deleted_news.php">🗑️ View Deleted News</a>
    </div>

    <div class="main-content">
        <a href="logout.php" class="logout-btn">Logout</a>
        <h2>Dashboard Home</h2>
        <p>Select an option from the sidebar menu to start managing categories or news articles.</p>
    </div>

</body>

</html>