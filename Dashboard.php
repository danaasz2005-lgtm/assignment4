<?php 
session_start();
if(!isset($_SESSION["authUser"])){
    header("Location: login.php");
    exit();
}

$name = $_SESSION["authUser"]["name"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
</head>
<body>
<center>
    <h1>Hello <?php echo htmlspecialchars($name); ?> in Dashboard</h1>
    <h2>Main Menu</h2>
    <table border = "1" cellpadding="10">
        <tr>
            <td><a href="add_category.php">Add Category</a></td>
            <td><a href="view_categories.php">View Categories</a></td>
            <td><a href="add_news.php">Add news</a></td>
            <td><a href="view_news.php">View All News</a></td>
            <td><a href="view_deleted_news.php">View Deleted News</a></td>
        </tr>
</table>
</center>
</body>
</html>
