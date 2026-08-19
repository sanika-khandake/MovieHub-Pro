<?php

require_once "database/db.php";

$msg = "";

if (isset($_POST['reset'])) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {

        $msg = "❌ Passwords do not match!";

    } else {

        // Check email
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();

        if ($result->num_rows === 0) {

            $msg = "❌ Email is not registered!";

        } else {

            $user = $result->fetch_assoc();

            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $update = $conn->prepare(
                "UPDATE users SET password = ? WHERE id = ?"
            );

            $update->bind_param(
                "si",
                $hashed_password,
                $user['id']
            );

            if ($update->execute()) {

                $msg = "✅ Password reset successfully!";

            } else {

                $msg = "❌ Something went wrong. Please try again.";

            }

            $update->close();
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

    <title>Forgot Password | MovieHub Pro</title>

    <link rel="stylesheet" href="assets/style.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <style>
        .reset-box {

            width: 500px;
            margin: 80px auto;
            padding: 35px;
            margin-top: 200px;
            background: #181818;
            border-radius: 20px;
            box-shadow: 0 0 25px rgba(229, 9, 20, .4);

        }

        .reset-box h2 {

            text-align: center;
            margin-bottom: 25px;
            color: #e50914;

        }

        .reset-box input {

            width: 100%;
            padding: 14px;
            margin: 12px 0;
            border: none;
            outline: none;
            border-radius: 10px;
            background: #111;
            color: white;

        }

        .reset-box button {

            width: 100%;
            padding: 15px;
            margin-top: 20px;
            background: #e50914;
            color: white;
            border: none;
            border-radius: 30px;
            font-size: 18px;
            cursor: pointer;

        }

        .reset-box button:hover {

            background: red;

        }

        .msg {
            margin-top: 15px;
            text-align: center;
            color: #fff;
            font-size: 14px;
            font-weight: 500;
        }

        .login-btn {
            display: inline-block;
            padding: 12px 28px;
            background: #e50914;
            color: #fff;
            text-decoration: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            transition: 0.3s ease;
        }

        .login-btn:hover {
            background: #b20710;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(229, 9, 20, 0.35);
        }
    </style>

</head>

<body>

    <?php include 'includes/navbar.php'; ?>

    <div class="reset-box">

        <h2>Forgot Password</h2>

        <form method="POST">

            <input type="email" name="email" placeholder="Enter Registered Email" required>

            <input type="password" name="password" placeholder="New Password" required>

            <input type="password" name="confirm_password" placeholder="Confirm Password" required>

            <button type="submit" name="reset">

                Reset Password

            </button>

        </form>

        <div class="msg">

            <?php echo htmlspecialchars($msg); ?>

        </div>
        <a href="login.php" class="login-btn">Login Now</a>

    </div>



    <?php include 'includes/footer.php'; ?>

</body>

</html>