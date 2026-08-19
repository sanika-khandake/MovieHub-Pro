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
   CHECK THEATRE ID
========================= */

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    header("Location: theatre.php");
    exit();
}

$id = (int) $_GET["id"];


/* =========================
   FETCH THEATRE
========================= */

$stmt = $conn->prepare("
    SELECT *
    FROM theatres
    WHERE id = ?
");

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: theatre.php");
    exit();
}

$theatre = $result->fetch_assoc();

$stmt->close();


/* =========================
   UPDATE THEATRE
========================= */

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"]);
    $location = trim($_POST["location"]);
    $screens = (int) $_POST["screens"];
    $seats = (int) $_POST["seats"];


    /* =========================
       UPDATE DATABASE
    ========================= */

    $stmt = $conn->prepare("
        UPDATE theatres
        SET
            name = ?,
            location = ?,
            screens = ?,
            seats = ?
        WHERE id = ?
    ");

    $stmt->bind_param(
        "ssiii",
        $name,
        $location,
        $screens,
        $seats,
        $id
    );


    if ($stmt->execute()) {

        $message = "Theatre updated successfully!";
        $messageType = "success";


        /* =========================
           UPDATE DISPLAY DATA
        ========================= */

        $theatre["name"] = $name;
        $theatre["location"] = $location;
        $theatre["screens"] = $screens;
        $theatre["seats"] = $seats;

    } else {

        $message = "Update failed: " . $stmt->error;
        $messageType = "error";
    }

    $stmt->close();
}

?>


<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        Edit Theatre | MovieHub Pro
    </title>


    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }


        body {

            font-family: Arial, sans-serif;

            min-height: 100vh;

            color: white;

            background:
                radial-gradient(circle at top left,
                    #3a0808,
                    #100505 35%,
                    #050505 70%,
                    #000);

            padding: 40px;
        }


        /* =========================
           CONTAINER
        ========================= */

        .container {

            width: 100%;

            max-width: 850px;

            margin: auto;

            background:
                linear-gradient(145deg,
                    rgba(30, 30, 30, .98),
                    rgba(10, 10, 10, .98));

            border:
                1px solid rgba(255, 255, 255, .08);

            border-radius: 22px;

            padding: 35px;

            box-shadow:
                0 25px 70px rgba(0, 0, 0, .8),
                0 0 35px rgba(229, 9, 20, .12);
        }


        /* =========================
           HEADER
        ========================= */

        .header {

            display: flex;

            justify-content:
                space-between;

            align-items: center;

            gap: 20px;

            padding-bottom: 25px;

            margin-bottom: 30px;

            border-bottom:
                1px solid #333;
        }


        .header h1 {

            font-size: 30px;

            letter-spacing: .5px;
        }


        .header h1 span {

            color: #e50914;

            text-shadow:
                0 0 15px rgba(229, 9, 20, .5);
        }


        .header p {

            color: #888;

            font-size: 13px;

            margin-top: 5px;
        }


        /* =========================
           BACK BUTTON
        ========================= */

        .back-btn {

            text-decoration: none;

            color: white;

            background:
                linear-gradient(135deg,
                    #333,
                    #1a1a1a);

            padding:
                11px 20px;

            border-radius: 25px;

            border:
                1px solid #444;

            transition: .3s;

            white-space: nowrap;
        }


        .back-btn:hover {

            background: #e50914;

            border-color: #e50914;

            transform:
                translateY(-3px);

            box-shadow:
                0 8px 20px rgba(229, 9, 20, .3);
        }


        /* =========================
           MESSAGE
        ========================= */

        .message {

            padding: 14px 18px;

            border-radius: 10px;

            margin-bottom: 25px;

            text-align: center;

            font-weight: bold;
        }


        .success {

            background:
                rgba(0, 120, 40, .15);

            border:
                1px solid #1e8e3e;

            color: #62ff8b;
        }


        .error {

            background:
                rgba(180, 0, 0, .15);

            border:
                1px solid #e50914;

            color: #ff7070;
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

            grid-column:
                1 / -1;
        }


        label {

            color: #ccc;

            font-size: 13px;

            font-weight: bold;

            margin-bottom: 8px;
        }


        input {

            width: 100%;

            padding: 14px;

            background:
                #0b0b0b;

            border:
                1px solid #3a3a3a;

            border-radius: 9px;

            color: white;

            outline: none;

            font-size: 14px;

            transition: .3s;
        }


        input:focus {

            border-color:
                #e50914;

            box-shadow:
                0 0 12px rgba(229, 9, 20, .18);
        }


        /* =========================
           THEATRE ICON BOX
        ========================= */

        .theatre-icon {

            width: 90px;

            height: 90px;

            margin:
                0 auto 25px;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 50%;

            background:
                linear-gradient(135deg,
                    #e50914,
                    #750006);

            font-size: 42px;

            box-shadow:
                0 0 30px rgba(229, 9, 20, .25);
        }


        /* =========================
           SAVE BUTTON
        ========================= */

        .save-btn {

            width: 100%;

            margin-top: 28px;

            padding: 15px;

            border: none;

            border-radius: 30px;

            cursor: pointer;

            color: white;

            font-size: 16px;

            font-weight: bold;

            background:
                linear-gradient(135deg,
                    #e50914,
                    #b00008);

            box-shadow:
                0 8px 20px rgba(229, 9, 20, .2);

            transition: .3s;
        }


        .save-btn:hover {

            transform:
                translateY(-3px);

            box-shadow:
                0 14px 30px rgba(229, 9, 20, .4);
        }


        /* =========================
           RESPONSIVE
        ========================= */

        @media(max-width: 650px) {

            body {

                padding: 20px;
            }


            .container {

                padding: 22px;
            }


            .header {

                flex-direction: column;

                align-items: flex-start;
            }


            .form-grid {

                grid-template-columns: 1fr;
            }


            .full {

                grid-column: auto;
            }

        }
    </style>

</head>


<body>


    <div class="container">


        <!-- =========================
             HEADER
        ========================= -->

        <div class="header">

            <div>

                <h1>

                    ✏️ Edit
                    <span>Theatre</span>

                </h1>

                <p>

                    Update theatre information

                </p>

            </div>


            <a href="theatre.php" class="back-btn">

                ← Back to Theatres

            </a>

        </div>


        <!-- =========================
             MESSAGE
        ========================= -->

        <?php if ($message !== ""): ?>

            <div class="message <?php echo $messageType; ?>">

                <?php
                echo htmlspecialchars($message);
                ?>

            </div>

        <?php endif; ?>


        <!-- =========================
             ICON
        ========================= -->

        <div class="theatre-icon">

            🏢

        </div>


        <!-- =========================
             FORM
        ========================= -->

        <form method="POST">


            <div class="form-grid">


                <!-- THEATRE NAME -->

                <div class="form-group full">

                    <label>

                        Theatre Name

                    </label>


                    <input type="text" name="name" value="<?php
                    echo htmlspecialchars(
                        $theatre["name"]
                    );
                    ?>" placeholder="Enter theatre name" required>

                </div>


                <!-- LOCATION -->

                <div class="form-group">

                    <label>

                        Location

                    </label>


                    <input type="text" name="location" value="<?php
                    echo htmlspecialchars(
                        $theatre["location"]
                    );
                    ?>" placeholder="Enter location" required>

                </div>


                <!-- SCREENS -->

                <div class="form-group">

                    <label>

                        Total Screens

                    </label>


                    <input type="number" name="screens" value="<?php
                    echo htmlspecialchars(
                        $theatre["screens"]
                    );
                    ?>" min="1" placeholder="Enter total screens" required>

                </div>


                <!-- TOTAL SEATS -->

                <div class="form-group">

                    <label>

                        Total Seats

                    </label>


                    <input type="number" name="seats" value="<?php
                    echo htmlspecialchars(
                        $theatre["seats"]
                    );
                    ?>" min="1" placeholder="Enter total seats" required>

                </div>


            </div>


            <!-- SAVE -->

            <button type="submit" class="save-btn">

                💾 Save Theatre Changes

            </button>


        </form>


    </div>


</body>

</html>