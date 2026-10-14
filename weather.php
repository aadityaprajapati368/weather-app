<!--Name: Aditya Kumar Pandit-->
<!--Student Name: 2405343-->

<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Meta tags for character set and viewport -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Title of the page -->
    <title>Previous Week Data</title>
    
    <!-- Styles for the page -->
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-image: url(https://img.freepik.com/free-vector/blue-cloudy-daylight-background-weather-design_33099-512.jpg);
        }

        .container {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100vh;
            text-align: center;
        }

        h1 {
            margin-top: 0;
        }

        table {  
            border-collapse: collapse;
            width: 100%;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: black;
            color: white;
        }

        .weather-app {
            background-color: grey;
            border: antiquewhite;
            color: white;
            padding: 10px 20px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 50px;
            margin: 4px 2px;
            cursor: pointer;
            border-radius: 24px;
            margin-top: -10rem;
        }

        /* Styles for the footer */

    </style>
</head>

<body>
    <!-- Main content container -->
    <div class="container">
        <!-- Header for the application -->
        <div class="weather-app">Historical Weather Data</div>
        <!-- Main heading -->
        <h1>7 days Weather Data</h1>

        <!-- Weather data table -->
        <table id="weather-data-table">
            <thead>
                <tr>
                    <th>Date Time</th>
                    <th>City Name</th>
                    <th>Temperature (°C)</th>
                    <th>Wind (km/h)</th>
                    <th>Humidity (%)</th>
                    <th>Description</th>
                </tr>
            </thead>
            
            <!-- PHP code to fetch and display weather data -->
            <?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("db_config.php");

// Function to fetch and store weather data
function fetchAndStoreWeatherData($city, $apiKey, $conn) {
    // Fetch weather data from OpenWeatherMap API
    $url = "https://api.openweathermap.org/data/2.5/weather?q=$city&appid=$apiKey&units=metric";
    // Decode the JSON response into an associative array
    $weatherData = json_decode(file_get_contents($url), true);

    // Check if data was fetched successfully
    if ($weatherData && isset($weatherData['main'], $weatherData['wind'], $weatherData['weather'][0])) {
        $date = date('Y-m-d H:i:s');
        $tempC = $weatherData['main']['temp'];
        $windKph = $weatherData['wind']['speed'];
        $humidity = $weatherData['main']['humidity'];
        $description = $weatherData['weather'][0]['description'];
    }

        // Check if weather data for the current date already exists in the database
$sql = "SELECT * FROM weather_data WHERE city='$city' AND DATE(date) = CURDATE()";
// Execute the SQL query to check if weather data exists for the current date and city
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    // If no data exists for the current date and city, proceed to insert new data
    $sql = "INSERT INTO weather_data (date, city, temp_c, wind_kph, humidity, description) 
            VALUES ('$date', '$city', '$tempC', '$windKph', '$humidity', '$description')";
    // Execute the SQL query to insert weather data into the database
    mysqli_query($conn, $sql); // Executing the query
} 
// If data already exists for the current date and city, no need to insert again
// Else, indicate that fetching weather data for the city has failed
}else {
    echo "Failed to fetch weather data for $city.<br>";
}



// Your desired default city
$defaultCity = "North Dumdum";

// API Key for OpenWeatherMap
$apiKey = "4c612bd803b646075994bf98e8caa0fd";

// Call the function to fetch and store weather data for default city
fetchAndStoreWeatherData($defaultCity, $apiKey, $conn);

// Define the city for which you want to retrieve weather data
$city = "North Dumdum";

// SQL query to select weather data for the specified city, ordered by date in descending order, and limiting to the last 7 records
$sql = "SELECT * FROM weather_data WHERE city='$city' ORDER BY date DESC LIMIT 7";
// Execute the SQL query
$result = mysqli_query($conn, $sql);

// Check if there are any rows returned by the SQL query
if (mysqli_num_rows($result) > 0) {
    // Loop through each row of the result set
    while ($row = mysqli_fetch_assoc($result)) {
        // Display weather data for each row in a table row format
        echo "<tr>";
        echo "<td>" . $row['date'] . "</td>";
        echo "<td>" . $row['city'] . "</td>";
        echo "<td>" . $row['temp_c'] . "</td>";
        echo "<td>" . $row['wind_kph'] . "</td>";
        echo "<td>" . $row['humidity'] . "</td>";
        echo "<td>" . $row['description'] . "</td>";
        echo "</tr>";
    }
} else {
    // If no weather data found for the specified city, display a message indicating so
    echo "No weather data found for $city";
}

// Close the database connection
mysqli_close($conn);

?>

        </table>
    </div>
</body>

</html>
