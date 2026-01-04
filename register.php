<?php
    include 'db.php';
    if(isset($_POST['submit'])){
        $s_id = $_POST['s_id'];
        $name = $_POST['name'];
        $pass = $_POST['pass'];

        //password hashing 
        $hash = password_hash($pass,PASSWORD_DEFAULT);

        $sql = "INSERT INTO students(student_id,name,password) 
                VALUES(?,?,?)";
        $stmt = $conn -> prepare($sql);
        $stmt-> bind_param("iss",$s_id,$name,$hash);
        
        if($stmt->execute()){
            header("Location: login.php");
            exit();
        }
        else{
            echo "Register Unsuccesfull".$stmt->error;
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
</head>
<body>
    <h2>SignUp here!</h2>
    <form action="register.php" method="post">
        Student ID: <input type="text" name="s_id" required> <br><br>
        Name: <input type="text" name="name" required> <br><br>
        Password: <input type="password" name="pass" required> <br><br>
        <button type="submit" name="submit">Register</button>
        <p>Already Registered? <a href="login.php">click here.</a></p>
    </form>
</body>
</html>