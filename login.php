<?php
    session_start();
    include 'db.php';

    if(isset($_POST['submit'])){
        $s_id = $_POST['s_id'];
        $pass = $_POST['pass'];
        
        $sql = "SELECT * FROM students WHERE student_id =?";
        $stmt = $conn->prepare($sql);
        $stmt -> bind_param("i",$s_id);
        $stmt -> execute();
        $result = $stmt->get_result();

        if($result->num_rows==0){
            echo "Student ID not found";
            exit();
        }

        while($row = $result->fetch_assoc()){
            $rows[] = $row;
        }

        foreach($rows as $r){
            if(password_verify($pass,$r['password'])){
                $_SESSION['logged_in']=true;
                header('Location: dashboard.php');
                exit();
            }
            else{
                echo "Incorrect Password. Please Check the password you have entered.";
            }
            $stmt->close();
        }
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
</head>
<body>
    <form action="login.php" method="post">
        Student ID: <input type="text" name="s_id"><br><br>
        Password: <input type="password" name="pass"><br><br>
        <button type="submit" name="submit">LogIn</button><br>
        Don't have an account? <a href="register.php">click here.</a>
    </form>
</body>
</html>