<?php
session_start();

/* =========================
   ADMIN SECURITY
========================= */

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit();
}


/* =========================
   DATABASE CONNECTION
========================= */

require_once "../database/db.php";


/* =========================
   GET MOVIE ID
========================= */

$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;

if ($id <= 0) {
    header("Location: movies.php");
    exit();
}


/* =========================
   FETCH MOVIE
========================= */

$stmt = $conn->prepare("
    SELECT
        id,
        title,
        genre,
        rating,
        duration,
        price,
        description,
        poster,
        trailer,
        status
    FROM movies
    WHERE id = ?
");

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 0) {

    $stmt->close();

    header("Location: movies.php");
    exit();
}

$movie = $result->fetch_assoc();

$stmt->close();


/* =========================
   DEFAULT VALUES
========================= */

$title = $movie["title"];
$genre = $movie["genre"];
$rating = $movie["rating"];
$duration = $movie["duration"];
$price = $movie["price"];
$description = $movie["description"];
$poster = $movie["poster"];
$trailer = $movie["trailer"];
$status = $movie["status"];

$message = "";
$messageType = "";


/* =========================
   UPDATE MOVIE
========================= */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $title = trim($_POST["title"] ?? "");
    $genre = trim($_POST["genre"] ?? "");
    $rating = (float) ($_POST["rating"] ?? 0);
    $duration = trim($_POST["duration"] ?? "");
    $price = (float) ($_POST["price"] ?? 0);
    $description = trim($_POST["description"] ?? "");
    $trailer = trim($_POST["trailer"] ?? "");
    $status = $_POST["status"] ?? "Now Showing";


    /* =========================
       POSTER
    ========================= */

    $newPoster = $poster;

    if (
        isset($_FILES["poster"]) &&
        $_FILES["poster"]["error"] === UPLOAD_ERR_OK
    ) {

        $uploadDir = "../images/";

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fileName = basename($_FILES["poster"]["name"]);

        $extension = strtolower(
            pathinfo($fileName, PATHINFO_EXTENSION)
        );

        $allowed = ["jpg", "jpeg", "png", "webp"];

        if (in_array($extension, $allowed)) {

            $newFileName =
                time() . "_" .
                preg_replace(
                    "/[^a-zA-Z0-9._-]/",
                    "_",
                    $fileName
                );

            $targetPath =
                $uploadDir . $newFileName;

            if (
                move_uploaded_file(
                    $_FILES["poster"]["tmp_name"],
                    $targetPath
                )
            ) {

                $newPoster = "images/" . $newFileName;
            }
        }
    }


    /* =========================
       VALIDATION
    ========================= */

    if ($title === "") {

        $message = "Please enter movie title.";
        $messageType = "error";

    } elseif ($genre === "") {

        $message = "Please enter movie genre.";
        $messageType = "error";

    } elseif ($rating < 0 || $rating > 10) {

        $message = "Rating must be between 0 and 10.";
        $messageType = "error";

    } elseif ($duration === "") {

        $message = "Please enter movie duration.";
        $messageType = "error";

    } elseif ($price < 0) {

        $message = "Price cannot be negative.";
        $messageType = "error";

    } elseif ($description === "") {

        $message = "Please enter movie description.";
        $messageType = "error";

    } else {


        /* =========================
           UPDATE MOVIE
        ========================= */

        $update = $conn->prepare("
            UPDATE movies
            SET
                title = ?,
                genre = ?,
                rating = ?,
                duration = ?,
                price = ?,
                description = ?,
                poster = ?,
                trailer = ?,
                status = ?
            WHERE id = ?
        ");


        if (!$update) {

            $message =
                "Database error: " .
                $conn->error;

            $messageType = "error";

        } else {

            $update->bind_param(
                "ssdsdssssi",
                $title,
                $genre,
                $rating,
                $duration,
                $price,
                $description,
                $newPoster,
                $trailer,
                $status,
                $id
            );


            if ($update->execute()) {

                $message =
                    "Movie updated successfully!";

                $messageType = "success";

                $poster = $newPoster;

            } else {

                $message =
                    "Failed to update movie: " .
                    $update->error;

                $messageType = "error";
            }

            $update->close();
        }
    }
}

?>


<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Movie | MovieHub Pro</title>


    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }


        body {

            font-family: Arial, sans-serif;

            min-height: 100vh;

            background:
                radial-gradient(circle at top,
                    #300606,
                    #111 45%,
                    #050505);

            color: white;

            padding: 35px 20px;
        }


        /* =========================
           CONTAINER
        ========================= */

        .container {

            width: 100%;

            max-width: 900px;

            margin: auto;

            background:
                linear-gradient(145deg,
                    #202020,
                    #101010);

            padding: 40px;

            border-radius: 22px;

            border:
                1px solid rgba(255, 255, 255, .1);

            box-shadow:
                0 25px 60px rgba(0, 0, 0, .8),
                0 0 35px rgba(229, 9, 20, .15);

            animation: fadeIn .6s ease;
        }


        @keyframes fadeIn {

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


        /* =========================
           HEADER
        ========================= */

        .header {

            text-align: center;

            margin-bottom: 30px;
        }


        .movie-icon {

            font-size: 45px;

            margin-bottom: 10px;
        }


        .header h1 {

            font-size: 32px;

            margin-bottom: 8px;
        }


        .header h1 span {

            color: #e50914;
        }


        .header p {

            color: #999;

            font-size: 14px;
        }


        /* =========================
           MESSAGE
        ========================= */

        .message {

            padding: 14px;

            border-radius: 10px;

            margin-bottom: 22px;

            text-align: center;

            font-size: 14px;
        }


        .success {

            background:
                rgba(0, 180, 80, .15);

            border:
                1px solid rgba(0, 220, 100, .4);

            color: #4dff91;
        }


        .error {

            background:
                rgba(229, 9, 20, .15);

            border:
                1px solid rgba(229, 9, 20, .4);

            color: #ff6b73;
        }


        /* =========================
           FORM
        ========================= */

        .form-group {

            margin-bottom: 20px;
        }


        .form-group label {

            display: block;

            margin-bottom: 8px;

            color: #ddd;

            font-size: 14px;

            font-weight: bold;
        }


        .form-group label span {

            color: #e50914;
        }


        input,
        textarea,
        select {

            width: 100%;

            padding: 13px 15px;

            background: #111;

            color: white;

            border:
                1px solid #333;

            border-radius: 10px;

            outline: none;

            font-size: 14px;

            transition: .3s;
        }


        input:focus,
        textarea:focus,
        select:focus {

            border-color: #e50914;

            box-shadow:
                0 0 12px rgba(229, 9, 20, .25);
        }


        textarea {

            min-height: 130px;

            resize: vertical;
        }


        input::placeholder,
        textarea::placeholder {

            color: #666;
        }


        /* =========================
           TWO COLUMNS
        ========================= */

        .row {

            display: grid;

            grid-template-columns:
                1fr 1fr;

            gap: 18px;
        }


        /* =========================
           CURRENT POSTER
        ========================= */

        .poster-section {

            display: flex;

            gap: 20px;

            align-items: center;

            margin-bottom: 20px;

            padding: 18px;

            background: #151515;

            border-radius: 14px;

            border:
                1px solid #292929;
        }


        .poster-preview {

            width: 100px;

            height: 140px;

            object-fit: cover;

            border-radius: 10px;

            border:
                1px solid #444;

            box-shadow:
                0 8px 20px rgba(0, 0, 0, .5);
        }


        .poster-info h3 {

            margin-bottom: 8px;

            font-size: 15px;
        }


        .poster-info p {

            color: #888;

            font-size: 12px;

            line-height: 1.5;
        }


        /* =========================
           BUTTONS
        ========================= */

        .buttons {

            display: flex;

            gap: 12px;

            margin-top: 30px;
        }


        .buttons button,
        .buttons a {

            flex: 1;

            padding: 14px;

            border-radius: 25px;

            text-align: center;

            text-decoration: none;

            font-size: 14px;

            font-weight: bold;

            cursor: pointer;

            transition: .3s;
        }


        .save-btn {

            border: none;

            color: white;

            background:
                linear-gradient(135deg,
                    #e50914,
                    #a50008);
        }


        .back-btn {

            color: white;

            background: #222;

            border:
                1px solid #444;
        }


        .save-btn:hover {

            transform:
                translateY(-3px);

            box-shadow:
                0 10px 25px rgba(229, 9, 20, .4);
        }


        .back-btn:hover {

            transform:
                translateY(-3px);

            background: #333;

            border-color: #e50914;
        }


        /* =========================
           RESPONSIVE
        ========================= */

        @media(max-width:700px) {

            .container {

                padding: 25px 20px;
            }

            .row {

                grid-template-columns: 1fr;
            }

            .poster-section {

                flex-direction: column;

                text-align: center;
            }

            .buttons {

                flex-direction: column;
            }
        }
    </style>

</head>


<body>


    <div class="container">


        <!-- HEADER -->

        <div class="header">

            <div class="movie-icon">
                🎬
            </div>

            <h1>
                Edit <span>Movie</span>
            </h1>

            <p>
                Update movie information
            </p>

        </div>


        <!-- MESSAGE -->

        <?php if ($message !== ""): ?>

            <div class="message <?php echo $messageType; ?>">

                <?php echo htmlspecialchars($message); ?>

            </div>

        <?php endif; ?>


        <!-- CURRENT POSTER -->

        <div class="poster-section">

            <?php if (!empty($poster)): ?>

                <img src="../<?php echo htmlspecialchars($poster); ?>" class="poster-preview" alt="Movie Poster">

            <?php else: ?>

                <div class="poster-preview" style="
                    display:flex;
                    align-items:center;
                    justify-content:center;
                    background:#222;
                    font-size:35px;
                 ">
                    🎬
                </div>

            <?php endif; ?>


            <div class="poster-info">

                <h3>
                    Current Movie Poster
                </h3>

                <p>
                    Upload a new poster below if you want
                    to replace the current poster.
                </p>

            </div>

        </div>


        <!-- FORM -->

        <form method="POST" enctype="multipart/form-data">


            <!-- TITLE -->

            <div class="form-group">

                <label>
                    Movie Title <span>*</span>
                </label>

                <input type="text" name="title" value="<?php echo htmlspecialchars($title); ?>"
                    placeholder="Enter movie title" required>

            </div>


            <!-- GENRE -->

            <div class="form-group">

                <label>
                    Genre <span>*</span>
                </label>

                <input type="text" name="genre" value="<?php echo htmlspecialchars($genre); ?>"
                    placeholder="Example: Action, Thriller" required>

            </div>


            <!-- RATING + DURATION -->

            <div class="row">


                <div class="form-group">

                    <label>
                        Rating <span>*</span>
                    </label>

                    <input type="number" name="rating" value="<?php echo htmlspecialchars($rating); ?>" min="0" max="10"
                        step="0.1" placeholder="Example: 8.5" required>

                </div>


                <div class="form-group">

                    <label>
                        Duration <span>*</span>
                    </label>

                    <input type="text" name="duration" value="<?php echo htmlspecialchars($duration); ?>"
                        placeholder="Example: 2h 30m" required>

                </div>


            </div>


            <!-- PRICE + STATUS -->

            <div class="row">


                <div class="form-group">

                    <label>
                        Ticket Price <span>*</span>
                    </label>

                    <input type="number" name="price" value="<?php echo htmlspecialchars($price); ?>" min="0"
                        step="0.01" placeholder="Example: 250" required>

                </div>


                <div class="form-group">

                    <label>
                        Status
                    </label>

                    <select name="status">

                        <option value="Now Showing" <?php
                        if ($status === "Now Showing") {
                            echo "selected";
                        }
                        ?>>
                            Now Showing
                        </option>

                        <option value="Upcoming" <?php
                        if ($status === "Upcoming") {
                            echo "selected";
                        }
                        ?>>
                            Upcoming
                        </option>

                    </select>

                </div>


            </div>


            <!-- DESCRIPTION -->

            <div class="form-group">

                <label>
                    Description <span>*</span>
                </label>

                <textarea name="description" placeholder="Enter movie description"
                    required><?php echo htmlspecialchars($description); ?></textarea>

            </div>


            <!-- TRAILER -->

            <div class="form-group">

                <label>
                    Trailer URL
                </label>

                <input type="text" name="trailer" value="<?php echo htmlspecialchars($trailer); ?>"
                    placeholder="Enter YouTube trailer URL">

            </div>


            <!-- NEW POSTER -->

            <div class="form-group">

                <label>
                    Replace Poster
                </label>

                <input type="file" name="poster" accept=".jpg,.jpeg,.png,.webp">

            </div>


            <!-- BUTTONS -->

            <div class="buttons">

                <a href="movies.php" class="back-btn">
                    ← Back to Movies
                </a>


                <button type="submit" class="save-btn">
                    💾 Save Movie Changes
                </button>

            </div>


        </form>


    </div>


</body>

</html>