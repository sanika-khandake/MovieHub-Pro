<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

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
   FILTERS
========================= */

$search = trim($_GET["search"] ?? "");
$role = trim($_GET["role"] ?? "");
$from_date = $_GET["from_date"] ?? "";
$to_date = $_GET["to_date"] ?? "";

/* =========================
   WHERE CONDITION
========================= */

$where = [];
$params = [];
$types = "";

if ($search !== "") {

    $where[] = "(u.name LIKE ? OR u.email LIKE ? OR u.phone LIKE ?)";

    $searchValue = "%" . $search . "%";

    $params[] = $searchValue;
    $params[] = $searchValue;
    $params[] = $searchValue;

    $types .= "sss";
}

if ($role !== "") {

    $where[] = "u.role = ?";

    $params[] = $role;

    $types .= "s";
}

if ($from_date !== "") {

    $where[] = "DATE(u.created_at) >= ?";

    $params[] = $from_date;

    $types .= "s";
}

if ($to_date !== "") {

    $where[] = "DATE(u.created_at) <= ?";

    $params[] = $to_date;

    $types .= "s";
}

$whereSQL = "";

if (!empty($where)) {
    $whereSQL = "WHERE " . implode(" AND ", $where);
}

/* =========================
   USERS DATA
========================= */

$sql = "
SELECT
    u.id,
    u.name,
    u.email,
    u.phone,
    u.role,
    u.created_at,

    COUNT(b.id) AS booking_count,

    COALESCE(SUM(b.total_amount), 0) AS total_spent

FROM users u

LEFT JOIN bookings b
    ON u.id = b.user_id

$whereSQL

GROUP BY
    u.id,
    u.name,
    u.email,
    u.phone,
    u.role,
    u.created_at

ORDER BY u.created_at DESC
";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Query failed: " . $conn->error);
}

if (!empty($params)) {

    $stmt->bind_param(
        $types,
        ...$params
    );
}

$stmt->execute();

$result = $stmt->get_result();

/* =========================
   DASHBOARD STATS
========================= */

$totalUsersResult = $conn->query(
    "SELECT COUNT(*) AS total FROM users"
);

$totalUsers = $totalUsersResult->fetch_assoc()["total"];


/* New users - last 7 days */

$newUsersResult = $conn->query(
    "SELECT COUNT(*) AS total
     FROM users
     WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)"
);

$newUsers = $newUsersResult->fetch_assoc()["total"];


/* Admin count */

$adminResult = $conn->query(
    "SELECT COUNT(*) AS total
     FROM users
     WHERE role = 'admin'"
);

$adminUsers = $adminResult->fetch_assoc()["total"];


/* Total booking count */

$bookingResult = $conn->query(
    "SELECT COUNT(*) AS total
     FROM bookings"
);

$totalBookings = $bookingResult->fetch_assoc()["total"];

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Users | MovieHub Pro Admin</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {

            font-family: Arial, sans-serif;

            background:
                radial-gradient(circle at top right,
                    rgba(229, 9, 20, 0.12),
                    transparent 35%),
                #0d0d0d;

            color: white;

            min-height: 100vh;
        }


        /* =========================
   HEADER
========================= */

        .header {

            background: #181818;

            border-bottom: 1px solid #333;

            padding: 18px 35px;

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

            color: white;

            background: #292929;

            padding: 10px 18px;

            border-radius: 7px;

            transition: 0.3s;
        }

        .back-btn:hover {

            background: #e50914;
        }


        /* =========================
   CONTAINER
========================= */

        .container {

            width: 94%;

            max-width: 1400px;

            margin: 35px auto;
        }


        /* =========================
   TITLE
========================= */

        .page-title {

            margin-bottom: 25px;
        }

        .page-title h1 {

            font-size: 32px;

            margin-bottom: 8px;
        }

        .page-title p {

            color: #888;
        }


        /* =========================
   STATS
========================= */

        .stats {

            display: grid;

            grid-template-columns:
                repeat(4, 1fr);

            gap: 18px;

            margin-bottom: 25px;
        }

        .stat-card {

            background:
                linear-gradient(145deg,
                    #1c1c1c,
                    #141414);

            border: 1px solid #333;

            border-radius: 14px;

            padding: 22px;

            transition: 0.3s;
        }

        .stat-card:hover {

            transform: translateY(-3px);

            border-color: #555;
        }

        .stat-icon {

            font-size: 25px;

            margin-bottom: 12px;
        }

        .stat-title {

            color: #888;

            font-size: 13px;

            margin-bottom: 6px;
        }

        .stat-value {

            font-size: 27px;

            font-weight: bold;
        }


        /* =========================
   FILTER CARD
========================= */

        .filter-card {

            background: #181818;

            border: 1px solid #333;

            border-radius: 14px;

            padding: 20px;

            margin-bottom: 25px;
        }

        .filter-title {

            font-size: 18px;

            margin-bottom: 15px;
        }

        .filter-form {

            display: grid;

            grid-template-columns:
                2fr 1fr 1fr 1fr auto auto;

            gap: 12px;

            align-items: end;
        }

        .form-group label {

            display: block;

            color: #aaa;

            font-size: 12px;

            margin-bottom: 6px;
        }

        input,
        select {

            width: 100%;

            padding: 11px 12px;

            background: #0d0d0d;

            color: white;

            border: 1px solid #444;

            border-radius: 8px;

            outline: none;
        }

        input:focus,
        select:focus {

            border-color: #e50914;
        }

        .filter-btn {

            padding: 11px 18px;

            border: none;

            border-radius: 8px;

            background: #e50914;

            color: white;

            font-weight: bold;

            cursor: pointer;
        }

        .filter-btn:hover {

            background: #f6121d;
        }

        .clear-btn {

            padding: 11px 18px;

            border-radius: 8px;

            background: #292929;

            color: white;

            text-decoration: none;

            text-align: center;
        }

        .clear-btn:hover {

            background: #444;
        }


        /* =========================
   TABLE CARD
========================= */

        .table-card {

            background: #181818;

            border: 1px solid #333;

            border-radius: 14px;

            overflow: hidden;
        }

        .table-header {

            padding: 20px;

            border-bottom: 1px solid #333;

            display: flex;

            justify-content: space-between;

            align-items: center;
        }

        .table-header h2 {

            font-size: 19px;
        }

        .result-count {

            color: #888;

            font-size: 13px;
        }


        /* =========================
   TABLE
========================= */

        .table-wrapper {

            overflow-x: auto;
        }

        table {

            width: 100%;

            border-collapse: collapse;

            min-width: 1050px;
        }

        th {

            background: #111;

            color: #aaa;

            text-align: left;

            padding: 15px;

            font-size: 12px;

            text-transform: uppercase;
        }

        td {

            padding: 15px;

            border-top: 1px solid #292929;

            font-size: 13px;
        }

        tr:hover td {

            background: #202020;
        }


        /* =========================
   USER
========================= */

        .user-info {

            display: flex;

            align-items: center;

            gap: 12px;
        }

        .avatar {

            width: 38px;

            height: 38px;

            border-radius: 50%;

            background:
                linear-gradient(135deg,
                    #e50914,
                    #720009);

            display: flex;

            align-items: center;

            justify-content: center;

            font-weight: bold;

            font-size: 14px;
        }

        .user-name {

            font-weight: bold;

            margin-bottom: 3px;
        }

        .user-id {

            color: #777;

            font-size: 11px;
        }


        /* =========================
   ROLE
========================= */

        .role {

            display: inline-block;

            padding: 5px 10px;

            border-radius: 20px;

            background: rgba(229, 9, 20, 0.12);

            border: 1px solid rgba(229, 9, 20, 0.3);

            color: #ff6b6b;

            font-size: 11px;

            font-weight: bold;

            text-transform: uppercase;
        }


        /* =========================
   BOOKING
========================= */

        .booking-count {

            color: #ddd;

            font-weight: bold;
        }

        .money {

            color: #48e88b;

            font-weight: bold;
        }


        /* =========================
   EMPTY
========================= */

        .empty {

            text-align: center;

            padding: 60px;

            color: #777;
        }

        .empty-icon {

            font-size: 45px;

            margin-bottom: 12px;
        }


        /* =========================
   RESPONSIVE
========================= */

        @media(max-width: 1100px) {

            .stats {

                grid-template-columns:
                    repeat(2, 1fr);
            }

            .filter-form {

                grid-template-columns:
                    repeat(2, 1fr);
            }
        }

        @media(max-width: 650px) {

            .header {

                padding: 16px 18px;
            }

            .container {

                width: 92%;
            }

            .stats {

                grid-template-columns: 1fr;
            }

            .filter-form {

                grid-template-columns: 1fr;
            }

            .page-title h1 {

                font-size: 27px;
            }
        }
    </style>

</head>

<body>


    <header class="header">

        <div class="logo">

            Movie<span>Hub</span> Pro

        </div>

        <a href="admin-dashboard.php" class="back-btn">
            ← Dashboard
        </a>

    </header>


    <div class="container">


        <!-- TITLE -->

        <div class="page-title">

            <h1>👥 Users Management</h1>

            <p>
                View and analyze MovieHub Pro registered users.
            </p>

        </div>


        <!-- STATS -->

        <div class="stats">


            <div class="stat-card">

                <div class="stat-icon">
                    👥
                </div>

                <div class="stat-title">
                    Total Users
                </div>

                <div class="stat-value">
                    <?php echo $totalUsers; ?>
                </div>

            </div>


            <div class="stat-card">

                <div class="stat-icon">
                    🆕
                </div>

                <div class="stat-title">
                    New Users (7 Days)
                </div>

                <div class="stat-value">
                    <?php echo $newUsers; ?>
                </div>

            </div>


            <div class="stat-card">

                <div class="stat-icon">
                    🛡️
                </div>

                <div class="stat-title">
                    Admin Accounts
                </div>

                <div class="stat-value">
                    <?php echo $adminUsers; ?>
                </div>

            </div>


            <div class="stat-card">

                <div class="stat-icon">
                    🎟️
                </div>

                <div class="stat-title">
                    Total Bookings
                </div>

                <div class="stat-value">
                    <?php echo $totalBookings; ?>
                </div>

            </div>


        </div>


        <!-- FILTER -->

        <div class="filter-card">

            <div class="filter-title">
                🔎 Search & Filter Users
            </div>


            <form method="GET" class="filter-form">


                <div class="form-group">

                    <label>
                        Search
                    </label>

                    <input type="text" name="search" placeholder="Name, email or phone..." value="<?php
                    echo htmlspecialchars($search);
                    ?>">

                </div>


                <div class="form-group">

                    <label>
                        Role
                    </label>

                    <select name="role">

                        <option value="">
                            All Roles
                        </option>

                        <option value="user" <?php
                        echo ($role === "user")
                            ? "selected"
                            : "";
                        ?>>
                            User
                        </option>

                        <option value="admin" <?php
                        echo ($role === "admin")
                            ? "selected"
                            : "";
                        ?>>
                            Admin
                        </option>

                    </select>

                </div>


                <div class="form-group">

                    <label>
                        From Date
                    </label>

                    <input type="date" name="from_date" value="<?php
                    echo htmlspecialchars($from_date);
                    ?>">

                </div>


                <div class="form-group">

                    <label>
                        To Date
                    </label>

                    <input type="date" name="to_date" value="<?php
                    echo htmlspecialchars($to_date);
                    ?>">

                </div>


                <button type="submit" class="filter-btn">
                    🔎 Filter
                </button>


                <a href="users.php" class="clear-btn">
                    Clear
                </a>


            </form>

        </div>


        <!-- USERS TABLE -->

        <div class="table-card">


            <div class="table-header">

                <h2>
                    👤 Registered Users
                </h2>

                <div class="result-count">

                    Showing filtered results

                </div>

            </div>


            <div class="table-wrapper">


                <table>

                    <thead>

                        <tr>

                            <th>
                                User
                            </th>

                            <th>
                                Email
                            </th>

                            <th>
                                Phone
                            </th>

                            <th>
                                Role
                            </th>

                            <th>
                                Bookings
                            </th>

                            <th>
                                Total Spent
                            </th>

                            <th>
                                Joined
                            </th>

                        </tr>

                    </thead>


                    <tbody>


                        <?php if ($result->num_rows > 0): ?>


                            <?php while ($user = $result->fetch_assoc()): ?>


                                <tr>


                                    <td>

                                        <div class="user-info">

                                            <div class="avatar">

                                                <?php
                                                echo strtoupper(
                                                    substr(
                                                        $user["name"],
                                                        0,
                                                        1
                                                    )
                                                );
                                                ?>

                                            </div>

                                            <div>

                                                <div class="user-name">

                                                    <?php
                                                    echo htmlspecialchars(
                                                        $user["name"]
                                                    );
                                                    ?>

                                                </div>

                                                <div class="user-id">

                                                    ID:
                                                    <?php
                                                    echo $user["id"];
                                                    ?>

                                                </div>

                                            </div>

                                        </div>

                                    </td>


                                    <td>

                                        <?php
                                        echo htmlspecialchars(
                                            $user["email"]
                                        );
                                        ?>

                                    </td>


                                    <td>

                                        <?php

                                        echo !empty($user["phone"])
                                            ? htmlspecialchars($user["phone"])
                                            : "—";

                                        ?>

                                    </td>


                                    <td>

                                        <span class="role">

                                            <?php
                                            echo htmlspecialchars(
                                                $user["role"]
                                            );
                                            ?>

                                        </span>

                                    </td>


                                    <td>

                                        <span class="booking-count">

                                            🎟️
                                            <?php
                                            echo $user["booking_count"];
                                            ?>

                                        </span>

                                    </td>


                                    <td>

                                        <span class="money">

                                            ₹
                                            <?php
                                            echo number_format(
                                                (float) $user["total_spent"],
                                                2
                                            );
                                            ?>

                                        </span>

                                    </td>


                                    <td>

                                        <?php
                                        echo date(
                                            "d M Y",
                                            strtotime(
                                                $user["created_at"]
                                            )
                                        );
                                        ?>

                                    </td>


                                </tr>


                            <?php endwhile; ?>


                        <?php else: ?>


                            <tr>

                                <td colspan="7">

                                    <div class="empty">

                                        <div class="empty-icon">
                                            👤
                                        </div>

                                        No users found.

                                    </div>

                                </td>

                            </tr>


                        <?php endif; ?>


                    </tbody>

                </table>


            </div>

        </div>


    </div>


</body>

</html>

<?php

$stmt->close();

$conn->close();

?>