<?php
session_start();

require_once 'database/db.php';

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $rating = intval($_POST['rating'] ?? 0);
    $message = trim($_POST['message'] ?? '');

    if (
        empty($name) ||
        empty($email) ||
        empty($subject) ||
        $rating < 1 ||
        $rating > 5 ||
        empty($message)
    ) {

        $error = "Please fill all fields correctly.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } else {

        $stmt = $conn->prepare(
            "INSERT INTO feedback
            (name, email, subject, rating, message)
            VALUES (?, ?, ?, ?, ?)"
        );

        if ($stmt) {

            $stmt->bind_param(
                "sssis",
                $name,
                $email,
                $subject,
                $rating,
                $message
            );

            if ($stmt->execute()) {
                $success = "Thank you! Your feedback has been submitted successfully.";
            } else {
                $error = "Something went wrong. Please try again.";
            }

            $stmt->close();

        } else {
            $error = "Database connection error.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Contact & Feedback | MovieHub Pro</title>

    <link rel="stylesheet" href="assets/style.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background:
                radial-gradient(circle at 10% 20%, rgba(229, 9, 20, .18), transparent 30%),
                radial-gradient(circle at 90% 80%, rgba(150, 0, 0, .18), transparent 30%),
                #050505;
            color: #fff;
            font-family: Arial, sans-serif;
            min-height: 100vh;
        }

        /* =========================
           MAIN SECTION
        ========================== */

        .contact-section {
            width: 92%;
            max-width: 1250px;
            margin: 30px auto 70px;
            perspective: 1200px;
        }

        .contact-title {
            text-align: center;
            font-size: 48px;
            font-weight: 800;
            margin-bottom: 10px;
            letter-spacing: 1px;
            text-shadow: 0 10px 30px rgba(229, 9, 20, .35);
        }

        .contact-title span {
            color: #e50914;
        }

        .contact-subtitle {
            text-align: center;
            color: #aaa;
            font-size: 17px;
            margin-bottom: 20px;
            margin-top: 5px;
        }

        /* =========================
           3D CONTAINER
        ========================== */

        .contact-container {
            display: grid;
            grid-template-columns: 1fr 1.15fr;
            gap: 25px;
            align-items: stretch;
        }

        .contact-info,
        .contact-form {
            position: relative;
            padding: 38px;
            border-radius: 25px;

            background:
                linear-gradient(145deg,
                    rgba(255, 255, 255, .12),
                    rgba(255, 255, 255, .03));

            border: 1px solid rgba(255, 255, 255, .12);

            backdrop-filter: blur(20px);

            box-shadow:
                0 30px 70px rgba(0, 0, 0, .65),
                inset 0 1px 0 rgba(255, 255, 255, .12);

            transform-style: preserve-3d;

            transition: .5s ease;
        }

        .contact-info:hover,
        .contact-form:hover {
            transform:
                translateY(-8px) rotateX(2deg) rotateY(-2deg);

            box-shadow:
                0 40px 90px rgba(0, 0, 0, .8),
                0 0 35px rgba(229, 9, 20, .18),
                inset 0 1px 0 rgba(255, 255, 255, .15);
        }

        /* Red glow */

        .contact-info::before,
        .contact-form::before {
            content: "";
            position: absolute;
            width: 120px;
            height: 110px;
            background: #e50914;
            filter: blur(100px);
            opacity: .15;
            border-radius: 50%;
            z-index: -1;
        }

        .contact-info::before {
            top: -30px;
            left: -30px;
        }

        .contact-form::before {
            right: -30px;
            bottom: -30px;
        }

        /* =========================
           HEADINGS
        ========================== */

        .contact-info h2,
        .contact-form h2 {
            font-size: 23px;
            margin-top: 0;
            margin-bottom: 30px;
        }

        .contact-info h2::after,
        .contact-form h2::after {
            content: "";
            display: block;
            width: 55px;
            height: 3px;
            background: #e50914;
            margin-top: 10px;
            border-radius: 10px;
            box-shadow: 0 0 12px #e50914;
        }

        /* =========================
           INFO BOX
        ========================== */

        .info-box {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 27px;
            padding: 15px;
            border-radius: 15px;

            background: rgba(255, 255, 255, .035);

            transition: .35s ease;
        }

        .info-box:hover {
            background: rgba(229, 9, 20, .08);
            transform: translateX(8px);
        }

        .info-box i {
            min-width: 58px;
            height: 58px;

            border-radius: 18px;

            display: flex;
            align-items: center;
            justify-content: center;

            background:
                linear-gradient(145deg,
                    #ff202b,
                    #a90009);

            font-size: 21px;

            box-shadow:
                0 10px 25px rgba(229, 9, 20, .35),
                inset 0 2px 4px rgba(255, 255, 255, .25);

            transform: translateZ(20px);
        }

        .info-box h4 {
            margin: 0 0 6px;
            font-size: 16px;
        }

        .info-box p {
            margin: 0;
            color: #aaa;
            font-size: 14px;
        }

        /* =========================
           FORM
        ========================== */

        .contact-form form {
            display: flex;
            flex-direction: column;
        }

        .input-group {
            position: relative;
            margin-bottom: 18px;
        }

        .input-group i {
            position: absolute;
            left: 18px;
            top: 18px;
            color: #e50914;
        }

        .contact-form input,
        .contact-form select,
        .contact-form textarea {

            width: 100%;

            padding: 16px 18px 16px 48px;

            background: rgba(0, 0, 0, .55);

            color: white;

            border: 1px solid rgba(255, 255, 255, .1);

            border-radius: 13px;

            outline: none;

            font-size: 14px;

            transition: .3s;

            box-shadow:
                inset 0 4px 10px rgba(0, 0, 0, .4);
        }

        .contact-form select {
            cursor: pointer;
        }

        .contact-form select option {
            background: #111;
            color: white;
        }

        .contact-form textarea {
            height: 120px;
            resize: none;
            padding-top: 17px;
        }

        .contact-form input:focus,
        .contact-form select:focus,
        .contact-form textarea:focus {

            border-color: #e50914;

            box-shadow:
                0 0 15px rgba(229, 9, 20, .18),
                inset 0 4px 10px rgba(0, 0, 0, .4);

            transform: translateY(-2px);
        }

        /* =========================
           RATING
        ========================== */

        .rating-title {
            color: #ccc;
            font-size: 14px;
            margin: 4px 0 10px;
        }

        .rating {
            display: flex;
            gap: 8px;
            margin-bottom: 20px;
        }

        .rating input {
            display: none;
        }

        .rating label {
            font-size: 27px;
            color: #444;
            cursor: pointer;
            transition: .25s;
        }

        .rating label:hover,
        .rating label:hover~label,
        .rating input:checked~label {
            color: #ffd700;
            text-shadow: 0 0 12px rgba(255, 215, 0, .5);
            transform: scale(1.1);
        }

        /* =========================
           BUTTON
        ========================== */

        .contact-form button {

            width: 100%;

            padding: 16px;

            border: none;

            border-radius: 30px;

            background:
                linear-gradient(135deg,
                    #ff1a25,
                    #b00009);

            color: white;

            font-size: 17px;

            font-weight: 700;

            cursor: pointer;

            transition: .35s;

            box-shadow:
                0 12px 25px rgba(229, 9, 20, .35),
                inset 0 2px 4px rgba(255, 255, 255, .25);
        }

        .contact-form button:hover {

            transform:
                translateY(-4px) scale(1.01);

            box-shadow:
                0 18px 35px rgba(229, 9, 20, .5),
                0 0 25px rgba(229, 9, 20, .25);
        }

        .contact-form button:active {
            transform: scale(.97);
        }

        /* =========================
           ALERTS
        ========================== */

        .alert {
            width: 92%;
            max-width: 1250px;
            margin: 25px auto 20px;
            padding: 15px 20px;
            border-radius: 12px;
            text-align: center;
            font-weight: 600;
            position: relative;
            z-index: 100;
        }

        .success {
            background: rgba(0, 200, 100, .12);
            border: 1px solid #00d66b;
            color: #00ff88;
            margin-top: 90px;
        }

        .error {
            background: rgba(229, 9, 20, .12);
            border: 1px solid #e50914;
            color: #ff5c65;
        }

        /* =========================
           RESPONSIVE
        ========================== */

        @media(max-width: 900px) {

            .contact-container {
                grid-template-columns: 1fr;
            }

            .contact-title {
                font-size: 38px;
            }

        }

        @media(max-width: 500px) {

            .contact-section {
                width: 94%;
                margin: 40px auto;
            }

            .contact-info,
            .contact-form {
                padding: 25px;
            }

            .contact-title {
                font-size: 32px;
            }

            .info-box {
                gap: 13px;
            }

        }



        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 11px 22px;
            margin: 40px;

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

    <?php include 'includes/navbar.php'; ?>


    <?php if (!empty($success)): ?>

        <div class="alert success">
            <i class="fas fa-circle-check"></i>
            <?php echo htmlspecialchars($success); ?>
        </div>

    <?php endif; ?>


    <?php if (!empty($error)): ?>

        <div class="alert error">
            <i class="fas fa-circle-exclamation"></i>
            <?php echo htmlspecialchars($error); ?>
        </div>

    <?php endif; ?>


    <section class="contact-section">
        <div><button onclick="history.back()" class="back-btn">← Back</button></div>

        <h1 class="contact-title">
            Contact <span>& Feedback</span>
        </h1>

        <p class="contact-subtitle">
            Have a question or want to share your MovieHub experience?
            We'd love to hear from you.
        </p>


        <div class="contact-container">


            <!-- =====================
             CONTACT INFORMATION
        ====================== -->

            <div class="contact-info">

                <h2>Get In Touch</h2>


                <div class="info-box">

                    <i class="fas fa-location-dot"></i>

                    <div>
                        <h4>Address</h4>
                        <p>Karad, Maharashtra, India</p>
                    </div>

                </div>


                <div class="info-box">

                    <i class="fas fa-phone"></i>

                    <div>
                        <h4>Phone</h4>
                        <p>+91 9876543210</p>
                    </div>

                </div>


                <div class="info-box">

                    <i class="fas fa-envelope"></i>

                    <div>
                        <h4>Email</h4>
                        <p>MovieHubPro@gmail.com</p>
                    </div>

                </div>


                <div class="info-box">

                    <i class="fas fa-clock"></i>

                    <div>
                        <h4>Working Hours</h4>
                        <p>Mon - Sun : 9:00 AM - 11:00 PM</p>
                    </div>

                </div>

            </div>


            <!-- =====================
             FEEDBACK FORM
        ====================== -->

            <div class="contact-form">

                <h2>Share Your Feedback</h2>

                <form method="POST" action="">


                    <div class="input-group">

                        <i class="fas fa-user"></i>

                        <input type="text" name="name" placeholder="Your Name" required>

                    </div>


                    <div class="input-group">

                        <i class="fas fa-envelope"></i>

                        <input type="email" name="email" placeholder="Your Email" required>

                    </div>


                    <div class="input-group">

                        <i class="fas fa-heading"></i>

                        <input type="text" name="subject" placeholder="Subject" required>

                    </div>


                    <div class="rating-title">
                        How was your MovieHub experience?
                    </div>


                    <div class="rating">

                        <input type="radio" id="star5" name="rating" value="5" required>
                        <label for="star5">★</label>

                        <input type="radio" id="star4" name="rating" value="4">
                        <label for="star4">★</label>

                        <input type="radio" id="star3" name="rating" value="3">
                        <label for="star3">★</label>

                        <input type="radio" id="star2" name="rating" value="2">
                        <label for="star2">★</label>

                        <input type="radio" id="star1" name="rating" value="1">
                        <label for="star1">★</label>

                    </div>


                    <div class="input-group">

                        <i class="fas fa-comment-dots"></i>

                        <textarea name="message" placeholder="Write your feedback..." required></textarea>

                    </div>


                    <button type="submit">

                        <i class="fas fa-paper-plane"></i>

                        Submit Feedback

                    </button>

                </form>

            </div>

        </div>

    </section>


    <?php include 'includes/footer.php'; ?>


</body>

</html>