<?php
// The different stuff needed to connect
$host = "localhost";
$user = "root";
$pass = "";
// for $dbname, put whatever the name of your db is
// so if your db is cfp_db like from the repo,
// put cfp_db here. IF you made a new one called
// something different for testing purposes,
// put its name here
$dbname = "cfp_db";

// Create the connection object using the variables
$conn = new mysqli($host, $user, $pass, $dbname);

// Check to make sure that the connection worked
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>
