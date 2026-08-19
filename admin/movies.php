<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

/* =========================
   ADMIN SECURITY
========================= */

if (!isset($_SESSION["admin_id"])) {
    header("Location: ../login.php");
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
$status_filter = trim($_GET["status"] ?? "");
$genre_filter = trim($_GET["genre"] ?? "");
$rating_filter = trim($_GET["rating"] ?? "");


/* =========================
   BUILD MOVIE QUERY
========================= */

$where = [];
$params = [];
$types = "";

if ($search !== "") {

    $where[] = "(title LIKE ? OR genre LIKE ?)";

    $search_value = "%" . $search . "%";

    $params[] = $search_value;
    $params[] = $search_value;

    $types .= "ss";
}


if ($status_filter !== "") {

    $where[] = "status = ?";

    $params[] = $status_filter;

    $types .= "s";
}


if ($genre_filter !== "") {

    $where[] = "genre = ?";

    $params[] = $genre_filter;

    $types .= "s";
}


if ($rating_filter !== "") {

    $where[] = "rating >= ?";

    $params[] = (float)$rating_filter;

    $types .= "d";
}


$sql = "
    SELECT *
    FROM movies
";


if (!empty($where)) {

    $sql .= " WHERE " . implode(" AND ", $where);
}


$sql .= " ORDER BY created_at DESC";


$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Movie query failed: " . $conn->error);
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
   MOVIE STATISTICS
========================= */

$total_movies = 0;
$now_showing = 0;
$upcoming = 0;
$rating_sum = 0;


$stats_result = $conn->query("
    SELECT
        COUNT(*) AS total_movies,
        SUM(status = 'Now Showing') AS now_showing,
        SUM(status = 'Upcoming') AS upcoming,
        AVG(rating) AS average_rating
    FROM movies
");


if ($stats_result) {

    $stats = $stats_result->fetch_assoc();

    $total_movies = (int)$stats["total_movies"];

    $now_showing = (int)$stats["now_showing"];

    $upcoming = (int)$stats["upcoming"];

    $average_rating = (float)$stats["average_rating"];

} else {

    $average_rating = 0;
}


/* =========================
   MOST BOOKED MOVIE
========================= */

$popular_result = $conn->query("
    SELECT
        movie_name,
        COUNT(*) AS booking_count
    FROM bookings
    GROUP BY movie_name
    ORDER BY booking_count DESC
    LIMIT 1
");


$most_booked_movie = "No bookings";
$most_booked_count = 0;


if ($popular_result && $popular_result->num_rows > 0) {

    $popular = $popular_result->fetch_assoc();

    $most_booked_movie = $popular["movie_name"];

    $most_booked_count = (int)$popular["booking_count"];
}


/* =========================
   GENRE LIST
========================= */

$genre_result = $conn->query("
    SELECT DISTINCT genre
    FROM movies
    WHERE genre IS NOT NULL
    AND genre != ''
    ORDER BY genre ASC
");


/* =========================
   MOVIE REVENUE / BOOKINGS
========================= */

$analytics = [];

$analytics_result = $conn->query("
    SELECT
        movie_name,
        COUNT(*) AS booking_count,
        SUM(total_amount) AS revenue
    FROM bookings
    GROUP BY movie_name
");


if ($analytics_result) {

    while ($row = $analytics_result->fetch_assoc()) {

        $analytics[$row["movie_name"]] = [

            "booking_count" =>
                (int)$row["booking_count"],

            "revenue" =>
                (float)$row["revenue"]

        ];
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Movies | MovieHub Pro</title>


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

    font-family: Arial, sans-serif;

    background:

        radial-gradient(
            circle at top right,
            rgba(229,9,20,0.15),
            transparent 35%
        ),

        #0d0d0d;

    color: #fff;

    min-height: 100vh;
}


/* =========================
   HEADER
========================= */

.header {

    background:
        rgba(24,24,24,0.96);

    border-bottom:
        1px solid #333;

    padding:
        18px 35px;

    display: flex;

    justify-content:
        space-between;

    align-items:
        center;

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

    color: #fff;

    background: #292929;

    padding:
        10px 18px;

    border-radius: 8px;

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

    margin:
        35px auto;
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
        repeat(5, 1fr);

    gap: 18px;

    margin-bottom: 25px;
}


.stat-card {

    background:
        linear-gradient(
            145deg,
            #1c1c1c,
            #131313
        );

    border:
        1px solid #333;

    border-radius: 14px;

    padding: 20px;

    transition: 0.3s;
}


.stat-card:hover {

    transform:
        translateY(-3px);

    border-color: #555;
}


.stat-icon {

    font-size: 26px;

    margin-bottom: 10px;
}


.stat-card h3 {

    font-size: 25px;

    margin-bottom: 5px;
}


.stat-card p {

    color: #888;

    font-size: 13px;
}


/* =========================
   POPULAR MOVIE
========================= */

.popular {

    background:

        linear-gradient(
            135deg,
            rgba(229,9,20,0.16),
            #171717
        );

    border:
        1px solid #442020;

    border-radius: 14px;

    padding: 20px;

    margin-bottom: 25px;
}


.popular h2 {

    font-size: 19px;

    margin-bottom: 8px;
}


.popular strong {

    color: #ff525b;

    font-size: 18px;
}


/* =========================
   FILTER
========================= */

.filter-card {

    background: #171717;

    border:
        1px solid #333;

    border-radius: 14px;

    padding: 22px;

    margin-bottom: 25px;
}


.filter-card h2 {

    font-size: 19px;

    margin-bottom: 18px;
}


.filters {

    display: grid;

    grid-template-columns:
        1.5fr 1fr 1fr 1fr auto auto;

    gap: 12px;
}


input,
select {

    width: 100%;

    padding: 12px;

    background: #0d0d0d;

    border:
        1px solid #444;

    border-radius: 8px;

    color: white;

    outline: none;
}


input:focus,
select:focus {

    border-color:
        #e50914;
}


.filter-btn {

    border: none;

    background:
        #e50914;

    color: white;

    padding:
        12px 18px;

    border-radius: 8px;

    font-weight: bold;

    cursor: pointer;
}


.filter-btn:hover {

    background:
        #f6121d;
}


.reset-btn {

    text-decoration: none;

    background:
        #292929;

    color: white;

    padding:
        12px 18px;

    border-radius: 8px;

    display: flex;

    align-items:
        center;

    justify-content:
        center;
}


.reset-btn:hover {

    background: #444;
}


/* =========================
   MOVIE TABLE
========================= */

.table-card {

    background: #171717;

    border:
        1px solid #333;

    border-radius: 14px;

    padding: 20px;

    overflow-x: auto;
}


.table-header {

    display: flex;

    justify-content:
        space-between;

    align-items:
        center;

    margin-bottom: 18px;
}


.table-header h2 {

    font-size: 20px;
}


.result-count {

    color: #888;

    font-size: 13px;
}


table {

    width: 100%;

    border-collapse:
        collapse;

    min-width: 1200px;
}


thead {

    background: #222;
}


th {

    text-align: left;

    padding: 14px;

    color: #bbb;

    font-size: 13px;

    border-bottom:
        1px solid #333;
}


td {

    padding: 14px;

    border-bottom:
        1px solid #292929;

    font-size: 13px;

    vertical-align: middle;
}


tbody tr:hover {

    background: #1e1e1e;
}


/* =========================
   POSTER
========================= */

.poster {

    width: 55px;

    height: 75px;

    object-fit: cover;

    border-radius: 7px;

    border:
        1px solid #333;
}


.no-poster {

    width: 55px;

    height: 75px;

    background: #292929;

    border-radius: 7px;

    display: flex;

    align-items:
        center;

    justify-content:
        center;

    font-size: 20px;
}


/* =========================
   STATUS
========================= */

.status {

    display: inline-block;

    padding:
        6px 10px;

    border-radius:
        20px;

    font-size: 11px;

    font-weight: bold;
}


.status.now {

    color: #48e88b;

    background:
        rgba(0,180,80,0.15);
}


.status.upcoming {

    color: #5db7ff;

    background:
        rgba(40,120,255,0.15);
}


/* =========================
   RATING
========================= */

.rating {

    color: #ffd54a;

    font-weight: bold;
}


/* =========================
   ANALYTICS
========================= */

.analytics {

    display: flex;

    flex-direction: column;

    gap: 4px;
}


.analytics small {

    color: #888;
}


.revenue {

    color: #48e88b;

    font-weight: bold;
}


/* =========================
   DESCRIPTION
========================= */

.description {

    max-width: 250px;

    color: #999;

    line-height: 1.5;
}


/* =========================
   EMPTY
========================= */

.empty {

    text-align: center;

    padding: 55px;

    color: #777;
}


.empty-icon {

    font-size: 50px;

    margin-bottom: 10px;
}


/* =========================
   RESPONSIVE
========================= */

@media(max-width:1200px) {

    .stats {

        grid-template-columns:
            repeat(3,1fr);
    }

    .filters {

        grid-template-columns:
            repeat(3,1fr);
    }
}


@media(max-width:700px) {

    .header {

        padding:
            16px 18px;
    }

    .container {

        width: 92%;
    }

    .stats {

        grid-template-columns:
            1fr;
    }

    .filters {

        grid-template-columns:
            1fr;
    }

    .page-title h1 {

        font-size: 27px;
    }
}

</style>

</head>


<body>


<!-- =========================
     HEADER
========================= -->

<header class="header">

    <div class="logo">

        Movie<span>Hub</span> Pro

    </div>


    <a
        href="admin-dashboard.php"
        class="back-btn"
    >

        ← Dashboard

    </a>

</header>



<div class="container">


<!-- =========================
     TITLE
========================= -->

<div class="page-title">

    <h1>
        🎬 Movie Overview
    </h1>

    <p>
        Monitor your MovieHub Pro movie catalogue and performance.
    </p>

</div>



<!-- =========================
     STATISTICS
========================= -->

<div class="stats">


    <div class="stat-card">

        <div class="stat-icon">
            🎬
        </div>

        <h3>
            <?php echo $total_movies; ?>
        </h3>

        <p>
            Total Movies
        </p>

    </div>



    <div class="stat-card">

        <div class="stat-icon">
            🟢
        </div>

        <h3>
            <?php echo $now_showing; ?>
        </h3>

        <p>
            Now Showing
        </p>

    </div>



    <div class="stat-card">

        <div class="stat-icon">
            🔵
        </div>

        <h3>
            <?php echo $upcoming; ?>
        </h3>

        <p>
            Upcoming
        </p>

    </div>



    <div class="stat-card">

        <div class="stat-icon">
            ⭐
        </div>

        <h3>
            <?php echo number_format($average_rating, 1); ?>
        </h3>

        <p>
            Average Rating
        </p>

    </div>



    <div class="stat-card">

        <div class="stat-icon">
            🏆
        </div>

        <h3>
            <?php echo $most_booked_count; ?>
        </h3>

        <p>
            Top Movie Bookings
        </p>

    </div>


</div>



<!-- =========================
     MOST BOOKED
========================= -->

<div class="popular">

    <h2>
        🏆 Most Booked Movie
    </h2>

    <strong>
        <?php
        echo htmlspecialchars(
            $most_booked_movie
        );
        ?>
    </strong>

    <span>
        —
        <?php echo $most_booked_count; ?>
        booking(s)
    </span>

</div>



<!-- =========================
     FILTER
========================= -->

<div class="filter-card">

    <h2>
        🔎 Search & Filter Movies
    </h2>


    <form method="GET">

        <div class="filters">


            <!-- SEARCH -->

            <input
                type="text"
                name="search"
                placeholder="Search movie or genre..."
                value="<?php
                    echo htmlspecialchars($search);
                ?>"
            >



            <!-- STATUS -->

            <select name="status">

                <option value="">
                    All Status
                </option>

                <option
                    value="Now Showing"
                    <?php
                    echo
                    ($status_filter === "Now Showing")
                        ? "selected"
                        : "";
                    ?>
                >

                    Now Showing

                </option>


                <option
                    value="Upcoming"
                    <?php
                    echo
                    ($status_filter === "Upcoming")
                        ? "selected"
                        : "";
                    ?>
                >

                    Upcoming

                </option>

            </select>



            <!-- GENRE -->

            <select name="genre">

                <option value="">
                    All Genres
                </option>


                <?php
                while (
                    $genre =
                    $genre_result->fetch_assoc()
                ):
                ?>

                    <option
                        value="<?php
                        echo htmlspecialchars(
                            $genre["genre"]
                        );
                        ?>"
                        <?php
                        echo
                        ($genre_filter === $genre["genre"])
                            ? "selected"
                            : "";
                        ?>
                    >

                        <?php
                        echo htmlspecialchars(
                            $genre["genre"]
                        );
                        ?>

                    </option>

                <?php endwhile; ?>

            </select>



            <!-- RATING -->

            <select name="rating">

                <option value="">
                    Any Rating
                </option>

                <option
                    value="5"
                    <?php
                    echo
                    ($rating_filter === "5")
                        ? "selected"
                        : "";
                    ?>
                >
                    ⭐ 5+
                </option>

                <option
                    value="6"
                    <?php
                    echo
                    ($rating_filter === "6")
                        ? "selected"
                        : "";
                    ?>
                >
                    ⭐ 6+
                </option>

                <option
                    value="7"
                    <?php
                    echo
                    ($rating_filter === "7")
                        ? "selected"
                        : "";
                    ?>
                >
                    ⭐ 7+
                </option>

                <option
                    value="8"
                    <?php
                    echo
                    ($rating_filter === "8")
                        ? "selected"
                        : "";
                    ?>
                >
                    ⭐ 8+
                </option>

                <option
                    value="9"
                    <?php
                    echo
                    ($rating_filter === "9")
                        ? "selected"
                        : "";
                    ?>
                >
                    ⭐ 9+
                </option>

            </select>



            <!-- APPLY -->

            <button
                type="submit"
                class="filter-btn"
            >

                🔍 Filter

            </button>



            <!-- RESET -->

            <a
                href="movies.php"
                class="reset-btn"
            >

                🔄 Reset

            </a>


        </div>

    </form>

</div>



<!-- =========================
     MOVIE TABLE
========================= -->

<div class="table-card">


    <div class="table-header">

        <h2>
            📋 Movie Catalogue
        </h2>

        <span class="result-count">

            <?php
            echo $result->num_rows;
            ?>
            movie(s)

        </span>

    </div>



<?php if ($result->num_rows > 0): ?>


<table>


<thead>

<tr>

    <th>
        Poster
    </th>

    <th>
        Movie
    </th>

    <th>
        Genre
    </th>

    <th>
        Rating
    </th>

    <th>
        Duration
    </th>

    <th>
        Price
    </th>

    <th>
        Status
    </th>

    <th>
        Bookings
    </th>

    <th>
        Revenue
    </th>

    <th>
        Description
    </th>

</tr>

</thead>



<tbody>


<?php while (
    $movie =
    $result->fetch_assoc()
): ?>


<?php

$movie_title =
    $movie["title"];

$booking_count =
    $analytics[$movie_title]["booking_count"]
    ?? 0;

$movie_revenue =
    $analytics[$movie_title]["revenue"]
    ?? 0;

$status_class =
    ($movie["status"] === "Now Showing")
    ? "now"
    : "upcoming";

?>


<tr>


<!-- POSTER -->

<td>

<?php

$poster =
    trim($movie["poster"] ?? "");

if ($poster !== ""):

?>

<img
    src="../<?php
        echo htmlspecialchars($poster);
    ?>"
    class="poster"
    alt="Movie Poster"
    onerror="this.style.display='none';"
>

<?php else: ?>

<div class="no-poster">
    🎬
</div>

<?php endif; ?>

</td>



<!-- MOVIE -->

<td>

<strong>

<?php
echo htmlspecialchars(
    $movie["title"]
);
?>

</strong>

</td>



<!-- GENRE -->

<td>

<?php
echo htmlspecialchars(
    $movie["genre"]
);
?>

</td>



<!-- RATING -->

<td>

<span class="rating">

⭐
<?php
echo number_format(
    (float)$movie["rating"],
    1
);
?>

</span>

</td>



<!-- DURATION -->

<td>

<?php
echo htmlspecialchars(
    $movie["duration"]
);
?>

</td>



<!-- PRICE -->

<td>

<strong>

₹<?php
echo number_format(
    (float)$movie["price"],
    2
);
?>

</strong>

</td>



<!-- STATUS -->

<td>

<span
    class="status <?php
        echo $status_class;
    ?>"
>

<?php
echo htmlspecialchars(
    $movie["status"]
);
?>

</span>

</td>



<!-- BOOKINGS -->

<td>

<div class="analytics">

<strong>

🎟️
<?php
echo $booking_count;
?>

</strong>

<small>
bookings
</small>

</div>

</td>



<!-- REVENUE -->

<td>

<span class="revenue">

₹<?php
echo number_format(
    $movie_revenue,
    2
);
?>

</span>

</td>



<!-- DESCRIPTION -->

<td>

<div class="description">

<?php

$description =
    $movie["description"] ?? "";

if (strlen($description) > 100) {

    $description =
        substr(
            $description,
            0,
            100
        ) . "...";
}

echo htmlspecialchars(
    $description
);

?>

</div>

</td>


</tr>


<?php endwhile; ?>


</tbody>

</table>


<?php else: ?>


<div class="empty">

    <div class="empty-icon">
        🎬
    </div>

    <h3>
        No movies found
    </h3>

    <p>
        Try changing your search or filters.
    </p>

</div>


<?php endif; ?>


</div>


</div>


</body>

</html>


<?php

$stmt->close();

$conn->close();

?>