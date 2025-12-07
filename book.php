<?php

include 'config.php';

session_start();
if (!isset($_SESSION['name'])) {
    header('location:login.php');
}
$user_id = $_SESSION['id'];
$selected_country = isset($_SESSION['selected_country']) ? $_SESSION['selected_country'] : null;
$country_name = $selected_country['country_name'] ?? '';
$ticket_price = $selected_country['ticket_price'] ?? '';
$country_id =$selected_country['country_id']?? '';
?>
<?php

if(isset($_POST['send'])){
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $guests= $_POST['guests'];
    $arrivals = $_POST['arrivals'];
    $leaving = $_POST['leaving'];
    $sql = "INSERT INTO book_info(user_id, country_id, phone, address, guest, arrival_time, leaving_time)
    VALUES('$user_id', '$country_id', '$phone', '$address', '$guests', '$arrivals', '$leaving')";

$result =mysqli_query($con, $sql);
if($result){
    
    $booking_id = mysqli_insert_id($con);
    $_SESSION['ticket_price'] = $ticket_price;
    $_SESSION['booking_id'] = $booking_id;
     $_SESSION['user_id'] = $user_id;

     header('location:payement.php');

}
else{
    
        die('Record not remove...' . mysqli_error($con));
    
}

}





?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>about</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <section class="header">
        <a href="home.php" class="logo">travel.</a>
        <nav class="navbar">
            <a href="index.php">home</a>
            <a href="about.php">about</a>
            <a href="package.php">package</a>
            <a href="book.php">book</a>
            <a href="payement.php">payment</a>
            <a href="client.php">login</a>
        </nav>
        <div id="menu-btn" class="fas fa-bars"></div>


    </section>
    <div class="heading" style="background:url(images/header-bg-3.jpg) no-repeat">
    </div>

    <!-- booking section starts -->
    <section class="booking">
        <h1 class="heading-title">book your trip!</h1>
        <form action="" method="post" class="book-form">
            <div class="flex">
                <div class="inputBox">
                    <span>name :</span>
                    <input type="text" placeholder="enter your name" name="name" value="<?php echo  $_SESSION['name'] ; ?>" readonly >
                </div>
                <div class="inputBox">
                    <span>email :</span>
                    <input type="email" placeholder="enter your email" name="email" value="<?php echo  $_SESSION['user_email'] ; ?>" readonly>
                </div>
                <div class="inputBox">
                    <span>phone :</span>
                    <input type="number" placeholder="enter your number" name="phone" required>
                </div>
                <div class="inputBox">
                    <span>address :</span>
                    <input type="text" placeholder="enter your address" name="address" required>
                </div>
                <div class="inputBox">
                    <span>where to :</span>
                    <input type="text" placeholder="place you want to visit" name="location" value="<?php echo  $country_name ; ?>" readonly>
                </div>
                <div class="inputBox">
                    <span>how many :</span>
                    <input type="number" placeholder="number of guests" name="guests" required>
                </div>
                <div class="inputBox">
                    <span>arrivals :</span>
                    <input type="date"  name="arrivals" required>
                </div>
                <div class="inputBox">
                    <span>leaving :</span>
                    <input type="date"  name="leaving" required>
                </div>
            </div>
            
            
            
            <input type="submit" value="submit" class="btn" name="send">

        </form>
         

    </section>

        <!-- booking section ends -->
















    <!-- footer section starts -->
    <section class="footer">
        <div class="box-container">
            <div class="box">
                <h3>quick links</h3>
                <a href="home.php"><i class="fas fa-angle-right"></i> home</a>
                <a href="about.php"><i class="fas fa-angle-right"></i> about</a>
                <a href="package.php"><i class="fas fa-angle-right"></i> package</a>
                <a href="book.php"><i class="fas fa-angle-right"></i> book</a>
            </div>

            <div class="box">
                <h3>extra links</h3>
                <a href="#"><i class="fas fa-angle-right"></i> ask questions</a>
                <a href="#"><i class="fas fa-angle-right"></i> about us</a>
                <a href="#"><i class="fas fa-angle-right"></i> privacy policy</a>
                <a href="#"><i class="fas fa-angle-right"></i> terms of use</a>

            </div>

            <div class="box">
                <h3>contact info</h3>
                <a href="#"><i class="fas fa-phone"></i> +961-70-255-768</a>
                <a href="#"><i class="fas fa-phone"></i> +961-70-255-767</a>
                <a href="#"><i class="fas fa-envelope"></i> Adam1984@gmail.com</a>
                <a href="#"><i class="fas fa-map"></i> Tripoli, Lebanon-1001984</a>

            </div>
            <div class="box">
                <h3>follow us</h3>
                <a href="#"><i class="fab fa-facebook-f"></i>facebook</a>
                <a href="#"><i class="fab fa-instagram"></i>instagram</a>
                <a href="#"><i class="fab fa-linkedin"></i>linkedin</a>
                <a href="#"><i class="fab fa-youtube"></i>youtube</a>


            </div>
        </div>
        <div class="credit"> created by <span>Adam & Joudi Abdelkader</span> | all rights reserved! |</div>
    </section>
    <!-- footer section ends -->



    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="script.js"></script>
</body>

</html>