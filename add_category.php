<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $category_name = $_POST['category_name'];

    if (!empty($category_name)) {
        try {
            $stmt = $conn->prepare("INSERT INTO categories (category_name) VALUES (:category_name)");
            $stmt->execute(['category_name' => $category_name]);
            $message = "<div style='color:green; font-weight:bold; margin-bottom:15px;'>Category added successfully!</div>";
        } catch (PDOException $e) {
            $message = "<div style='color:red; font-weight:bold; margin-bottom:15px;'>Error: " . $e->getMessage() . "</div>";
        }
    } else {
        $message = "<div style='color:red; font-weight:bold; margin-bottom:15px;'>Please enter a category name!</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">
    <title>Add Category</title>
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

        input[type="text"] {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            box-sizing: border-box;
        }

        button {
            background-color: #2cbc63;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        button:hover {
            background-color: #27ae60;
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
        <h2>Add New Category</h2>

        <?php echo $message; ?>

        <form action="add_category.php" method="POST">
            <label>Category Name:</label>
            <input type="text" name="category_name" placeholder="e.g. Sports, Politics, Tech" required>
            <button type="submit">Save Category</button>
        </form>
    </div>

</body>

</html>