<?php

session_start();

header('Content-Type: application/json');

require_once 'database/db.php';


/* =========================
   CHECK LOGIN
========================= */

if (!isset($_SESSION['user_id'])) {

    echo json_encode([
        "success" => false,
        "message" => "Please login first"
    ]);

    exit;
}

$user_id = $_SESSION['user_id'];


/* =========================
   ACTION
========================= */

$action = $_POST['action'] ?? '';


/* =====================================================
   ADD / REMOVE FAVORITE
===================================================== */

if ($action === 'toggle') {

    $movie_key = $_POST['movie_key'] ?? '';

    if ($movie_key === '') {

        echo json_encode([
            "success" => false,
            "message" => "Movie not found"
        ]);

        exit;
    }


    /* =========================
       CHECK ALREADY EXISTS
    ========================= */

    $check = $conn->prepare("
        SELECT id
        FROM wishlist
        WHERE user_id = ?
        AND movie_key = ?
    ");
    $movie_key = (int) $movie_key;

    $check->bind_param(
        "ii",
        $user_id,
        $movie_key
    );

    $check->execute();

    $result = $check->get_result();


    /* =========================
       REMOVE FAVORITE
    ========================= */

    if ($result->num_rows > 0) {

        $row = $result->fetch_assoc();

        $delete = $conn->prepare("
            DELETE FROM wishlist
            WHERE id = ?
            AND user_id = ?
        ");

        $delete->bind_param(
            "ii",
            $row['id'],
            $user_id
        );

        if ($delete->execute()) {

            echo json_encode([
                "success" => true,
                "favorite" => false,
                "message" => "Removed from wishlist"
            ]);

        } else {

            echo json_encode([
                "success" => false,
                "message" => "Unable to remove wishlist"
            ]);
        }

        exit;
    }


    /* =========================
       ADD FAVORITE
    ========================= */

    $insert = $conn->prepare("
        INSERT INTO wishlist
        (user_id, movie_key)
        VALUES (?, ?)
    ");

    $insert->bind_param(
        "ii",
        $user_id,
        $movie_key
    );

    if ($insert->execute()) {

        echo json_encode([
            "success" => true,
            "favorite" => true,
            "message" => "Added to wishlist"
        ]);

    } else {

        echo json_encode([
            "success" => false,
            "message" => "Unable to add wishlist"
        ]);
    }

    exit;
}


/* =====================================================
   GET CURRENT USER WISHLIST
===================================================== */

if ($action === 'get') {

    $favorites = [];


    /*
       wishlist.movie_key contains movies.id
       So join wishlist with movies table
    */

    $stmt = $conn->prepare("
        SELECT
            w.movie_key,
            m.id,
            m.title,
            m.genre,
            m.rating,
            m.duration,
            m.price,
            m.description,
            m.poster,
            m.trailer,
            m.status

        FROM wishlist w

        INNER JOIN movies m
            ON CAST(w.movie_key AS UNSIGNED) = m.id

        WHERE w.user_id = ?

        ORDER BY w.created_at DESC
    ");

    $stmt->bind_param(
        "i",
        $user_id
    );

    $stmt->execute();

    $result = $stmt->get_result();


    while ($row = $result->fetch_assoc()) {

        $favorites[] = $row;
    }


    echo json_encode([
        "success" => true,
        "favorites" => $favorites
    ]);

    exit;
}


/* =========================
   INVALID ACTION
========================= */

echo json_encode([
    "success" => false,
    "message" => "Invalid action"
]);

?>