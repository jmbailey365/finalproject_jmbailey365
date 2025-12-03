<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Search Results</title>
    <link rel="stylesheet" href="styles/main.css">
    <script src="scripts/main.js" defer></script>
</head>
<body>

<h1>Search Results</h1>
<a href="index.php">Return to Home Page</a>
<br><br>

<?php
// Connect to the database
$mysqli = new mysqli("localhost", "root", "mysql", "student_directory");

// Check connection
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// Get the last name from the form
$lname = $_POST['lname'] ?? '';

// Prepare and call the stored procedure
$stmt = $mysqli->prepare("CALL search_students(?)");
$stmt->bind_param("s", $lname);
$stmt->execute();

$result = $stmt->get_result();

// Check if there are results
if ($result->num_rows === 0) {
    echo "<p>No students found.</p>";
} else {
    echo "<table>";
    echo "<tr>
            <th>ID</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Email</th>
          </tr>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['id']) . "</td>";
        echo "<td>" . htmlspecialchars($row['first_name']) . "</td>";
        echo "<td>" . htmlspecialchars($row['last_name']) . "</td>";
        echo "<td>" . htmlspecialchars($row['email']) . "</td>";
        echo "</tr>";
    }

    echo "</table>";
}

$stmt->close();
$mysqli->close();
?>

</body>
</html>
