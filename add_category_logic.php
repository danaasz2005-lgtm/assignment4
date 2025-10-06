<?php
include "ConnectionOnDB.php";

if(!$connection->connect_error){
    if(isset($_POST["save_category"])){
        $category_name = $_POST["category_name"];

        $sql = "INSERT INTO categories (name) VALUES ('$category_name')";
        $result = $connection->query($sql);

        if($result == true){
    header("Location: view_categories.php");
    exit();


            //echo "Category added successfully.";
        } else {
            echo "Error while adding category.";
        }
    }
} else {
    echo "Connection failed.";
}
?>
