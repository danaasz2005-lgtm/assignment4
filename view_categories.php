<?php
include "ConnectionOnDB.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Categories</title>
</head>
<body>
    <center>
        <h2>All Categories</h2>
        <table border="1" cellpadding="10">
            <tr>
                <th>ID</th>
                <th>Category Name</th>
            </tr>

            <?php
            $sql = "SELECT * FROM categories";
            $result = $connection->query($sql);

            if($result->num_rows > 0){
                while($row = $result->fetch_assoc()){
                    echo "<tr>";
                    echo "<td>".$row['id']."</td>";
                    echo "<td><a href='add_news.php?category_id=".$row['id']."'>".$row['name']."</a></td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='2'>No categories found</td></tr>";
            }
            ?>
        </table>
    </center>
</body>
</html>
