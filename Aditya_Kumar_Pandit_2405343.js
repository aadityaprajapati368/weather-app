// DOM element select
const searchInput = document.querySelector('.search input');
const searchBtn = document.querySelector('.search button');
const weatherImg = document.querySelector('.weather-img');
const dateElement = document.getElementById('date');

// Function to display weather data
function displayWeatherData(data) {
    // Update DOM elements with weather data
    document.querySelector('.celcius').innerHTML = Math.round(data.main.temp) + "°C";
    document.querySelector('.city').innerHTML = data.name;
    document.querySelector('.description').innerHTML = data.weather[0].description;
    document.querySelector('.humidityP').innerHTML = Math.round(data.main.humidity) + "%";
    document.querySelector('.windS').innerHTML = Math.round(data.wind.speed) + " km/h";
    document.querySelector('.pressureP').innerHTML = data.main.pressure + " hPa";

    // Set weather icon based on weather conditions
    const iconCode = data.weather[0].icon;
    const iconUrl = `https://openweathermap.org/img/wn/${iconCode}.png`;
    weatherImg.src = iconUrl;

    // Show current date
    const currentDate = new Date();
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    dateElement.innerText = currentDate.toLocaleDateString('en-US', options);
}

// Function fetch weather data using OpenWeatherMap API
async function getWeather(city) {
    try {
        // Fetching weather data from the API
        const apiKey = '4c612bd803b646075994bf98e8caa0fd';
        const apiUrl = `https://api.openweathermap.org/data/2.5/weather?q=${city}&appid=${apiKey}&units=metric`;
        const response = await fetch(apiUrl);

        // Applying a JSON response
        const data = await response.json();

        // Update DOM elements with weather data
        displayWeatherData(data);

        // Save data to local storage
        localStorage.setItem(city, JSON.stringify(data));
    } catch (error) {
        // Solve issues with the API request
        console.error('Error fetching weather data:', error);
        
        // If there's an error fetching data, try to retrieve from local storage if available
        const cachedData = localStorage.getItem(city);
        if (cachedData) {
            const data = JSON.parse(cachedData);
            displayWeatherData(data);
        } else {
            alert("Couldn't fetch weather data. Please check your internet connection.");
        }
    }
}

// Function to fetch weather data and handle local storage
function fetchWeatherData() {
    // Trim and get the value of the search input
    const location = searchInput.value.trim();
    
    // Check if location is empty
    if (location === "") {
        alert("Please enter a valid city name.");
        return; // Exit the function
    }
    
    // Call getWeather function with the location
    getWeather(location);
}

// Add click event listener to the search button and call fetchWeatherData function
searchBtn.addEventListener('click', fetchWeatherData);
