// script.js

// Function to initialize the application
function initializeApp() {
    console.log("Welcome to the Dairy Management System!");
}

// Select the Start button
const startButton = document.getElementById("startButton");

// Add a click event listener to the Start button
startButton.addEventListener("click", function () {
    // Navigate to another page or execute logic when the button is clicked
    console.log("Start button clicked!");

    // Optionally redirect to another page (replace 'dashboard.html' with your actual file)
    window.location.href = "accountOptions.html";
});

// Optional: Function to dynamically update the quote (example for future enhancement)
function updateQuote() {
    const quotes = [
        "Every drop of milk tells a story of care, passion, and tradition.",
        "Dairy is not just a product; it's a commitment to nourishment.",
        "Freshness in every sip, goodness in every drop.",
        "Cows may give milk, but passion creates excellence."
    ];

    const quoteContainer = document.querySelector(".quote");
    let currentIndex = 0;

    setInterval(() => {
        currentIndex = (currentIndex + 1) % quotes.length; // Loop through quotes
        quoteContainer.textContent = quotes[currentIndex];
    }, 5000); // Change quote every 5 seconds
}

// Initialize the app and start any optional features
initializeApp();
updateQuote();
