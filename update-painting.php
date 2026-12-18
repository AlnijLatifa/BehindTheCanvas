<?php

require_once("includes/auth.php");

include("includes/connection-db.php");

$message = "";

// Checks that a selected museum really exists in the museums table.
function museumExists($con, $museum_id) {

    $stmt = mysqli_prepare($con, "SELECT museum_id FROM museums WHERE museum_id = ?");

    mysqli_stmt_bind_param($stmt, "i", $museum_id);

    mysqli_stmt_execute($stmt);

    mysqli_stmt_store_result($stmt);

    $exists = mysqli_stmt_num_rows($stmt) > 0;

    mysqli_stmt_close($stmt);

    return $exists;

}

$id = (int) ($_GET['id'] ?? 0);

$query = "SELECT * FROM paintings WHERE painting_id = $id";

$result = mysqli_query($con, $query);

$painting = mysqli_fetch_assoc($result);

if (!$painting) {

    die("Painting not found.");

}

if (isset($_POST['update'])) {

    $title = trim($_POST['title']);

    $year = trim($_POST['year']);

    $artist_id = (int) $_POST['artist_id'];

    $category_id = (int) $_POST['category_id'];

    $museum_id = ($_POST['museum_id'] ?? '') === ""

        ? NULL : (int) $_POST['museum_id'];

    $story = $_POST['story'];

    $hidden_meanings = $_POST['hidden_meanings'];

    $mysteries = $_POST['mysteries'];

    $colors = $_POST['colors'];

    $symbols = $_POST['symbols'];

    $clothing = $_POST['clothing'];

    $is_featured = isset($_POST['is_featured']) ? 1 : 0;

    // Keep NULL text fields as NULL when they are still left empty,
    // so saving a painting does not change fields that were not edited.
    foreach (array('story', 'hidden_meanings', 'mysteries', 'colors', 'symbols', 'clothing') as $field) {

        if ($$field === '' && $painting[$field] === NULL) {

            $$field = NULL;

        }

    }

    $image = $painting['image'];

    $new_image = false;

    if ($title === "" || $artist_id <= 0 || $category_id <= 0) {

        $message = "Please fill in the required fields.";

    } elseif ($museum_id !== NULL && !museumExists($con, $museum_id)) {

        $message = "Please choose a valid museum.";

    }

    if ($message === "" &&

        $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {

        $file = $_FILES['image'];

        $allowed = array(

            "image/jpeg" => "jpg",

            "image/png" => "png"

        );

        if ($file['error'] !== UPLOAD_ERR_OK) {

            $message = "Image upload failed.";

        } else {

            $type = mime_content_type($file['tmp_name']);

            if (!isset($allowed[$type]) || $file['size'] > 5000000) {

                $message = "Please upload a JPG or PNG image under 5 MB.";

            } else {

                $image = "images/" . uniqid("painting_") . "." . $allowed[$type];

                if (move_uploaded_file($file['tmp_name'], $image)) {

                    $new_image = true;

                } else {

                    $message = "Failed to upload image.";

                }

            }

        }

    }

    if ($message === "") {

        try {

            $query = "UPDATE paintings SET

                title = ?,

                year = ?,

                image = ?,

                story = ?,

                hidden_meanings = ?,

                mysteries = ?,

                colors = ?,

                symbols = ?,

                clothing = ?,

                artist_id = ?,

                museum_id = ?,

                category_id = ?,

                is_featured = ?

                WHERE painting_id = ?";

            $stmt = mysqli_prepare($con, $query);

            mysqli_stmt_bind_param(

                $stmt, "sssssssssiiiii",

                $title, $year, $image,

                $story, $hidden_meanings, $mysteries,

                $colors, $symbols, $clothing,

                $artist_id, $museum_id, $category_id,

                $is_featured, $id

            );

            mysqli_stmt_execute($stmt);

            header("Location: admin.php");

            exit();

        } catch (mysqli_sql_exception $e) {

            if ($new_image) {

                unlink($image);

            }

            $message = "Failed to update painting.";

        }

    }

}

$artists = mysqli_query($con, "SELECT * FROM artists");

$categories = mysqli_query($con, "SELECT * FROM categories");

$museums = mysqli_query($con, "SELECT * FROM museums ORDER BY museum_name");

?>
<!DOCTYPE html>

<html>

<head>

    <meta charset="UTF-8">

    <title>Update Painting</title>

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="admin.css">

</head>

<body>

<?php include("includes/header.php"); ?>

<div class="admin-container">

    <h1>Update Painting</h1>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST" enctype="multipart/form-data">

        <label>Painting Name:</label><br>

        <input type="text" name="title" maxlength="200"

        value="<?php echo htmlspecialchars($painting['title']); ?>" required>

        <br><br>

        <label>Year:</label><br>

        <input type="text" name="year" maxlength="50"

        value="<?php echo htmlspecialchars($painting['year'] ?? ''); ?>">

        <br><br>

        <label>Current Image:</label><br>

        <img src="<?php echo htmlspecialchars($painting['image']); ?>"

        width="150" alt="Painting">

        <br><br>

        <label>Change Image (Optional):</label><br>

        <input type="file" name="image" accept=".jpg,.jpeg,.png">

        <br><br>

        <label>Artist:</label><br>

        <select name="artist_id" required>

            <?php while ($row = mysqli_fetch_assoc($artists)) { ?>

                <option value="<?php echo $row['artist_id']; ?>"

                <?php if ($row['artist_id'] == $painting['artist_id']) echo "selected"; ?>>

                    <?php echo htmlspecialchars($row['artist_name']); ?>

                </option>

            <?php } ?>

        </select><br><br>

        <label>Category:</label><br>

        <select name="category_id" required>

            <?php while ($row = mysqli_fetch_assoc($categories)) { ?>

                <option value="<?php echo $row['category_id']; ?>"

                <?php if ($row['category_id'] == $painting['category_id']) echo "selected"; ?>>

                    <?php echo htmlspecialchars($row['category_name']); ?>

                </option>

            <?php } ?>

        </select><br><br>

        <label>Museum:</label><br>

        <select name="museum_id">

            <option value="">Not specified</option>

            <?php while ($row = mysqli_fetch_assoc($museums)) { ?>

                <option value="<?php echo $row['museum_id']; ?>"

                <?php if ($row['museum_id'] == $painting['museum_id']) echo "selected"; ?>>

                    <?php echo htmlspecialchars($row['museum_name'] . ' (' . $row['city'] . ')'); ?>

                </option>

            <?php } ?>

        </select><br><br>

        <label>Story:</label><br>

        <textarea name="story" rows="5"><?php echo htmlspecialchars($painting['story'] ?? ''); ?></textarea>

        <br><br>

        <label>Hidden Meanings:</label><br>

        <textarea name="hidden_meanings" rows="5"><?php echo htmlspecialchars($painting['hidden_meanings'] ?? ''); ?></textarea>

        <br><br>

        <label>Mysteries &amp; FAQs:</label><br>

        <textarea name="mysteries" rows="5"><?php echo htmlspecialchars($painting['mysteries'] ?? ''); ?></textarea>

        <br><br>

        <label>Colors:</label><br>

        <textarea name="colors" rows="3"><?php echo htmlspecialchars($painting['colors'] ?? ''); ?></textarea>

        <br><br>

        <label>Symbols:</label><br>

        <textarea name="symbols" rows="3"><?php echo htmlspecialchars($painting['symbols'] ?? ''); ?></textarea>

        <br><br>

        <label>Clothing:</label><br>

        <textarea name="clothing" rows="3"><?php echo htmlspecialchars($painting['clothing'] ?? ''); ?></textarea>

        <br><br>

        <label>

            <input type="checkbox" name="is_featured"

            <?php if ($painting['is_featured'] == 1) echo "checked"; ?>>

            Featured Painting

        </label><br><br>

        <input type="submit" name="update" value="Update Painting">

        <a href="admin.php">Cancel</a>

    </form>

</div>

<?php include("includes/footer.php"); ?>

</body>

</html>