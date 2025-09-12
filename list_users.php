<?php
// DB connection
$mysqli = new mysqli("localhost", "ics_user", "ics_pass123", "iap_ics2_2");
// Check connection
if ($mysqli->connect_errno) {
    die("Failed to connect to MySQL: " . $mysqli->connect_error);
}

// Fetch users ordered alphabetically by name
$sql = "SELECT name FROM users ORDER BY name ASC"; 
$result = $mysqli->query($sql);

// Display numbered list
if ($result->num_rows > 0) {
    echo "<ol>"; // ordered list = automatically numbers items
    while ($row = $result->fetch_assoc()) {
        echo "<li>" . htmlspecialchars($row['name']) . "</li>";
    }
    echo "</ol>";
} else {
    echo "No users found.";
}
?>
