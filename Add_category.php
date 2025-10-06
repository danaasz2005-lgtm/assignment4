<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Category</title>
</head>
<body>
    <center>
        <h2>Add New Category</h2>
        <form action="add_category_logic.php" method="post">
            <label>Category Name:</label>
            <input type="text" name="category_name">
            <br>
            <input type="submit" name="save_category" value="Save">
        </form>
    </center>
</body>
</html>
