<?php
    include 'config.php';
    session_start();
    if(isset($_POST['submit'])){
        $name =$_POST['name'];
        $email=mysqli_real_escape_string($con, $_POST['email']);
        $password=md5($_POST['password']);
        $cpassword=md5($_POST['cpassword']);
        $sql= "SELECT * from user_info where email='$email' && password='$password'";
        $result=mysqli_query($con,$sql);
        if(mysqli_num_rows($result) > 0){
            $error[] = 'user already exist!';
        }
        else{
            if($password!=$cpassword){
                $error[] = 'password not matched!';
            }
            else{
                $sql2 = "INSERT INTO user_info(user_name,email,password) VALUES('$name','$email','$password')";
                mysqli_query($con, $sql2);
                $id = mysqli_insert_id($con);
                $_SESSION['name'] = $name;
                $_SESSION['user_email'] = $email;
                $_SESSION['id']=$id;


                 
                header('location:book.php');
                exit();
                
            }
        }
    }
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <link rel="stylesheet" href="login.css">
    <title>Register Form</title>
</head>
<body>
<div class="form-container">
        <form action="" method="post">
            <h3>register now</h3>
            <?php
            if (isset($error)) {
                foreach ($error as $error) {
                    echo '<span class= "error-msg">' . $error . '</span>';
                };
            };


            ?>
            
            <input type="text" name="name" required placeholder="enter your name">
            <input type="email" name="email" required placeholder="enter your email">
            <input type="password" name="password" required placeholder="enter your password">
            <input type="password" name="cpassword" required placeholder="confirm your password">
            <input type="submit" name="submit" value="register now" class="form-btn">
            <p>already have an account? <a href="login.php">login now</a></p>

        </form>
    </div>
    
    
</body>
</html>