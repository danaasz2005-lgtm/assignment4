<?php
include "ConnectionOnDB.php";
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add News</title>
</head>
<body>
<center>
    <h2>Add News</h2>
    <form action="add_news_logic.php" method="post" enctype="multipart/form-data">
        <input type="text" name="title" placeholder="News Title" required><br><br>

        <select name="category_id" required>
            <option value="">Select Category</option>
            <?php
            $categories = $connection->query("SELECT * FROM categories");
            while($cat = $categories->fetch_assoc()){
                echo "<option value='".$cat['id']."'>".$cat['name']."</option>";
            }
            ?>
        </select><br><br>

        <textarea name="details" placeholder="News Details" required></textarea><br><br>

        <input type="file" name="image" accept="image/*" required><br><br>

        <input type="submit" name="add_news" value="Add News">
    </form>
</center>
</body>
</html>
