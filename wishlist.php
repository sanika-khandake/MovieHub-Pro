<?php
session_start();

require_once 'database/db.php';

/* =====================================================
   LOGIN CHECK
===================================================== */

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* =====================================================
   FETCH CURRENT USER'S WISHLIST
   wishlist.movie_key = movies.id
===================================================== */

$sql = "
    SELECT
        w.id AS wishlist_id,
        w.movie_key,
        m.id AS movie_id,
        m.title,
        m.genre,
        m.rating,
        m.duration,
        m.price,
        m.description,
        m.poster,
        m.trailer,
        m.status
    FROM wishlist w
    INNER JOIN movies m
        ON w.movie_key = m.id
    WHERE w.user_id = ?
    ORDER BY w.id DESC
";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Database Error: " . $conn->error);
}

$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Wishlist | MovieHub Pro</title>

    <!-- GOOGLE FONT -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- FONT AWESOME -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- MAIN CSS -->
    <link rel="stylesheet" href="assets/style.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background:
                radial-gradient(circle at top, #250707, #050505 45%, #000);
            color: white;
            min-height: 100vh;
        }


        /* =====================================================
   TITLE
===================================================== */

        .wishlist-title {
            text-align: center;
            padding: 45px 20px 30px;
        }

        .wishlist-title h1 {
            font-size: 42px;
            color: #e50914;

            text-shadow:
                0 0 10px rgba(229, 9, 20, .5),
                0 0 30px rgba(229, 9, 20, .3);
        }

        .wishlist-title p {
            color: #aaa;
            margin-top: 8px;
            font-size: 15px;
        }


        /* =====================================================
   GRID
===================================================== */

        #wishlist {
            width: 90% !important;
            margin: auto;

            display: grid !important;

            grid-template-columns:
                repeat(4, 240px) !important;

            justify-content: center !important;

            gap: 18px !important;

            perspective: 1200px;

            padding-bottom: 60px;
        }


        /* =====================================================
   CARD
===================================================== */

        .wishlist-card {

            position: relative;

            width: 240px !important;

            max-width: 240px !important;

            min-width: 240px !important;

            background:
                linear-gradient(145deg,
                    #202020,
                    #090909);

            padding: 8px !important;

            border-radius: 16px;

            border:
                1px solid rgba(255, 255, 255, .08);

            box-shadow:
                0 12px 30px rgba(0, 0, 0, .7),
                0 0 15px rgba(229, 9, 20, .12);

            transform-style: preserve-3d;

            transition:
                transform .5s ease,
                box-shadow .5s ease;

            overflow: hidden;
        }


        /* =====================================================
   3D HOVER
===================================================== */

        .wishlist-card:hover {

            transform:
                perspective(1000px) rotateX(5deg) rotateY(-6deg) translateY(-10px) scale(1.03);

            box-shadow:
                0 25px 50px rgba(0, 0, 0, .9),
                0 0 35px rgba(229, 9, 20, .45);
        }


        /* =====================================================
   POSTER
===================================================== */

        .poster-wrapper {
            position: relative;
            overflow: hidden;
            border-radius: 12px;
        }

        .wishlist-card img {

            width: 100% !important;

            height: 300px !important;

            object-fit: cover;

            border-radius: 12px;

            display: block;

            transform: translateZ(20px);

            transition:
                transform .5s ease,
                filter .5s ease;
        }

        .wishlist-card:hover img {

            transform:
                translateZ(40px) scale(1.06);

            filter:
                brightness(1.12) saturate(1.15);
        }


        /* =====================================================
   HEART BADGE
===================================================== */

        .heart-badge {

            position: absolute;

            top: 10px;
            right: 10px;

            width: 36px;
            height: 36px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 50%;

            background: rgba(0, 0, 0, .75);

            color: #e50914;

            font-size: 18px;

            z-index: 5;

            box-shadow:
                0 5px 15px rgba(0, 0, 0, .5);
        }


        /* =====================================================
   MOVIE NAME
===================================================== */

        .wishlist-card h2 {

            margin-top: 12px;

            font-size: 18px;

            min-height: 25px;

            transform: translateZ(25px);

            white-space: nowrap;

            overflow: hidden;

            text-overflow: ellipsis;
        }

        .wishlist-card:hover h2 {

            color: #ff1b2d;

            text-shadow:
                0 0 12px rgba(229, 9, 20, .7);
        }


        /* =====================================================
   MOVIE INFO
===================================================== */

        .movie-info {

            display: flex;

            flex-wrap: wrap;

            gap: 5px;

            margin-top: 8px;
        }

        .info-badge {

            background: #1c1c1c;

            padding: 4px 7px;

            border-radius: 12px;

            font-size: 10px;

            color: #ccc;

            border:
                1px solid rgba(255, 255, 255, .06);

            max-width: 100%;

            overflow: hidden;

            text-overflow: ellipsis;

            white-space: nowrap;
        }

        .rating {
            color: #ffd700;
        }


        /* =====================================================
   PRICE
===================================================== */

        .price {

            margin-top: 8px;

            color: #fff;

            font-size: 13px;

            font-weight: 600;
        }


        /* =====================================================
   BUTTONS
===================================================== */

        .wishlist-buttons {

            display: flex;

            gap: 6px;

            margin-top: 12px;
        }

        .wishlist-buttons a {

            flex: 1;

            padding: 8px 5px;

            text-align: center;

            color: white;

            text-decoration: none;

            border-radius: 20px;

            font-weight: 600;

            font-size: 11px;

            transition: .3s;

            white-space: nowrap;
        }


        /* BOOK */

        .book-btn {

            background:
                linear-gradient(135deg,
                    #e50914,
                    #a50008);
        }


        /* DETAILS */

        .details-btn {

            background:
                linear-gradient(135deg,
                    #444,
                    #1d1d1d);
        }


        .wishlist-buttons a:hover {

            transform:
                translateY(-3px) scale(1.03);

            box-shadow:
                0 8px 20px rgba(229, 9, 20, .4);
        }


        /* =====================================================
   REMOVE
===================================================== */

        .remove-btn {

            width: 100%;

            margin-top: 7px;

            padding: 8px;

            border:
                1px solid rgba(229, 9, 20, .4);

            border-radius: 20px;

            background: #171717;

            color: white;

            cursor: pointer;

            font-size: 11px;

            font-weight: 500;

            transition: .3s;
        }

        .remove-btn:hover {

            background: #e50914;

            transform:
                translateY(-3px);

            box-shadow:
                0 8px 20px rgba(229, 9, 20, .35);
        }


        /* =====================================================
   EMPTY WISHLIST
===================================================== */

        .empty-wishlist {

            width: 90%;

            margin: 80px auto;

            text-align: center;

            padding: 60px 20px;

            background:
                linear-gradient(145deg,
                    #171717,
                    #080808);

            border-radius: 25px;

            border:
                1px solid rgba(255, 255, 255, .08);

            box-shadow:
                0 20px 50px rgba(0, 0, 0, .6);
        }

        .empty-wishlist i {

            font-size: 65px;

            color: #e50914;

            margin-bottom: 20px;

            animation:
                heartBeat 1.5s infinite;
        }

        .empty-wishlist h2 {

            font-size: 28px;

            margin-bottom: 10px;
        }

        .empty-wishlist p {

            color: #999;

            margin-bottom: 25px;
        }

        .empty-wishlist a {

            display: inline-block;

            padding: 12px 28px;

            background: #e50914;

            color: white;

            text-decoration: none;

            border-radius: 25px;

            font-weight: bold;

            transition: .3s;
        }

        .empty-wishlist a:hover {

            transform:
                translateY(-3px);

            box-shadow:
                0 10px 25px rgba(229, 9, 20, .4);
        }


        /* =====================================================
   ANIMATION
===================================================== */

        @keyframes heartBeat {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.2);
            }
        }


        /* =====================================================
   RESPONSIVE
===================================================== */

        @media(max-width: 1100px) {

            #wishlist {

                grid-template-columns:
                    repeat(3, 240px) !important;
            }
        }


        @media(max-width: 900px) {

            #wishlist {

                grid-template-columns:
                    repeat(2, 240px) !important;
            }
        }


        @media(max-width: 600px) {

            .wishlist-title h1 {
                font-size: 30px;
            }

            #wishlist {

                grid-template-columns:
                    240px !important;

                width: 100% !important;
            }

            .wishlist-card {

                width: 240px !important;

                max-width: 240px !important;

                min-width: 240px !important;

                margin: auto;
            }

            .wishlist-card img {

                height: 300px !important;
            }

            .wishlist-buttons a {

                font-size: 11px;
            }
        }

        s
    </style>

</head>

<body>

    <!-- =====================================================
         TITLE
    ===================================================== -->

    <div class="wishlist-title">

        <h1>
            ❤️ My Wishlist
        </h1>

        <p>
            Your favourite movies, saved in one place
        </p>

    </div>


    <!-- =====================================================
         WISHLIST
    ===================================================== -->

    <?php if ($result->num_rows > 0): ?>

        <div id="wishlist">

            <?php while ($movie = $result->fetch_assoc()): ?>

                <div class="wishlist-card">

                    <!-- POSTER -->

                    <div class="poster-wrapper">

                        <img src="<?php echo htmlspecialchars($movie['poster']); ?>"
                            alt="<?php echo htmlspecialchars($movie['title']); ?>">

                        <div class="heart-badge">
                            <i class="fa-solid fa-heart"></i>
                        </div>

                    </div>


                    <!-- MOVIE TITLE -->

                    <h2>
                        <?php
                        echo htmlspecialchars($movie['title']);
                        ?>
                    </h2>


                    <!-- MOVIE INFO -->

                    <div class="movie-info">

                        <span class="info-badge rating">
                            ⭐
                            <?php echo htmlspecialchars($movie['rating'] ?? 'N/A'); ?>
                        </span>

                        <span class="info-badge">
                            🎭
                            <?php echo htmlspecialchars($movie['genre'] ?? 'N/A'); ?>
                        </span>

                        <span class="info-badge">
                            ⏱
                            <?php echo htmlspecialchars($movie['duration'] ?? 'N/A'); ?>
                        </span>

                    </div>


                    <!-- PRICE -->

                    <div class="price">

                        🎟 ₹
                        <?php
                        echo number_format(
                            (float) $movie['price'],
                            0
                        );
                        ?>

                    </div>


                    <!-- BUTTONS -->

                    <div class="wishlist-buttons">

                        <!-- BOOK -->

                        <a href="theatre.php?movie=<?php echo urlencode($movie['title']); ?>" class="book-btn">

                            🎟 Book Now

                        </a>


                        <!-- DETAILS -->

                        <a href="movie-details.php?movie=<?php echo urlencode($movie['title']); ?>" class="details-btn">

                            👁 Details

                        </a>

                    </div>


                    <!-- REMOVE -->

                    <form action="remove-wishlist.php" method="POST"
                        onsubmit="return confirm('Remove this movie from your wishlist?');">

                        <input type="hidden" name="wishlist_id" value="<?php echo $movie['wishlist_id']; ?>">

                        <button type="submit" class="remove-btn">

                            ❤️ Remove from Wishlist

                        </button>

                    </form>

                </div>

            <?php endwhile; ?>

        </div>

    <?php else: ?>

        <!-- =================================================
             EMPTY
        ================================================= -->

        <div class="empty-wishlist">

            <i class="fa-solid fa-heart"></i>

            <h2>
                Your Wishlist is Empty
            </h2>

            <p>
                You haven't added any movies to your wishlist yet.
            </p>

            <a href="movies.php">

                🎬 Explore Movies

            </a>

        </div>

    <?php endif; ?>


    <!-- FOOTER -->

    <?php include 'includes/footer.php'; ?>


</body>

</html>

<?php

$stmt->close();

$conn->close();

?>