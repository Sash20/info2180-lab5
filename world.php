<?php
// Database connection details
$host = 'localhost';
$username = 'lab5_user';  // Your MySQL username
$password = 'none';  // Your MySQL password
$dbname = 'world';  // Database name

// Create a PDO connection
$conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);

// Get the country from the URL (using GET)
$country = isset($_GET['country']) ? $_GET['country'] : '';

// If no country is specified, show a message
if (empty($country)) {
    echo "<p>Please enter a country name.</p>";
} else {
    // Query to search for country information based on the country parameter
    $stmt = $conn->prepare("SELECT * FROM countries WHERE name LIKE :country");
    $stmt->execute(['country' => '%' . $country . '%']);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (count($results) > 0) {
        // Display results in a clean table
        echo "<table class='table table-bordered table-striped'>
                <thead>
                    <tr>
                        <th>Country</th>
                        <th>Continent</th>
                        <th>Independence Year</th>
                        <th>Head of State</th>
                    </tr>
                </thead>
                <tbody>";

        // Output the results in the table rows
        foreach ($results as $row) {
            echo "<tr>
                    <td>" . $row['name'] . "</td>
                    <td>" . $row['continent'] . "</td>
                    <td>" . $row['independence_year'] . "</td>
                    <td>" . $row['head_of_state'] . "</td>
                  </tr>";
        }

        echo "</tbody></table>";
    } else {
        echo "<p>No results found for '$country'.</p>";
    }
}

// Check if 'lookup' is set to 'cities' to display cities
if (isset($_GET['lookup']) && $_GET['lookup'] == 'cities') {
    // Use the same country parameter
    $stmt = $conn->prepare("SELECT c.name AS city, c.district, c.population
                            FROM cities c 
                            JOIN countries cs ON c.country_code = cs.code 
                            WHERE cs.name LIKE :country");
    $stmt->execute(['country' => '%' . $country . '%']);
    $cities = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "<h3>Cities in $country</h3>";
    echo "<table class='table table-bordered table-striped'>
            <thead>
                <tr>
                    <th>City</th>
                    <th>District</th>
                    <th>Population</th>
                </tr>
            </thead>
            <tbody>";

    foreach ($cities as $city) {
        echo "<tr>
                <td>" . $city['city'] . "</td>
                <td>" . $city['district'] . "</td>
                <td>" . $city['population'] . "</td>
              </tr>";
    }

    echo "</tbody></table>";
}
?>
