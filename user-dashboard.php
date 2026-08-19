<?php
session_start();

/* Login नसल्यास login page वर पाठवा */
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$userName = $_SESSION['user_name'] ?? 'Movie Lover';
$userEmail = $_SESSION['user_email'] ?? '';
?>

<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>User Dashboard | MovieHub Pro</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background:
                radial-gradient(circle at top right, rgba(229, 9, 20, .18), transparent 30%),
                radial-gradient(circle at bottom left, rgba(75, 0, 130, .18), transparent 30%),
                #080808;
            color: #fff;
            min-height: 100vh;
        }

        /* ================= NAVBAR ================= */

        .navbar {
            height: 75px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 6%;
            background: rgba(0, 0, 0, .75);
            backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(255, 255, 255, .08);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .logo {
            font-size: 25px;
            font-weight: 800;
            color: #e50914;
            text-decoration: none;
            letter-spacing: .5px;
        }

        .logo span {
            color: #fff;
        }

        .nav-links {
            display: flex;
            gap: 28px;
        }

        .nav-links a {
            color: #ddd;
            text-decoration: none;
            font-size: 14px;
            transition: .3s;
        }

        .nav-links a:hover {
            color: #e50914;
        }

        .logout {
            background: linear-gradient(135deg, #e50914, #ff3b30);
            color: white !important;
            padding: 9px 18px;
            border-radius: 25px;
        }

        /* ================= HERO ================= */

        .dashboard {
            width: 90%;
            max-width: 1200px;
            margin: 45px auto;
        }

        .welcome {
            padding: 45px;
            border-radius: 25px;
            background:
                linear-gradient(135deg, rgba(229, 9, 20, .22), rgba(50, 0, 80, .28)),
                rgba(255, 255, 255, .04);
            border: 1px solid rgba(255, 255, 255, .08);
            box-shadow: 0 25px 70px rgba(0, 0, 0, .45);
            position: relative;
            overflow: hidden;
        }

        .welcome::before {
            content: "";
            position: absolute;
            width: 250px;
            height: 250px;
            background: #e50914;
            filter: blur(100px);
            opacity: .15;
            right: -80px;
            top: -80px;
        }

        .welcome h1 {
            font-size: 38px;
            margin-bottom: 8px;
        }

        .welcome h1 span {
            color: #e50914;
        }

        .welcome p {
            color: #aaa;
            font-size: 15px;
        }

        .email {
            margin-top: 8px;
            color: #777;
            font-size: 13px;
        }

        /* ================= CARDS ================= */

        .section-title {
            margin: 40px 0 20px;
            font-size: 24px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 22px;
        }

        .card {
            padding: 28px 20px;
            border-radius: 20px;
            text-align: center;
            text-decoration: none;
            color: white;
            background: linear-gradient(145deg, #171717, #0e0e0e);
            border: 1px solid rgba(255, 255, 255, .07);
            box-shadow: 0 15px 35px rgba(0, 0, 0, .35);
            transition: .35s;
        }

        .card:hover {
            transform: translateY(-8px) scale(1.02);
            border-color: rgba(229, 9, 20, .5);
            box-shadow: 0 20px 45px rgba(229, 9, 20, .15);
        }

        .icon {
            width: 65px;
            height: 65px;
            margin: auto;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 18px;
            background: rgba(229, 9, 20, .12);
            font-size: 28px;
            margin-bottom: 18px;
        }

        .card h3 {
            font-size: 17px;
            margin-bottom: 7px;
        }

        .card p {
            color: #888;
            font-size: 12px;
        }

        /* ================= QUICK ACTION ================= */

        .quick {
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 30px;
            border-radius: 20px;
            background: rgba(255, 255, 255, .04);
            border: 1px solid rgba(255, 255, 255, .07);
        }

        .quick h2 {
            font-size: 21px;
        }

        .quick p {
            color: #888;
            margin-top: 5px;
            font-size: 13px;
        }

        .movie-btn {
            text-decoration: none;
            background: #e50914;
            color: white;
            padding: 13px 25px;
            border-radius: 30px;
            font-weight: 600;
            transition: .3s;
        }

        .movie-btn:hover {
            background: #ff1f2b;
            transform: scale(1.05);
        }

        /* ================= FOOTER ================= */

        footer {
            margin-top: 60px;
            padding: 25px;
            text-align: center;
            border-top: 1px solid rgba(255, 255, 255, .06);
            color: #666;
            font-size: 13px;
        }

        /* ================= RESPONSIVE ================= */

        @media(max-width:900px) {

            .cards {
                grid-template-columns: repeat(2, 1fr);
            }

            .nav-links {
                gap: 12px;
            }

        }

        @media(max-width:600px) {

            .navbar {
                padding: 0 4%;
            }

            .nav-links a:not(.logout) {
                display: none;
            }

            .dashboard {
                width: 92%;
            }

            .welcome {
                padding: 30px 22px;
            }

            .welcome h1 {
                font-size: 28px;
            }

            .cards {
                grid-template-columns: 1fr;
            }

            .quick {
                flex-direction: column;
                align-items: flex-start;
                gap: 20px;
            }

        }
    </style>

</head>

<body>

    <!-- NAVBAR -->

    <nav class="navbar">


        <a href="index.php" class="logo">
            MovieHub <span>Pro</span>
        </a>

        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="movies.php">Movies</a>
            <a href="wishlist.php">❤️ Wishlist</a>
            <a href="my-bookings.php">My Bookings</a>
            <a href="logout.php" class="logout">Logout</a>
        </div>


    </nav>

    <!-- DASHBOARD -->

    <main class="dashboard">


        <!-- Welcome -->

        <section class="welcome">

            <h1>
                Welcome, <span>
                    <?php echo htmlspecialchars($userName); ?>
                </span> 👋
            </h1>

            <p>
                Your MovieHub Pro dashboard
            </p>

            <?php if ($userEmail != ''): ?>

                <div class="email">
                    <?php echo htmlspecialchars($userEmail); ?>
                </div>

            <?php endif; ?>

        </section>


        <!-- Dashboard Cards -->

        <h2 class="section-title">
            Quick Access
        </h2>

        <div class="cards">

            <a href="movies.php" class="card">

                <div class="icon">🎬</div>

                <h3>Browse Movies</h3>

                <p>
                    Explore latest movies
                </p>

            </a>


            <a href="mybookings.php" class="card">

                <div class="icon">🎟️</div>

                <h3>My Bookings</h3>

                <p>
                    View your movie tickets
                </p>

            </a>


            <a href="wishlist.php" class="card">

                <div class="icon">❤️</div>

                <h3>My Wishlist</h3>

                <p>
                    Your favorite movies
                </p>

            </a>


            <a href="profile.php" class="card">

                <div class="icon">👤</div>

                <h3>My Profile</h3>

                <p>
                    Manage your account
                </p>

            </a>

        </div>


        <!-- Quick Booking -->

        <section class="quick">

            <div>

                <h2>Ready for your next movie? 🍿</h2>

                <p>
                    Find a movie and book your favorite seats.
                </p>

            </div>

            <a href="movies.php" class="movie-btn">
                Book Movie 🎟️
            </a>

        </section>


    </main>

    <footer>


        © 2026 MovieHub Pro. All Rights Reserved.


    </footer>

</body>

</html>