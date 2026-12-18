<?php

require_once("includes/auth.php");

include("includes/connection-db.php");

require_once("includes/artist-functions.php");

$id = (int) ($_GET['id'] ?? 0);

$stmt = mysqli_prepare($con, "SELECT * FROM artists WHERE artist_id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$artist = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$artist) {

    die("Artist not found.");

}

// Paintings still assigned to this artist. An artist cannot be deleted while
// paintings are linked to them (also enforced by the fk_painting_artist foreign key).
function getArtistPaintings($con, $id) {

    $stmt = mysqli_prepare($con, "SELECT painting_id, title FROM paintings WHERE artist_id = ? ORDER BY title ASC");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $rows = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);

    return $rows;

}

$linkedPaintings = getArtistPaintings($con, $id);

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {

    if (!isValidArtistFormToken($_POST['form_token'] ?? '')) {

        $message = "Your session has expired. Please try again.";

    } elseif (count($linkedPaintings) > 0) {

        $message = "This artist still has paintings assigned to them.";

    } else {

        try {

            $query = "DELETE FROM artists WHERE artist_id = ?";

            $stmt = mysqli_prepare($con, $query);

            mysqli_stmt_bind_param($stmt, "i", $id);

            mysqli_stmt_execute($stmt);

            removeUploadedArtistImage($con, $artist['image'] ?? '', $id);

            header("Location: manage-artists.php");

            exit();

        } catch (mysqli_sql_exception $e) {

            // e.g. a painting was linked between loading the page and submitting.
            $message = "Failed to delete artist. Make sure no paintings are assigned to them.";

            $linkedPaintings = getArtistPaintings($con, $id);

        }

    }

}

$imagePath = artistImagePath($artist);

$form_token = artistFormToken();

?>

<!DOCTYPE html>

<html>

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Delete Artist</title>

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="admin.css">

</head>

<body>

<?php include("includes/header.php"); ?>

<div class="admin-container delete-container">

    <h1>Delete Artist</h1>

    <p><?php echo htmlspecialchars($message); ?></p>

    <?php if ($imagePath !== '') { ?>

        <img src="<?php echo htmlspecialchars($imagePath); ?>" width="150" alt="<?php echo htmlspecialchars($artist['artist_name']); ?>">

    <?php } ?>

    <?php if (count($linkedPaintings) > 0) { ?>

        <p>

            <strong><?php echo htmlspecialchars($artist['artist_name']); ?></strong>

            cannot be deleted because

            <?php echo count($linkedPaintings); ?> painting(s) are assigned to this artist.

            Deleting the artist would leave these paintings without an artist,

            so assign each painting to another artist first:

        </p>

        <?php foreach ($linkedPaintings as $painting) { ?>

            <p>

                <?php echo htmlspecialchars($painting['title']); ?>

                <a href="update-painting.php?id=<?php echo (int) $painting['painting_id']; ?>">Edit</a>

            </p>

        <?php } ?>

        <a href="manage-artists.php">Back to Artists</a>

    <?php } else { ?>

        <p>

            Are you sure you want to delete

            <strong>

                <?php echo htmlspecialchars($artist['artist_name']); ?>

            </strong>?

        </p>

        <p>This action cannot be undone.</p>

        <form method="POST">

            <input type="hidden" name="form_token" value="<?php echo htmlspecialchars($form_token); ?>">

            <input type="submit" name="delete" value="Yes, Delete">

            <a href="manage-artists.php">Cancel</a>

        </form>

    <?php } ?>

</div>

<?php include("includes/footer.php"); ?>

</body>

</html>
