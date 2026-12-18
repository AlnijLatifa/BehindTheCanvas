
<?php
require_once 'includes/connection-db.php';
require_once 'includes/artist-functions.php';

// Get artist ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    http_response_code(404);
    exit('Artist not found.');
}

// Get artist information
$sql = "SELECT artist_id, artist_name, biography, art_style, image
        FROM artists
        WHERE artist_id = ?";

$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);

$artistResult = mysqli_stmt_get_result($stmt);
$artist = mysqli_fetch_assoc($artistResult);

mysqli_stmt_close($stmt);

if (!$artist) {
    http_response_code(404);
    exit('Artist not found.');
}


// Find the correct image file (admin upload first, then the project's portrait)
$artistName = trim($artist['artist_name']);

$file = artistImageFile($artist);


// Check that the image actually exists
$imageDirectory = __DIR__ . '/images/artists/';
$imageUrl = '';

if ($file !== '' && is_file($imageDirectory . $file)) {

    $projectPath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

    $imageUrl = $projectPath . '/images/artists/' . rawurlencode($file);
}


// Get paintings belonging to this artist
$paintingsSql = "SELECT painting_id, title, year, image
                 FROM paintings
                 WHERE artist_id = ?
                 ORDER BY painting_id ASC";

$paintingsStmt = mysqli_prepare($con, $paintingsSql);

mysqli_stmt_bind_param($paintingsStmt, 'i', $id);
mysqli_stmt_execute($paintingsStmt);

$paintingsResult = mysqli_stmt_get_result($paintingsStmt);


// Include header
include 'includes/header.php';
?>

<link rel="stylesheet" href="artists.css">


<main class="artist-details-page">

    <!-- Artist Profile -->

    <section class="artist-profile">

        <?php if ($imageUrl !== ''): ?>

            <img
                src="<?php echo htmlspecialchars($imageUrl); ?>"
                alt="<?php echo htmlspecialchars($artistName); ?>"
            >

        <?php else: ?>

            <div class="artist-image-placeholder artist-profile-placeholder">
                Portrait unavailable
            </div>

        <?php endif; ?>


        <div>

            <span class="artists-kicker">
                ARTIST PROFILE
            </span>


            <h1>
                <?php echo htmlspecialchars($artistName); ?>
            </h1>


            <?php if (!empty($artist['art_style'])): ?>

                <p class="artist-style">
                    <?php echo htmlspecialchars($artist['art_style']); ?>
                </p>

            <?php endif; ?>


            <?php if (!empty($artist['biography'])): ?>

                <p>
                    <?php echo nl2br(htmlspecialchars($artist['biography'])); ?>
                </p>

            <?php else: ?>

                <p>
                    Biography information will be added soon.
                </p>

            <?php endif; ?>


            <a href="artists.php" class="back-button">
                Back to Artists
            </a>

        </div>

    </section>



    <!-- Artist Paintings -->

    <h2 class="artist-section-title">
        Paintings by <?php echo htmlspecialchars($artistName); ?>
    </h2>


    <?php if ($paintingsResult && mysqli_num_rows($paintingsResult) > 0): ?>

        <section class="artist-paintings-grid">

            <?php while ($painting = mysqli_fetch_assoc($paintingsResult)): ?>

                <a
                    class="artist-painting-card"
                    href="painting-details.php?painting_id=<?php echo (int)$painting['painting_id']; ?>"
                >

                    <img
                        src="<?php echo htmlspecialchars($painting['image']); ?>"
                        alt="<?php echo htmlspecialchars($painting['title']); ?>"
                    >

                    <div>

                        <h3>
                            <?php echo htmlspecialchars($painting['title']); ?>
                        </h3>

                        <p>
                            <?php echo htmlspecialchars($painting['year'] ?? ''); ?>
                        </p>

                    </div>

                </a>

            <?php endwhile; ?>

        </section>

    <?php else: ?>

        <p class="artist-empty">
            There are no paintings linked to this artist yet.
        </p>

    <?php endif; ?>

</main>


<?php

mysqli_stmt_close($paintingsStmt);

include 'includes/footer.php';

?>
