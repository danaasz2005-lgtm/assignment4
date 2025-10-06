<?php
include "ConnectionOnDataBase.php";

if($connection->error == false){
    
    if(isset($_POST["login"])){
        $email = $_POST["email"];
        $password = $_POST["password"];
        $sql = "SELECT * FROM admins WHERE email = '$email' and password = '$password'";

        $result = $connection->query($sql);

        if($result->num_rows > 0){
            echo "login done";

        }else{
            echo "login fail";
        }
    }    
}
?>