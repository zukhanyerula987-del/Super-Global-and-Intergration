<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "school_db";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_REQUEST["name"];
    $email = $_REQUEST["email"];
    $message = $_REQUEST["message"];

    $stmt = $pdo->prepare(
        "INSERT INTO users (name, email, message) VALUES (?, ?, ?)"
    );
    $stmt->execute([$name, $email, $message]);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Exercise 5</title>
</head>
<body>

<h2>Contact Form</h2>

<form method="post">
    Name: <input type="text" name="name" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    Message:<br>
    <textarea name="message" required></textarea><br><br>
    <button type="submit">Submit</button>
</form>

<hr>

<h3>Server Details</h3>
<?php
echo "Host name: " . $_SERVER["HTTP_HOST"] . "<br>";
echo "PHP version: " . PHP_VERSION . "<br>";
echo "Request method used: " . $_SERVER["REQUEST_METHOD"] . "<br>";
?>

<hr>

<h3>Saved Records</h3>
<table border="1">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Message</th>
</tr>

<?php
$stmt = $pdo->query("SELECT * FROM users");
while ($row = $stmt->fetch()) {
    echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['name']}</td>
            <td>{$row['email']}</td>
            <td>{$row['message']}</td>
          </tr>";
}
?>
</table>

</body>
</html>
