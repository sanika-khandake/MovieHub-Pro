<?php

include 'database/db.php';

if (isset($_POST['register'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Check password
    if ($password !== $confirm_password) {

        echo "<script>
                alert('Passwords do not match!');
              </script>";

    } else {

        // Check email already exists
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {

            echo "<script>
                    alert('Email already registered!');
                  </script>";

        } else {

            // Secure password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert user
            $stmt = $conn->prepare(
                "INSERT INTO users (name, email, password) VALUES (?, ?, ?)"
            );

            $stmt->bind_param(
                "sss",
                $name,
                $email,
                $hashed_password
            );

            if ($stmt->execute()) {

                echo "<script>
                        alert('Account created successfully!');
                        window.location.href='login.php';
                      </script>";

            } else {

                echo "<script>
                        alert('Registration failed!');
                      </script>";
            }

            $stmt->close();
        }

        $check->close();
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sign Up | MovieHub Pro</title>

    <link rel="stylesheet" href="assets/register.css">
    <link rel="stylesheet" href="assets/style.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

</head>

<body>


    <div class="mh-register-page">

        <div class="mh-register-left">

            <div class="mh-overlay"></div>

            <div class="mh-left-content">

                <h1>Let's Get Started</h1>

                <p>
                    Join MovieHub Pro and book movie tickets in seconds.
                    Watch trailers, save favourites and enjoy a premium cinema experience.
                </p>

            </div>

        </div>

        <div class="mh-register-right">

            <div class="mh-register-card">

                <h2>Create Account</h2>



                <form method="POST">

                    <div class="mh-input-group">

                        <i class="fa-solid fa-user"></i>

                        <input type="text" name="name" placeholder="Full Name" required>

                    </div>

                    <div class="mh-input-group">

                        <i class="fa-solid fa-envelope"></i>

                        <input type="email" name="email" placeholder="Email Address" required>

                    </div>

                    <div class="mh-input-group">

                        <i class="fa-solid fa-lock"></i>

                        <input type="password" id="password" name="password" placeholder="Create Password" required>

                        <span id="togglePassword">
                            <i class="fa-solid fa-eye"></i>
                        </span>

                    </div>

                    <div class="mh-input-group">

                        <i class="fa-solid fa-lock"></i>

                        <input type="password" id="confirmPassword" name="confirm_password"
                            placeholder="Confirm Password" required>

                    </div>

                    <button type="submit" name="register" class="mh-register-btn">

                        Create Account

                    </button>

                    <div class="mh-divider">

                        <span>OR</span>

                    </div>

                    <div class="mh-social-login">

                        <a href="#"><i class="fab fa-google"></i></a>

                        <a href="#"><i class="fab fa-facebook-f"></i></a>

                        <a href="#"><i class="fab fa-x-twitter"></i></a>

                    </div>

                    <p class="mh-login-text">

                        Already have an account?

                        <a href="login.php">

                            Login

                        </a>

                    </p>

                </form>

            </div>

        </div>

    </div>

    <?php include 'includes/footer.php'; ?>



</body>

</html>