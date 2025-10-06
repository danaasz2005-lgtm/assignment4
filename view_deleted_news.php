<?php
include "ConnectionOnDB.php";
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deleted News</title>
</head>
<body>
<center>
    <h2>Deleted News</h2>
    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Category</th>
            <th>Image</th>
            <th>Details</th>
            <th>Added By</th>
        </tr>

        <?php
        // جلب الأخبار المحذوفة (deleted = 1)
        $sql = "SELECT news.*, categories.name AS category_name, users.name AS user_name 
                FROM news 
                JOIN categories ON news.category_id = categories.id 
                JOIN users ON news.user_id = users.id
                WHERE news.deleted = 1";

        $result = $connection->query($sql);

        if($result->num_rows > 0){
            while($row = $result->fetch_assoc()){
                echo "<tr>";
                echo "<td>".$row['id']."</td>";
                echo "<td>".$row['title']."</td>";
                echo "<td>".$row['category_name']."</td>";
                echo "<td><img src='".$row['image']."' width='100'></td>";
                echo "<td>".$row['details']."</td>";
                echo "<td>".$row['user_name']."</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='6'>No deleted news found</td></tr>";
        }
        ?>
    </table>
</center>
</body>
</html>
