<?php
include "ConnectionOnDB.php";
session_start();

if(isset($_POST["add_news"])){
    $title = $_POST["title"];
    $category_id = $_POST["category_id"];
    $details = $_POST["details"];
    $user_id = $_SESSION["authUser"]["id"];

    // حفظ الصورة
    $image_name = $_FILES["image"]["name"];
    $tmp_name = $_FILES["image"]["tmp_name"];
    $path = "uploads/" . $image_name;

    if(!is_dir("uploads")){
        mkdir("uploads");
    }

    move_uploaded_file($tmp_name, $path);

    $sql = "INSERT INTO news (title, category_id, details, image, user_id)
            VALUES ('$title', '$category_id', '$details', '$path', '$user_id')";
    
    $result = $connection->query($sql);

    if($result){
        header("Location: view_news.php");
        exit();
    } else {
        echo "Error while adding news";
    }
}
?>
