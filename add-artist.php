<?php

require_once("includes/auth.php");

include("includes/connection-db.php");

require_once("includes/artist-functions.php");

$message = "";

$artist_name = "";
$biography = "";
$art_style = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {

    $artist_name = trim($_POST['artist_name'] ?? '');

    $biography = trim($_POST['biography'] ?? '');

    $art_style = trim($_POST['art_style'] ?? '');

    if (!isValidArtistFormToken($_POST['form_token'] ?? '')) {

        $message = "Your session has expired. Please submit the form again.";

    } elseif ($artist_name === '') {

        $message = "Please enter the artist name.";

    } elseif (mb_strlen($artist_name) > 150 || mb_strlen($art_style) > 100) {

        $message = "The artist name or art style is too long.";

    } elseif (strlen($biography) > 65535) {

        $message = "The biography is too long.";

    }

    // Prevent adding the same artist twice.
    if ($message === '') {

        $stmt = mysqli_prepare($con, "SELECT artist_id FROM artists WHERE artist_name = ?");
        mysqli_stmt_bind_param($stmt, "s", $artist_name);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {

            $message = "This artist already exists.";

        }

        mysqli_stmt_close($stmt);

    }

    $image = null;
    $new_image = false;

    if ($message === '') {

        $upload = uploadArtistImage($_FILES['image'] ?? null);

        if ($upload['error'] !== '') {

            $message = $upload['error'];

        } elseif ($upload['path'] !== '') {

            $image = $upload['path'];
            $new_image = true;

        }

    }

    if ($message === '') {

        // Same default as "Add a new artist" on the Add Painting page.
        $style_to_save = $art_style !== '' ? $art_style : 'Unknown';

        try {

            $query = "INSERT INTO artists (artist_name, biography, art_style, image)
                      VALUES (?, ?, ?, ?)";

            $stmt = mysqli_prepare($con, $query);

            mysqli_stmt_bind_param($stmt, "ssss", $artist_name, $biography, $style_to_save, $image);

            mysqli_stmt_execute($stmt);

            header("Location: manage-artists.php");

            exit();

        } catch (mysqli_sql_exception $e) {

            if ($new_image) {

                unlink(__DIR__ . '/' . $image);

            }

            $message = "Failed to add artist.";

        }

    }

}

$form_token = artistFormToken();

?>

<!DOCTYPE html>

<html>

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Artist</title>

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="admin.css">

</head>

<body>

<?php include("includes/header.php"); ?>

<div class="admin-container">

    <h1>Add New Artist</h1>

    <?php if ($message !== '') { ?>

        <p><?php echo htmlspecialchars($message); ?></p>

    <?php } ?>

    <form method="POST" enctype="multipart/form-data">

        <input type="hidden" name="form_token" value="<?php echo htmlspecialchars($form_token); ?>">

        <label for="artist_name">Artist Name:</label><br>

        <input type="text" name="artist_name" id="artist_name" maxlength="150"

        value="<?php echo htmlspecialchars($artist_name); ?>" required><br><br>

        <label for="biography">Biography (Optional):</label><br>

        <textarea name="biography" id="biography" rows="5"><?php echo htmlspecialchars($biography); ?></textarea><br><br>

        <label for="art_style">Art Style (Optional):</label><br>

        <input type="text" name="art_style" id="art_style" maxlength="100"

        placeholder="Defaults to Unknown"

        value="<?php echo htmlspecialchars($art_style); ?>"><br><br>

        <label for="image">Artist Image (Optional):</label><br>

        <input type="file" name="image" id="image" accept=".jpg,.jpeg,.png"><br><br>

        <input type="submit" name="add" value="Add Artist">

        <a href="manage-artists.php">Cancel</a>

    </form>

</div>

<?php include("includes/footer.php"); ?>

</body>

</html>
