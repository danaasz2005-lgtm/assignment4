<?php
include "ConnectionOnDB.php";
session_start();

if(isset($_GET['id'])){
    $id = $_GET['id'];
    $sql = "SELECT * FROM news WHERE id = $id";
    $result = $connection->query($sql);

    if($result->num_rows > 0){
        $news = $result->fetch_assoc();
    } else {
        header("Location: view_news.php");
        exit();
    }
} else {
    header("Location: view_news.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit News</title>
</head>
<body>
<center>
    <h2>Edit News</h2>
    <form action="edit_news_logic.php?id=<?php echo $id ?>" method="post" enctype="multipart/form-data">
        <input type="text" name="title" value="<?php echo $news['title'] ?>" required><br><br>

        <select name="category_id" required>
            <?php
            $categories = $connection->query("SELECT * FROM categories");
            while($cat = $categories->fetch_assoc()){
                $selected = ($cat['id'] == $news['category_id']) ? "selected" : "";
                echo "<option value='".$cat['id']."' $selected>".$cat['name']."</option>";
            }
            ?>
        </select><br><br>

        <textarea name="details" required><?php echo $news['details'] ?></textarea><br><br>

        <label>Current Image:</label><br>
        <img src="<?php echo $news['image'] ?>" width="100"><br><br>

        <label>Change Image:</label>
        <input type="file" name="image"><br><br>

        <input type="submit" name="update_news" value="Update News">
    </form>
</center>
</body>
</html>
