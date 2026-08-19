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
   DELETE USER
========================= */

if (isset($_GET["delete"]) && is_numeric($_GET["delete"])) {

    $id = intval($_GET["delete"]);

    $stmt = $conn->prepare(
        "DELETE FROM users WHERE id = ? AND role = 'user'"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: manage-users.php?deleted=1");
    exit();
}


/* =========================
   GET USERS
========================= */

$result = $conn->query(
    "SELECT id, name, email, phone, created_at, role
     FROM users
     WHERE role = 'user'
     ORDER BY id DESC"
);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Users | MovieHub Pro</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #0f0f0f;
            color: #fff;
            min-height: 100vh;
        }


        /* HEADER */

        .header {
            background: #181818;
            border-bottom: 1px solid #333;
            padding: 18px 30px;

            display: flex;
            justify-content: space-between;
            align-items: center;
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
        }


        /* CONTAINER */

        .container {
            width: 95%;
            max-width: 1250px;

            margin: 35px auto;
        }


        /* TITLE */

        .title-section {
            margin-bottom: 25px;
        }

        .title-section h1 {
            font-size: 30px;
            margin-bottom: 8px;
        }

        .title-section p {
            color: #999;
        }


        /* SUCCESS */

        .success {
            background: rgba(0, 180, 80, 0.12);

            border: 1px solid #00a94f;

            color: #48e88b;

            padding: 12px;

            border-radius: 7px;

            margin-bottom: 20px;

            text-align: center;
        }


        /* USER COUNT */

        .user-count {
            display: inline-flex;
            align-items: center;
            gap: 8px;

            background: #1c1c1c;

            border: 1px solid #333;

            padding: 10px 16px;

            border-radius: 8px;

            margin-bottom: 20px;

            color: #ddd;
        }

        .user-count strong {
            color: #e50914;
            font-size: 18px;
        }


        /* TABLE */

        .table-container {
            width: 100%;

            overflow-x: auto;

            background: #181818;

            border: 1px solid #333;

            border-radius: 14px;

            box-shadow:
                0 10px 35px rgba(0, 0, 0, 0.4);
        }

        table {
            width: 100%;

            border-collapse: collapse;

            min-width: 900px;
        }


        /* TABLE HEADER */

        th {
            background: #242424;

            color: #fff;

            padding: 16px;

            text-align: left;

            font-size: 14px;
        }


        /* TABLE DATA */

        td {
            padding: 15px 16px;

            border-top: 1px solid #333;

            color: #ddd;

            font-size: 14px;
        }


        /* ROW */

        tr {
            transition: 0.25s;
        }

        tr:hover {
            background: #202020;
        }


        /* USER ICON */

        .user-icon {
            width: 42px;
            height: 42px;

            border-radius: 50%;

            background: linear-gradient(135deg,
                    #e50914,
                    #7a0000);

            display: flex;

            align-items: center;
            justify-content: center;

            font-size: 20px;

            box-shadow:
                0 5px 15px rgba(229, 9, 20, 0.25);
        }


        /* USER NAME */

        .user-name {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-name strong {
            color: #fff;
        }


        /* EMAIL */

        .email {
            color: #bbb;
        }


        /* PHONE */

        .phone {
            color: #aaa;
        }


        /* ROLE */

        .role {
            display: inline-block;

            padding: 5px 10px;

            border-radius: 20px;

            font-size: 12px;

            background: rgba(0, 180, 80, 0.12);

            color: #48e88b;

            border: 1px solid rgba(0, 180, 80, 0.25);
        }


        /* DELETE BUTTON */

        .delete-btn {
            display: inline-block;

            text-decoration: none;

            background: #e50914;

            color: #fff;

            padding: 8px 13px;

            border-radius: 6px;

            font-size: 12px;

            transition: 0.25s;
        }

        .delete-btn:hover {
            background: #ff1b26;

            transform: translateY(-2px);

            box-shadow:
                0 6px 15px rgba(229, 9, 20, 0.3);
        }


        /* EMPTY */

        .empty {
            text-align: center;

            padding: 60px 20px;

            color: #999;

            font-size: 16px;
        }


        /* MOBILE */

        @media (max-width: 700px) {

            .header {
                padding: 16px;
            }

            .container {
                width: 92%;

                margin: 25px auto;
            }

            .title-section h1 {
                font-size: 25px;
            }

        }
    </style>

</head>


<body>


    <!-- HEADER -->

    <header class="header">

        <div class="logo">
            Movie<span>Hub</span> Pro
        </div>

        <a href="admin-dashboard.php" class="back-btn">
            ← Dashboard
        </a>

    </header>


    <!-- MAIN -->

    <div class="container">


        <div class="title-section">

            <h1>👥 Manage Users</h1>

            <p>
                View and manage registered MovieHub Pro users.
            </p>

        </div>


        <?php if (isset($_GET["deleted"])): ?>

            <div class="success">
                ✅ User deleted successfully.
            </div>

        <?php endif; ?>


        <?php
        $userCount = 0;

        if ($result) {
            $userCount = $result->num_rows;
        }
        ?>

        <div class="user-count">
            👥 Total Users:
            <strong>
                <?php echo $userCount; ?>
            </strong>
        </div>


        <?php if ($result && $result->num_rows > 0): ?>


            <div class="table-container">

                <table>

                    <thead>

                        <tr>

                            <th>ID</th>

                            <th>User</th>

                            <th>Email</th>

                            <th>Phone</th>

                            <th>Registered</th>

                            <th>Role</th>

                            <th>Action</th>

                        </tr>

                    </thead>


                    <tbody>


                        <?php while ($user = $result->fetch_assoc()): ?>

                            <tr>


                                <!-- ID -->

                                <td>
                                    #
                                    <?php
                                    echo htmlspecialchars(
                                        $user["id"]
                                    );
                                    ?>
                                </td>


                                <!-- USER -->

                                <td>

                                    <div class="user-name">

                                        <div class="user-icon">
                                            👤
                                        </div>

                                        <strong>
                                            <?php
                                            echo htmlspecialchars(
                                                $user["name"]
                                            );
                                            ?>
                                        </strong>

                                    </div>

                                </td>


                                <!-- EMAIL -->

                                <td class="email">

                                    📧
                                    <?php
                                    echo htmlspecialchars(
                                        $user["email"]
                                    );
                                    ?>

                                </td>


                                <!-- PHONE -->

                                <td class="phone">

                                    📱

                                    <?php
                                    echo !empty($user["phone"])
                                        ? htmlspecialchars(
                                            $user["phone"]
                                        )
                                        : "Not provided";
                                    ?>

                                </td>


                                <!-- CREATED -->

                                <td>

                                    📅

                                    <?php
                                    echo date(
                                        "d M Y",
                                        strtotime(
                                            $user["created_at"]
                                        )
                                    );
                                    ?>

                                </td>


                                <!-- ROLE -->

                                <td>

                                    <span class="role">

                                        👤
                                        <?php
                                        echo htmlspecialchars(
                                            $user["role"]
                                        );
                                        ?>

                                    </span>

                                </td>


                                <!-- ACTION -->

                                <td>

                                    <a href="manage-users.php?delete=<?php
                                    echo $user["id"];
                                    ?>" class="delete-btn" onclick="return confirm(
                                'Are you sure you want to delete this user?'
                                );">
                                        🗑️ Delete
                                    </a>

                                </td>


                            </tr>

                        <?php endwhile; ?>


                    </tbody>

                </table>

            </div>


        <?php else: ?>


            <div class="table-container">

                <div class="empty">

                    👥 No registered users found.

                </div>

            </div>


        <?php endif; ?>


    </div>


</body>

</html>


<?php

$conn->close();

?>