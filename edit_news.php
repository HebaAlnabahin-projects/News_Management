<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";

if (!isset($_GET['id'])) {
    header("Location: view_news.php");
    exit();
}

$news_id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM news WHERE id = :id");
$stmt->execute(['id' => $news_id]);
$news_item = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$news_item) {
    die("News article not found!");
}

$cat_stmt = $conn->query("SELECT * FROM categories ORDER BY category_name ASC");
$categories = $cat_stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $category_id = $_POST['category_id'];
    $details = $_POST['details'];
    $current_image = $news_item['image'];

    if (!empty($_FILES['image']['name'])) {
        $image_name = $_FILES['image']['name'];
        $image_tmp = $_FILES['image']['tmp_name'];
        $unique_image_name = time() . '_' . $image_name;
        $upload_target = "uploads/" . $unique_image_name;

        if (move_uploaded_file($image_tmp, $upload_target)) {
            $current_image = $unique_image_name;
        }
    }

    if (!empty($title) && !empty($category_id) && !empty($details)) {
        try {
            $update_stmt = $conn->prepare("UPDATE news SET title = :title, category_id = :category_id, details = :details, image = :image WHERE id = :id");
            $update_stmt->execute([
                'title' => $title,
                'category_id' => $category_id,
                'details' => $details,
                'image' => $current_image,
                'id' => $news_id
            ]);

            header("Location: view_news.php");
            exit();
        } catch (PDOException $e) {
            $message = "<div style='color:red; font-weight:bold; margin-bottom:15px;'>Error: " . $e->getMessage() . "</div>";
        }
    } else {
        $message = "<div style='color:red; font-weight:bold; margin-bottom:15px;'>All fields are required!</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">
    <title>Edit News</title>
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

        input[type="text"],
        select,
        textarea,
        input[type="file"] {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        textarea {
            height: 150px;
            resize: vertical;
        }

        button {
            background-color: #3498db;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background-color: #2980b9;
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
        <h2>Edit News Article</h2>

        <?php echo $message; ?>

        <form action="edit_news.php?id=<?php echo $news_id; ?>" method="POST" enctype="multipart/form-data">

            <label>News Title:</label>
            <input type="text" name="title" value="<?php echo htmlspecialchars($news_item['title']); ?>" required>

            <label>Category:</label>
            <select name="category_id" required>
                <option value="">-- Select Category --</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?php echo $category['id']; ?>" <?php echo ($category['id'] == $news_item['category_id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($category['category_name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>News Details:</label>
            <textarea name="details" required><?php echo htmlspecialchars($news_item['details']); ?></textarea>

            <label>Current Image:</label><br>
            <img src="uploads/<?php echo htmlspecialchars($news_item['image']); ?>" width="120" height="80" style="object-fit: cover; border-radius: 4px; margin-bottom: 10px;"><br>

            <label>Change Image (Leave blank to keep current):</label>
            <input type="file" name="image" accept="image/*">

            <button type="submit">Update News</button>
            <a href="view_news.php" style="margin-left: 10px; text-decoration: none; color: #555;">Cancel</a>
        </form>
    </div>

</body>

</html>