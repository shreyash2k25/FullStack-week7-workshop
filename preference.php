<form action="preference.php" method="post">
    <input type="radio" name="theme" value="light">Light<br>
    <input type="radio" name="theme" value="dark">Dark<br>
    <input type="submit" name="submit"><br>
</form>

<?php
    if(isset($_POST["submit"])){
       $selectedTheme = $_POST['theme'];
       setcookie('theme', $selectedTheme,time()+86400*365,"/");
       header("Location: dashboard.php");
    }
?>