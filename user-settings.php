<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

/* =========================
   USER LOGIN CHECK
========================= */

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

/* =========================
   DATABASE CONNECTION
========================= */

require_once "database/db.php";

$userId = $_SESSION["user_id"];

$message = "";
$error = "";

/* =========================
   GET USER DATA
========================= */

$stmt = $conn->prepare("
    SELECT id, name, email, phone
    FROM users
    WHERE id = ?
    LIMIT 1
");

$stmt->bind_param("i", $userId);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    session_destroy();
    header("Location: login.php");
    exit();
}

$user = $result->fetch_assoc();

$stmt->close();


/* =========================
   PROFILE UPDATE
========================= */

if (isset($_POST["update_profile"])) {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);

    if (empty($name) || empty($email)) {

        $error = "Name and Email are required.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } else {

        /* Check duplicate email */

        $check = $conn->prepare("
            SELECT id
            FROM users
            WHERE email = ?
            AND id != ?
            LIMIT 1
        ");

        $check->bind_param("si", $email, $userId);
        $check->execute();

        $checkResult = $check->get_result();

        if ($checkResult->num_rows > 0) {

            $error = "This email is already registered.";

        } else {

            $update = $conn->prepare("
                UPDATE users
                SET name = ?, email = ?, phone = ?
                WHERE id = ?
            ");

            $update->bind_param(
                "sssi",
                $name,
                $email,
                $phone,
                $userId
            );

            if ($update->execute()) {

                $_SESSION["user_name"] = $name;
                $_SESSION["user_email"] = $email;

                $user["name"] = $name;
                $user["email"] = $email;
                $user["phone"] = $phone;

                $message = "Profile updated successfully!";

            } else {

                $error = "Unable to update profile.";
            }

            $update->close();
        }

        $check->close();
    }
}


/* =========================
   CHANGE PASSWORD
========================= */

if (isset($_POST["change_password"])) {

    $currentPassword = $_POST["current_password"];
    $newPassword = $_POST["new_password"];
    $confirmPassword = $_POST["confirm_password"];

    /* Get current password */

    $stmt = $conn->prepare("
        SELECT password
        FROM users
        WHERE id = ?
        LIMIT 1
    ");

    $stmt->bind_param("i", $userId);
    $stmt->execute();

    $passwordResult = $stmt->get_result();
    $passwordData = $passwordResult->fetch_assoc();

    $stmt->close();


    if (!password_verify($currentPassword, $passwordData["password"])) {

        $error = "Current password is incorrect.";

    } elseif (strlen($newPassword) < 6) {

        $error = "New password must contain at least 6 characters.";

    } elseif ($newPassword !== $confirmPassword) {

        $error = "New passwords do not match.";

    } else {

        $hashedPassword = password_hash(
            $newPassword,
            PASSWORD_DEFAULT
        );

        $updatePassword = $conn->prepare("
            UPDATE users
            SET password = ?
            WHERE id = ?
        ");

        $updatePassword->bind_param(
            "si",
            $hashedPassword,
            $userId
        );

        if ($updatePassword->execute()) {

            $message = "Password changed successfully!";

        } else {

            $error = "Unable to change password.";
        }

        $updatePassword->close();
    }
}


/* =========================
   DELETE ACCOUNT
========================= */

if (isset($_POST["delete_account"])) {

    $deletePassword = $_POST["delete_password"];

    $stmt = $conn->prepare("
        SELECT password
        FROM users
        WHERE id = ?
        LIMIT 1
    ");

    $stmt->bind_param("i", $userId);
    $stmt->execute();

    $deleteResult = $stmt->get_result();
    $deleteUser = $deleteResult->fetch_assoc();

    $stmt->close();


    if (
        !$deleteUser || !password_verify(
            $deletePassword,
            $deleteUser["password"]
        )
    ) {

        $error = "Incorrect password. Account was not deleted.";

    } else {

        $delete = $conn->prepare("
            DELETE FROM users
            WHERE id = ?
        ");

        $delete->bind_param("i", $userId);

        if ($delete->execute()) {

            session_unset();
            session_destroy();

            header("Location: index.php?account_deleted=1");
            exit();

        } else {

            $error = "Unable to delete your account.";
        }

        $delete->close();
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>User Settings | MovieHub Pro</title>

<link rel="preconnect"
      href="https://fonts.googleapis.com">

<link rel="preconnect"
      href="https://fonts.gstatic.com"
      crossorigin>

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


/* =========================
   BODY
========================= */

body {

    min-height: 100vh;

    font-family: 'Poppins', sans-serif;

    background:
        radial-gradient(
            circle at 10% 10%,
            rgba(229,9,20,0.20),
            transparent 30%
        ),

        radial-gradient(
            circle at 90% 90%,
            rgba(100,50,255,0.15),
            transparent 30%
        ),

        linear-gradient(
            135deg,
            #050505,
            #0b0b0b,
            #151515
        );

    color: #fff;

    padding: 40px 20px;

}


/* =========================
   CONTAINER
========================= */

.settings-container {

    width: 100%;

    max-width: 1100px;

    margin: auto;

}


/* =========================
   TOP HEADER
========================= */

.top-header {

    display: flex;

    justify-content: space-between;

    align-items: center;

    margin-bottom: 30px;

}


.brand {

    font-size: 28px;

    font-weight: 800;

}


.brand span {

    color: #e50914;

}


.back-home {

    color: #aaa;

    text-decoration: none;

    padding: 10px 18px;

    border: 1px solid #333;

    border-radius: 10px;

    transition: 0.3s;

}


.back-home:hover {

    color: #fff;

    border-color: #e50914;

    background: #e50914;

}


/* =========================
   TITLE
========================= */

.page-title {

    margin-bottom: 30px;

}


.page-title h1 {

    font-size: 34px;

    margin-bottom: 5px;

}


.page-title p {

    color: #888;

    font-size: 14px;

}


/* =========================
   ALERT
========================= */

.alert {

    padding: 14px 18px;

    border-radius: 10px;

    margin-bottom: 25px;

    font-size: 14px;

}


.success {

    background: rgba(0,200,100,0.12);

    border: 1px solid rgba(0,200,100,0.5);

    color: #65e6a1;

}


.danger-alert {

    background: rgba(229,9,20,0.12);

    border: 1px solid rgba(229,9,20,0.5);

    color: #ff7777;

}


/* =========================
   GRID
========================= */

.settings-grid {

    display: grid;

    grid-template-columns: 1fr 1fr;

    gap: 25px;

}


/* =========================
   CARD
========================= */

.settings-card {

    background:
        linear-gradient(
            145deg,
            rgba(35,35,35,0.95),
            rgba(15,15,15,0.98)
        );

    border: 1px solid #292929;

    border-radius: 18px;

    padding: 28px;

    box-shadow:
        0 20px 50px rgba(0,0,0,0.4);

    transition: 0.3s;

}


.settings-card:hover {

    border-color: #444;

    transform: translateY(-3px);

}


/* =========================
   CARD HEADER
========================= */

.card-header {

    display: flex;

    align-items: center;

    gap: 15px;

    margin-bottom: 25px;

}


.card-icon {

    width: 48px;

    height: 48px;

    display: flex;

    align-items: center;

    justify-content: center;

    border-radius: 12px;

    background: rgba(229,9,20,0.12);

    font-size: 23px;

}


.card-header h2 {

    font-size: 19px;

}


.card-header p {

    color: #777;

    font-size: 11px;

}


/* =========================
   INPUT
========================= */

.input-group {

    margin-bottom: 18px;

}


.input-group label {

    display: block;

    color: #bbb;

    font-size: 13px;

    margin-bottom: 7px;

}


.input-group input {

    width: 100%;

    padding: 13px 15px;

    border-radius: 10px;

    border: 1px solid #333;

    background: #090909;

    color: #fff;

    outline: none;

    font-family: inherit;

    transition: 0.3s;

}


.input-group input:focus {

    border-color: #e50914;

    box-shadow:
        0 0 0 3px rgba(229,9,20,0.10);

}


/* =========================
   BUTTON
========================= */

.btn {

    border: none;

    border-radius: 10px;

    padding: 12px 20px;

    font-family: inherit;

    font-weight: 600;

    cursor: pointer;

    transition: 0.3s;

}


.btn-red {

    background: #e50914;

    color: white;

}


.btn-red:hover {

    background: #b00610;

    transform: translateY(-2px);

    box-shadow:
        0 8px 20px rgba(229,9,20,0.25);

}


/* =========================
   SETTINGS ROW
========================= */

.setting-row {

    display: flex;

    justify-content: space-between;

    align-items: center;

    padding: 15px 0;

    border-bottom: 1px solid #292929;

}


.setting-row:last-child {

    border-bottom: none;

}


.setting-info strong {

    display: block;

    font-size: 14px;

}


.setting-info span {

    color: #777;

    font-size: 11px;

}


/* =========================
   SWITCH
========================= */

.switch {

    position: relative;

    width: 48px;

    height: 25px;

}


.switch input {

    display: none;

}


.slider {

    position: absolute;

    inset: 0;

    background: #333;

    border-radius: 30px;

    cursor: pointer;

    transition: 0.3s;

}


.slider:before {

    content: "";

    position: absolute;

    width: 19px;

    height: 19px;

    left: 3px;

    top: 3px;

    background: #fff;

    border-radius: 50%;

    transition: 0.3s;

}


.switch input:checked + .slider {

    background: #e50914;

}


.switch input:checked + .slider:before {

    transform: translateX(23px);

}


/* =========================
   GENRES
========================= */

.genres {

    display: flex;

    flex-wrap: wrap;

    gap: 9px;

    margin-top: 15px;

}


.genre {

    padding: 8px 14px;

    border: 1px solid #333;

    border-radius: 20px;

    color: #aaa;

    cursor: pointer;

    font-size: 12px;

    transition: 0.3s;

}


.genre:hover,
.genre.selected {

    background: #e50914;

    border-color: #e50914;

    color: white;

}


/* =========================
   DANGER ZONE
========================= */

.danger-card {

    border-color: rgba(229,9,20,0.25);

}


.danger-card h2 {

    color: #ff6666;

}


.delete-note {

    color: #888;

    font-size: 12px;

    margin-bottom: 18px;

    line-height: 1.7;

}


.delete-btn {

    background: transparent;

    color: #ff5c5c;

    border: 1px solid #8f2525;

}


.delete-btn:hover {

    background: #e50914;

    color: white;

    border-color: #e50914;

}


/* =========================
   FOOTER
========================= */

.footer {

    text-align: center;

    color: #555;

    font-size: 12px;

    margin-top: 35px;

}


/* =========================
   RESPONSIVE
========================= */

@media(max-width: 800px) {

    .settings-grid {

        grid-template-columns: 1fr;

    }

}


@media(max-width: 550px) {

    body {

        padding: 25px 15px;

    }

    .top-header {

        display: block;

    }

    .back-home {

        display: inline-block;

        margin-top: 15px;

    }

    .page-title h1 {

        font-size: 27px;

    }

    .settings-card {

        padding: 22px;

    }

}

</style>

</head>


<body>


<div class="settings-container">


    <!-- HEADER -->

    <div class="top-header">

        <div class="brand">

            Movie<span>Hub</span> Pro

        </div>


        <a href="index.php" class="back-home">

            ← Back to Home

        </a>

    </div>



    <!-- TITLE -->

    <div class="page-title">

        <h1>⚙️ Account Settings</h1>

        <p>
            Manage your profile, security and movie preferences.
        </p>

    </div>



    <!-- ALERT -->

    <?php if (!empty($message)): ?>

            <div class="alert success">

                ✅ <?php echo htmlspecialchars($message); ?>

            </div>

    <?php endif; ?>


    <?php if (!empty($error)): ?>

            <div class="alert danger-alert">

                ⚠️ <?php echo htmlspecialchars($error); ?>

            </div>

    <?php endif; ?>



    <div class="settings-grid">


        <!-- =========================
             PROFILE
        ========================= -->

        <div class="settings-card">

            <div class="card-header">

                <div class="card-icon">
                    👤
                </div>

                <div>

                    <h2>Profile Settings</h2>

                    <p>Update your personal information</p>

                </div>

            </div>


            <form method="POST">

                <div class="input-group">

                    <label>Name</label>

                    <input
                        type="text"
                        name="name"
                        value="<?php echo htmlspecialchars($user["name"]); ?>"
                        required
                    >

                </div>


                <div class="input-group">

                    <label>Email Address</label>

                    <input
                        type="email"
                        name="email"
                        value="<?php echo htmlspecialchars($user["email"]); ?>"
                        required
                    >

                </div>


                <div class="input-group">

                    <label>Phone Number</label>

                    <input
                        type="text"
                        name="phone"
                        value="<?php echo htmlspecialchars($user["phone"] ?? ""); ?>"
                        placeholder="Enter phone number"
                    >

                </div>


                <button
                    type="submit"
                    name="update_profile"
                    class="btn btn-red"
                >

                    💾 Save Changes

                </button>

            </form>

        </div>



        <!-- =========================
             PASSWORD
        ========================= -->

        <div class="settings-card">

            <div class="card-header">

                <div class="card-icon">
                    🔐
                </div>

                <div>

                    <h2>Security</h2>

                    <p>Change your account password</p>

                </div>

            </div>


            <form method="POST">

                <div class="input-group">

                    <label>Current Password</label>

                    <input
                        type="password"
                        name="current_password"
                        placeholder="Current password"
                        required
                    >

                </div>


                <div class="input-group">

                    <label>New Password</label>

                    <input
                        type="password"
                        name="new_password"
                        placeholder="Minimum 6 characters"
                        minlength="6"
                        required
                    >

                </div>


                <div class="input-group">

                    <label>Confirm New Password</label>

                    <input
                        type="password"
                        name="confirm_password"
                        placeholder="Confirm password"
                        required
                    >

                </div>


                <button
                    type="submit"
                    name="change_password"
                    class="btn btn-red"
                >

                    🔑 Change Password

                </button>

            </form>

        </div>



        <!-- =========================
             NOTIFICATIONS
        ========================= -->

        <div class="settings-card">

            <div class="card-header">

                <div class="card-icon">
                    🔔
                </div>

                <div>

                    <h2>Notifications</h2>

                    <p>Choose what notifications you receive</p>

                </div>

            </div>


            <div class="setting-row">

                <div class="setting-info">

                    <strong>Booking Updates</strong>

                    <span>Receive booking confirmation updates</span>

                </div>


                <label class="switch">

                    <input
                        type="checkbox"
                        id="bookingNotifications"
                        checked
                    >

                    <span class="slider"></span>

                </label>

            </div>


            <div class="setting-row">

                <div class="setting-info">

                    <strong>Movie Offers</strong>

                    <span>Get latest movie offers and discounts</span>

                </div>


                <label class="switch">

                    <input
                        type="checkbox"
                        id="offerNotifications"
                        checked
                    >

                    <span class="slider"></span>

                </label>

            </div>


            <div class="setting-row">

                <div class="setting-info">

                    <strong>New Movie Alerts</strong>

                    <span>Know when new movies are added</span>

                </div>


                <label class="switch">

                    <input
                        type="checkbox"
                        id="movieNotifications"
                        checked
                    >

                    <span class="slider"></span>

                </label>

            </div>

        </div>



        <!-- =========================
             MOVIE PREFERENCES
        ========================= -->

        <div class="settings-card">

            <div class="card-header">

                <div class="card-icon">
                    🎬
                </div>

                <div>

                    <h2>Movie Preferences</h2>

                    <p>Select your favourite genres</p>

                </div>

            </div>


            <div class="genres">

                <div class="genre" data-genre="Action">
                    Action
                </div>

                <div class="genre" data-genre="Comedy">
                    Comedy
                </div>

                <div class="genre" data-genre="Drama">
                    Drama
                </div>

                <div class="genre" data-genre="Horror">
                    Horror
                </div>

                <div class="genre" data-genre="Thriller">
                    Thriller
                </div>

                <div class="genre" data-genre="Romance">
                    Romance
                </div>

                <div class="genre" data-genre="Sci-Fi">
                    Sci-Fi
                </div>

                <div class="genre" data-genre="Animation">
                    Animation
                </div>

            </div>

        </div>



        <!-- =========================
             APPEARANCE
        ========================= -->

        <div class="settings-card">

            <div class="card-header">

                <div class="card-icon">
                    🌙
                </div>

                <div>

                    <h2>Appearance</h2>

                    <p>Customize your MovieHub experience</p>

                </div>

            </div>


            <div class="setting-row">

                <div class="setting-info">

                    <strong>Dark Mode</strong>

                    <span>Use dark cinema-style interface</span>

                </div>


                <label class="switch">

                    <input
                        type="checkbox"
                        id="darkMode"
                        checked
                    >

                    <span class="slider"></span>

                </label>

            </div>


            <div class="setting-row">

                <div class="setting-info">

                    <strong>Animations</strong>

                    <span>Enable interface animations</span>

                </div>


                <label class="switch">

                    <input
                        type="checkbox"
                        id="animations"
                        checked
                    >

                    <span class="slider"></span>

                </label>

            </div>

        </div>



        <!-- =========================
             DANGER ZONE
        ========================= -->

        <div class="settings-card danger-card">

            <div class="card-header">

                <div class="card-icon">
                    🗑️
                </div>

                <div>

                    <h2>Danger Zone</h2>

                    <p>Permanent account actions</p>

                </div>

            </div>


            <p class="delete-note">

                Deleting your account is permanent.
                Your profile will be removed from MovieHub Pro
                and you will be logged out automatically.

            </p>


            <form method="POST"
                  onsubmit="return confirmDelete();">

                <div class="input-group">

                    <label>
                        Enter your password to confirm
                    </label>

                    <input
                        type="password"
                        name="delete_password"
                        placeholder="Your password"
                        required
                    >

                </div>


                <button
                    type="submit"
                    name="delete_account"
                    class="btn delete-btn"
                >

                    🗑️ Delete My Account

                </button>

            </form>

        </div>


    </div>


    <div class="footer">

        © 2026 MovieHub Pro • Your Cinema Universe 🎬

    </div>


</div>



<script>

/* =========================
   NOTIFICATION SETTINGS
========================= */

const notificationIds = [
    "bookingNotifications",
    "offerNotifications",
    "movieNotifications"
];


notificationIds.forEach(function(id) {

    const element = document.getElementById(id);

    const saved = localStorage.getItem(id);

    if (saved !== null) {

        element.checked = saved === "true";

    }

    element.addEventListener("change", function() {

        localStorage.setItem(
            id,
            this.checked
        );

    });

});


/* =========================
   APPEARANCE
========================= */

const darkMode =
    document.getElementById("darkMode");

const animations =
    document.getElementById("animations");


const savedDarkMode =
    localStorage.getItem("darkMode");


if (savedDarkMode !== null) {

    darkMode.checked =
        savedDarkMode === "true";

}


darkMode.addEventListener("change", function() {

    localStorage.setItem(
        "darkMode",
        this.checked
    );

    if (!this.checked) {

        document.body.style.background =
            "#f4f4f4";

        document.body.style.color =
            "#111";

    } else {

        document.body.style.background =
            "#080808";

        document.body.style.color =
            "#fff";

    }

});


/* =========================
   ANIMATIONS
========================= */

const savedAnimations =
    localStorage.getItem("animations");


if (savedAnimations !== null) {

    animations.checked =
        savedAnimations === "true";

}


animations.addEventListener("change", function() {

    localStorage.setItem(
        "animations",
        this.checked
    );

    if (!this.checked) {

        document.body.style.setProperty(
            "--animation-speed",
            "0s"
        );

    } else {

        document.body.style.setProperty(
            "--animation-speed",
            "0.3s"
        );

    }

});


/* =========================
   GENRE PREFERENCES
========================= */

const genres =
    document.querySelectorAll(".genre");


let savedGenres =
    JSON.parse(
        localStorage.getItem("movieGenres") || "[]"
    );


genres.forEach(function(genre) {

    const genreName =
        genre.dataset.genre;

    if (savedGenres.includes(genreName)) {

        genre.classList.add("selected");

    }


    genre.addEventListener("click", function() {

        this.classList.toggle("selected");

        let selectedGenres = [];

        document
            .querySelectorAll(".genre.selected")
            .forEach(function(item) {

                selectedGenres.push(
                    item.dataset.genre
                );

            });

        localStorage.setItem(
            "movieGenres",
            JSON.stringify(selectedGenres)
        );

    });

});


/* =========================
   DELETE CONFIRMATION
========================= */

function confirmDelete() {

    return confirm(
        "Are you sure you want to permanently delete your MovieHub account?"
    );

}

</script>


</body>

</html>