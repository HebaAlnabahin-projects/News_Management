<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$query = "SELECT news.*, categories.category_name, users.name AS author_name 
          FROM news 
          LEFT JOIN categories ON news.category_id = categories.id 
          LEFT JOIN users ON news.user_id = users.id 
          WHERE news.status = 'deleted' 
          ORDER BY news.id DESC";

$stmt = $conn->query($query);
$deleted_news = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">
    <title>View Deleted News</title>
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
            position: fixed;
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
            margin-left: 250px;
        }

        .logout-btn {
            background-color: #e74c3c;
            color: white;
            padding: 8px 12px;
            text-decoration: none;
            border-radius: 4px;
            float: right;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: white;
        }

        th,
        td {
            border: 1px solid #dddddd;
            text-align: left;
            padding: 12px;
            vertical-align: middle;
        }

        th {
            background-color: #7f8c8d;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        .badge-deleted {
            background-color: #e74c3c;
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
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
        <h2>Deleted News Articles (Trash)</h2>
        <p style="color: #666;">This archive displays all news articles that have been soft-deleted from the system.</p>

        <table>
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Details</th>
                    <th>Author</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($deleted_news) > 0): ?>
                    <?php foreach ($deleted_news as $news): ?>
                        <tr>
                            <td>
                                <img src="uploads/<?php echo htmlspecialchars($news['image']); ?>" width="80" height="60" style="object-fit: cover; border-radius: 4px; opacity: 0.6;">
                            </td>
                            <td><strong style="color: #7f8c8d;"><?php echo htmlspecialchars($news['title']); ?></strong></td>
                            <td><?php echo htmlspecialchars($news['category_name'] ?? 'Uncategorized'); ?></td>
                            <td><?php echo htmlspecialchars(substr($news['details'], 0, 60)) . '...'; ?></td>
                            <td><?php echo htmlspecialchars($news['author_name'] ?? 'Unknown'); ?></td>
                            <td>
                                <span class="badge-deleted">Deleted</span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align: center;">No deleted news articles found in trash.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</body>

</html>