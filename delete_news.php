<?php
include "ConnectionOnDB.php";

if(isset($_GET['id'])){
    $id = $_GET['id'];

    $sql = "UPDATE news SET deleted = 1 WHERE id = $id";
    $result = $connection->query($sql);

    if($result){
        header("Location: view_news.php");
        exit();
    } else {
        echo "Error deleting news: " . $connection->error;
    }
} else {
    header("Location: view_news.php");
    exit();
}
?>
