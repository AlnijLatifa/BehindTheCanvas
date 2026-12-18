<?php

require_once("includes/auth.php");

include("includes/connection-db.php");

require_once("includes/artist-functions.php");

$message = "";

$id = (int) ($_GET['id'] ?? 0);

$stmt = mysqli_prepare($con, "SELECT * FROM artists WHERE artist_id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$artist = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$artist) {

    die("Artist not found.");

}

$artist_name = $artist['artist_name'];
$biography = $artist['biography'] ?? '';
$art_style = $artist['art_style'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {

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

    // Prevent a duplicate of another artist's name.
    if ($message === '') {

        $stmt = mysqli_prepare($con, "SELECT artist_id FROM artists WHERE artist_name = ? AND artist_id <> ?");
        mysqli_stmt_bind_param($stmt, "si", $artist_name, $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {

            $message = "Another artist with this name already exists.";

        }

        mysqli_stmt_close($stmt);

    }

    // Keep the current image unless a new one is uploaded.
    $old_image = $artist['image'];
    $image = $old_image;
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

        // An empty art style becomes "Unknown" (same default as Add Artist),
        // unless it was already empty, so saving without edits changes nothing.
        $style_to_save = $art_style !== ''
            ? $art_style
            : (($artist['art_style'] ?? '') === '' ? '' : 'Unknown');

        try {

            $query = "UPDATE artists SET

                artist_name = ?,

                biography = ?,

                art_style = ?,

                image = ?

                WHERE artist_id = ?";

            $stmt = mysqli_prepare($con, $query);

            mysqli_stmt_bind_param($stmt, "ssssi", $artist_name, $biography, $style_to_save, $image, $id);

            mysqli_stmt_execute($stmt);

            // Clean up the previous image if it was an admin upload no longer in use.
            if ($new_image && !empty($old_image)) {

                removeUploadedArtistImage($con, $old_image);

            }

            header("Location: manage-artists.php");

            exit();

        } catch (mysqli_sql_exception $e) {

            if ($new_image) {

                unlink(__DIR__ . '/' . $image);

            }

            $message = "Failed to update artist.";

        }

    }

}

$currentImage = artistImagePath($artist);

$form_token = artistFormToken();

?>
<!DOCTYPE html>

<html>

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Update Artist</title>

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="admin.css">

</head>

<body>

<?php include("includes/header.php"); ?>

<div class="admin-container">

    <h1>Update Artist</h1>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST" enctype="multipart/form-data">

        <input type="hidden" name="form_token" value="<?php echo htmlspecialchars($form_token); ?>">

        <label for="artist_name">Artist Name:</label><br>

        <input type="text" name="artist_name" id="artist_name" maxlength="150"

        value="<?php echo htmlspecialchars($artist_name); ?>" required>

        <br><br>

        <label for="biography">Biography (Optional):</label><br>

        <textarea name="biography" id="biography" rows="5"><?php echo htmlspecialchars($biography); ?></textarea>

        <br><br>

        <label for="art_style">Art Style (Optional):</label><br>

        <input type="text" name="art_style" id="art_style" maxlength="100"

        value="<?php echo htmlspecialchars($art_style); ?>">

        <br><br>

        <label>Current Image:</label><br>

        <?php if ($currentImage !== '') { ?>

            <img src="<?php echo htmlspecialchars($currentImage); ?>" width="150" alt="<?php echo htmlspecialchars($artist['artist_name']); ?>">

        <?php } else { ?>

            <p>No image.</p>

        <?php } ?>

        <br><br>

        <label for="image">Upload Replacement Image (Optional):</label><br>

        <input type="file" name="image" id="image" accept=".jpg,.jpeg,.png">

        <br><br>

        <input type="submit" name="update" value="Update Artist">

        <a href="manage-artists.php">Cancel</a>

    </form>

</div>

<?php include("includes/footer.php"); ?>

</body>

</html>
