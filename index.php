<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>home</title>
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


    <!--home section starts -->
    <section class="home">
        <div class="swiper home-slider">

            <div class="swiper-wrapper">
                <div class="swiper-slide slide" style="background:url(images/home-slide-1.jpg) no-repeat">
                    <div class="content">
                        <span>explore, discover, travel</span>
                        <h3>travel arround the world</h3>
                        <a href="package.php" class="btn">discover more</a>

                    </div>
                </div>


                <div class="swiper-slide slide" style="background:url(images/home-slide-2.jpg) no-repeat">
                    <div class="content">
                        <span>explore, discover, travel</span>
                        <h3>discover new places</h3>
                        <a href="package.php" class="btn">discover more</a>

                    </div>
                </div>

                <div class="swiper-slide slide" style="background:url(images/home-slide-3.jpg) no-repeat">
                    <div class="content">
                        <span>explore, discover, travel</span>
                        <h3>make your tour worthwhile</h3>
                        <a href="package.php" class="btn">discover more</a>

                    </div>
                </div>



            </div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>

        </div>


    </section>


    <!--home section ends -->



    <!--sercices section starts -->
    <section class="services">
        <h1 class="heading-title"> our services </h1>
        <div class="box-container">
            <?php
            include 'config.php';
            $sql1 ="select * from services ";
            $result1 = mysqli_query($con, $sql1);
            while($row = mysqli_fetch_assoc(($result1))){
                echo" <div class='box'>
                <img src=".$row['service_img']." alt=''>
                <h3>".$row['service_name']."</h3>
            </div>";
            }

            ?>

        </div>



    </section>


    <!--sercices section end -->


    <!-- home about section starts -->
    <section class="home-about">
        <div class="image">
            <img src="images/about-img.jpg" alt="">
        </div>
        <div class="content">
            <h3>about us</h3>
            <p>We're passionate travelers on a mission to help you explore the world. We believe travel broadens
                horizons, creates unforgettable memories, and fosters a deeper appreciation for different cultures.
                Whether you're a seasoned adventurer or a curious first-timer, we're here to equip you with the
                resources and inspiration to plan your dream trip.</p>
            <a href="about.php" class="btn">read more</a>
        </div>





    </section>
    <!-- home about section ends   -->

    <!-- home packages section starts  -->
    <section class="home-packages">
        <h1 class="heading-title"> our packages</h1>
        <div class="box-container">
        <?php
                
                $sql = "SELECT * FROM country ";
                $result = mysqli_query($con , $sql);
                $count = 0;
                if($result){
                    while($row = mysqli_fetch_assoc(($result))){
                        if($count<3){
                        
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
                      $count++;
                    }
                }
                ?>
            
        </div>

        <div class="load-more"> <a href="package.php" class="btn">load more</a></div>

    </section>


    <!-- home packages section ends  -->

    <!-- home offer section starts -->
    <section class="home-offer">
        <div class="content">
            <h3>up to 50% off</h3>
            <p>Explore the world with up to 50% off! Discover unbeatable travel deals and make your dream vacation a
                reality.</p>
                <a href="book.php" class="btn">book now</a>
        </div>
    </section>
    <!-- home offer section ends-->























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