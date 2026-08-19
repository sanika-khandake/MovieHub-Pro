<?php

$movie = $_GET['movie'] ?? '';
$theatre = $_GET['theatre'] ?? '';

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Select Seats | MovieHub Pro</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {

            background: #0b0b0b;
            background-image:
                linear-gradient(rgba(0, 0, 0, .9), rgba(0, 0, 0, .95)),
                url("images/poster.jpg");

            background-size: cover;
            background-position: center;
            color: white;

        }

        .container {

            width: 90%;
            max-width: 800px;
            margin: auto;
            padding: 30px;

        }

        h1 {

            text-align: center;
            font-size: 30px;
            color: #e50914;
            margin-bottom: 30px;

        }

        .top-box {

            display: flex;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 30px;

        }

        .box {

            flex: 1;
            min-width: 200px;
            background: #181818;
            padding: 30px;
            border-radius: 13px;
            box-shadow: 0 0 20px rgba(249, 49, 49, 0.25);

        }

        .box h3 {

            color: #ff4444;
            margin-bottom: 10px;

        }

        .box input,
        .box select {

            width: 100%;
            padding: 12px;
            border: none;
            outline: none;
            border-radius: 10px;
            font-size: 16px;

        }

        .screen {

            width: 90%;
            height: 6px;
            margin: 40px auto;
            background: white;
            border-radius: 100%;
            box-shadow: 0 0 35px white;

        }

        .legend {

            display: flex;
            justify-content: center;
            gap: 40px;
            margin-bottom: 30px;
            flex-wrap: wrap;

        }

        .legend div {

            display: flex;
            align-items: center;
            gap: 8px;

        }

        .color {

            width: 20px;
            height: 20px;
            border-radius: 5px;

        }

        .available {

            background: #444;

        }

        .selected {

            background: #00c853;

        }

        .booked {

            background: #e50914;

        }

        .section-title {

            margin: 30px 0 15px;
            color: #ffc107;
            font-size: 24px;

        }

        .seat-area {

            display: grid;
            grid-template-columns: repeat(10, 1fr);
            gap: 12px;
            margin-bottom: 35px;

        }

        /* ---------- SEATS ---------- */

        .seat {

            height: 48px;

            background: #3b3b3b;

            border-radius: 12px 12px 8px 8px;

            display: flex;

            justify-content: center;

            align-items: center;

            cursor: pointer;

            font-size: 14px;

            font-weight: 600;

            transition: .3s;

            user-select: none;

        }


        .seat:hover {

            transform: translateY(-5px);

            box-shadow: 0 0 15px #ffffff55;

        }


        .seat.selected {

            background: #00c853;

            color: #fff;

        }


        .seat.booked {

            background: #e50914;

            cursor: not-allowed;

            opacity: .7;

        }


        /* Premium */

        .premium .seat {

            background: #e6b208;

            color: #000;

            font-weight: bold;

        }

        .premium .seat.selected {

            background: #00c853;

            color: #fff;

        }


        /* Standard */

        .standard .seat {

            background: #2196f3;

            color: #fff;

        }

        .standard .seat.selected {

            background: #00c853;

        }


        /* Normal */

        .normal .seat {

            background: #616161;

            color: #fff;

        }

        .normal .seat.selected {

            background: #00c853;

        }


        /* Summary */

        .summary {

            margin-top: 40px;

            background: #181818;

            padding: 25px;

            border-radius: 18px;

            box-shadow: 0 0 20px rgba(255, 0, 0, .3);

            text-align: center;

        }


        .summary h2 {

            color: #ffc107;

            margin-bottom: 15px;

        }


        .summary p {

            margin: 10px 0;

            font-size: 18px;

        }


        #paymentBtn {

            margin-top: 20px;

            padding: 15px 40px;

            background: #e50914;

            border: none;

            border-radius: 40px;

            color: #fff;

            font-size: 18px;

            font-weight: 600;

            cursor: pointer;

            transition: .3s;

        }


        #paymentBtn:hover {

            background: #ff2d2d;

            transform: scale(1.05);

            box-shadow: 0 0 20px red;

        }


        /* Mobile */

        @media(max-width:768px) {

            .seat-area {

                grid-template-columns: repeat(5, 1fr);

            }

            .top-box {

                flex-direction: column;

            }

            h1 {

                font-size: 30px;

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


    <div class="container">
        <div><button onclick="history.back()" class="back-btn">← Back</button></div>


        <h1>🎬 Select Your Seats</h1>

        <div class="top-box">

            <div class="box">
                <h3>Movie</h3>
                <p id="movieName"></p>
            </div>

            <div class="box">
                <h3>Theatre</h3>
                <p id="theatreName"></p>
            </div>

            <div class="box">
                <h3>Select Date</h3>
                <input type="date" id="date">
            </div>

            <div class="box">
                <h3>Show Time</h3>
                <select id="time">
                    <option>10:00 AM</option>
                    <option>01:00 PM</option>
                    <option>04:00 PM</option>
                    <option>07:00 PM</option>
                    <option>10:00 PM</option>
                </select>
            </div>

        </div>

        <div class="screen"></div>

        <div class="legend">

            <div><span class="color available"></span>Available</div>

            <div><span class="color selected"></span>Selected</div>

            <div><span class="color booked"></span>Booked</div>

        </div>

        <h2 class="section-title">💎 Premium ₹350</h2>

        <div class="seat-area premium" id="premiumSeats"></div>

        <h2 class="section-title">⭐ Standard ₹250</h2>

        <div class="seat-area standard" id="standardSeats"></div>

        <h2 class="section-title">🟢 Normal ₹150</h2>

        <div class="seat-area normal" id="normalSeats"></div>

        <div class="summary">

            <h2>Total : <span id="totalPrice">₹0</span></h2>

            <p>Selected Seats : <span id="selectedSeats">None</span></p>

            <button id="paymentBtn">
                Proceed To Payment
            </button>

        </div>

    </div>
    <script>

        // Movie & Theatre
        const params = new URLSearchParams(window.location.search);

        const movie = params.get("movie") || "Movie";
        const theatre = params.get("theatre") || "Theatre";

        document.getElementById("movieName").innerHTML = movie;
        document.getElementById("theatreName").innerHTML = theatre;


        // Today's date
        let today = new Date().toISOString().split("T")[0];
        document.getElementById("date").min = today;


        // Booked Seats
        const bookedSeats = [
            "A3", "A4", "A8",
            "B5", "B6",
            "C2", "C3",
            "D7",
            "E5",
            "F4", "F5",
            "G9",
            "H2"
        ];


        let selectedSeats = [];
        let total = 0;


        // Seat Creator
        function createSeats(containerId, row, count, price) {

            const container = document.getElementById(containerId);

            for (let i = 1; i <= count; i++) {

                let seat = document.createElement("div");

                seat.className = "seat";

                seat.innerHTML = row + i;

                seat.dataset.price = price;

                if (bookedSeats.includes(row + i)) {

                    seat.classList.add("booked");

                }

                seat.onclick = function () {

                    if (seat.classList.contains("booked"))
                        return;

                    if (seat.classList.contains("selected")) {

                        seat.classList.remove("selected");

                        selectedSeats = selectedSeats.filter(s => s != seat.innerHTML);

                        total -= price;

                    } else {

                        seat.classList.add("selected");

                        selectedSeats.push(seat.innerHTML);

                        total += price;

                    }

                    document.getElementById("selectedSeats").innerHTML =
                        selectedSeats.length ?
                            selectedSeats.join(", ") : "None";

                    document.getElementById("totalPrice").innerHTML =
                        "₹" + total;

                }

                container.appendChild(seat);

            }

        }


        // Premium
        createSeats("premiumSeats", "A", 10, 350);
        createSeats("premiumSeats", "B", 10, 350);

        // Standard
        createSeats("standardSeats", "C", 10, 250);
        createSeats("standardSeats", "D", 10, 250);
        createSeats("standardSeats", "E", 10, 250);

        // Normal
        createSeats("normalSeats", "F", 10, 150);
        createSeats("normalSeats", "G", 10, 150);
        createSeats("normalSeats", "H", 10, 150);


        // Payment
        document.getElementById("paymentBtn").onclick = function () {

            let date = document.getElementById("date").value;
            let time = document.getElementById("time").value;

            if (date == "") {

                alert("Please select booking date.");
                return;

            }

            if (selectedSeats.length == 0) {

                alert("Please select at least one seat.");
                return;

            }

            window.location.href =
                "payment.php?movie=" + encodeURIComponent(movie) +
                "&theatre=" + encodeURIComponent(theatre) +
                "&date=" + encodeURIComponent(date) +
                "&time=" + encodeURIComponent(time) +
                "&seats=" + encodeURIComponent(selectedSeats.join(",")) +
                "&total=" + total;

        }

    </script>
    <?php include 'includes/footer.php'; ?>
</body>

</html>