<?php
    
    include 'config.php';
    session_start();
    if(isset($_POST['submit'])){
        $email = mysqli_real_escape_string($con, $_POST['email']);
        $password = md5($_POST['password']);
        $sql2= "Select * from user_info where email= '$email' && password='$password'";
        $result2 = mysqli_query($con,$sql2);
        if($result2){
            if (mysqli_num_rows($result2) > 0) {
                $row = mysqli_fetch_array($result2);
                
                $_SESSION['name'] = $row['user_name']; 
                $_SESSION['user_email'] = $row['email'];
                $_SESSION['id']=$row['user_id'];
               
                header('location:book.php');
                exit();
            } else {
                $error[] = 'incorrect email or password!';
            }
        };
        }
    
    ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="login.css">
    <title>Login Form</title>
</head>

<body>
    <div class="form-container">
        <form action="" method="post">
            <h3>login now</h3>
            <?php
            if (isset($error)) {
                foreach ($error as $error) {
                    echo '<span class= "error-msg">' . $error . '</span>';
                };
            };


            ?>
            

            <input type="email" name="email" required placeholder="enter your email">
            <input type="password" name="password" required placeholder="enter your password">

            <input type="submit" name="submit" value="login now" class="form-btn">
            <p>don't have an account? <a href="register.php">register now</a></p>

        </form>
    </div>
  

</body>

</html>