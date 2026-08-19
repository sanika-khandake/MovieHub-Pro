<?php
include 'database/db.php';

$result = $conn->query("
    SELECT *
    FROM movies
    WHERE status = 'Now Showing'
    ORDER BY id DESC
");

if (!$result) {
    die("Movies Query Failed: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Movies | MovieHub Pro</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link rel="stylesheet" href="assets/style.css">
    <style>
        /* =========================================================
   🎬 MOVIEHUB PRO - FINAL CINEMATIC MOVIE PAGE
========================================================= */

        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');


        /* =========================================================
   GLOBAL
========================================================= */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            min-height: 100vh;

            color: #fff;

            background:
                radial-gradient(circle at 50% -15%,
                    rgba(229, 9, 20, 0.16),
                    transparent 40%),
                linear-gradient(180deg,
                    #090909 0%,
                    #050505 50%,
                    #000 100%);

            overflow-x: hidden;
        }


        /* =========================================================
   SCROLLBAR
========================================================= */

        ::-webkit-scrollbar {
            width: 7px;
        }

        ::-webkit-scrollbar-track {
            background: #050505;
        }

        ::-webkit-scrollbar-thumb {
            background: #e50914;
            border-radius: 20px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #ff1b25;
        }


        /* =========================================================
   🔎 SEARCH
========================================================= */

        .search-box {
            width: 92%;

            margin: 30px auto 15px;

            display: flex;

            justify-content: flex-end;

            align-items: center;

            gap: 10px;
        }


        /* SEARCH ICON */

        .search-icon {
            width: 45px;
            height: 45px;

            display: flex;

            align-items: center;
            justify-content: center;

            border-radius: 50%;

            color: #ddd;

            font-size: 21px;

            cursor: pointer;

            background:
                rgba(255, 255, 255, 0.05);

            border:
                1px solid rgba(255, 255, 255, 0.15);

            transition: .3s ease;
        }

        .search-icon:hover {
            color: white;

            background: #e50914;

            border-color: #e50914;

            transform: scale(1.1);

            box-shadow:
                0 0 22px rgba(229, 9, 20, .5);
        }


        /* SEARCH INPUT */

        .search-box input {
            width: 0;

            height: 45px;

            opacity: 0;

            padding: 0;

            margin-left: 0;

            outline: none;

            border-radius: 25px;

            border:
                1px solid transparent;

            background:
                rgba(15, 15, 15, .95);

            color: white;

            font-size: 13px;

            transition:
                width .45s ease,
                opacity .35s ease,
                border-color .3s ease;

            box-shadow:
                inset 0 0 15px rgba(255, 255, 255, .02);
        }

        .search-box input::placeholder {
            color: #777;
        }

        .search-box input:focus {
            border-color: #e50914;

            box-shadow:
                0 0 18px rgba(229, 9, 20, .18);
        }


        /* SEARCH OPEN */

        .search-box.active input {
            width: 240px;

            opacity: 1;

            padding:
                8px 17px;

            margin-left: 5px;
        }


        /* =========================================================
   🎬 PAGE TITLE
========================================================= */

        h1 {
            text-align: center;

            margin: 28px 0 42px;

            font-size: 42px;

            font-weight: 800;

            letter-spacing: 5px;

            text-transform: uppercase;

            color: #fff;

            text-shadow:
                0 4px 20px rgba(0, 0, 0, .8);
        }


        /* RED LINE */

        h1::after {
            content: "";

            display: block;

            width: 90px;

            height: 3px;

            margin:
                12px auto 0;

            border-radius: 10px;

            background:
                linear-gradient(90deg,
                    transparent,
                    #e50914,
                    transparent);

            box-shadow:
                0 0 15px #e50914;
        }


        /* =========================================================
   🎭 GENRE FILTER
========================================================= */

        .movie-filter {
            width: 92%;

            margin:
                0 auto 35px;

            display: flex;

            justify-content: flex-end;

            align-items: center;
        }


        /* SELECT */

        #genreFilter {
            min-width: 190px;

            height: 44px;

            padding:
                0 18px;

            color: #eee;

            background: #101010;

            border:
                1px solid #3a3a3a;

            border-radius: 5px;

            outline: none;

            cursor: pointer;

            font-size: 13px;

            transition: .3s ease;
        }

        #genreFilter:hover,
        #genreFilter:focus {

            border-color: #e50914;

            box-shadow:
                0 0 18px rgba(229, 9, 20, .18);
        }

        #genreFilter option {
            background: #111;

            color: white;
        }


        /* =========================================================
   🎞️ MOVIE GRID
========================================================= */

        .movies-container {
            width: 92%;

            margin: auto;

            display: grid;

            grid-template-columns:
                repeat(4, minmax(0, 1fr));

            gap: 26px;

            padding-bottom: 70px;
        }


        /* =========================================================
   🎬 MOVIE CARD
========================================================= */

        .movie-card {
            position: relative;

            overflow: hidden;

            padding: 0;

            height: auto;

            background:
                linear-gradient(145deg,
                    #161616,
                    #090909);

            border:
                1px solid rgba(255, 255, 255, .08);

            border-radius: 12px;

            box-shadow:
                0 10px 30px rgba(0, 0, 0, .65);

            transition:
                transform .4s ease,
                box-shadow .4s ease,
                border-color .4s ease;
        }


        /* CARD HOVER */

        .movie-card:hover {

            transform:
                translateY(-9px);

            border-color:
                rgba(229, 9, 20, .7);

            box-shadow:
                0 20px 45px rgba(0, 0, 0, .9),
                0 0 25px rgba(229, 9, 20, .22);
        }


        /* =========================================================
   🖼️ MOVIE IMAGE
========================================================= */

        .movie-card img {

            width: 100%;

            height: 390px;

            display: block;

            object-fit: cover;

            object-position: center;

            border-radius:
                12px 12px 0 0;

            filter:
                brightness(.96) contrast(1.03) saturate(1.04);

            transition:
                transform .55s ease,
                filter .55s ease;
        }


        /* IMAGE HOVER */

        .movie-card:hover img {

            transform:
                scale(1.035);

            filter:
                brightness(.78) contrast(1.06) saturate(1.04);
        }


        /* =========================================================
   🌑 IMAGE GRADIENT
========================================================= */

        .movie-card::after {

            content: "";

            position: absolute;

            top: 0;
            left: 0;

            width: 100%;

            height: 55%;

            pointer-events: none;

            background:
                linear-gradient(to bottom,
                    rgba(0, 0, 0, .35),
                    transparent);

            z-index: 2;
        }


        /* =========================================================
   ❤️ FAVORITE BUTTON
========================================================= */

        .fav-btn {

            position: absolute;

            top: 15px;

            right: 15px;

            width: 44px;

            height: 44px;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 50%;

            border:
                1px solid rgba(255, 255, 255, .25);

            background:
                rgba(0, 0, 0, .55);

            backdrop-filter:
                blur(8px);

            color: white;

            font-size: 20px;

            cursor: pointer;

            z-index: 10;

            transition: .3s ease;
        }


        /* FAVORITE HOVER */

        .fav-btn:hover {

            background: #e50914;

            border-color: #e50914;

            transform:
                scale(1.12);

            box-shadow:
                0 0 20px rgba(229, 9, 20, .65);
        }


        /* ACTIVE */

        .fav-btn.active {

            background: #e50914;

            border-color: #e50914;

            box-shadow:
                0 0 18px rgba(229, 9, 20, .65);
        }


        /* =========================================================
   🎭 MOVIE TITLE
========================================================= */

        .movie-card h2 {

            position: static !important;

            margin:
                16px 16px 6px;

            color: #fff;

            font-size: 20px;

            font-weight: 700;

            line-height: 1.3;

            white-space: nowrap;

            overflow: hidden;

            text-overflow: ellipsis;

            text-shadow:
                0 2px 8px rgba(0, 0, 0, .8);

            transition: .3s ease;
        }


        .movie-card:hover h2 {

            color: #ff2631;
        }


        /* =========================================================
   🎬 MOVIE INFO
========================================================= */

        .movie-card p {

            position: static !important;

            margin:
                5px 16px;

            color: #aaa;

            font-size: 13px;

            line-height: 1.5;

            white-space: nowrap;

            overflow: hidden;

            text-overflow: ellipsis;
        }


        /* =========================================================
   ⭐ RATING
========================================================= */

        .movie-card .rating {

            position: static !important;

            display: inline-block;

            width: fit-content;

            margin:
                5px 16px;

            padding:
                4px 9px;

            border-radius: 20px;

            color: #ffc107;

            background:
                rgba(255, 193, 7, .08);

            border:
                1px solid rgba(255, 193, 7, .25);

            font-size: 12px;

            font-weight: 600;
        }


        /* =========================================================
   🎟️ BUTTONS
========================================================= */

        .buttons {

            position: static !important;

            display: flex;

            gap: 9px;

            margin:
                14px 16px 18px;

            opacity: 1 !important;

            transform: none !important;
        }


        /* BUTTON */

        .buttons a {

            flex: 1;

            padding:
                10px 7px;

            text-align: center;

            text-decoration: none;

            color: white;

            font-size: 12px;

            font-weight: 600;

            border-radius: 7px;

            background:
                linear-gradient(135deg,
                    #e50914,
                    #b20710);

            border:
                1px solid #e50914;

            transition: .3s ease;
        }


        /* BUTTON HOVER */

        .buttons a:hover {

            transform:
                translateY(-2px);

            background:
                linear-gradient(135deg,
                    #ff1c27,
                    #e50914);

            box-shadow:
                0 6px 18px rgba(229, 9, 20, .4);
        }


        /* =========================================================
   VIEW DETAILS
========================================================= */

        .details-btn {

            background:
                #242424 !important;

            border:
                1px solid #444 !important;

            color: #ddd !important;
        }


        .details-btn:hover {

            background:
                #333 !important;

            border-color:
                #666 !important;

            color: white !important;
        }


        /* =========================================================
   ✨ CINEMATIC SHINE
========================================================= */

        .movie-card .shine {

            position: absolute;

            top: 0;

            left: -120%;

            width: 60%;

            height: 100%;

            background:
                linear-gradient(90deg,
                    transparent,
                    rgba(255, 255, 255, .12),
                    transparent);

            transform:
                skewX(-20deg);

            transition:
                left .8s ease;

            pointer-events: none;

            z-index: 8;
        }


        .movie-card:hover .shine {

            left: 130%;
        }


        /* =========================================================
   ❌ NO MOVIES
========================================================= */

        .no-movies {

            display: none;

            text-align: center;

            margin: 50px;

            color: #777;

            font-size: 17px;
        }


        /* =========================================================
   💻 TABLET
========================================================= */

        @media(max-width:1100px) {

            .movies-container {

                grid-template-columns:
                    repeat(3, 1fr);

                gap: 22px;
            }

            .movie-card img {

                height: 370px;
            }
        }


        /* =========================================================
   📱 SMALL TABLET
========================================================= */

        @media(max-width:800px) {

            h1 {

                font-size: 35px;

                letter-spacing: 4px;
            }

            .movies-container {

                grid-template-columns:
                    repeat(2, 1fr);

                gap: 20px;
            }

            .movie-card img {

                height: 390px;
            }
        }


        /* =========================================================
   📱 MOBILE
========================================================= */

        @media(max-width:600px) {

            .search-box {

                width: 90%;
            }

            .search-box.active input {

                width: 190px;
            }

            h1 {

                font-size: 28px;

                letter-spacing: 3px;

                margin:
                    25px 0 35px;
            }

            .movie-filter {

                width: 90%;

                justify-content: center;
            }

            #genreFilter {

                width: 100%;

                max-width: 300px;
            }

            .movies-container {

                width: 90%;

                grid-template-columns: 1fr;

                gap: 25px;
            }

            .movie-card img {

                height: 430px;
            }

            .movie-card h2 {

                font-size: 21px;
            }

            .buttons a {

                font-size: 12px;

                padding:
                    11px 6px;
            }
        }


        /* =========================================================
   📱 SMALL PHONE
========================================================= */

        @media(max-width:380px) {

            .search-box.active input {

                width: 160px;
            }

            .movie-card img {

                height: 400px;
            }

            .buttons {

                gap: 6px;
            }

            .buttons a {

                font-size: 11px;
            }
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 11px 22px;
            margin: 20px;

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

    <div><button onclick="history.back()" class="back-btn">← Back</button></div>

    <!-- =========================
         SEARCH
    ========================= -->

    <div class="search-box">

        <span class="search-icon" onclick="toggleSearch()">
            <i class="fa-solid fa-magnifying-glass"></i>
        </span>

        <input type="text" id="searchMovie" placeholder="Search movie...">

    </div>


    <!-- =========================
         GENRE FILTER
    ========================= -->

    <div class="movie-filter">

        <select id="genreFilter">

            <option value="all">
                🎭 All Genres
            </option>

            <option value="Action">
                Action
            </option>

            <option value="Drama">
                Drama
            </option>

            <option value="Comedy">
                Comedy
            </option>

            <option value="Thriller">
                Thriller
            </option>

            <option value="Sci-Fi">
                Sci-Fi
            </option>

        </select>

    </div>


    <!-- =========================
         TITLE
    ========================= -->

    <h1>
        🎬 Now Showing Movies
    </h1>


    <!-- =========================
         MOVIES
    ========================= -->

    <div class="movies-container" id="movies">

        <?php if ($result->num_rows > 0): ?>

            <?php while ($movie = $result->fetch_assoc()): ?>

                <div class="movie-card" data-genre="<?php echo htmlspecialchars($movie['genre']); ?>"
                    data-title="<?php echo strtolower(htmlspecialchars($movie['title'])); ?>">

                    <!-- POSTER -->

                    <img src="<?php echo htmlspecialchars($movie['poster']); ?>"
                        alt="<?php echo htmlspecialchars($movie['title']); ?>">


                    <!-- FAVORITE -->

                    <button class="fav-btn" data-movie-id="<?php echo (int) $movie['id']; ?>" onclick="toggleWishlist(this)">
                        🤍
                    </button>


                    <!-- TITLE -->

                    <h2>
                        <?php echo htmlspecialchars($movie['title']); ?>
                    </h2>


                    <!-- RATING -->

                    <p>
                        ⭐ Rating :
                        <?php echo htmlspecialchars($movie['rating']); ?>/10
                    </p>


                    <!-- GENRE -->

                    <p>
                        🎭 Genre :
                        <?php echo htmlspecialchars($movie['genre']); ?>
                    </p>


                    <!-- PRICE -->

                    <p>
                        💰 Price : ₹
                        <?php echo htmlspecialchars($movie['price']); ?>
                    </p>


                    <div class="buttons">

                        <?php if (!empty($_GET['theatre'])): ?>

                            <!-- THEATRE FIRST → MOVIE → SEAT -->

                            <a
                                href="seat-selection.php?movie=<?php echo urlencode($movie['title']); ?>&theatre=<?php echo urlencode($_GET['theatre']); ?>">
                                Book Now
                            </a>

                        <?php else: ?>

                            <!-- MOVIE FIRST → THEATRE → SEAT -->

                            <a href="theatre.php?movie=<?php echo urlencode($movie['title']); ?>">
                                Book Now
                            </a>

                        <?php endif; ?>


                        <a class="details-btn" href="movies-details.php?id=<?php echo (int) $movie['id']; ?>">
                            View Details
                        </a>

                    </div>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <div class="no-movies" style="display:block;">
                No movies found 😔
            </div>

        <?php endif; ?>

    </div>


    <div class="no-movies" id="noMovies">
        No movies found 😔
    </div>


    <!-- MAIN SCRIPT -->

    <script src="assets/script.js"></script>


    <!-- =========================
         SEARCH / FILTER / FAVORITE
    ========================= -->

    <script>

        /* =========================
           SEARCH
        ========================= */

        const searchInput =
            document.getElementById("searchMovie");


        searchInput.addEventListener("keyup", function () {

            filterMovies();

        });


        /* =========================
           GENRE FILTER
        ========================= */

        const genreFilter =
            document.getElementById("genreFilter");


        genreFilter.addEventListener("change", function () {

            filterMovies();

        });


        /* =========================
           SEARCH + GENRE
        ========================= */

        function filterMovies() {

            let searchValue =
                searchInput.value.toLowerCase().trim();


            let genreValue =
                genreFilter.value;


            let cards =
                document.querySelectorAll(".movie-card");


            let found = 0;


            cards.forEach(function (card) {

                let title =
                    card.dataset.title;

                let genre =
                    card.dataset.genre;


                let searchMatch =
                    title.includes(searchValue);


                let genreMatch =
                    genreValue === "all" ||
                    genre.toLowerCase().includes(
                        genreValue.toLowerCase()
                    );


                if (searchMatch && genreMatch) {

                    card.style.display = "block";

                    found++;

                } else {

                    card.style.display = "none";

                }

            });


            document.getElementById("noMovies").style.display =
                found === 0 ? "block" : "none";

        }


        /* =========================
           SEARCH OPEN / CLOSE
        ========================= */

        function toggleSearch() {

            const searchBox =
                document.querySelector(".search-box");


            searchBox.classList.toggle("active");


            if (searchBox.classList.contains("active")) {

                document
                    .getElementById("searchMovie")
                    .focus();

            }

        }
        function toggleWishlist(button) {

            const movieId = button.getAttribute("data-movie-id");

            if (!movieId) {
                alert("Movie ID not found");
                return;
            }

            fetch("wishlist-api.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/x-www-form-urlencoded"
                },
                body: "action=toggle&movie_key=" + encodeURIComponent(movieId)
            })
                .then(response => response.json())
                .then(data => {

                    if (data.success) {

                        if (data.favorite) {
                            button.innerHTML = "❤️";
                            button.classList.add("active");
                        } else {
                            button.innerHTML = "🤍";
                            button.classList.remove("active");
                        }

                    } else {

                        alert(data.message);

                    }

                })
                .catch(error => {

                    console.error("Wishlist Error:", error);
                    alert("Something went wrong");

                });
        }


        /* =========================================
           LOAD USER WISHLIST FROM DATABASE
        ========================================= */

        function loadWishlistStatus() {

            fetch("wishlist-api.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/x-www-form-urlencoded"
                },
                body: "action=get"
            })
                .then(response => response.json())
                .then(data => {

                    if (!data.success) {
                        return;
                    }

                    const favorites = data.favorites || [];

                    document.querySelectorAll(".fav-btn").forEach(button => {

                        const movieId =
                            String(button.getAttribute("data-movie-id"));

                        const found = favorites.some(movie =>
                            String(movie.movie_key) === movieId
                        );

                        if (found) {

                            button.innerHTML = "❤️";
                            button.classList.add("active");

                        } else {

                            button.innerHTML = "🤍";
                            button.classList.remove("active");

                        }

                    });

                })
                .catch(error => {

                    console.error("Wishlist Load Error:", error);

                });
        }


        /* LOAD DATABASE WISHLIST */
        loadWishlistStatus();

    </script>
    <script>
        function toggleWishlist(button) {

            const movieId = button.getAttribute("data-movie-id");

            if (!movieId) {
                alert("Movie ID not found");
                return;
            }

            fetch("wishlist-api.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/x-www-form-urlencoded"
                },
                body: "action=toggle&movie_key=" + encodeURIComponent(movieId)
            })
                .then(response => response.json())
                .then(data => {

                    if (data.success) {

                        alert(data.message);

                        if (data.favorite) {
                            button.innerHTML = "💖 Added";
                            button.classList.add("active");
                        } else {
                            button.innerHTML = "❤️ Wishlist";
                            button.classList.remove("active");
                        }

                    } else {

                        alert(data.message);

                    }

                })
                .catch(error => {
                    console.error("Wishlist Error:", error);
                    alert("Something went wrong");
                });
        }
    </script>


    <?php include 'includes/footer.php'; ?>


</body>

</html>