<?php
include 'config.php';

session_start();
if (!isset($_SESSION['booking_id']) || !isset($_SESSION['ticket_price'])) {
    header('location:book.php');
    exit();
}
$ticket_price = $_SESSION['ticket_price'] ?? 0;
$booking_id = $_SESSION['booking_id'] ?? '';
$user_id = $_SESSION['user_id'] ?? '';

?>
<?php
if(isset($_POST['send'])){
    $paymethod = $_POST['payment_method'];
    $paydat = $_POST['pay'];
    $sql= "INSERT INTO payment_info (booking_id, user_id, payment_date, amount, payment_method) 
    values('$booking_id','$user_id','$paydat','$ticket_price','$paymethod')
    ";
    $result =mysqli_query($con, $sql);
    if($result){
        unset($_SESSION['ticket_price']);
        unset($_SESSION['booking_id']);
        header('location:index.php');
        exit();
        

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
    <div class="heading" style="background:url(images/payment-img.jpg) no-repeat">
        
    </div>
    
<!-- payment section starts -->
<section class="paying">
        <h1 class="heading-title">do your payment</h1>
        <form action="" method="post" class="pay-form">
            <div class="flex">
                
                <div class="inputBox">
                    <span>amount :</span>
                    <input type="number" placeholder="enter the amount" name="amount" value="<?php echo $ticket_price;?>" readonly>
                </div>
                <div class="inputBox">
                    <span>payment_method :</span>
                    <select name="payment_method">
                        <option value="" disabled selected>Select a method</option>
                        <option value="credit card">Credit Card</option>
                        <option value="pay pal">PayPal</option>
                    </select>
                    
                </div>
              
                <div class="inputBox">
                    <span>payemnt date :</span>
                    <input type="date"  name="pay" >
                </div>
            </div>
            <input type="submit" value="submit" class="btn" name="send">

        </form>


    </section>

        <!-- payment section ends -->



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