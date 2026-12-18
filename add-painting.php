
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

if (isset($_POST['add'])) {
    $title = trim($_POST['title'] ?? '');
    $year = trim($_POST['year'] ?? '');

    $artist_mode = $_POST['artist_mode'] ?? 'existing';
    $artist_id = (int) ($_POST['artist_id'] ?? 0);
    $new_artist_name = trim($_POST['new_artist_name'] ?? '');
    $new_artist_biography = trim($_POST['new_artist_biography'] ?? '');
    $new_artist_style = trim($_POST['new_artist_style'] ?? '');

    $category_id = (int) ($_POST['category_id'] ?? 0);
    $museum_id = ($_POST['museum_id'] ?? '') === ''
        ? null
        : (int) $_POST['museum_id'];

    $story = $_POST['story'] ?? '';
    $hidden_meanings = $_POST['hidden_meanings'] ?? '';
    $mysteries = $_POST['mysteries'] ?? '';
    $colors = $_POST['colors'] ?? '';
    $symbols = $_POST['symbols'] ?? '';
    $clothing = $_POST['clothing'] ?? '';
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;

    if (
        $title === '' ||
        $category_id <= 0 ||
        ($artist_mode === 'existing' && $artist_id <= 0) ||
        ($artist_mode === 'new' && $new_artist_name === '')
    ) {
        $message = "Please fill in the required fields.";
    } elseif ($museum_id !== null && !museumExists($con, $museum_id)) {
        $message = "Please choose a valid museum.";
    } elseif (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        $message = "Please select an image.";
    } else {
        $file = $_FILES['image'];
        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png'
        ];

        $type = mime_content_type($file['tmp_name']);

        if (!isset($allowed[$type]) || $file['size'] > 5000000) {
            $message = "Please upload a JPG or PNG image under 5 MB.";
        } else {
            $image = "images/" . uniqid("painting_") . "." . $allowed[$type];

            if (move_uploaded_file($file['tmp_name'], $image)) {
                try {
                    mysqli_begin_transaction($con);

                    if ($artist_mode === 'new') {
                        $artistQuery = "
                            INSERT INTO artists (artist_name, biography, art_style)
                            VALUES (?, ?, ?)
                        ";
                        $artistStmt = mysqli_prepare($con, $artistQuery);
                        $artistStyle = $new_artist_style !== ''
                            ? $new_artist_style
                            : 'Unknown';

                        mysqli_stmt_bind_param(
                            $artistStmt,
                            "sss",
                            $new_artist_name,
                            $new_artist_biography,
                            $artistStyle
                        );
                        mysqli_stmt_execute($artistStmt);
                        $artist_id = mysqli_insert_id($con);
                        mysqli_stmt_close($artistStmt);
                    }

                    $query = "
                        INSERT INTO paintings
                        (
                            title, year, image, story, hidden_meanings,
                            mysteries, colors, symbols, clothing,
                            artist_id, museum_id, category_id, is_featured
                        )
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                    ";

                    $stmt = mysqli_prepare($con, $query);

                    mysqli_stmt_bind_param(
                        $stmt,
                        "sssssssssiiii",
                        $title,
                        $year,
                        $image,
                        $story,
                        $hidden_meanings,
                        $mysteries,
                        $colors,
                        $symbols,
                        $clothing,
                        $artist_id,
                        $museum_id,
                        $category_id,
                        $is_featured
                    );

                    mysqli_stmt_execute($stmt);
                    mysqli_commit($con);

                    header("Location: admin.php");
                    exit();
                } catch (mysqli_sql_exception $e) {
                    mysqli_rollback($con);
                    unlink($image);
                    $message = "Failed to add painting.";
                }
            } else {
                $message = "Failed to upload image.";
            }
        }
    }
}

$artists = mysqli_query($con, "SELECT * FROM artists ORDER BY artist_name");
$categories = mysqli_query($con, "SELECT * FROM categories");
$museums = mysqli_query($con, "SELECT * FROM museums ORDER BY museum_name");

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Add Painting</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="admin.css">
</head>
<body>

<?php include("includes/header.php"); ?>

<div class="admin-container">
    <h1>Add New Painting</h1>

    <?php if ($message !== ''): ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <label for="title">Painting Name:</label><br>
        <input type="text" name="title" id="title" maxlength="200" required><br><br>

        <label for="year">Year:</label><br>
        <input type="text" name="year" id="year" maxlength="50"><br><br>

        <label for="image">Painting Image:</label><br>
        <input type="file" name="image" id="image" accept=".jpg,.jpeg,.png" required><br><br>

        <label for="artist_mode">Artist:</label><br>
        <select name="artist_mode" id="artist_mode">
            <option value="existing">Choose an existing artist</option>
            <option value="new">Add a new artist</option>
        </select><br><br>

        <div id="existing_artist_fields">
            <label for="artist_id">Choose Artist:</label><br>
            <select name="artist_id" id="artist_id" required>
                <option value="">Select Artist</option>
                <?php while ($row = mysqli_fetch_assoc($artists)): ?>
                    <option value="<?php echo (int) $row['artist_id']; ?>">
                        <?php echo htmlspecialchars($row['artist_name']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div id="new_artist_fields" style="display: none;">
            <label for="new_artist_name">New Artist Name:</label><br>
            <input
                type="text"
                name="new_artist_name"
                id="new_artist_name"
                maxlength="150"
            ><br><br>

            <label for="new_artist_style">Art Style (optional):</label><br>
            <input
                type="text"
                name="new_artist_style"
                id="new_artist_style"
                maxlength="100"
                placeholder="Defaults to Unknown"
            ><br><br>

            <label for="new_artist_biography">Biography (optional):</label><br>
            <textarea
                name="new_artist_biography"
                id="new_artist_biography"
                rows="3"
            ></textarea><br><br>
        </div>

        <br>

        <label for="category_id">Category:</label><br>
        <select name="category_id" id="category_id" required>
            <option value="">Select Category</option>
            <?php while ($row = mysqli_fetch_assoc($categories)): ?>
                <option value="<?php echo (int) $row['category_id']; ?>">
                    <?php echo htmlspecialchars($row['category_name']); ?>
                </option>
            <?php endwhile; ?>
        </select><br><br>

        <label for="museum_id">Museum:</label><br>
        <select name="museum_id" id="museum_id">
            <option value="">Not specified</option>
            <?php while ($row = mysqli_fetch_assoc($museums)): ?>
                <option value="<?php echo (int) $row['museum_id']; ?>"
                    <?php if (isset($museum_id) && $museum_id === (int) $row['museum_id']) echo "selected"; ?>>
                    <?php echo htmlspecialchars($row['museum_name'] . ' (' . $row['city'] . ')'); ?>
                </option>
            <?php endwhile; ?>
        </select><br><br>

        <label for="story">Story:</label><br>
        <textarea name="story" id="story" rows="5"></textarea><br><br>

        <label for="hidden_meanings">Hidden Meanings:</label><br>
        <textarea name="hidden_meanings" id="hidden_meanings" rows="5"></textarea><br><br>

        <label for="mysteries">Mysteries &amp; FAQs:</label><br>
        <textarea name="mysteries" id="mysteries" rows="5"></textarea><br><br>

        <label for="colors">Colors:</label><br>
        <textarea name="colors" id="colors" rows="3"></textarea><br><br>

        <label for="symbols">Symbols:</label><br>
        <textarea name="symbols" id="symbols" rows="3"></textarea><br><br>

        <label for="clothing">Clothing:</label><br>
        <textarea name="clothing" id="clothing" rows="3"></textarea><br><br>

        <label>
            <input type="checkbox" name="is_featured">
            Featured Painting
        </label><br><br>

        <input type="submit" name="add" value="Add Painting">
        <a href="admin.php">Cancel</a>
    </form>
</div>

<script>
const artistMode = document.getElementById('artist_mode');
const existingArtistFields = document.getElementById('existing_artist_fields');
const newArtistFields = document.getElementById('new_artist_fields');
const artistSelect = document.getElementById('artist_id');
const newArtistName = document.getElementById('new_artist_name');

artistMode.addEventListener('change', function () {
    const addingNew = this.value === 'new';

    existingArtistFields.style.display = addingNew ? 'none' : 'block';
    newArtistFields.style.display = addingNew ? 'block' : 'none';

    artistSelect.required = !addingNew;
    newArtistName.required = addingNew;
});
</script>

<?php include("includes/footer.php"); ?>

</body>
</html>
