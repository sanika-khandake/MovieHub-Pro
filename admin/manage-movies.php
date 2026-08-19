<?php
session_start();

/* =========================
   ADMIN SECURITY
========================= */

if (!isset($_SESSION["admin_id"])) {
    header("Location: admin-login.php");
    exit();
}

/* =========================
   DATABASE CONNECTION
========================= */

$host = "localhost";
$port = "3307";
$dbname = "moviehub";
$username = "root";
$password = "";

$conn = new mysqli(
    $host,
    $username,
    $password,
    $dbname,
    $port
);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

/* =========================
   DELETE MOVIE
========================= */

if (isset($_GET["delete"]) && is_numeric($_GET["delete"])) {

    $id = intval($_GET["delete"]);

    $stmt = $conn->prepare(
        "DELETE FROM movies WHERE id = ?"
    );

    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $stmt->close();

        header("Location: manage-movies.php?deleted=1");
        exit();
    }

    $stmt->close();
}
/* =========================
   MOVIE FILTER
========================= */

$filter = isset($_GET["status"]) ? $_GET["status"] : "all";

if ($filter === "Now Showing") {

    $result = $conn->query(
        "SELECT * FROM movies
         WHERE TRIM(status) = 'Now Showing'
         ORDER BY id DESC"
    );

} elseif ($filter === "Upcoming") {

    $result = $conn->query(
        "SELECT * FROM movies
         WHERE TRIM(status) = 'Upcoming'
         ORDER BY id DESC"
    );

} else {

    $result = $conn->query(
        "SELECT * FROM movies
         ORDER BY id DESC"
    );
}

if (!$result) {
    die("Movie query failed: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Movies | MovieHub Pro</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #0b0b0b;
            color: #fff;
            min-height: 100vh;
        }

        /* =========================
           HEADER
        ========================= */

        .header {
            background: #181818;
            border-bottom: 1px solid #333;
            padding: 18px 30px;

            display: flex;
            justify-content: space-between;
            align-items: center;

            position: sticky;
            top: 0;
            z-index: 100;
        }

        .logo {
            font-size: 25px;
            font-weight: bold;
        }

        .logo span {
            color: #e50914;
        }

        .back-btn {
            text-decoration: none;
            color: #fff;
            background: #292929;
            padding: 10px 18px;
            border-radius: 7px;
            transition: 0.3s;
        }

        .back-btn:hover {
            background: #e50914;
            transform: translateY(-2px);
        }

        /* =========================
           CONTAINER
        ========================= */

        .container {
            width: 95%;
            max-width: 1350px;
            margin: 35px auto;
        }

        .title-section {
            margin-bottom: 25px;
        }

        .title-section h1 {
            font-size: 32px;
            margin-bottom: 8px;
        }

        .title-section p {
            color: #999;
            font-size: 15px;
        }

        /* =========================
           TOP ACTIONS
        ========================= */

        .top-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .add-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;

            text-decoration: none;
            background: #e50914;
            color: #fff;

            padding: 12px 20px;
            border-radius: 8px;

            font-weight: bold;

            transition: 0.3s;
        }

        .add-btn:hover {
            background: #f6121d;
            transform: translateY(-2px);

            box-shadow:
                0 8px 25px rgba(229, 9, 20, 0.35);
        }

        .movie-count {
            color: #aaa;
            background: #1c1c1c;
            border: 1px solid #333;
            padding: 10px 15px;
            border-radius: 7px;
        }

        /* =========================
           SUCCESS MESSAGE
        ========================= */

        .success {
            background: rgba(0, 180, 80, 0.12);
            border: 1px solid #00a94f;
            color: #48e88b;

            padding: 13px;
            border-radius: 7px;

            margin-bottom: 20px;
            text-align: center;
        }

        /* =========================
           TABLE
        ========================= */

        .table-container {
            width: 100%;
            overflow-x: auto;

            background: #171717;

            border: 1px solid #333;
            border-radius: 14px;

            box-shadow:
                0 10px 35px rgba(0, 0, 0, 0.45);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1150px;
        }

        th {
            background: #242424;
            color: #fff;

            padding: 16px;

            text-align: left;
            font-size: 14px;

            border-bottom: 1px solid #3a3a3a;
        }

        td {
            padding: 14px 16px;

            border-top: 1px solid #2d2d2d;

            color: #ddd;
            font-size: 14px;

            vertical-align: middle;
        }

        tr {
            transition: 0.25s;
        }

        tr:hover {
            background: #202020;
        }

        /* =========================
           POSTER
        ========================= */

        .poster {
            width: 65px;
            height: 90px;

            object-fit: cover;

            border-radius: 7px;

            border: 1px solid #444;

            background: #292929;

            display: block;
        }

        .no-poster {
            width: 65px;
            height: 90px;

            border-radius: 7px;

            background: #292929;

            display: flex;
            align-items: center;
            justify-content: center;

            color: #777;
            font-size: 25px;
        }

        /* =========================
           MOVIE TITLE
        ========================= */

        .movie-title {
            font-weight: bold;
            color: #fff;
            font-size: 15px;
        }

        .genre {
            color: #999;
            margin-top: 5px;
            font-size: 12px;
        }

        /* =========================
           RATING
        ========================= */

        .rating {
            display: inline-flex;
            align-items: center;
            gap: 5px;

            background: rgba(255, 193, 7, 0.12);
            color: #ffc107;

            padding: 6px 9px;
            border-radius: 20px;

            font-size: 12px;
        }

        /* =========================
           PRICE
        ========================= */

        .price {
            color: #48e88b;
            font-weight: bold;
        }

        /* =========================
           STATUS
        ========================= */

        .status {
            display: inline-flex;
            align-items: center;
            gap: 5px;

            padding: 6px 10px;

            border-radius: 20px;

            font-size: 12px;
        }

        .now-showing {
            background: rgba(0, 180, 80, 0.15);
            color: #48e88b;
        }

        .upcoming {
            background: rgba(255, 193, 7, 0.15);
            color: #ffc107;
        }

        /* =========================
           ACTION BUTTONS
        ========================= */

        .actions {
            display: flex;
            gap: 7px;
            flex-wrap: wrap;
        }

        .edit-btn,
        .delete-btn {

            display: inline-flex;
            align-items: center;
            gap: 5px;

            text-decoration: none;

            padding: 8px 11px;

            border-radius: 6px;

            font-size: 12px;
            font-weight: bold;

            transition: 0.25s;
        }

        .edit-btn {
            background: #333;
            color: #fff;
        }

        .edit-btn:hover {
            background: #555;
            transform: translateY(-2px);
        }

        .delete-btn {
            background: #e50914;
            color: #fff;
        }

        .delete-btn:hover {
            background: #f6121d;

            transform: translateY(-2px);

            box-shadow:
                0 5px 15px rgba(229, 9, 20, 0.3);
        }

        /* =========================
           EMPTY
        ========================= */

        .empty {
            text-align: center;
            padding: 70px 20px;
            color: #888;
        }

        .empty-icon {
            font-size: 55px;
            margin-bottom: 15px;
        }

        .empty h2 {
            color: #ccc;
            margin-bottom: 8px;
        }

        /* =========================
           MOBILE
        ========================= */

        @media (max-width: 700px) {

            .header {
                padding: 16px;
            }

            .logo {
                font-size: 21px;
            }

            .container {
                width: 92%;
                margin: 25px auto;
            }

            .title-section h1 {
                font-size: 26px;
            }

            .top-actions {
                align-items: stretch;
                flex-direction: column;
            }

            .add-btn {
                justify-content: center;
            }

        }
    </style>

</head>

<body>

    <!-- =========================
     HEADER
========================= -->

    <header class="header">

        <div class="logo">
            Movie<span>Hub</span> Pro
        </div>

        <a href="admin-dashboard.php" class="back-btn">

            🏠 Dashboard

        </a>

    </header>


    <!-- =========================
     MAIN
========================= -->

    <div class="container">

        <div class="title-section">

            <h1>
                🎬 Manage Movies
            </h1>

            <p>
                Add, edit and delete movies from MovieHub Pro.
            </p>

        </div>


        <!-- SUCCESS -->

        <?php if (isset($_GET["deleted"])): ?>

            <div class="success">
                ✅ Movie deleted successfully.
            </div>

        <?php endif; ?>


        <?php if (isset($_GET["updated"])): ?>

            <div class="success">
                ✨ Movie updated successfully.
            </div>

        <?php endif; ?>


        <!-- TOP ACTIONS -->

        <div class="top-actions">

            <a href="add-movie.php" class="add-btn">

                ➕ Add New Movie

            </a>

            <?php

            $movieCount = 0;

            if ($result) {
                $movieCount = $result->num_rows;
            }

            ?>

            <div class="movie-count">

                🎞️ Total Movies:
                <strong>
                    <?php echo $movieCount; ?>
                </strong>

            </div>

        </div>


        <!-- MOVIE TABLE -->

        <?php if ($result && $result->num_rows > 0): ?>

            <div class="table-container">

                <table>

                    <thead>

                        <tr>

                            <th>ID</th>

                            <th>Poster</th>

                            <th>Movie</th>

                            <th>Rating</th>

                            <th>Duration</th>

                            <th>Price</th>

                            <th>Status</th>

                            <th>Actions</th>

                        </tr>

                    </thead>


                    <tbody>

                        <?php while ($movie = $result->fetch_assoc()): ?>

                            <tr>

                                <!-- ID -->

                                <td>

                                    #
                                    <?php
                                    echo htmlspecialchars(
                                        $movie["id"]
                                    );
                                    ?>

                                </td>


                                <!-- POSTER -->

                                <td>

                                    <?php if (!empty($movie["poster"])): ?>

                                        <img src="../<?php
                                        echo htmlspecialchars(
                                            $movie["poster"]
                                        );
                                        ?>" class="poster" alt="Movie Poster">

                                    <?php else: ?>

                                        <div class="no-poster">
                                            🎬
                                        </div>

                                    <?php endif; ?>

                                </td>


                                <!-- MOVIE -->

                                <td>

                                    <div class="movie-title">

                                        <?php
                                        echo htmlspecialchars(
                                            $movie["title"]
                                        );
                                        ?>

                                    </div>

                                    <div class="genre">

                                        <?php
                                        echo htmlspecialchars(
                                            $movie["genre"]
                                        );
                                        ?>

                                    </div>

                                </td>


                                <!-- RATING -->

                                <td>

                                    <span class="rating">

                                        ⭐

                                        <?php
                                        echo htmlspecialchars(
                                            $movie["rating"]
                                        );
                                        ?>/10

                                    </span>

                                </td>


                                <!-- DURATION -->

                                <td>

                                    ⏱️

                                    <?php
                                    echo htmlspecialchars(
                                        $movie["duration"]
                                    );
                                    ?>

                                </td>


                                <!-- PRICE -->

                                <td>

                                    <span class="price">

                                        ₹
                                        <?php
                                        echo htmlspecialchars(
                                            $movie["price"]
                                        );
                                        ?>

                                    </span>

                                </td>


                                <!-- STATUS -->

                                <td>

                                    <?php if (
                                        $movie["status"] === "Now Showing"
                                    ): ?>

                                        <span class="status now-showing">

                                            🟢 Now Showing

                                        </span>

                                    <?php else: ?>

                                        <span class="status upcoming">

                                            🟡 Upcoming

                                        </span>

                                    <?php endif; ?>

                                </td>


                                <!-- ACTIONS -->

                                <td>

                                    <div class="actions">

                                        <!-- EDIT -->

                                        <a href="edit-movie.php?id=<?php
                                        echo $movie["id"];
                                        ?>" class="edit-btn">

                                            ✏️ Edit

                                        </a>


                                        <!-- DELETE -->

                                        <a href="manage-movies.php?delete=<?php
                                        echo $movie["id"];
                                        ?>" class="delete-btn" onclick="return confirm(
                                    '⚠️ Are you sure you want to delete this movie?'
                                    );">

                                            🗑️ Delete

                                        </a>

                                    </div>

                                </td>

                            </tr>

                        <?php endwhile; ?>

                    </tbody>

                </table>

            </div>

        <?php else: ?>

            <div class="table-container">

                <div class="empty">

                    <div class="empty-icon">
                        🎬
                    </div>

                    <h2>
                        No Movies Found
                    </h2>

                    <p>
                        Add your first movie to MovieHub Pro.
                    </p>

                </div>

            </div>

        <?php endif; ?>

    </div>


    <?php

    $conn->close();

    ?>

</body>

</html>