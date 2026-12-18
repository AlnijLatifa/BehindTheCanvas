<?php

require_once("includes/auth.php");

include("includes/connection-db.php");

require_once("includes/museum-functions.php");

$message = "";

$museum_name = "";
$city = "";
$country = "";

if (isset($_POST['add'])) {

    $museum_name = trim($_POST['museum_name'] ?? '');

    $city = trim($_POST['city'] ?? '');

    $country = trim($_POST['country'] ?? '');

    if ($museum_name === '' || $city === '' || $country === '') {

        $message = "Please fill in the required fields.";

    } elseif (
        mb_strlen($museum_name) > 150 ||
        mb_strlen($city) > 100 ||
        mb_strlen($country) > 100
    ) {

        $message = "One of the fields is too long.";

    }

    // Prevent adding the same museum twice (same name in the same city).
    if ($message === '') {

        $stmt = mysqli_prepare($con, "SELECT museum_id FROM museums WHERE museum_name = ? AND city = ?");
        mysqli_stmt_bind_param($stmt, "ss", $museum_name, $city);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {

            $message = "This museum already exists.";

        }

        mysqli_stmt_close($stmt);

    }

    $image = null;
    $new_image = false;

    if ($message === '') {

        $upload = uploadMuseumImage($_FILES['image'] ?? null);

        if ($upload['error'] !== '') {

            $message = $upload['error'];

        } elseif ($upload['path'] !== '') {

            $image = $upload['path'];
            $new_image = true;

        }

    }

    if ($message === '') {

        try {

            $query = "INSERT INTO museums (museum_name, city, country, image)
                      VALUES (?, ?, ?, ?)";

            $stmt = mysqli_prepare($con, $query);

            mysqli_stmt_bind_param($stmt, "ssss", $museum_name, $city, $country, $image);

            mysqli_stmt_execute($stmt);

            header("Location: manage-museums.php");

            exit();

        } catch (mysqli_sql_exception $e) {

            if ($new_image) {

                unlink(__DIR__ . '/' . $image);

            }

            $message = "Failed to add museum.";

        }

    }

}

?>

<!DOCTYPE html>

<html>

<head>

    <meta charset="UTF-8">

    <title>Add Museum</title>

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="admin.css">

</head>

<body>

<?php include("includes/header.php"); ?>

<div class="admin-container">

    <h1>Add New Museum</h1>

    <?php if ($message !== '') { ?>

        <p><?php echo htmlspecialchars($message); ?></p>

    <?php } ?>

    <form method="POST" enctype="multipart/form-data">

        <label for="museum_name">Museum Name:</label><br>

        <input type="text" name="museum_name" id="museum_name" maxlength="150"

        value="<?php echo htmlspecialchars($museum_name); ?>" required><br><br>

        <label for="city">City:</label><br>

        <input type="text" name="city" id="city" maxlength="100"

        value="<?php echo htmlspecialchars($city); ?>" required><br><br>

        <label for="country">Country:</label><br>

        <input type="text" name="country" id="country" maxlength="100"

        value="<?php echo htmlspecialchars($country); ?>" required><br><br>

        <label for="image">Upload Museum Image (Optional):</label><br>

        <input type="file" name="image" id="image" accept=".jpg,.jpeg,.png"><br><br>

        <input type="submit" name="add" value="Add Museum">

        <a href="manage-museums.php">Cancel</a>

    </form>

</div>

<?php include("includes/footer.php"); ?>

</body>

</html>
