<?php

$servername = "localhost";
$username = "root";
$password = "";
$database = "Movie_Ticketing";

$conn = new mysqli(
    $servername,
    $username,
    $password,
    $database
);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

?>
