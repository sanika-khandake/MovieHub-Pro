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
   DELETE THEATRE
========================= */

if (isset($_GET["delete"]) && is_numeric($_GET["delete"])) {

    $id = intval($_GET["delete"]);

    $stmt = $conn->prepare(
        "DELETE FROM theatres WHERE id = ?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: manage-theatres.php?deleted=1");
    exit();
}

/* =========================
   GET ALL THEATRES
========================= */

$result = $conn->query(
    "SELECT * FROM theatres ORDER BY id DESC"
);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Theatres | MovieHub Pro</title>

    <!-- Font Awesome -->

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- Google Font -->

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        /* =========================
   RESET
========================= */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {

            font-family: 'Poppins', sans-serif;

            background:
                radial-gradient(circle at top left, rgba(229, 9, 20, .18), transparent 30%),
                radial-gradient(circle at bottom right, rgba(111, 0, 255, .12), transparent 30%),
                #080808;

            color: white;

            min-height: 100vh;
        }


        /* =========================
   HEADER
========================= */

        .header {

            height: 75px;

            background: rgba(20, 20, 20, .85);

            backdrop-filter: blur(18px);

            border-bottom: 1px solid rgba(255, 255, 255, .08);

            display: flex;

            align-items: center;

            justify-content: space-between;

            padding: 0 35px;

            position: sticky;

            top: 0;

            z-index: 100;
        }

        .logo {

            font-size: 26px;

            font-weight: 800;

            letter-spacing: .5px;
        }

        .logo i {

            color: #e50914;

            margin-right: 7px;

        }

        .logo span {

            color: #e50914;

        }


        /* =========================
   BACK BUTTON
========================= */

        .back-btn {

            display: flex;

            align-items: center;

            gap: 8px;

            text-decoration: none;

            color: white;

            background: rgba(255, 255, 255, .07);

            border: 1px solid rgba(255, 255, 255, .1);

            padding: 10px 17px;

            border-radius: 10px;

            transition: .3s;

        }

        .back-btn:hover {

            background: #e50914;

            border-color: #e50914;

            transform: translateY(-2px);

            box-shadow: 0 8px 25px rgba(229, 9, 20, .35);

        }


        /* =========================
   CONTAINER
========================= */

        .container {

            width: 94%;

            max-width: 1300px;

            margin: 40px auto;

        }


        /* =========================
   TITLE
========================= */

        .title-section {

            margin-bottom: 25px;

        }

        .title-section h1 {

            font-size: 32px;

            font-weight: 700;

            display: flex;

            align-items: center;

            gap: 12px;

        }

        .title-section h1 i {

            color: #e50914;

        }

        .title-section p {

            color: #888;

            margin-top: 5px;

            font-size: 14px;

        }


        /* =========================
   STATS
========================= */

        .stats {

            display: grid;

            grid-template-columns: repeat(3, 1fr);

            gap: 18px;

            margin-bottom: 30px;

        }

        .stat-card {

            background: linear-gradient(145deg,
                    rgba(255, 255, 255, .07),
                    rgba(255, 255, 255, .025));

            border: 1px solid rgba(255, 255, 255, .08);

            border-radius: 18px;

            padding: 22px;

            display: flex;

            align-items: center;

            gap: 17px;

            transition: .3s;

        }

        .stat-card:hover {

            transform: translateY(-5px);

            border-color: rgba(229, 9, 20, .5);

            box-shadow: 0 15px 40px rgba(0, 0, 0, .4);

        }

        .stat-icon {

            width: 55px;

            height: 55px;

            border-radius: 15px;

            display: flex;

            align-items: center;

            justify-content: center;

            background: rgba(229, 9, 20, .15);

            color: #ff3040;

            font-size: 23px;

        }

        .stat-card h3 {

            font-size: 24px;

        }

        .stat-card p {

            color: #888;

            font-size: 12px;

        }


        /* =========================
   ADD BUTTON
========================= */

        .add-btn {

            display: inline-flex;

            align-items: center;

            gap: 9px;

            text-decoration: none;

            color: white;

            background: linear-gradient(135deg,
                    #e50914,
                    #b00008);

            padding: 13px 20px;

            border-radius: 11px;

            font-size: 14px;

            font-weight: 600;

            margin-bottom: 22px;

            transition: .3s;

            box-shadow: 0 8px 25px rgba(229, 9, 20, .2);

        }

        .add-btn:hover {

            transform: translateY(-3px);

            box-shadow: 0 12px 30px rgba(229, 9, 20, .4);

        }


        /* =========================
   SUCCESS
========================= */

        .success {

            display: flex;

            align-items: center;

            gap: 10px;

            background: rgba(0, 190, 90, .1);

            border: 1px solid rgba(0, 190, 90, .4);

            color: #4dff9a;

            padding: 13px 17px;

            border-radius: 10px;

            margin-bottom: 20px;

        }


        /* =========================
   TABLE
========================= */

        .table-container {

            background: rgba(20, 20, 20, .75);

            border: 1px solid rgba(255, 255, 255, .08);

            border-radius: 18px;

            overflow-x: auto;

            box-shadow: 0 20px 50px rgba(0, 0, 0, .35);

        }

        table {

            width: 100%;

            border-collapse: collapse;

            min-width: 800px;

        }

        thead {

            background: rgba(255, 255, 255, .05);

        }

        th {

            padding: 17px;

            text-align: left;

            font-size: 12px;

            text-transform: uppercase;

            letter-spacing: .7px;

            color: #aaa;

        }

        td {

            padding: 17px;

            border-top: 1px solid rgba(255, 255, 255, .06);

            color: #ddd;

            font-size: 14px;

        }

        tbody tr {

            transition: .25s;

        }

        tbody tr:hover {

            background: rgba(229, 9, 20, .055);

        }


        /* =========================
   THEATRE NAME
========================= */

        .theatre-name {

            display: flex;

            align-items: center;

            gap: 12px;

        }

        .theatre-icon {

            width: 42px;

            height: 42px;

            border-radius: 11px;

            background: linear-gradient(135deg,
                    #e50914,
                    #790006);

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 17px;

            box-shadow: 0 5px 15px rgba(229, 9, 20, .25);

        }

        .theatre-name strong {

            font-size: 14px;

            color: white;

        }


        /* =========================
   LOCATION
========================= */

        .location {

            display: flex;

            align-items: center;

            gap: 7px;

            color: #bbb;

        }

        .location i {

            color: #e50914;

        }


        /* =========================
   BADGES
========================= */

        .badge {

            display: inline-flex;

            align-items: center;

            gap: 6px;

            padding: 6px 10px;

            border-radius: 20px;

            font-size: 11px;

            font-weight: 600;

        }

        .screen-badge {

            background: rgba(100, 80, 255, .12);

            color: #a99cff;

            border: 1px solid rgba(100, 80, 255, .2);

        }

        .seat-badge {

            background: rgba(0, 180, 255, .1);

            color: #63d9ff;

            border: 1px solid rgba(0, 180, 255, .2);

        }


        /* =========================
   STATUS
========================= */

        .status {

            display: inline-flex;

            align-items: center;

            gap: 6px;

            padding: 6px 12px;

            border-radius: 20px;

            font-size: 11px;

            font-weight: 600;

        }

        .active {

            background: rgba(0, 200, 90, .1);

            color: #42ef91;

            border: 1px solid rgba(0, 200, 90, .2);

        }

        .inactive {

            background: rgba(229, 9, 20, .1);

            color: #ff6570;

            border: 1px solid rgba(229, 9, 20, .2);

        }


        /* =========================
   ACTIONS
========================= */

        .actions {

            display: flex;

            gap: 7px;

        }

        .edit-btn,
        .delete-btn {

            width: 35px;

            height: 35px;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 9px;

            text-decoration: none;

            transition: .25s;

        }

        .edit-btn {

            background: rgba(255, 255, 255, .08);

            color: #ddd;

        }

        .edit-btn:hover {

            background: #3d3d3d;

            color: white;

            transform: translateY(-2px);

        }

        .delete-btn {

            background: rgba(229, 9, 20, .1);

            color: #ff5660;

        }

        .delete-btn:hover {

            background: #e50914;

            color: white;

            transform: translateY(-2px);

            box-shadow: 0 5px 15px rgba(229, 9, 20, .3);

        }


        /* =========================
   EMPTY
========================= */

        .empty {

            padding: 70px 20px;

            text-align: center;

            color: #777;

        }

        .empty i {

            font-size: 55px;

            color: #333;

            margin-bottom: 15px;

        }

        .empty h3 {

            color: #aaa;

            margin-bottom: 5px;

        }


        /* =========================
   MOBILE
========================= */

        @media(max-width:800px) {

            .stats {

                grid-template-columns: 1fr;

            }

            .header {

                padding: 0 18px;

            }

            .logo {

                font-size: 21px;

            }

            .container {

                width: 92%;

            }

            .title-section h1 {

                font-size: 25px;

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

            <i class="fa-solid fa-film"></i>

            Movie<span>Hub</span> Pro

        </div>

        <a href="admin-dashboard.php" class="back-btn">

            <i class="fa-solid fa-arrow-left"></i>

            Dashboard

        </a>

    </header>


    <!-- =========================
     MAIN
========================= -->

    <div class="container">


        <div class="title-section">

            <h1>

                <i class="fa-solid fa-building"></i>

                Manage Theatres

            </h1>

            <p>
                Manage all theatres, screens, seats and availability.
            </p>

        </div>


        <?php if (isset($_GET["deleted"])): ?>

            <div class="success">

                <i class="fa-solid fa-circle-check"></i>

                Theatre deleted successfully.

            </div>

        <?php endif; ?>


        <!-- =========================
         STATISTICS
    ========================= -->

        <?php

        $totalTheatres = $conn->query(
            "SELECT COUNT(*) AS total FROM theatres"
        )->fetch_assoc()["total"];

        $activeTheatres = $conn->query(
            "SELECT COUNT(*) AS total FROM theatres WHERE status='Active'"
        )->fetch_assoc()["total"];

        $totalSeats = $conn->query(
            "SELECT COALESCE(SUM(seats),0) AS total FROM theatres"
        )->fetch_assoc()["total"];

        ?>


        <div class="stats">


            <div class="stat-card">

                <div class="stat-icon">

                    <i class="fa-solid fa-building"></i>

                </div>

                <div>

                    <h3>
                        <?php echo $totalTheatres; ?>
                    </h3>

                    <p>Total Theatres</p>

                </div>

            </div>


            <div class="stat-card">

                <div class="stat-icon">

                    <i class="fa-solid fa-circle-check"></i>

                </div>

                <div>

                    <h3>
                        <?php echo $activeTheatres; ?>
                    </h3>

                    <p>Active Theatres</p>

                </div>

            </div>


            <div class="stat-card">

                <div class="stat-icon">

                    <i class="fa-solid fa-chair"></i>

                </div>

                <div>

                    <h3>
                        <?php echo $totalSeats; ?>
                    </h3>

                    <p>Total Seats</p>

                </div>

            </div>


        </div>


        <!-- =========================
         ADD THEATRE
    ========================= -->

        <a href="add-theatre.php" class="add-btn">

            <i class="fa-solid fa-plus"></i>

            Add New Theatre

        </a>


        <!-- =========================
         TABLE
    ========================= -->

        <?php if ($result && $result->num_rows > 0): ?>


            <div class="table-container">

                <table>

                    <thead>

                        <tr>

                            <th>ID</th>

                            <th>Theatre</th>

                            <th>Location</th>

                            <th>Screens</th>

                            <th>Seats</th>

                            <th>Status</th>

                            <th>Actions</th>

                        </tr>

                    </thead>


                    <tbody>


                        <?php while ($theatre = $result->fetch_assoc()): ?>

                            <tr>


                                <!-- ID -->

                                <td>

                                    #
                                    <?php

                                    echo htmlspecialchars(
                                        $theatre["id"]
                                    );

                                    ?>

                                </td>


                                <!-- THEATRE -->

                                <td>

                                    <div class="theatre-name">

                                        <div class="theatre-icon">

                                            <i class="fa-solid fa-film"></i>

                                        </div>

                                        <strong>

                                            <?php

                                            echo htmlspecialchars(
                                                $theatre["name"]
                                            );

                                            ?>

                                        </strong>

                                    </div>

                                </td>


                                <!-- LOCATION -->

                                <td>

                                    <div class="location">

                                        <i class="fa-solid fa-location-dot"></i>

                                        <?php

                                        echo htmlspecialchars(
                                            $theatre["location"]
                                        );

                                        ?>

                                    </div>

                                </td>


                                <!-- SCREENS -->

                                <td>

                                    <span class="badge screen-badge">

                                        <i class="fa-solid fa-tv"></i>

                                        <?php

                                        echo htmlspecialchars(
                                            $theatre["screens"]
                                        );

                                        ?>

                                        Screens

                                    </span>

                                </td>


                                <!-- SEATS -->

                                <td>

                                    <span class="badge seat-badge">

                                        <i class="fa-solid fa-chair"></i>

                                        <?php

                                        echo htmlspecialchars(
                                            $theatre["seats"]
                                        );

                                        ?>

                                        Seats

                                    </span>

                                </td>


                                <!-- STATUS -->

                                <td>

                                    <?php if (
                                        $theatre["status"] === "Active"
                                    ): ?>

                                        <span class="status active">

                                            <i class="fa-solid fa-circle"></i>

                                            Active

                                        </span>

                                    <?php else: ?>

                                        <span class="status inactive">

                                            <i class="fa-solid fa-circle"></i>

                                            Inactive

                                        </span>

                                    <?php endif; ?>

                                </td>


                                <!-- ACTIONS -->

                                <td>

                                    <div class="actions">


                                        <a href="edit-theatre.php?id=<?php
                                        echo $theatre["id"];
                                        ?>" class="edit-btn" title="Edit Theatre">

                                            <i class="fa-solid fa-pen"></i>

                                        </a>


                                        <a href="manage-theatres.php?delete=<?php
                                        echo $theatre["id"];
                                        ?>" class="delete-btn" title="Delete Theatre" onclick="return confirm(
                                    'Are you sure you want to delete this theatre?'
                                    );">

                                            <i class="fa-solid fa-trash"></i>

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

                    <i class="fa-solid fa-building-circle-xmark"></i>

                    <h3>No Theatres Found</h3>

                    <p>Add your first theatre to MovieHub Pro.</p>

                </div>

            </div>


        <?php endif; ?>


    </div>


</body>

</html>


<?php

$conn->close();

?>