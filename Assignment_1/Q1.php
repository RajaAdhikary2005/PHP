<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET["keyword"])) {
    echo "Searching through GET … <br> You searched: " . htmlspecialchars($_GET["keyword"]);
} elseif ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["keyword"])) {
    echo "Searching through POST … <br> You searched: " . htmlspecialchars($_POST["keyword"]);
}
?>

<form method="get">
    <label>Search (GET): </label>
    <input type="text" name="keyword" required>
    <button type="submit">Search (GET)</button>
</form>

<form method="post">
    <label>Search (POST): </label>
    <input type="text" name="keyword" required>
    <button type="submit">Search (POST)</button>
</form>
    
</body>
</html>