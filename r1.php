<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prime Checker</title>
</head>
<body>
    <h2>Check if two numbers are Mutually Prime</h2>
    <form action="mprime.php"method="post"target="result">
    <table>
        <tr>
    <td><label for="n1">1st Number</label></td>
    <td><input type="number"name="n1"id="n1"required></td>
        </tr>
    <tr><td><label for="n2">2nd Number</label></td>
    <td><input type="number"name="n2"id="n2"required></td>
    </tr>
    </table>
    <br>
   &nbsp;<button type="submit">Check </button>&nbsp;&nbsp;&nbsp;&nbsp;
    <button type="reset">Reset </button>
    </form>
    <iframe name="result" src="" frameborder="0"></iframe>
</body>
</html>