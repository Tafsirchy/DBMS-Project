<?php
// database connection
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "hotel_db";

// create connection
$conn = new mysqli($host, $user, $pass, $dbname);

// check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// post values (returns null if not present)
function post($key) {
    return isset($_POST[$key]) ? trim($_POST[$key]) : null;
}
?>