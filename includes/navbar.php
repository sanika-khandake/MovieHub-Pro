<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MovieHub Pro</title>


    <!-- Navbar CSS -->
    <link rel="stylesheet" href="assets/navbar.css">


</head>


<body>


    <!-- ================= NAVBAR ================= -->


    <nav class="navbar">


        <!-- LOGO -->

        <div class="logo">

            🎬 MovieHub <span>Pro</span>

        </div>



        <!-- MENU -->

        <ul class="nav-links">


            <li>
                <a href="index.php">
                    Home
                </a>
            </li>


            <li>
                <a href="movies.php">
                    Movies
                </a>
            </li>


            <li>
                <a href="theatre.php">
                    Theatres
                </a>
            </li>


            <li>
                <a href="mybooking.php">
                    Bookings
                </a>
            </li>


            <li>
                <a href="contact.php">
                    Contact
                </a>
            </li>
            <li><a href="wishlist.php">❤️</a></li>



        </ul>




        <!-- BUTTONS -->


        <div class="buttons">


            <a href="login.php">

                <button class="login-btn">
                    Login
                </button>

            </a>



            <a href="register.php">

                <button class="signup-btn">
                    SignUp
                </button>

            </a>
            <?php
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            ?>

            <div class="nav-user-menu">

                <a href="myprofile.php" class="nav-profile-btn">
                    <i class="fa-solid fa-user"></i>profile

                </a>

                <a href="logout.php" class="nav-logout-btn">
                    <i class="fa-solid fa-right-from-bracket"></i>logout

                </a>
                <a href="user-settings.php" class="settings-icon" title="Settings">
                    ⚙️
                </a>

            </div>


        </div>



    </nav>


    <!-- ================= END NAVBAR ================= -->


</body>

</html>