<?php

require_once 'database/db.php';

/* =====================================================
   GET MOVIE
===================================================== */

$movie = $_GET['movie'] ?? '';

/* =====================================================
   GET ACTIVE THEATRES FROM DATABASE
===================================================== */

$stmt = $conn->prepare("
    SELECT id, name, location, screens, seats, status
    FROM theatres
    WHERE status = 'Active'
    ORDER BY id ASC
");

if (!$stmt) {
    die("Database query failed: " . $conn->error);
}

$stmt->execute();

$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Choose Theatre | MovieHub Pro</title>


    <!-- GOOGLE FONT -->

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">


    <!-- FONT AWESOME -->

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">


    <!-- EXISTING CSS -->

    <link rel="stylesheet" href="assets/style.css">





    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #080808;
            color: #fff;
            position: relative;
            overflow-x: hidden;
        }


        /* =========================================
   CINEMATIC SIDE CURTAINS
========================================= */

        body::before,
        body::after {

            content: "";

            position: fixed;

            top: 0;

            width: 85px;
            height: 100vh;

            z-index: -1;

            background:
                repeating-linear-gradient(90deg,
                    #360006 0px,
                    #620009 17px,
                    #280003 34px);

            box-shadow:
                inset 0 0 25px #000,
                0 0 30px rgba(0, 0, 0, .8);
        }

        body::before {
            left: 0;
        }

        body::after {
            right: 0;
        }


        /* =========================================
   MAIN
========================================= */

        .container {

            max-width: 1150px;

            margin: auto;

            padding:
                115px 35px 80px;

            position: relative;

            z-index: 2;
        }


        /* =========================================
   MOVIE LABEL
========================================= */

        .movie-name {

            display: table;

            margin:
                0 auto 18px;

            padding:
                8px 20px;

            border-radius: 30px;

            background: #151515;

            border: 1px solid #333;

            color: #aaa;

            font-size: 19px;

            box-shadow:
                0 7px 20px rgba(0, 0, 0, .45);
        }

        .movie-name span {

            color: #ff2633;

            font-weight: 700;
        }


        /* =========================================
   TITLE
========================================= */

        .container>h1 {

            text-align: center;

            font-size: 43px;

            font-weight: 800;

            margin-bottom: 12px;

            letter-spacing: 1px;

            text-shadow:
                0 3px 15px #000;

            animation:
                titleShow .7s ease;
        }


        /* =========================================
   SUBTITLE
========================================= */

        .page-subtitle {

            text-align: center;

            color: #999;

            font-size: 15px;

            margin-bottom: 60px;

            animation:
                titleShow .9s ease;
        }

        .page-subtitle::after {

            content: "";

            display: block;

            width: 700px;

            height: 6px;

            margin:
                15px auto 0;

            background:
                linear-gradient(90deg,
                    transparent,
                    #e50914,
                    transparent);
        }


        /* =========================================
   THEATRE GRID
========================================= */

        .theatre-box {

            display: grid;

            grid-template-columns:
                repeat(3, 1fr);

            gap: 28px;

            position: relative;
        }


        /* =========================================
   THEATRE CARD
========================================= */

        .card {

            position: relative;

            background:
                linear-gradient(145deg,
                    #202020,
                    #151515);

            border:
                2px solid #303030;

            border-radius: 17px;

            padding:
                29px 25px 25px;

            text-align: center;

            overflow: hidden;

            box-shadow:
                0 12px 30px rgba(0, 0, 0, .55);

            transition:
                transform .35s ease,
                border-color .35s ease,
                box-shadow .35s ease;

            animation:
                cardAppear .7s ease backwards;
        }


        /* =========================================
   TOP CINEMA STRIP
========================================= */

        .card::before {

            content: "";

            position: absolute;

            top: 0;
            left: 0;

            width: 100%;
            height: 3px;

            background:
                linear-gradient(90deg,
                    #8b0000,
                    #e50914,
                    #ff303a,
                    #e50914,
                    #8b0000);

            box-shadow:
                0 0 12px rgba(229, 9, 20, .55);
        }


        /* =========================================
   MOVING LIGHT
========================================= */

        .card::after {

            content: "";

            position: absolute;

            top: 0;

            left: -120%;

            width: 70%;

            height: 100%;

            background:
                linear-gradient(90deg,
                    transparent,
                    rgba(255, 255, 255, .035),
                    transparent);

            transform:
                skewX(-18deg);

            transition:
                left .8s ease;

            pointer-events: none;
        }


        .card:hover::after {

            left: 140%;
        }


        /* =========================================
   CARD HOVER
========================================= */

        .card:hover {

            transform:
                translateY(-9px);

            border-color:
                rgba(229, 9, 20, .65);

            box-shadow:

                0 20px 40px rgba(0, 0, 0, .7),

                0 0 20px rgba(229, 9, 20, .12);
        }


        /* =========================================
   THEATRE ICON
========================================= */

        .theatre-icon {

            position: relative;

            width: 78px;
            height: 78px;

            margin:
                0 auto 20px;

            border-radius: 50%;

            display: flex;

            align-items: center;

            justify-content: center;

            background:
                linear-gradient(145deg,
                    #292929,
                    #171717);

            border:
                2px solid #363636;

            box-shadow:

                inset 0 0 15px rgba(0, 0, 0, .8),

                0 8px 18px rgba(0, 0, 0, .5);

            transition:
                transform .35s ease,
                border-color .35s ease,
                box-shadow .35s ease;
        }


        .theatre-icon i {

            font-size: 30px;

            color: #e50914;

            filter:
                drop-shadow(0 0 7px rgba(229, 9, 20, .55));
        }


        .card:hover .theatre-icon {

            transform:
                scale(1.07);

            border-color: #e50914;

            box-shadow:

                inset 0 0 15px rgba(0, 0, 0, .7),

                0 0 18px rgba(229, 9, 20, .22);
        }


        /* =========================================
   THEATRE NAME
========================================= */

        .card h2 {

            font-size: 20px;

            font-weight: 700;

            margin-bottom: 9px;

            color: #fff;

            position: relative;

            z-index: 2;
        }


        /* =========================================
   LOCATION
========================================= */

        .location {

            color: #999;

            font-size: 13px;

            margin-bottom: 21px;

            position: relative;

            z-index: 2;
        }

        .location i {

            color: #e50914;

            margin-right: 6px;
        }


        /* =========================================
   DETAILS
========================================= */

        .details {

            display: flex;

            justify-content: center;

            gap: 39px;

            padding:
                14px 0;

            border-top:
                1px solid #2b2b2b;

            border-bottom:
                1px solid #2b2b2b;

            position: relative;

            z-index: 2;
        }


        .detail {

            color: #aaa;

            font-size: 14px;
        }


        .detail i {

            color: #e50914;

            margin-right: 5px;
        }


        /* =========================================
   AVAILABLE STATUS
========================================= */

        .status {

            display: flex;

            justify-content: center;

            align-items: center;

            gap: 8px;

            margin:
                16px 0;

            color: #5cdb85;

            font-size: 14px;

            font-weight: 600;

            position: relative;

            z-index: 2;
        }


        .status-dot {

            width: 9px;
            height: 8px;

            border-radius: 50%;

            background: #5cdb85;

            box-shadow:
                0 0 8px rgba(92, 219, 133, .8);

            animation:
                statusPulse 1.5s ease-in-out infinite;
        }


        /* =========================================
   SELECT BUTTON
========================================= */

        .select-btn {

            position: relative;

            z-index: 2;

            display: block;

            width: 100%;

            padding: 12px;

            background:
                linear-gradient(135deg,
                    #f31820,
                    #780a11);

            color: #fff;

            text-decoration: none;

            border-radius: 8px;

            font-size: 14px;

            font-weight: 600;

            overflow: hidden;

            transition:
                transform .3s ease,
                box-shadow .3s ease,
                background .3s ease;
        }


        .select-btn i {

            margin-right: 7px;
        }


        .select-btn:hover {

            transform:
                translateY(-3px);

            background:
                linear-gradient(135deg,
                    #f63841,
                    #460104);

            box-shadow:
                0 10px 22px rgba(229, 9, 20, .35);
        }


        /* =========================================
   BUTTON LIGHT
========================================= */

        .select-btn::before {

            content: "";

            position: absolute;

            top: 0;

            left: -100%;

            width: 60%;

            height: 100%;

            background:
                linear-gradient(90deg,
                    transparent,
                    rgba(255, 255, 255, .22),
                    transparent);

            transform:
                skewX(-20deg);

            transition:
                left .6s ease;
        }


        .select-btn:hover::before {

            left: 100%;
        }


        /* =========================================
   NO THEATRE
========================================= */

        .no-theatre {

            grid-column: 1/-1;

            text-align: center;

            padding: 65px 20px;

            background: #151515;

            border:
                1px solid #292929;

            border-radius: 17px;

            box-shadow:
                0 12px 30px rgba(0, 0, 0, .5);
        }


        .no-theatre i {

            font-size: 50px;

            color: #e50914;

            margin-bottom: 15px;
        }

        .no-theatre h2 {

            margin-bottom: 8px;
        }

        .no-theatre p {

            color: #888;

            font-size: 13px;
        }


        /* =========================================
   ANIMATIONS
========================================= */

        @keyframes titleShow {

            from {

                opacity: 0;

                transform:
                    translateY(-18px);
            }

            to {

                opacity: 1;

                transform:
                    translateY(0);
            }
        }


        @keyframes cardAppear {

            from {

                opacity: 0;

                transform:
                    translateY(30px) scale(.97);
            }

            to {

                opacity: 1;

                transform:
                    translateY(0) scale(1);
            }
        }


        @keyframes statusPulse {

            0%,
            100% {

                transform: scale(1);

                opacity: 1;
            }

            50% {

                transform: scale(1.45);

                opacity: .5;
            }
        }


        /* =========================================
   RESPONSIVE
========================================= */

        @media(max-width:950px) {

            .theatre-box {

                grid-template-columns:
                    repeat(2, 1fr);
            }
        }


        @media(max-width:650px) {

            body::before,
            body::after {

                display: none;
            }

            .container {

                padding:
                    100px 18px 50px;
            }

            .container>h1 {

                font-size: 29px;
            }

            .theatre-box {

                grid-template-columns: 1fr;
            }

        }



        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 11px 22px;
            margin: 20px;

            background: rgba(255, 255, 255, 0.08);
            color: #fff;

            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 30px;

            font-size: 15px;
            font-weight: 600;
            letter-spacing: 0.5px;

            cursor: pointer;
            text-decoration: none;

            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);

            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.35);

            transition: all 0.35s ease;
        }

        .back-btn:hover {
            background: #e50914;
            border-color: #e50914;
            transform: translateX(-6px) scale(1.04);

            box-shadow:
                0 0 15px rgba(229, 9, 20, 0.5),
                0 0 30px rgba(229, 9, 20, 0.25);
        }

        .back-btn:active {
            transform: translateX(-3px) scale(0.98);
        }
    </style>


</head>


<body>
    <div><button onclick="history.back()" class="back-btn">← Back</button></div>
    <!-- =====================================================
         MAIN
    ===================================================== -->
    <div class="container">


        <!-- =================================================
             TOP MOVIE / THEATRE MESSAGE
        ================================================= -->

        <?php if ($movie !== ''): ?>

            <div class="movie-name">

                🎬 Selected Movie :

                <span>
                    <?php echo htmlspecialchars($movie); ?>
                </span>

            </div>

        <?php else: ?>

            <div class="movie-name">

                🎬 Available Theatres

            </div>

        <?php endif; ?>


        <!-- =================================================
             TITLE
        ================================================= -->

        <h1>

            Choose Your Theatre

        </h1>


        <p class="page-subtitle">

            Select your preferred theatre and continue your movie booking

        </p>


        <!-- =================================================
             THEATRE LIST
        ================================================= -->

        <div class="theatre-box">


            <?php if ($result->num_rows > 0): ?>


                <?php while ($theatre = $result->fetch_assoc()): ?>


                    <div class="card">


                        <!-- THEATRE ICON -->

                        <div class="theatre-icon">

                            <i class="fa-solid fa-film"></i>

                        </div>


                        <!-- THEATRE NAME -->

                        <h2>

                            <?php
                            echo htmlspecialchars(
                                $theatre['name']
                            );
                            ?>

                        </h2>


                        <!-- LOCATION -->

                        <div class="location">

                            <i class="fa-solid fa-location-dot"></i>

                            <?php
                            echo htmlspecialchars(
                                $theatre['location']
                            );
                            ?>

                        </div>


                        <!-- DETAILS -->

                        <div class="details">


                            <div class="detail">

                                <i class="fa-solid fa-tv"></i>

                                <?php
                                echo (int) $theatre['screens'];
                                ?>

                                Screens

                            </div>


                            <div class="detail">

                                <i class="fa-solid fa-chair"></i>

                                <?php
                                echo (int) $theatre['seats'];
                                ?>

                                Seats

                            </div>


                        </div>


                        <!-- STATUS -->

                        <div class="status">

                            <span class="status-dot"></span>

                            Available

                        </div>


                        <!-- =================================================
                             SELECT THEATRE
                        ================================================= -->

                        <?php if ($movie !== ''): ?>

                            <!--
                                MOVIE ALREADY SELECTED
                                Theatre → Seat Selection
                            -->

                            <a class="select-btn"
                                href="seat-selection.php?movie=<?php echo urlencode($movie); ?>&theatre=<?php echo urlencode($theatre['name']); ?>">

                                <i class="fa-solid fa-ticket"></i>

                                Select Theatre

                            </a>

                        <?php else: ?>

                            <!--
                                MOVIE NOT SELECTED
                                Theatre → Movie Selection
                            -->

                            <a class="select-btn" href="movies.php?theatre=<?php echo urlencode($theatre['name']); ?>">

                                <i class="fa-solid fa-ticket"></i>

                                Select Theatre

                            </a>

                        <?php endif; ?>


                    </div>


                <?php endwhile; ?>


            <?php else: ?>


                <!-- =================================================
                     NO ACTIVE THEATRES
                ================================================= -->

                <div class="no-theatre">

                    <i class="fa-solid fa-building-circle-xmark"></i>

                    <h2>

                        No Theatres Available

                    </h2>

                    <p>

                        Currently there are no active theatres available.

                    </p>

                </div>


            <?php endif; ?>


        </div>


    </div>


    <!-- =====================================================
         FOOTER
    ===================================================== -->

    <?php include 'includes/footer.php'; ?>


</body>

</html>


<?php

$stmt->close();

?>