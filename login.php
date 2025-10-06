 <html>
<head>
    <title>login</title>
</head>
<body>
<center>
<h1>hello in login page </h1>
<?php
if(isset($_GET["statusCode"])){
    if($_GET["statusCode"]=="201"){
        echo "<b> Account Created </b>";
    }
}
?>
<form action="loginPage_logic.php" method="post">
<label>email</label>
<input type="email" placeholder="email" name="email">
<input type="password" name="password" placeholder="password">
<br>
<label>password</label>
<br>
<input type="submit" name="login" value="login">
</form>
</center>
</body>
</html>