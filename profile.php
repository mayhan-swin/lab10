<?php
session_start();
require_once "settings.php";

if(!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$conn = mysqli_connect($host, $user, $pwd, $database);
if (!$conn) { die("Database connection failed"); }
$username = $_SESSION['username'];

$query = "SELECT username, email FROM user WHERE username = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt,"s",$username);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);
mysqli_close($conn);
?>

<h1>Profile Page</h1>
<p><h2>Welcome!</h2>
<?php
if (isset($_GET['msg'])) { echo "<p style='color: green'>" . htmlspecialchars($_GET['msg']) . "</p>"; }
if (isset($_GET['error'])) { echo "<p style='red'>" . htmlspecialchars($_GET['error']) . "</p>";}
?>
<p><strong>Username: </strong> <?= $row['username']; ?>
<p><strong>Email: </strong> <?= $row['email']; ?>
<br>
<h3>Update Email</h3>
<form method="post" action="update_profile.php">
    <input type="hidden" name="action" value="email">
    <label>New Email:</label>
    <input type="email" name="email" value="<?= htmlspecialchars($row['email']) ?>" requried>
    <button type="submit">Update Email</button>
</form>
<h3>Update Password</h3>
<form method="post" action="update_profile.php">
    <input type="hidden" name="action" value="password">
    <label>New Password: </label>
    <input type="password" name="new_password" requried> <br>
    <label>Confirm Password: </label>
    <input type="password" name="confirm_password" requried> <br>
    <button type="submit">Update Password</button>
</form>
<br>
<a href="logout.php">Logout</a>