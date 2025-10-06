<?php
include "ConnectionOnDB.php";
session_start();

if(isset($_POST['update_news']) && isset($_GET['id'])){
    $id = $_GET['id'];
    $title = $_POST['title'];
    $category_id = $_POST['category_id'];
    $details = $_POST['details'];
    $image_path = $_POST['current_image'] ?? '';
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        if(!is_dir("uploads")){
            mkdir("uploads");
        }
        $image_path = "uploads/" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $image_path);
    }

    $sql = "UPDATE news SET title='$title', category_id='$category_id', details='$details', image='$image_path' WHERE id=$id";
    $result = $connection->query($sql);

    if($result){
        header("Location: view_news.php");
        exit();
    } else {
        echo "Error updating news: " . $connection->error;
    }
} else {
    header("Location: view_news.php");
    exit();
}
?>
