<?php

require_once("includes/auth.php");

include("includes/connection-db.php");

$query = "SELECT p.*, m.museum_name
          FROM paintings p
          LEFT JOIN museums m
            ON p.museum_id = m.museum_id";

$result = mysqli_query($con, $query);

?>

<!DOCTYPE html>

<html>

<head>

    <title>Manage Paintings</title>

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="admin.css">

</head>

<body>

<?php include("includes/header.php"); ?>

<div class="admin-container">

    <h1>Manage Paintings</h1>
    <p>

    Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>

</p>

<a href="admin-logout.php">Logout</a>

    <a href="add-painting.php">+ Add Painting</a>

    <a href="manage-museums.php">Manage Museums</a>

    <a href="manage-artists.php">Manage Artists</a>

    <table border="1">

        <tr>

            <th>ID</th>

            <th>Image</th>

            <th>Painting Name</th>

            <th>Year</th>

            <th>Museum</th>

            <th>Actions</th>

        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>

        <tr>

            <td><?php echo $row['painting_id']; ?></td>

            <td>

                <img src="<?php echo htmlspecialchars($row['image']); ?>" width="80" alt="Painting">

            </td>

            <td><?php echo htmlspecialchars($row['title']); ?></td>

            <td><?php echo htmlspecialchars($row['year'] ?? ''); ?></td>

            <td><?php echo htmlspecialchars($row['museum_name'] ?? 'Not specified'); ?></td>

            <td>

                <a href="update-painting.php?id=<?php echo $row['painting_id']; ?>">

                    Edit

                </a>

                <a href="delete-painting.php?id=<?php echo $row['painting_id']; ?>">

                    Delete

                </a>

            </td>

        </tr>

        <?php } ?>

    </table>

</div>

<?php include("includes/footer.php"); ?>

</body>

</html>