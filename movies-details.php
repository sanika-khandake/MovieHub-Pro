<?php
require_once 'database/db.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$stmt = $conn->prepare("SELECT * FROM movies WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$movie = $result->fetch_assoc();

$stmt->close();

if (!$movie) {
    die("Movie Not Found");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        <?php echo htmlspecialchars($movie['title']); ?> | MovieHub Pro
    </title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="assets/navbar.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link rel="stylesheet" href="assets/style.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {

            min-height: 100vh;

            color: white;

            background:
                linear-gradient(rgba(0, 0, 0, .82),
                    rgba(0, 0, 0, .92)),
                url("<?php echo htmlspecialchars($movie['poster']); ?>");

            background-size: cover;
            background-position: center;
            background-attachment: fixed;

            overflow-x: hidden;
        }


        /* ===============================
           MAIN MOVIE CONTAINER
        =============================== */

        .movie-details-container {

            width: 85%;

            min-height: 400px;

            margin: 45px auto;

            display: flex;

            align-items: center;

            gap: 45px;

            padding: 35px;

            background: rgba(18, 18, 18, .94);

            backdrop-filter: blur(12px);

            border-radius: 25px;

            border: 2px solid rgba(255, 255, 255, .08);

            box-shadow:
                0 0 40px rgba(229, 9, 20, .35);
        }


        /* ===============================
           POSTER
        =============================== */

        .poster {

            width: 34%;
            height: 500px;

            flex-shrink: 0;

            border-radius: 15px;

            overflow: hidden;

            box-shadow:
                0 20px 45px rgba(0, 0, 0, .8);
        }


        .poster img {

            width: 100%;

            height: 500px;

            display: block;

            object-fit: cover;

            background: #080808;

            border-radius: 15px;

            transition: transform .4s ease;
        }


        .poster:hover img {

            transform: scale(1.02);
        }


        /* ===============================
           INFORMATION
        =============================== */

        .info {

            flex: 1;

            min-width: 0;
        }


        .info h1 {

            font-size: 43px;

            font-weight: 800;

            margin-bottom: 28px;

            color: white;
        }


        .info h1::after {

            content: "";

            display: block;

            width: 200px;

            height: 4px;

            margin-top: 12px;

            background: #e50914;

            box-shadow: 0 0 15px #e50914;
        }


        /* ===============================
           MOVIE INFORMATION ROW
        =============================== */

        .movie-info {

            display: flex;

            align-items: flex-start;

            gap: 45px;

            flex-wrap: wrap;

            margin-top: 10px;

            margin-bottom: 25px;
        }


        .info-item {

            min-width: 130px;
        }


        .info-item .label {

            display: block;

            color: #fff;

            font-size: 16px;

            font-weight: 700;

            margin-bottom: 7px;
        }


        .info-item .value {

            display: block;

            color: #ddd;

            font-size: 17px;

            font-weight: 500;
        }


        .rating-value {

            color: #ffc107 !important;

            font-weight: 700 !important;
        }


        .price-value {

            color: #4ade80 !important;

            font-weight: 700 !important;
        }


        /* ===============================
           DESCRIPTION
        =============================== */

        .description {

            color: #bbb;

            font-size: 15px;

            line-height: 1.8;

            margin-top: 15px;

            max-width: 700px;
        }


        /* ===============================
           BUTTONS
        =============================== */

        .movie-buttons {

            display: flex;

            align-items: center;

            gap: 16px;

            margin-top: 30px;

            flex-wrap: wrap;
        }


        .movie-buttons a {

            min-width: 170px;

            height: 52px;

            padding: 0 22px;

            display: inline-flex;

            align-items: center;

            justify-content: center;

            gap: 9px;

            border-radius: 14px;

            text-decoration: none;

            color: white;

            font-size: 14px;

            font-weight: 700;

            border: 1px solid rgba(255, 255, 255, .15);

            transition: .3s ease;
        }


        /* BOOK */

        #bookBtn {

            background:
                linear-gradient(135deg,
                    #e50914,
                    #b20710);

            box-shadow:
                0 8px 25px rgba(229, 9, 20, .25);
        }


        #bookBtn:hover {

            transform: translateY(-5px);

            box-shadow:
                0 14px 30px rgba(229, 9, 20, .5);
        }


        /* TRAILER */

        #trailerBtn {

            background:
                linear-gradient(135deg,
                    #ff9800,
                    #e85d04);

            box-shadow:
                0 8px 25px rgba(255, 152, 0, .22);
        }


        #trailerBtn:hover {

            transform: translateY(-5px);

            box-shadow:
                0 14px 30px rgba(255, 152, 0, .45);
        }


        /* BACK */

        #backBtn {

            background: rgba(255, 255, 255, .08);

            border: 1px solid rgba(255, 255, 255, .25);
        }


        #backBtn:hover {

            transform: translateY(-5px);

            background: rgba(255, 255, 255, .15);
        }


        /* ===============================
           MOBILE
        =============================== */

        @media(max-width:900px) {

            .movie-details-container {

                width: 92%;

                flex-direction: column;

                gap: 30px;

                padding: 25px;
            }


            .poster {

                width: 65%;
            }


            .poster img {

                height: 500px;
            }


            .info {

                width: 100%;
            }


            .movie-info {

                gap: 25px;
            }
        }


        @media(max-width:600px) {

            .movie-details-container {

                width: 94%;

                margin: 25px auto;

                padding: 18px;
            }


            .poster {

                width: 100%;
            }


            .poster img {

                height: 430px;
            }


            .info h1 {

                font-size: 30px;
            }


            .movie-info {

                flex-direction: column;

                gap: 15px;
            }


            .movie-buttons {

                flex-direction: column;

                width: 100%;
            }


            .movie-buttons a {

                width: 100%;
            }
        }
    </style>

</head>


<body>


    <div class="movie-details-container">


        <!-- POSTER -->

        <div class="poster">

            <img src="<?php echo htmlspecialchars($movie['poster']); ?>"
                alt="<?php echo htmlspecialchars($movie['title']); ?>">

        </div>


        <!-- MOVIE INFO -->

        <div class="info">


            <h1>
                <?php echo htmlspecialchars($movie['title']); ?>
            </h1>


            <div class="movie-info">


                <div class="info-item">

                    <span class="label">
                        ⭐ Rating
                    </span>

                    <span class="value rating-value">
                        <?php echo htmlspecialchars($movie['rating']); ?>/10
                    </span>

                </div>


                <div class="info-item">

                    <span class="label">
                        🎭 Genre
                    </span>

                    <span class="value">
                        <?php echo htmlspecialchars($movie['genre']); ?>
                    </span>

                </div>


                <div class="info-item">

                    <span class="label">
                        ⏱ Duration
                    </span>

                    <span class="value">
                        <?php echo htmlspecialchars($movie['duration']); ?>
                    </span>

                </div>


                <div class="info-item">

                    <span class="label">
                        💰 Ticket Price
                    </span>

                    <span class="value price-value">
                        ₹
                        <?php echo htmlspecialchars($movie['price']); ?>
                    </span>

                </div>


            </div>


            <p class="description">

                <?php echo htmlspecialchars($movie['description']); ?>

            </p>


            <!-- BUTTONS -->

            <div class="movie-buttons">


                <a id="bookBtn" href="seat-selection.php?movie=<?php echo urlencode($movie['title']); ?>">

                    🎟 Book Now

                </a>


                <a id="trailerBtn" href="<?php echo htmlspecialchars($movie['trailer']); ?>" target="_blank">

                    ▶ Watch Trailer

                </a>


                <a id="backBtn" href="movies.php">

                    ← Back to Movies

                </a>


            </div>


        </div>

    </div>


    <?php include 'includes/footer.php'; ?>


</body>

</html>