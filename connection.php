<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "globelink";



// Create connection
$connection = mysqli_connect($host, $user, $pass, $db);

// Check connection
if ($connection === false) {
    die("Connection error: " . mysqli_connect_error());
}
?>
