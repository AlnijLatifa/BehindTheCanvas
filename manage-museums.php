<?php

require_once("includes/auth.php");

include("includes/connection-db.php");

require_once("includes/museum-functions.php");

$query = "SELECT
            m.museum_id,
            m.museum_name,
            m.city,
            m.country,
            m.image,
            COUNT(p.painting_id) AS painting_count
          FROM museums m
          LEFT JOIN paintings p
            ON m.museum_id = p.museum_id
          GROUP BY m.museum_id, m.museum_name, m.city, m.country, m.image
          ORDER BY m.museum_name ASC";

$result = mysqli_query($con, $query);

?>

<!DOCTYPE html>

<html>

<head>

    <meta charset="UTF-8">

    <title>Manage Museums</title>

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="admin.css">

</head>

<body>

<?php include("includes/header.php"); ?>

<div class="admin-container">

    <h1>Manage Museums</h1>

    <p>

        Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>

    </p>

    <a href="admin.php">Manage Paintings</a>

    <a href="add-museum.php">+ Add Museum</a>

    <?php if ($result && mysqli_num_rows($result) > 0) { ?>

    <table border="1">

        <tr>

            <th>ID</th>

            <th>Image</th>

            <th>Museum Name</th>

            <th>City</th>

            <th>Country</th>

            <th>Paintings</th>

            <th>Actions</th>

        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>

        <?php $imagePath = museumImagePath($row); ?>

        <tr>

            <td><?php echo (int) $row['museum_id']; ?></td>

            <td>

                <?php if ($imagePath !== '') { ?>

                    <img src="<?php echo htmlspecialchars($imagePath); ?>" width="80" alt="Museum">

                <?php } else { ?>

                    —

                <?php } ?>

            </td>

            <td><?php echo htmlspecialchars($row['museum_name']); ?></td>

            <td><?php echo htmlspecialchars($row['city']); ?></td>

            <td><?php echo htmlspecialchars($row['country']); ?></td>

            <td><?php echo (int) $row['painting_count']; ?></td>

            <td>

                <a href="update-museum.php?id=<?php echo (int) $row['museum_id']; ?>">

                    Edit

                </a>

                <a href="delete-museum.php?id=<?php echo (int) $row['museum_id']; ?>">

                    Delete

                </a>

            </td>

        </tr>

        <?php } ?>

    </table>

    <?php } else { ?>

        <p>No museums have been added yet. Use "+ Add Museum" to add the first one.</p>

    <?php } ?>

</div>

<?php include("includes/footer.php"); ?>

</body>

</html>
