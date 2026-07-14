<?php
    include"config.php";

    $sql="SELECT*FROM `tea`";
    $result=$conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tea Palace</title>

    <!-- SWIPER -->
    <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css" />

    <!-- Font Awesome CDN Link  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <!-- Custom CSS File Link  -->
    <link rel="stylesheet" href="css/style.css">

</head>

<body>

    <!-- HEADER -->
    <header class="header">
        <div id="menu-btn" class="fas fa-bars"></div>

        <a href="#" class="logo">Tea Palace <i class="fas fa-mug-hot"></i></a>

        <nav class="navbar">
            <a href="#home">home</a>
            <a href="#about">about</a>
            <a href="#menu">menu</a>
            <a href="#review">review</a>
            <a href="#book">book</a>
        </nav>

        <div class="btn">
            <?php
                $url = "http://".$_SERVER['HTTP_HOST']."".$_SERVER['REQUEST_URI'];
                $url_components = parse_url($url);
                if (array_key_exists("query", $url_components))
                    parse_str($url_components['query'], $params);
                if (array_key_exists("query", $url_components) && $params['name']) {
            ?>
                    <a href="#" style="color:#443;">Hello <?php echo $params['name']; ?> </a>
            <?php
                } else {
            ?>
                    <a href="/tea-palace/signup.php" style="color:#443;">Sign UP</a>
                    <span> / </span>
                    <a href="/tea-palace/login.php" style="color:#443;">Login</a>
            <?php
                }
            ?>
        </div>
    </header>

    <!-- HOME -->
    <section class="home" id="home">
        <div class="row">
            <div class="content">
                <h3>fresh tea in the morning</h3>
                <a href="#" class="btn">buy one now</a>
            </div>

            <div class="image">
                <img src="image/home-img-1.png" class="main-home-image" alt="">
            </div>
        </div>

        <div class="image-slider">
            <img src="image/home-img-1.png" alt="">
            <img src="image/home-img-2.png" alt="">
            <img src="image/home-img-3.png" alt="">
        </div>
    </section>

    <!-- ABOUT -->
    <section class="about" id="about">
        <h1 class="heading">about us <span>why choose us</span></h1>

        <div class="row">
            <div class="image">
                <img src="image/about-img.png" alt="">
            </div>

            <div class="content">
                <h3 class="title">what's make our Tea special!</h3>
                <p>India Is A Tea Drinking Nation And Every individual Has A Very
Personal Relationship With Their Tea, Being An Intricate Part Of B0th
India's Culture And History. We At Society Tea Belive That The One
Thread That Binds Us Unequivocally As A Nation, Symbolising 'unity
in Diversity, Speaking One Common Language That Transcends
Regional Distinctiveness,it is our love For Tea.</p>
                <a href="https://en.m.wikipedia.org/wiki/Tea" class="btn">read more</a>
                <div class="icons-container">
                    <div class="icons">
                        <img src="image/about-icon-1.png" alt="">
                        <h3>quality tea</h3>
                    </div>
                    <div class="icons">
                        <img src="image/about-icon-2.png" alt="">
                        <h3>our tea branches</h3>
                    </div>
                    <div class="icons">
                        <img src="image/about-icon-3.png" alt="">
                        <h3>free delivery</h3>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- MENU -->
    <section class="menu" id="menu">
        <h1 class="heading">our tea menu <span>popular menu</span></h1>

        <div class="box-container">
            <?php
                if ($result->num_rows > 0) {
                    while ($row=$result->fetch_assoc()) {
            ?>
                        <a href="#" class="box">
                            <?php $photo="image/".$row['photo']; ?>
                            <img src=<?php echo $photo; ?> alt="">
                            <div class="content">
                                <h3><?php echo $row['tea_name']; ?></h3>
                                <p><?php echo $row['details']; ?></p>
                                <span>₹<?php echo $row['price']; ?></span>
                            </div>
                        </a>
            <?php 
                    }
                } 
            ?>
        </div>
    </section>

    <!-- REVIEW -->
    <section class="review" id="review">
        <h1 class="heading">reviews <span>what people says</span></h1>

        <div class="swiper review-slider">
            <div class="swiper-wrapper">
                <div class="swiper-slide box">
                    <i class="fas fa-quote-left"></i>
                    <i class="fas fa-quote-right"></i>
                    <img src="image/pic-1.png" alt="">
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p>This Tea Shop is My Favorite Place To Hang And Do My
Works. I Really Like This Place Because it Has A Good
Ambiance And Not Too Crowded As Well. The Tea And
Snackes That They Had Were So Delicious.</p>
                    <h3>Parth Doshi</h3>
                    <span>satisfied client</span>
                </div>

                <div class="swiper-slide box">
                    <i class="fas fa-quote-left"></i>
                    <i class="fas fa-quote-right"></i>
                    <img src="image/pic-2.png" alt="">
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p>I Really Like The Atmosphere, Good Coffee, And Nice
interior. This Is A Good Place To Study Or Chill with Friend.
The Drinks And Foods Were All Tasty And Worthwhile.if
You're up For A Fresh Place with Beautiful Architecture
Then This Is A Must To Visit.</p>
                    <h3>Khushi Patel</h3>
                    <span>satisfied client</span>
                </div>

                <div class="swiper-slide box">
                    <i class="fas fa-quote-left"></i>
                    <i class="fas fa-quote-right"></i>
                    <img src="image/pic-3.png" alt="">
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Eius asperiores aliquam hic quis!
                        Eligendi, aliquam.</p>
                    <h3>Vivek Shah</h3>
                    <span>satisfied client</span>
                </div>

                <div class="swiper-slide box">
                    <i class="fas fa-quote-left"></i>
                    <i class="fas fa-quote-right"></i>
                    <img src="image/pic-4.png" alt="">
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Eligendi modi perspiciatis distinctio
                        velit aliquid a.</p>
                    <h3>Parthvi</h3>
                    <span>satisfied client</span>
                </div>
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </section>

    <!-- BOOK -->
    <section class="book" id="book">
        <h1 class="heading">Feedback <span>Form</span></h1>

        <form action="feedback.php" method="POST">
            <input type="text" placeholder="Name" name="name" class="box">
            <input type="email" placeholder="Email" name="email" class="box">
            <input type="number" placeholder="Number" name="number" class="box">
            <textarea name="message" placeholder="Message" class="box" id="" cols="30" rows="10"></textarea>
            <input type="submit" name="submit" value="send message" class="btn">
        </form>
    </section>

    <!-- FOOTER -->
    <section class="footer">
        <div class="box-container">
            <div class="box">
                <h3>our tea branches</h3>
                <a href="#"><i class="fas fa-arrow-right"></i> india</a>
            </div>

            <div class="box">
                <h3>quick links</h3>
                <a href="#home"><i class="fas fa-arrow-right"></i> home</a>
                <a href="#about"><i class="fas fa-arrow-right"></i> about</a>
                <a href="#menu"><i class="fas fa-arrow-right"></i> menu</a>
                <a href="#review"><i class="fas fa-arrow-right"></i> review</a>
                <a href="#book"><i class="fas fa-arrow-right"></i> book</a>
            </div>

            <div class="box">
                <h3>contact info</h3>
                <a href="#"><i class="fas fa-phone"></i> 6352628309</a>
                <a href="#"><i class="fas fa-phone"></i> +111-222-3333</a>
                <a href="mailto:dbhavya292@gmail.com"><i class="fas fa-envelope"></i> tea.palace@gmail.com</a>
                <a href="#"><i class="fas fa-envelope"></i> Gujarat, India</a>
            </div>

            <div class="box">
                <h3>contact info</h3>
                <a href="https://www.facebook.com/groups/156828711409557/?ref=share&mibextid=NSMWBT"><i class="fab fa-facebook-f"></i> facebook</a>
                <a href="#"><i class="fab fa-twitter"></i> twitter</a>
                <a href="https://instagram.com/tea_palace9879?igshid=ZDc4ODBmNjlmNQ=="><i class="fab fa-instagram"></i> instagram</a>
                <a href="#"><i class="fab fa-linkedin"></i> linkedin</a>
            </div>
        </div>

        <div class="credit"> <span></span> | all rights reserved |</div>
    </section>













    <!-- SWIPER -->
    <script src="https://unpkg.com/swiper@7/swiper-bundle.min.js"></script>

    <!-- Custom JS File Link  -->
    <script src="js/script.js"></script>

</body>

</html>