// Get movie from URL
const params = new URLSearchParams(window.location.search);
const movie = params.get("movie") || "leo";

// Get movie data from script.js
const data = movies[movie];

if (data) {

    document.getElementById("poster").src = data.poster;
    document.getElementById("title").innerHTML = data.title;
    document.getElementById("rating").innerHTML = data.rating;
    document.getElementById("genre").innerHTML = data.genre;
    document.getElementById("duration").innerHTML = data.duration;
    document.getElementById("price").innerHTML = data.price;

}

const ticketInput = document.getElementById("tickets");
const total = document.getElementById("total");

function updateTotal() {

    let ticketPrice = parseInt(data.price.replace("₹", ""));
    let qty = parseInt(ticketInput.value);

    total.innerHTML = "₹" + (ticketPrice * qty);

}

updateTotal();

ticketInput.addEventListener("input", updateTotal);

// Today's date
let today = new Date().toISOString().split("T")[0];
document.getElementById("date").min = today;
 // Get theatre and seats from URL

let theatre = params.get("theatre") || "";
let seats = params.get("seats") || "";


document.getElementById("theatre").innerHTML = theatre;

document.getElementById("seats").innerHTML = seats;



// Continue Payment Button

document.getElementById("payBtn").addEventListener("click", function(e){

    e.preventDefault();


    let date = document.getElementById("date").value;
    let time = document.getElementById("time").value;


    if(date == ""){

        alert("Please select booking date.");
        return;

    }


    let totalAmount = total.innerHTML.replace("₹","");


    window.location.href =
    "payment.php?movie=" + movie +
    "&seats=" + encodeURIComponent(seats) +
    "&total=" + totalAmount +
    "&theatre=" + encodeURIComponent(theatre) +
    "&date=" + date +
    "&time=" + encodeURIComponent(time);


});