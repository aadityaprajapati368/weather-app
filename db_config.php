<?php
// Name: Aditya Kumar Pandit
// Student number: 2405343

// Database connection parameters
$servername = "localhost";   // Server where the database is hosted
$username = "root";          // Database username
$password = "";              // Database password
$dbname = "weather_data";    // Database name

// Attempt to establish a connection to the database
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check if the connection was successful
if (!$conn) {
    // If the connection fails, terminate the script and display an error message
    die("Connection failed: " . mysqli_connect_error());
}
?>
