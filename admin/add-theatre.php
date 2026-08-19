<?php
session_start();

/* =========================
   ADMIN SECURITY
========================= */

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit();
}

$adminName = $_SESSION["admin_name"] ?? "Admin";


/* =========================
   DATABASE CONNECTION
========================= */

require_once "../database/db.php";


/* =========================
   DEFAULT VALUES
========================= */

$name = "";
$location = "";
$screens = 1;
$seats = 100;
$status = "Active";

$message = "";
$messageType = "";


/* =========================
   ADD THEATRE
========================= */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $location = trim($_POST["location"] ?? "");
    $screens = (int) ($_POST["screens"] ?? 0);
    $seats = (int) ($_POST["seats"] ?? 0);
    $status = $_POST["status"] ?? "Active";


    /* =========================
       VALIDATION
    ========================= */

    if ($name === "") {

        $message = "Please enter theatre name.";
        $messageType = "error";

    } elseif ($location === "") {

        $message = "Please enter theatre location.";
        $messageType = "error";

    } elseif ($screens <= 0) {

        $message = "Screens must be greater than 0.";
        $messageType = "error";

    } elseif ($seats <= 0) {

        $message = "Seats must be greater than 0.";
        $messageType = "error";

    } else {


        /* =========================
           INSERT THEATRE
        ========================= */

        $sql = "
            INSERT INTO theatres
            (name, location, screens, seats, status)
            VALUES (?, ?, ?, ?, ?)
        ";

        $stmt = $conn->prepare($sql);


        if (!$stmt) {

            $message = "Database error: " . $conn->error;
            $messageType = "error";

        } else {

            $stmt->bind_param(
                "ssiis",
                $name,
                $location,
                $screens,
                $seats,
                $status
            );


            if ($stmt->execute()) {

                $message = "Theatre added successfully!";
                $messageType = "success";

                /* Reset form */

                $name = "";
                $location = "";
                $screens = 1;
                $seats = 100;
                $status = "Active";

            } else {

                $message = "Failed to add theatre: " . $stmt->error;
                $messageType = "error";
            }

            $stmt->close();
        }
    }
}

?>


<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Add Theatre | MovieHub Pro</title>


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
                radial-gradient(
                    circle at top,
                    #300606,
                    #111 45%,
                    #050505
                );

            color: white;

            display: flex;

            justify-content: center;

            align-items: center;

            padding: 30px;
        }


        /* =========================
           CONTAINER
        ========================= */

        .container {

            width: 100%;

            max-width: 650px;

            background:
                linear-gradient(
                    145deg,
                    #202020,
                    #101010
                );

            padding: 40px;

            border-radius: 20px;

            border:
                1px solid rgba(255,255,255,.1);

            box-shadow:
                0 25px 60px rgba(0,0,0,.8),
                0 0 30px rgba(229,9,20,.15);

            animation: fadeIn .6s ease;
        }


        @keyframes fadeIn {

            from {

                opacity: 0;

                transform:
                    translateY(30px)
                    scale(.97);
            }

            to {

                opacity: 1;

                transform:
                    translateY(0)
                    scale(1);
            }
        }


        /* =========================
           HEADER
        ========================= */

        .header {

            text-align: center;

            margin-bottom: 30px;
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

            padding: 13px 15px;

            border-radius: 10px;

            margin-bottom: 20px;

            text-align: center;

            font-size: 14px;
        }


        .success {

            background: rgba(0,180,80,.15);

            border:
                1px solid rgba(0,220,100,.4);

            color: #4dff91;
        }


        .error {

            background: rgba(229,9,20,.15);

            border:
                1px solid rgba(229,9,20,.4);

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

            font-size: 14px;

            font-weight: bold;

            color: #ddd;
        }


        .form-group label span {

            color: #e50914;
        }


        .form-group input,
        .form-group select {

            width: 100%;

            padding: 13px 15px;

            background: #111;

            border:
                1px solid #333;

            border-radius: 10px;

            color: white;

            outline: none;

            font-size: 14px;

            transition: .3s;
        }


        .form-group input:focus,
        .form-group select:focus {

            border-color: #e50914;

            box-shadow:
                0 0 12px
                rgba(229,9,20,.25);
        }


        .form-group input::placeholder {

            color: #666;
        }


        /* =========================
           TWO COLUMNS
        ========================= */

        .row {

            display: grid;

            grid-template-columns:
                1fr 1fr;

            gap: 15px;
        }


        /* =========================
           BUTTONS
        ========================= */

        .buttons {

            display: flex;

            gap: 12px;

            margin-top: 28px;
        }


        .buttons button,
        .buttons a {

            flex: 1;

            padding: 13px;

            border-radius: 25px;

            text-align: center;

            text-decoration: none;

            font-size: 14px;

            font-weight: bold;

            cursor: pointer;

            transition: .3s;
        }


        .add-btn {

            border: none;

            color: white;

            background:
                linear-gradient(
                    135deg,
                    #e50914,
                    #a50008
                );
        }


        .back-btn {

            color: white;

            border:
                1px solid #444;

            background: #222;
        }


        .add-btn:hover {

            transform: translateY(-3px);

            box-shadow:
                0 10px 25px
                rgba(229,9,20,.4);
        }


        .back-btn:hover {

            transform: translateY(-3px);

            background: #333;

            border-color: #e50914;
        }


        /* =========================
           RESPONSIVE
        ========================= */

        @media(max-width:600px) {

            body {

                padding: 15px;
            }

            .container {

                padding: 25px 20px;
            }

            .header h1 {

                font-size: 26px;
            }

            .row {

                grid-template-columns: 1fr;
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

        <h1>
            Add <span>Theatre</span>
        </h1>

        <p>
            Add a new theatre to MovieHub Pro
        </p>

    </div>


    <!-- MESSAGE -->

    <?php if ($message !== ""): ?>

            <div class="message <?php echo $messageType; ?>">

                <?php echo htmlspecialchars($message); ?>

            </div>

    <?php endif; ?>


    <!-- FORM -->

    <form method="POST"
          action="">


        <!-- THEATRE NAME -->

        <div class="form-group">

            <label>
                Theatre Name <span>*</span>
            </label>

            <input
                type="text"
                name="name"
                placeholder="Enter theatre name"
                value="<?php echo htmlspecialchars($name); ?>"
                required
            >

        </div>


        <!-- LOCATION -->

        <div class="form-group">

            <label>
                Location <span>*</span>
            </label>

            <input
                type="text"
                name="location"
                placeholder="Enter theatre location"
                value="<?php echo htmlspecialchars($location); ?>"
                required
            >

        </div>


        <!-- SCREENS + SEATS -->

        <div class="row">


            <div class="form-group">

                <label>
                    Number of Screens <span>*</span>
                </label>

                <input
                    type="number"
                    name="screens"
                    min="1"
                    value="<?php echo htmlspecialchars($screens); ?>"
                    required
                >

            </div>


            <div class="form-group">

                <label>
                    Total Seats <span>*</span>
                </label>

                <input
                    type="number"
                    name="seats"
                    min="1"
                    value="<?php echo htmlspecialchars($seats); ?>"
                    required
                >

            </div>


        </div>


        <!-- STATUS -->

        <div class="form-group">

            <label>
                Status
            </label>

            <select name="status">

                <option value="Active"
                    <?php
                    if ($status === "Active") {
                        echo "selected";
                    }
                    ?>>
                    Active
                </option>

                <option value="Inactive"
                    <?php
                    if ($status === "Inactive") {
                        echo "selected";
                    }
                    ?>>
                    Inactive
                </option>

            </select>

        </div>


        <!-- BUTTONS -->

        <div class="buttons">

            <a
                href="admin-dashboard.php"
                class="back-btn"
            >
                ← Back
            </a>


            <button
                type="submit"
                class="add-btn"
            >
                + Add Theatre
            </button>

        </div>


    </form>


</div>


</body>

</html>