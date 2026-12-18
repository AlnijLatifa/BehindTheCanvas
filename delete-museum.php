<?php

require_once("includes/auth.php");

include("includes/connection-db.php");

require_once("includes/museum-functions.php");

$id = (int) ($_GET['id'] ?? 0);

$stmt = mysqli_prepare($con, "SELECT * FROM museums WHERE museum_id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$museum = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$museum) {

    die("Museum not found.");

}

// Paintings still assigned to this museum. A museum cannot be deleted while
// paintings are linked to it (also enforced by the fk_painting_museum foreign key).
function getLinkedPaintings($con, $id) {

    $stmt = mysqli_prepare($con, "SELECT painting_id, title FROM paintings WHERE museum_id = ? ORDER BY title ASC");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $rows = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);

    return $rows;

}

$linkedPaintings = getLinkedPaintings($con, $id);

$message = "";

if (isset($_POST['delete'])) {

    if (count($linkedPaintings) > 0) {

        $message = "This museum still has paintings assigned to it.";

    } else {

        try {

            $query = "DELETE FROM museums WHERE museum_id = ?";

            $stmt = mysqli_prepare($con, $query);

            mysqli_stmt_bind_param($stmt, "i", $id);

            mysqli_stmt_execute($stmt);

            removeUploadedMuseumImage($con, $museum['image'] ?? '', $id);

            header("Location: manage-museums.php");

            exit();

        } catch (mysqli_sql_exception $e) {

            // e.g. a painting was linked between loading the page and submitting.
            $message = "Failed to delete museum. Make sure no paintings are assigned to it.";

            $linkedPaintings = getLinkedPaintings($con, $id);

        }

    }

}

$imagePath = museumImagePath($museum);

?>

<!DOCTYPE html>

<html>

<head>

    <meta charset="UTF-8">

    <title>Delete Museum</title>

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="admin.css">

</head>

<body>

<?php include("includes/header.php"); ?>

<div class="admin-container delete-container">

    <h1>Delete Museum</h1>

    <p><?php echo htmlspecialchars($message); ?></p>

    <?php if ($imagePath !== '') { ?>

        <img src="<?php echo htmlspecialchars($imagePath); ?>" width="150" alt="Museum">

    <?php } ?>

    <?php if (count($linkedPaintings) > 0) { ?>

        <p>

            <strong><?php echo htmlspecialchars($museum['museum_name']); ?></strong>

            cannot be deleted because

            <?php echo count($linkedPaintings); ?> painting(s) are assigned to it.

            Change the museum of these paintings first:

        </p>

        <?php foreach ($linkedPaintings as $painting) { ?>

            <p>

                <?php echo htmlspecialchars($painting['title']); ?>

                <a href="update-painting.php?id=<?php echo (int) $painting['painting_id']; ?>">Edit</a>

            </p>

        <?php } ?>

        <a href="manage-museums.php">Back to Museums</a>

    <?php } else { ?>

        <p>

            Are you sure you want to delete

            <strong>

                <?php echo htmlspecialchars($museum['museum_name']); ?>

            </strong>

            (<?php echo htmlspecialchars($museum['city'] . ', ' . $museum['country']); ?>)?

        </p>

        <p>This action cannot be undone.</p>

        <form method="POST">

            <input type="submit" name="delete" value="Yes, Delete">

            <a href="manage-museums.php">Cancel</a>

        </form>

    <?php } ?>

</div>

<?php include("includes/footer.php"); ?>

</body>

</html>
