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
   ADD MOVIE
========================= */

$message = "";
$messageType = "";


if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $title = trim($_POST["title"]);
    $genre = trim($_POST["genre"]);
    $rating = trim($_POST["rating"]);
    $duration = trim($_POST["duration"]);
    $price = trim($_POST["price"]);
    $description = trim($_POST["description"]);
    $trailer = trim($_POST["trailer"]);
    $status = trim($_POST["status"]);


    /* =========================
       POSTER UPLOAD
    ========================= */

    $poster = "";

    if (isset($_FILES["poster"]) && $_FILES["poster"]["error"] === 0) {

        $uploadDir = "../images/";

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fileName = time() . "_" . basename($_FILES["poster"]["name"]);

        $targetFile = $uploadDir . $fileName;

        $allowedTypes = [
            "image/jpeg",
            "image/jpg",
            "image/png",
            "image/webp"
        ];

        if (in_array($_FILES["poster"]["type"], $allowedTypes)) {

            if (
                move_uploaded_file(
                    $_FILES["poster"]["tmp_name"],
                    $targetFile
                )
            ) {

                $poster = "images/" . $fileName;

            } else {

                $message = "Poster upload failed.";
                $messageType = "error";
            }

        } else {

            $message = "Only JPG, PNG and WEBP images are allowed.";
            $messageType = "error";
        }
    }


    /* =========================
       INSERT MOVIE
    ========================= */

    if ($message === "") {

        $stmt = $conn->prepare("
            INSERT INTO movies
            (
                title,
                genre,
                rating,
                duration,
                price,
                description,
                poster,
                trailer,
                status
            )
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->bind_param(
            "ssdssdsss",
            $title,
            $genre,
            $rating,
            $duration,
            $price,
            $description,
            $poster,
            $trailer,
            $status
        );


        if ($stmt->execute()) {

            $message = "Movie added successfully!";
            $messageType = "success";

        } else {

            $message = "Error: " . $stmt->error;
            $messageType = "error";
        }

        $stmt->close();
    }
}

?>


<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Movie | MovieHub Pro</title>


    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }


        body {

            font-family: Arial, sans-serif;

            background:
                radial-gradient(circle at top,
                    #250707,
                    #080808 45%,
                    #000);

            color: white;

            min-height: 100vh;

            padding: 40px;
        }


        /* =========================
           CONTAINER
        ========================= */

        .container {

            width: 850px;

            max-width: 100%;

            margin: auto;

            background: #151515;

            padding: 35px;

            border-radius: 18px;

            border: 1px solid #333;

            box-shadow:
                0 20px 50px rgba(0, 0, 0, .7);
        }


        /* =========================
           HEADER
        ========================= */

        .header {

            display: flex;

            justify-content: space-between;

            align-items: center;

            margin-bottom: 30px;

            padding-bottom: 20px;

            border-bottom: 1px solid #333;
        }


        .header h1 {

            font-size: 28px;
        }


        .header span {

            color: #e50914;
        }


        .back-btn {

            text-decoration: none;

            color: white;

            background: #333;

            padding: 10px 18px;

            border-radius: 20px;

            transition: .3s;
        }


        .back-btn:hover {

            background: #e50914;
        }


        /* =========================
           MESSAGE
        ========================= */

        .message {

            padding: 14px;

            border-radius: 8px;

            margin-bottom: 20px;

            text-align: center;

            font-weight: bold;
        }


        .success {

            background: #123d20;

            border: 1px solid #1e8e3e;

            color: #66ff91;
        }


        .error {

            background: #3d1212;

            border: 1px solid #e50914;

            color: #ff7777;
        }


        /* =========================
           FORM
        ========================= */

        .form-grid {

            display: grid;

            grid-template-columns:
                1fr 1fr;

            gap: 20px;
        }


        .form-group {

            display: flex;

            flex-direction: column;
        }


        .full {

            grid-column: 1 / -1;
        }


        label {

            margin-bottom: 8px;

            color: #ccc;

            font-size: 14px;

            font-weight: bold;
        }


        input,
        textarea,
        select {

            width: 100%;

            padding: 13px;

            background: #0d0d0d;

            border: 1px solid #444;

            border-radius: 8px;

            color: white;

            outline: none;

            font-size: 14px;

            transition: .3s;
        }


        input:focus,
        textarea:focus,
        select:focus {

            border-color: #e50914;

            box-shadow:
                0 0 10px rgba(229, 9, 20, .2);
        }


        textarea {

            min-height: 120px;

            resize: vertical;
        }


        input[type="file"] {

            padding: 10px;

            cursor: pointer;
        }


        /* =========================
           BUTTON
        ========================= */

        .submit-btn {

            width: 100%;

            margin-top: 25px;

            padding: 14px;

            border: none;

            border-radius: 25px;

            background:
                linear-gradient(135deg,
                    #e50914,
                    #a50008);

            color: white;

            font-size: 16px;

            font-weight: bold;

            cursor: pointer;

            transition: .3s;
        }


        .submit-btn:hover {

            transform: translateY(-3px);

            box-shadow:
                0 10px 25px rgba(229, 9, 20, .4);
        }


        /* =========================
           RESPONSIVE
        ========================= */

        @media(max-width: 700px) {

            body {

                padding: 20px;
            }


            .container {

                padding: 22px;
            }


            .form-grid {

                grid-template-columns: 1fr;
            }


            .full {

                grid-column: auto;
            }


            .header {

                flex-direction: column;

                gap: 15px;

                align-items: flex-start;
            }

        }
    </style>

</head>


<body>


    <div class="container">


        <!-- HEADER -->

        <div class="header">

            <h1>
                🎬 Add <span>Movie</span>
            </h1>


            <a href="admin-dashboard.php" class="back-btn">
                ← Dashboard
            </a>

        </div>


        <!-- MESSAGE -->

        <?php if ($message !== ""): ?>

            <div class="message <?php echo $messageType; ?>">

                <?php echo htmlspecialchars($message); ?>

            </div>

        <?php endif; ?>


        <!-- FORM -->

        <form method="POST" enctype="multipart/form-data">


            <div class="form-grid">


                <!-- TITLE -->

                <div class="form-group">

                    <label>
                        Movie Title
                    </label>

                    <input type="text" name="title" placeholder="Enter movie title" required>

                </div>


                <!-- GENRE -->

                <div class="form-group">

                    <label>
                        Genre
                    </label>

                    <input type="text" name="genre" placeholder="Action, Thriller" required>

                </div>


                <!-- RATING -->

                <div class="form-group">

                    <label>
                        Rating
                    </label>

                    <input type="number" name="rating" min="0" max="10" step="0.1" placeholder="8.5" required>

                </div>


                <!-- DURATION -->

                <div class="form-group">

                    <label>
                        Duration
                    </label>

                    <input type="text" name="duration" placeholder="2h 44m" required>

                </div>


                <!-- PRICE -->

                <div class="form-group">

                    <label>
                        Ticket Price
                    </label>

                    <input type="number" name="price" min="0" step="0.01" placeholder="300" required>

                </div>


                <!-- STATUS -->

                <div class="form-group">

                    <label>
                        Status
                    </label>

                    <select name="status" required>

                        <option value="Now Showing">
                            Now Showing
                        </option>

                        <option value="Upcoming">
                            Upcoming
                        </option>

                    </select>

                </div>


                <!-- POSTER -->

                <div class="form-group full">

                    <label>
                        Movie Poster
                    </label>

                    <input type="file" name="poster" accept=".jpg,.jpeg,.png,.webp" required>

                </div>


                <!-- TRAILER -->

                <div class="form-group full">

                    <label>
                        Trailer URL
                    </label>

                    <input type="text" name="trailer" placeholder="https://www.youtube.com/watch?v=...">

                </div>


                <!-- DESCRIPTION -->

                <div class="form-group full">

                    <label>
                        Movie Description
                    </label>

                    <textarea name="description" placeholder="Enter movie description..." required></textarea>

                </div>


            </div>


            <!-- SUBMIT -->

            <button type="submit" class="submit-btn">
                ➕ Add Movie
            </button>


        </form>


    </div>


</body>

</html>