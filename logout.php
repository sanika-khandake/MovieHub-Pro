<?php
session_start();

session_unset();
session_destroy();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout</title>

    <style>
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #0b0b0f;
            font-family: Arial, sans-serif;
        }

        .logout-message {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            padding: 18px 30px;
            border-radius: 12px;
            color: #00ff88;
            font-size: 18px;
            font-weight: 600;
            text-align: center;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.4);
        }
    </style>

    <script>
        setTimeout(function () {
            window.location.href = "login.php";
        }, 2500);
    </script>
</head>

<body>

    <div class="logout-message">
        Logout successfully!
    </div>

</body>

</html>