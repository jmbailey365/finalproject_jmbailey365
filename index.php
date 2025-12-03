<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Final Project</title>
    <link rel="stylesheet" href="styles/main.css">
    <script src="scripts/main.js" defer></script>
</head>
<body>

    <h1>Final Project</h1>
    <p>Joshua Bailey</p>
    <p><?php echo date("F j, Y"); ?></p>

    <form method="POST" action="search.php">
        <label for="lname">Enter Last Name:</label>
        <input type="text" name="lname" id="lname" required>
        <input type="submit" value="Search">
    </form>

</body>
</html>
