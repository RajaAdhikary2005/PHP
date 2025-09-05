<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = htmlspecialchars(trim($_POST["username"]));
    $password = htmlspecialchars(trim($_POST["password"]));

    if (empty($username) || empty($password)) {
        $error = "Both fields are required!";
    } elseif ($username === "admin" && $password === "1234") {
        echo "✅ Login successful! Welcome, " . $username;
        exit;
    } else {
        $error = "❌ Invalid credentials!";
    }
}
?>

<form method="post">
    <label>Username: </label>
    <input type="text" name="username" required><br><br>
    <label>Password: </label>
    <input type="password" name="password" required><br><br>
    <button type="submit">Login</button>
</form>
<p style="color:red;"><?php echo $error; ?></p>

</body>
</html>