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

$message = "";
$error = "";


/* =====================================================
   FETCH USER DATA
===================================================== */

$sql = "SELECT id, name, email, phone FROM users WHERE id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    die("User not found.");
}


/* =====================================================
   UPDATE PROFILE
===================================================== */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');


    /* ===============================
       VALIDATION
    =============================== */

    if ($name === "" || $email === "") {

        $error = "Name and Email are required.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } else {


        /* ===============================
           CHECK DUPLICATE EMAIL
        =============================== */

        $check = $conn->prepare(
            "SELECT id FROM users WHERE email = ? AND id != ?"
        );

        $check->bind_param("si", $email, $user_id);
        $check->execute();

        $check_result = $check->get_result();


        if ($check_result->num_rows > 0) {

            $error = "This email is already registered.";

        } else {


            /* ===============================
               UPDATE PROFILE
            =============================== */

            $update = $conn->prepare(
                "UPDATE users
                 SET name = ?, email = ?, phone = ?
                 WHERE id = ?"
            );

            $update->bind_param(
                "sssi",
                $name,
                $email,
                $phone,
                $user_id
            );


            if ($update->execute()) {

                $message = "Profile updated successfully!";

                $user['name'] = $name;
                $user['email'] = $email;
                $user['phone'] = $phone;

            } else {

                $error = "Something went wrong. Please try again.";
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Profile | MovieHub Pro</title>


    <!-- FONT AWESOME -->

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Poppins", Arial, sans-serif;
        }


        /* =====================================================
           BODY
        ===================================================== */

        body {

            min-height: 100vh;

            display: flex;

            justify-content: center;

            align-items: center;

            padding: 30px;

            color: white;

            background:
                radial-gradient(circle at 15% 20%,
                    rgba(229, 9, 20, 0.20),
                    transparent 30%),

                radial-gradient(circle at 85% 80%,
                    rgba(120, 0, 0, 0.20),
                    transparent 30%),

                linear-gradient(135deg,
                    #050505,
                    #111,
                    #050505);

            perspective: 1200px;

            overflow-x: hidden;
        }


        /* =====================================================
           BACKGROUND GLOW
        ===================================================== */

        body::before {

            content: "";

            position: fixed;

            width: 300px;

            height: 300px;

            border-radius: 50%;

            background: rgba(229, 9, 20, 0.10);

            filter: blur(90px);

            top: -100px;

            right: -80px;

            pointer-events: none;
        }


        body::after {

            content: "";

            position: fixed;

            width: 250px;

            height: 250px;

            border-radius: 50%;

            background: rgba(229, 9, 20, 0.08);

            filter: blur(90px);

            bottom: -100px;

            left: -80px;

            pointer-events: none;
        }


        /* =====================================================
           CONTAINER
        ===================================================== */

        .profile-container {

            width: 100%;

            max-width: 570px;

            position: relative;

            z-index: 2;
        }


        /* =====================================================
           3D CARD
        ===================================================== */

        .profile-box {

            position: relative;

            padding: 42px;

            border-radius: 26px;

            background:
                linear-gradient(145deg,
                    rgba(40, 40, 40, 0.97),
                    rgba(10, 10, 10, 0.98));

            border: 1px solid rgba(255, 255, 255, 0.12);

            box-shadow:

                0 40px 90px rgba(0, 0, 0, 0.85),

                0 20px 45px rgba(229, 9, 20, 0.10),

                inset 0 1px 0 rgba(255, 255, 255, 0.08);

            transform: rotateX(2deg);

            transition: all 0.45s ease;
        }


        .profile-box:hover {

            transform:
                rotateX(0deg) translateY(-8px);

            box-shadow:

                0 50px 110px rgba(0, 0, 0, 0.9),

                0 25px 55px rgba(229, 9, 20, 0.16),

                inset 0 1px 0 rgba(255, 255, 255, 0.10);
        }


        /* =====================================================
           RED TOP GLOW
        ===================================================== */

        .profile-box::before {

            content: "";

            position: absolute;

            top: 0;

            left: 10%;

            width: 80%;

            height: 3px;

            border-radius: 50%;

            background:
                linear-gradient(90deg,
                    transparent,
                    #e50914,
                    #ff3b3b,
                    #e50914,
                    transparent);

            box-shadow:

                0 0 10px #e50914,

                0 0 25px rgba(229, 9, 20, 0.7);
        }


        /* =====================================================
           TITLE
        ===================================================== */

        .profile-title {

            text-align: center;

            margin-bottom: 35px;
        }


        .profile-icon {

            width: 82px;

            height: 82px;

            margin: 0 auto 18px;

            display: flex;

            justify-content: center;

            align-items: center;

            border-radius: 50%;

            font-size: 32px;

            color: white;

            background:
                linear-gradient(145deg,
                    #ff1b2d,
                    #9d0008);

            box-shadow:

                0 15px 30px rgba(229, 9, 20, 0.40),

                inset 0 3px 5px rgba(255, 255, 255, 0.25),

                inset 0 -6px 12px rgba(0, 0, 0, 0.40);

            transform: translateZ(35px);

            transition: 0.5s;
        }


        .profile-box:hover .profile-icon {

            transform:
                translateZ(35px) rotateY(360deg);
        }


        .profile-title h2 {

            font-size: 30px;

            font-weight: 700;

            letter-spacing: 0.5px;

            margin-bottom: 7px;
        }


        .profile-title p {

            color: #999;

            font-size: 14px;
        }


        /* =====================================================
           SUCCESS / ERROR
        ===================================================== */

        .message,
        .error {

            padding: 14px 16px;

            border-radius: 12px;

            margin-bottom: 22px;

            text-align: center;

            font-size: 14px;

            box-shadow:
                0 8px 20px rgba(0, 0, 0, 0.35);
        }


        .message {

            color: #5dffad;

            background: rgba(0, 180, 80, 0.10);

            border: 1px solid rgba(0, 180, 80, 0.45);
        }


        .error {

            color: #ff6b6b;

            background: rgba(229, 9, 20, 0.10);

            border: 1px solid rgba(229, 9, 20, 0.45);
        }


        /* =====================================================
           FORM
        ===================================================== */

        .form-group {

            margin-bottom: 23px;
        }


        .form-group label {

            display: block;

            margin-bottom: 9px;

            color: #ddd;

            font-size: 14px;

            font-weight: 600;
        }


        /* =====================================================
           INPUT
        ===================================================== */

        .input-box {

            position: relative;
        }


        .input-box i {

            position: absolute;

            left: 17px;

            top: 50%;

            transform: translateY(-50%);

            color: #777;

            font-size: 15px;

            z-index: 2;

            transition: 0.3s;
        }


        .input-box input {

            width: 100%;

            height: 54px;

            padding: 0 16px 0 48px;

            border-radius: 12px;

            border: 1px solid #333;

            outline: none;

            color: white;

            font-size: 14px;

            background:
                linear-gradient(145deg,
                    #1d1d1d,
                    #0d0d0d);

            box-shadow:

                inset 4px 4px 8px rgba(0, 0, 0, 0.65),

                inset -2px -2px 5px rgba(255, 255, 255, 0.03),

                0 5px 12px rgba(0, 0, 0, 0.35);

            transition: all 0.3s ease;
        }


        .input-box input::placeholder {

            color: #666;
        }


        .input-box input:hover {

            border-color: #555;
        }


        .input-box input:focus {

            border-color: #e50914;

            transform: translateY(-2px);

            box-shadow:

                0 8px 20px rgba(229, 9, 20, 0.18),

                inset 3px 3px 7px rgba(0, 0, 0, 0.6),

                0 0 0 2px rgba(229, 9, 20, 0.08);
        }


        .input-box:focus-within i {

            color: #e50914;

            transform:
                translateY(-50%) scale(1.15);
        }


        /* =====================================================
           BUTTONS
        ===================================================== */

        .buttons {

            display: flex;

            gap: 15px;

            margin-top: 30px;
        }


        .save-btn,
        .back-btn {

            flex: 1;

            height: 54px;

            display: flex;

            justify-content: center;

            align-items: center;

            gap: 9px;

            border-radius: 12px;

            font-size: 15px;

            font-weight: 700;

            cursor: pointer;

            text-decoration: none;

            position: relative;

            overflow: hidden;

            transition: all 0.3s ease;
        }


        /* =====================================================
           SAVE BUTTON
        ===================================================== */

        .save-btn {

            color: white;

            border: 1px solid #ff3b45;

            background:
                linear-gradient(145deg,
                    #ff1b2d,
                    #b0000a);

            box-shadow:

                0 8px 0 #700008,

                0 14px 25px rgba(229, 9, 20, 0.35),

                inset 0 2px 3px rgba(255, 255, 255, 0.25);
        }


        .save-btn:hover {

            transform: translateY(-4px);

            box-shadow:

                0 12px 0 #700008,

                0 20px 35px rgba(229, 9, 20, 0.45);
        }


        .save-btn:active {

            transform: translateY(5px);

            box-shadow:

                0 3px 0 #700008,

                0 8px 15px rgba(229, 9, 20, 0.25);
        }


        /* =====================================================
           BUTTON SHINE
        ===================================================== */

        .save-btn::before {

            content: "";

            position: absolute;

            top: 0;

            left: -100%;

            width: 60%;

            height: 100%;

            background:
                linear-gradient(90deg,
                    transparent,
                    rgba(255, 255, 255, 0.25),
                    transparent);

            transform: skewX(-20deg);

            transition: 0.6s;
        }


        .save-btn:hover::before {

            left: 130%;
        }


        /* =====================================================
           BACK BUTTON
        ===================================================== */

        .back-btn {

            color: white;

            border: 1px solid #444;

            background:
                linear-gradient(145deg,
                    #292929,
                    #111);

            box-shadow:

                0 8px 0 #050505,

                0 12px 20px rgba(0, 0, 0, 0.5),

                inset 0 2px 3px rgba(255, 255, 255, 0.08);
        }


        .back-btn:hover {

            transform: translateY(-4px);

            border-color: #666;

            box-shadow:

                0 12px 0 #050505,

                0 18px 25px rgba(0, 0, 0, 0.7);
        }


        .back-btn:active {

            transform: translateY(5px);

            box-shadow:

                0 3px 0 #050505;
        }


        /* =====================================================
           RESPONSIVE
        ===================================================== */

        @media (max-width: 600px) {

            body {

                padding: 15px;

                align-items: flex-start;

                padding-top: 30px;
            }


            .profile-box {

                padding: 30px 20px;

                border-radius: 20px;
            }


            .profile-title h2 {

                font-size: 25px;
            }


            .buttons {

                flex-direction: column;
            }


            .save-btn,
            .back-btn {

                width: 100%;
            }
        }
    </style>

</head>


<body>


    <div class="profile-container">

        <div class="profile-box">


            <!-- =================================================
             PROFILE TITLE
        ================================================== -->

            <div class="profile-title">

                <div class="profile-icon">

                    <i class="fa-solid fa-user-pen"></i>

                </div>

                <h2>Edit Profile</h2>

                <p>Update your MovieHub Pro account details</p>

            </div>


            <!-- =================================================
             SUCCESS MESSAGE
        ================================================== -->

            <?php if ($message !== ""): ?>

                <div class="message">

                    <i class="fa-solid fa-circle-check"></i>

                    <?= htmlspecialchars($message) ?>

                </div>

            <?php endif; ?>


            <!-- =================================================
             ERROR MESSAGE
        ================================================== -->

            <?php if ($error !== ""): ?>

                <div class="error">

                    <i class="fa-solid fa-circle-exclamation"></i>

                    <?= htmlspecialchars($error) ?>

                </div>

            <?php endif; ?>


            <!-- =================================================
             EDIT PROFILE FORM
        ================================================== -->

            <form method="POST">


                <!-- FULL NAME -->

                <div class="form-group">

                    <label>Full Name</label>

                    <div class="input-box">

                        <i class="fa-solid fa-user"></i>

                        <input type="text" name="name" value="<?= htmlspecialchars($user['name'] ?? '') ?>"
                            placeholder="Enter your full name" required>

                    </div>

                </div>


                <!-- EMAIL -->

                <div class="form-group">

                    <label>Email Address</label>

                    <div class="input-box">

                        <i class="fa-solid fa-envelope"></i>

                        <input type="email" name="email" value="<?= htmlspecialchars($user['email'] ?? '') ?>"
                            placeholder="Enter your email address" required>

                    </div>

                </div>


                <!-- PHONE -->

                <div class="form-group">

                    <label>Phone Number</label>

                    <div class="input-box">

                        <i class="fa-solid fa-phone"></i>

                        <input type="text" name="phone" value="<?= htmlspecialchars($user['phone'] ?? '') ?>"
                            placeholder="Enter your phone number">

                    </div>

                </div>


                <!-- BUTTONS -->

                <div class="buttons">


                    <!-- BACK -->

                    <a href="myprofile.php" class="back-btn">

                        <i class="fa-solid fa-arrow-left"></i>

                        Back

                    </a>


                    <!-- SAVE -->

                    <button type="submit" class="save-btn">

                        <i class="fa-solid fa-floppy-disk"></i>

                        Save Changes

                    </button>


                </div>

            </form>

        </div>

    </div>


</body>

</html>