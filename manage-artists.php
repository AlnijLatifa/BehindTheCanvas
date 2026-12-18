<?php

require_once("includes/auth.php");

include("includes/connection-db.php");

require_once("includes/artist-functions.php");

$query = "SELECT
            a.artist_id,
            a.artist_name,
            a.art_style,
            a.image,
            COUNT(p.painting_id) AS painting_count
          FROM artists a
          LEFT JOIN paintings p
            ON a.artist_id = p.artist_id
          GROUP BY a.artist_id, a.artist_name, a.art_style, a.image
          ORDER BY a.artist_name ASC";

$result = mysqli_query($con, $query);

?>

<!DOCTYPE html>

<html>

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Artists</title>

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="admin.css">

</head>

<body>

<?php include("includes/header.php"); ?>

<div class="admin-container">

    <h1>Manage Artists</h1>

    <p>

        Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>

    </p>

    <a href="admin.php">Manage Paintings</a>

    <a href="add-artist.php">+ Add Artist</a>

    <?php if ($result && mysqli_num_rows($result) > 0) { ?>

    <table border="1">

        <tr>

            <th>Image</th>

            <th>Artist Name</th>

            <th>Art Style</th>

            <th>Paintings</th>

            <th>Actions</th>

        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>

        <?php $imagePath = artistImagePath($row); ?>

        <tr>

            <td>

                <?php if ($imagePath !== '') { ?>

                    <img src="<?php echo htmlspecialchars($imagePath); ?>" width="80" alt="<?php echo htmlspecialchars($row['artist_name']); ?>">

                <?php } else { ?>

                    —

                <?php } ?>

            </td>

            <td><?php echo htmlspecialchars($row['artist_name']); ?></td>

            <td><?php echo htmlspecialchars($row['art_style'] ?? ''); ?></td>

            <td><?php echo (int) $row['painting_count']; ?></td>

            <td>

                <a href="update-artist.php?id=<?php echo (int) $row['artist_id']; ?>">

                    Edit

                </a>

                <a href="delete-artist.php?id=<?php echo (int) $row['artist_id']; ?>">

                    Delete

                </a>

            </td>

        </tr>

        <?php } ?>

    </table>

    <?php } else { ?>

        <p>No artists have been added yet. Use "+ Add Artist" to add the first one.</p>

    <?php } ?>

</div>

<?php include("includes/footer.php"); ?>

</body>

</html>
