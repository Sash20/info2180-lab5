// Wait for the DOM to be fully loaded
document.addEventListener("DOMContentLoaded", function() {
    
    // Event listener for the "Lookup" button to get country data
    document.getElementById("lookup").addEventListener("click", function() {
        var country = document.getElementById("country").value;  // Get the country name from input field
        var xhr = new XMLHttpRequest();
        xhr.open("GET", "world.php?country=" + country, true);  // Send the GET request to world.php
        xhr.onreadystatechange = function() {
            if (xhr.readyState == 4 && xhr.status == 200) {
                document.getElementById("result").innerHTML = xhr.responseText;  // Display the results in the 'result' div
            }
        };
        xhr.send();
    });

    // Event listener for the "Lookup Cities" button to get cities data
    document.getElementById("lookup-cities").addEventListener("click", function() {
        var country = document.getElementById("country").value;  // Get the country name
        var xhr = new XMLHttpRequest();
        xhr.open("GET", "world.php?country=" + country + "&lookup=cities", true);  // Add `lookup=cities` to the URL
        xhr.onreadystatechange = function() {
            if (xhr.readyState == 4 && xhr.status == 200) {
                document.getElementById("result").innerHTML = xhr.responseText;  // Display cities data
            }
        };
        xhr.send();
    });
});
