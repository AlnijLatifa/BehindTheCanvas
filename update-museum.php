<?php

require_once("includes/auth.php");

include("includes/connection-db.php");

require_once("includes/museum-functions.php");

$message = "";

$id = (int) ($_GET['id'] ?? 0);

$stmt = mysqli_prepare($con, "SELECT * FROM museums WHERE museum_id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$museum = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$museum) {

    die("Museum not found.");

}

$museum_name = $museum['museum_name'];
$city = $museum['city'];
$country = $museum['country'];

if (isset($_POST['update'])) {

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

    // Prevent a duplicate of another museum (same name in the same city).
    if ($message === '') {

        $stmt = mysqli_prepare($con, "SELECT museum_id FROM museums WHERE museum_name = ? AND city = ? AND museum_id <> ?");
        mysqli_stmt_bind_param($stmt, "ssi", $museum_name, $city, $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {

            $message = "Another museum with this name and city already exists.";

        }

        mysqli_stmt_close($stmt);

    }

    $old_image = $museum['image'] ?? '';
    $image = $old_image === '' ? null : $old_image;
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

            $query = "UPDATE museums SET

                museum_name = ?,

                city = ?,

                country = ?,

                image = ?

                WHERE museum_id = ?";

            $stmt = mysqli_prepare($con, $query);

            mysqli_stmt_bind_param($stmt, "ssssi", $museum_name, $city, $country, $image, $id);

            mysqli_stmt_execute($stmt);

            // Clean up the previous image if it was an admin upload no longer in use.
            if ($old_image !== '' && $old_image !== $image) {

                removeUploadedMuseumImage($con, $old_image);

            }

            header("Location: manage-museums.php");

            exit();

        } catch (mysqli_sql_exception $e) {

            if ($new_image) {

                unlink(__DIR__ . '/' . $image);

            }

            $message = "Failed to update museum.";

        }

    }

}

$currentImage = museumImagePath($museum);

?>

<!DOCTYPE html>

<html>

<head>

    <meta charset="UTF-8">

    <title>Update Museum</title>

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="admin.css">

</head>

<body>

<?php include("includes/header.php"); ?>

<div class="admin-container">

    <h1>Update Museum</h1>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST" enctype="multipart/form-data">

        <label for="museum_name">Museum Name:</label><br>

        <input type="text" name="museum_name" id="museum_name" maxlength="150"

        value="<?php echo htmlspecialchars($museum_name); ?>" required>

        <br><br>

        <label for="city">City:</label><br>

        <input type="text" name="city" id="city" maxlength="100"

        value="<?php echo htmlspecialchars($city); ?>" required>

        <br><br>

        <label for="country">Country:</label><br>

        <input type="text" name="country" id="country" maxlength="100"

        value="<?php echo htmlspecialchars($country); ?>" required>

        <br><br>

        <label>Current Image:</label><br>

        <?php if ($currentImage !== '') { ?>

            <img src="<?php echo htmlspecialchars($currentImage); ?>" width="150" alt="Museum">

        <?php } else { ?>

            <p>No image.</p>

        <?php } ?>

        <br><br>

        <label for="image">Upload Museum Image (Optional):</label><br>

        <input type="file" name="image" id="image" accept=".jpg,.jpeg,.png">

        <br><br>

        <input type="submit" name="update" value="Update Museum">

        <a href="manage-museums.php">Cancel</a>

    </form>

</div>

<?php include("includes/footer.php"); ?>

</body>

</html>
