<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "beauty_booking";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Greška konekcije: " . $conn->connect_error);
}

?>