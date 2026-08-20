<?php

include 'database/db.php';

$leo = $conn->query("SELECT id FROM movies WHERE title = 'Leo' LIMIT 1")->fetch_assoc();

$kalki = $conn->query("SELECT id FROM movies WHERE title = 'Kalki 2898 AD' LIMIT 1")->fetch_assoc();

$pushpa = $conn->query("SELECT id FROM movies WHERE title = 'Pushpa 2' LIMIT 1")->fetch_assoc();
if (isset($_GET['login']) && $_GET['login'] === 'success') {
    $loginSuccess = "Login successful!";
}

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MovieHub Pro</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link rel="stylesheet" href="assets/style.css">

</head>

<body>

    <?php include 'includes/navbar.php'; ?>
    <?php if (!empty($loginSuccess)): ?>

        <div class="login-success">
            <?php echo htmlspecialchars($loginSuccess); ?>
        </div>

    <?php endif; ?>


    <!-- =====================================================
     CINEMATIC BACKGROUND
===================================================== -->

    <div class="cinema-bg">

        <div class="light-beam beam-one"></div>
        <div class="light-beam beam-two"></div>

        <div class="floating-light light-one"></div>
        <div class="floating-light light-two"></div>
        <div class="floating-light light-three"></div>

    </div>


    <!-- =====================================================
     HERO
===================================================== -->

    <section class="hero">

        <div class="hero-overlay"></div>

        <div class="hero-content">

            <div class="hero-tag">
                <span></span>
                YOUR CINEMA. YOUR EXPERIENCE.
            </div>

            <h1>
                Movies Feel
                <strong>Different</strong>
                Here.
            </h1>

            <p>
                Discover the latest blockbusters, choose your favourite
                theatre and book your perfect seat in seconds.
            </p>


            <div class="hero-buttons">

                <a href="movies.php" class="primary-btn">
                    <i class="fa-solid fa-play"></i>
                    Explore Movies
                </a>

                <a href="theatre.php" class="secondary-btn">
                    Find Theatre
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

            </div>


            <div class="hero-stats">

                <div>
                    <strong>100+</strong>
                    <span>Shows</span>
                </div>

                <div>
                    <strong>25+</strong>
                    <span>Theatres</span>
                </div>

                <div>
                    <strong>10K+</strong>
                    <span>Bookings</span>
                </div>

            </div>

        </div>


        <!-- Hero movie poster -->

        <div class="hero-poster">

            <div class="poster-glow"></div>

            <img src="images/leo.png" alt="Leo">

            <div class="poster-info">

                <span>FEATURED MOVIE</span>

                <h3>LEO</h3>

                <p>
                    Action • Thriller
                </p>

            </div>

        </div>

    </section>



    <!-- =====================================================
     NOW SHOWING
===================================================== -->

    <section class="movies">

        <div class="section-heading">

            <div>
                <span class="small-title">
                    DISCOVER
                </span>

                <h2>
                    Now Showing
                </h2>
            </div>

            <a href="movies.php">
                View All
                <i class="fa-solid fa-arrow-right"></i>
            </a>

        </div>


        <div class="movie-container">


            <!-- LEO -->

            <div class="movie-card">

                <div class="poster">

                    <img src="images/leo.png" alt="Leo">

                    <div class="poster-overlay">

                        <!-- LEO -->
                        <a href="movies-details.php?id=<?php echo $leo['id']; ?>">
                            <i class="fa-solid fa-circle-play"></i>
                        </a>

                    </div>

                    <span class="rating">
                        <i class="fa-solid fa-star"></i>
                        8.5
                    </span>

                </div>

                <div class="movie-info">

                    <div>

                        <h3>Leo</h3>

                        <p>
                            Action • Thriller
                        </p>

                    </div>

                    <span class="price">
                        ₹300
                    </span>

                </div>

                <a href="theatre.php?movie=leo" class="book-button">

                    Book Ticket
                    <i class="fa-solid fa-arrow-right"></i>

                </a>

            </div>



            <!-- KALKI -->

            <div class="movie-card">

                <div class="poster">

                    <img src="images/kalki.png" alt="Kalki 2898 AD">

                    <div class="poster-overlay">

                        <a href="movies-details.php?id=<?php echo $kalki['id']; ?>">
                            <i class="fa-solid fa-circle-play"></i>
                        </a>

                    </div>

                    <span class="rating">
                        <i class="fa-solid fa-star"></i>
                        8.9
                    </span>

                </div>

                <div class="movie-info">

                    <div>

                        <h3>Kalki 2898 AD</h3>

                        <p>
                            Sci-Fi • Action
                        </p>

                    </div>

                    <span class="price">
                        ₹400
                    </span>

                </div>

                <a href="theatre.php?movie=kalki" class="book-button">

                    Book Ticket
                    <i class="fa-solid fa-arrow-right"></i>

                </a>

            </div>

            <!-- PUSHPA -->

            <div class="movie-card">

                <div class="poster">

                    <img src="images/pushpa2.png" alt="Pushpa 2">

                    <div class="poster-overlay">
                        <a href="movies-details.php?id=<?php echo $pushpa['id']; ?>">
                            <i class="fa-solid fa-circle-play"></i>
                        </a>

                    </div>

                    <span class="rating">
                        <i class="fa-solid fa-star"></i>
                        9.0
                    </span>

                </div>

                <div class="movie-info">

                    <div>

                        <h3>Pushpa 2</h3>

                        <p>
                            Action • Drama
                        </p>

                    </div>

                    <span class="price">
                        ₹320
                    </span>

                </div>

                <a href="theatre.php?movie=pushpa2" class="book-button">

                    Book Ticket
                    <i class="fa-solid fa-arrow-right"></i>

                </a>

            </div>

        </div>

    </section>



    <!-- =====================================================
     CINEMA EXPERIENCE
===================================================== -->

    <section class="experience">

        <div class="experience-content">

            <span class="small-title">
                THE MOVIEHUB EXPERIENCE
            </span>

            <h2>
                More Than A Ticket.
                <span>A Complete Experience.</span>
            </h2>

            <p>
                From choosing your movie to selecting your favourite seat,
                MovieHub Pro makes your entire cinema journey smooth,
                simple and enjoyable.
            </p>

            <a href="movies.php" class="experience-btn">
                Start Exploring
                <i class="fa-solid fa-arrow-right"></i>
            </a>

        </div>


        <div class="experience-cards">

            <div class="experience-card">

                <i class="fa-solid fa-film"></i>

                <h3>
                    Latest Movies
                </h3>

                <p>
                    Discover trending movies and new releases.
                </p>

            </div>


            <div class="experience-card">

                <i class="fa-solid fa-chair"></i>

                <h3>
                    Perfect Seats
                </h3>

                <p>
                    Select your favourite seats before entering the theatre.
                </p>

            </div>


            <div class="experience-card">

                <i class="fa-solid fa-bolt"></i>

                <h3>
                    Fast Booking
                </h3>

                <p>
                    Simple booking process with instant confirmation.
                </p>

            </div>

        </div>

    </section>



    <!-- =====================================================
     REVIEWS
===================================================== -->

    <section class="reviews">

        <div class="section-heading center">

            <div>

                <span class="small-title">
                    REAL EXPERIENCES
                </span>

                <h2>
                    What Viewers Say
                </h2>

            </div>

        </div>


        <div class="review-container">


            <div class="review-card">

                <div class="quote">
                    "
                </div>

                <div class="stars">
                    ★★★★★
                </div>

                <p>
                    Amazing experience! Booking tickets was
                    super simple and the website looks premium.
                </p>

                <div class="review-user">

                    <img src="images/user1.jpg">

                    <div>
                        <h4>Rahul Patil</h4>
                        <span>Movie Lover</span>
                    </div>

                </div>

            </div>



            <div class="review-card">

                <div class="quote">
                    "
                </div>

                <div class="stars">
                    ★★★★★
                </div>

                <p>
                    Loved the interface and especially the
                    smooth seat selection experience.
                </p>

                <div class="review-user">

                    <img src="images/user2.jpg">

                    <div>
                        <h4>Sneha Kulkarni</h4>
                        <span>Movie Lover</span>
                    </div>

                </div>

            </div>



            <div class="review-card">

                <div class="quote">
                    "
                </div>

                <div class="stars">
                    ★★★★★
                </div>

                <p>
                    Feels like a proper cinema platform.
                    Fast, beautiful and easy to use.
                </p>

                <div class="review-user">

                    <img src="images/user3.jpg">

                    <div>
                        <h4>Amit Sharma</h4>
                        <span>Movie Lover</span>
                    </div>

                </div>

            </div>

        </div>

    </section>


    <?php include 'includes/footer.php'; ?>


</body>

</html>