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
    <div class="heading" style="background:url(images/header-bg-2.jpg) no-repeat">

        <h1>packages</h1>
    </div>
    <!-- packades section starts -->
    <section class="packages">
        <h1 class="heading-title">top destinations</h1>
        <div class="box-container">
        
                <?php
                include 'config.php';
                session_start();
                $sql = "SELECT * FROM country ";
                $result = mysqli_query($con , $sql);
                
               
                if($result){
                    while($row = mysqli_fetch_assoc(($result))){
                        
                        echo "<div class='box'>
                        <div class='image'>
                    <img src=".$row['country_image']." alt=''>
                </div>
                <div class='content'>
                    <h3>".$row['country_name']."</h3>
                    <p>$".$row['ticket_price']."</p>
                    <p>".$row['description']."</p>
                     <form action='savecountry.php' method='post'>
                    <input type='hidden' name='country_name' value='" . $row['country_name'] . "'>
                    <input type='hidden' name='ticket_price' value='" . $row['ticket_price'] . "'>
                    <input type='hidden' name='country_id' value='" . $row['country_id'] . "'>

                    <input type='submit' class='btn' value='Book Now'>
                </form>
                   
                </div> </div>";
                
                

                    }
                    
                    
                   
                    
                    
                    
                }
                ?>
              
           
            
          
            
           


        </div>
        <div class="load-more"><span class="btn">load more</span></div>


    </section>

    <!-- packades section ends -->
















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