<?php

require_once("includes/auth.php");

include("includes/connection-db.php");

$id = (int) ($_GET['id'] ?? 0);

$query = "SELECT * FROM paintings WHERE painting_id = $id";

$result = mysqli_query($con, $query);

$painting = mysqli_fetch_assoc($result);

if (!$painting) {

    die("Painting not found.");

}

$message = "";

if (isset($_POST['delete'])) {

    try {

        $query = "DELETE FROM paintings WHERE painting_id = ?";

        $stmt = mysqli_prepare($con, $query);

        mysqli_stmt_bind_param($stmt, "i", $id);

        mysqli_stmt_execute($stmt);

        header("Location: admin.php");

        exit();

    } catch (mysqli_sql_exception $e) {

        $message = "Failed to delete painting.";

    }

}

?>

<!DOCTYPE html>

<html>

<head>

    <meta charset="UTF-8">

    <title>Delete Painting</title>

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="admin.css">

</head>

<body>

<?php include("includes/header.php"); ?>

<div class="admin-container delete-container">

    <h1>Delete Painting</h1>

    <p><?php echo htmlspecialchars($message); ?></p>

    <img src="<?php echo htmlspecialchars($painting['image']); ?>"

         width="150" alt="Painting">

    <p>

        Are you sure you want to delete

        <strong>

            <?php echo htmlspecialchars($painting['title']); ?>

        </strong>?

    </p>

    <p>This action cannot be undone.</p>

    <form method="POST">

        <input type="submit" name="delete" value="Yes, Delete">

        <a href="admin.php">Cancel</a>

    </form>

</div>

<?php include("includes/footer.php"); ?>

</body>

</html>