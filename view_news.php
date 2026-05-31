<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";

if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $news_id = $_GET['id'];

    try {
        $delete_stmt = $conn->prepare("UPDATE news SET status = 'deleted' WHERE id = :id");
        $delete_stmt->execute(['id' => $news_id]);
        $message = "<div style='color:green; font-weight:bold; margin-bottom:15px;'>News article moved to trash successfully!</div>";
    } catch (PDOException $e) {
        $message = "<div style='color:red; font-weight:bold; margin-bottom:15px;'>Error: " . $e->getMessage() . "</div>";
    }
}

$query = "SELECT news.*, categories.category_name, users.name AS author_name 
          FROM news 
          LEFT JOIN categories ON news.category_id = categories.id 
          LEFT JOIN users ON news.user_id = users.id 
          WHERE news.status = 'active' 
          ORDER BY news.id DESC";

$stmt = $conn->query($query);
$all_news = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">
    <title>View All News</title>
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
            background-color: #2c3e50;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        .btn-container {
            display: flex;
            gap: 8px;
            white-space: nowrap;
        }

        .btn-edit {
            background-color: #3498db;
            color: white;
            padding: 6px 12px;
            text-decoration: none;
            border-radius: 4px;
            font-size: 14px;
        }

        .btn-delete {
            background-color: #e74c3c;
            color: white;
            padding: 6px 12px;
            text-decoration: none;
            border-radius: 4px;
            font-size: 14px;
        }

        .btn-edit:hover {
            background-color: #2980b9;
        }

        .btn-delete:hover {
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
        <h2>Active News Articles</h2>

        <?php echo $message; ?>

        <table>
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Details</th>
                    <th>Author</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($all_news) > 0): ?>
                    <?php foreach ($all_news as $news): ?>
                        <tr>
                            <td>
                                <img src="uploads/<?php echo htmlspecialchars($news['image']); ?>" width="80" height="60" style="object-fit: cover; border-radius: 4px;">
                            </td>
                            <td><strong><?php echo htmlspecialchars($news['title']); ?></strong></td>
                            <td><?php echo htmlspecialchars($news['category_name'] ?? 'Uncategorized'); ?></td>
                            <td><?php echo htmlspecialchars(substr($news['details'], 0, 60)) . '...'; ?></td>
                            <td><?php echo htmlspecialchars($news['author_name'] ?? 'Unknown'); ?></td>

                            <td>
                                <div class="btn-container">
                                    <a href="edit_news.php?id=<?php echo $news['id']; ?>" class="btn-edit">✏️ Edit</a>
                                    <a href="view_news.php?action=delete&id=<?php echo $news['id']; ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this article?')">🗑️ Delete</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align: center;">No active news articles found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</body>

</html>