<?php
session_start();
include "ConnectionOnDB.php";

if($connection->connect_error){
    echo("Connection failed " . $connection-> error == false);
}

if(isset($_POST["login"])){
    $email = $_POST["email"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = $connection->query($sql);

    if($result->num_rows > 0){
        $data = $result->fetch_assoc();

        if(password_verify($password, $data["password"])){
            $_SESSION["authUser"] = $data;
            header("Location: Dashboard.php");
        } else {
            echo "Insertion done";
        }
    } else {
        echo "Fail";
    }
}
?>
