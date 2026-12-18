<?php

session_start();

include("includes/connection-db.php");

$message = "";

if (isset($_POST['login'])) {

    $username = trim($_POST['username']);

    $password = $_POST['password'];

    $query = "SELECT * FROM admins WHERE username = ?";

    $stmt = mysqli_prepare($con, $query);

    mysqli_stmt_bind_param($stmt, "s", $username);

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    $admin = mysqli_fetch_assoc($result);

    if ($admin && password_verify($password, $admin['password'])) {

        session_regenerate_id(true);

        $_SESSION['admin_id'] = $admin['admin_id'];

        $_SESSION['username'] = $admin['username'];

        header("Location: admin.php");

        exit();

    } else {

        $message = "Invalid username or password.";

    }

}

?>
<!DOCTYPE html>

<html>

<head>

    <meta charset="UTF-8">

    <title>Admin Login</title>

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="admin.css">

</head>

<body>

<?php include("includes/header.php"); ?>

<div class="admin-container login-container">

    <h1>Admin Login</h1>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST">

        <label>Username:</label><br>

        <input type="text" name="username" required>

        <br><br>

        <label>Password:</label><br>

        <input type="password" name="password" required>

        <br><br>

        <input type="submit" name="login" value="Login">

        <a href="index.php">Back to Home</a>

    </form>

</div>

<?php include("includes/footer.php"); ?>

</body>

</html>