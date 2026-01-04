<?php
    session_start();
    if(isset($_COOKIE["theme"])){
        $theme = $_COOKIE["theme"];
    }else{
        $theme = "light";
    }
    if(!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true){
        header('Location: login.php');
        exit();
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

</head>
<body style="background-color: <?= $theme == 'dark' ? 'black' : 'white' ?>; 
             color: <?= $theme == 'dark' ? 'white' : 'black' ?>;">
    
    <h2>Welcome To the Dashboard!</h2>
    <a href="login.php">Login Page</a>
    <a href="register.php">Signup Page</a>
    <form action="dashboard.php" method="post">
        <button type="submit" name="logout">Log Out</button><br><br>
    </form>
    <a href="preference.php">Select Theme.</a>
</body>
</html>

<?php
if(isset($_POST["logout"])){
    session_destroy();
    header("Location: login.php");
    exit();
}
?>