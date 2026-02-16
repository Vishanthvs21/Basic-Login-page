<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // TEMP login (we’ll add DB later)
    if ($username === "admin" && $password === "1234") {
        $_SESSION['user'] = $username;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid login";
    }
}
?>

<form method="post">
    <h2>Login</h2>
    <?php if (isset($error)) echo $error; ?>
    <br><br>
    <input name="username" placeholder="Username" required>
    <br><br>
    <input name="password" type="password" placeholder="Password" required>
    <br><br>
    <button type="submit">Login</button>
</form>
