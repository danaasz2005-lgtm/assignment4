<?php
include "ConnectionOnDataBase.php";

if($connection->error == false){
    

    if(isset($_POST["create_Account"])){
        $name = $_POST["name"];
        $email = $_POST["email"];
        $password = $_POST["password"];
        $type = $_POST["type"];

    }
}
        $sql = "INSERT INTO admins(name,email,password,type)
         values ('$name','$email','$password','$type')";

        $result = $connection->query($sql);

        if($result==true){
            header("location:login_manager_teacher_ui.php");
          //  echo "insertion done";

        }else{
            echo "fail";
}
    

?>