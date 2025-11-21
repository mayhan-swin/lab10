<?php
session_start();
require_once "settings.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $conn = mysqli_connect($host, $user, $pwd, $database);

    if (!$conn) { die("Database connection failed");}
    $query = "SELECT username, password FROM user WHERE username = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt,"s", $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {

    if ($password === $row['password']) {
        $_SESSION['username'] = $row['username'];
        header("Location: profile.php");
        exit();
    } else {echo "Incorrect password";}

    } else {echo "Invalid user.";}
    mysqli_close($conn);
}
?>

<form method="post" action="">
    <h2>Login</h2>
    <label>Username:</label>
    <input type="text" name="username" required>
    <br>
    <label>Password:</label>
    <input type="password" name="password" required>
    <br>
    <button type="submit">Login</button>
</form>