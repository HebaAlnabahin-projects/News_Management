<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";

$cat_stmt = $conn->query("SELECT * FROM categories ORDER BY category_name ASC");
$categories = $cat_stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $category_id = $_POST['category_id'];
    $details = $_POST['details'];
    $user_id = $_SESSION['user_id'];

    $image_name = $_FILES['image']['name'];
    $image_tmp = $_FILES['image']['tmp_name'];

    $unique_image_name = time() . '_' . $image_name;
    $upload_target = "uploads/" . $unique_image_name;

    if (!empty($title) && !empty($category_id) && !empty($details) && !empty($image_name)) {
        if (move_uploaded_file($image_tmp, $upload_target)) {
            try {
                $stmt = $conn->prepare("INSERT INTO news (title, details, image, category_id, user_id, status) 
                                        VALUES (:title, :details, :image, :category_id, :user_id, 'active')");

                $stmt->execute([
                    'title' => $title,
                    'details' => $details,
                    'image' => $unique_image_name,
                    'category_id' => $category_id,
                    'user_id' => $user_id
                ]);

                $message = "<div style='color:green; font-weight:bold; margin-bottom:15px;'>News article added successfully!</div>";
            } catch (PDOException $e) {
                $message = "<div style='color:red; font-weight:bold; margin-bottom:15px;'>Database Error: " . $e->getMessage() . "</div>";
            }
        } else {
            $message = "<div style='color:red; font-weight:bold; margin-bottom:15px;'>Failed to upload image.</div>";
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
    <title>Add News</title>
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
            background-color: #2cbc63;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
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
        <h2>Add New News Article</h2>

        <?php echo $message; ?>

        <form action="add_news.php" method="POST" enctype="multipart/form-data">

            <label>News Title:</label>
            <input type="text" name="title" placeholder="Enter news headline" required>

            <label>Category:</label>
            <select name="category_id" required>
                <option value="">-- Select Category --</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?php echo $category['id']; ?>">
                        <?php echo htmlspecialchars($category['category_name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>News Details:</label>
            <textarea name="details" placeholder="Write full news article content here..." required></textarea>

            <label>News Image:</label>
            <input type="file" name="image" accept="image/*" required>

            <button type="submit">Publish News</button>
        </form>
    </div>

</body>

</html>