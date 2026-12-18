
<?php
require_once 'includes/connection-db.php';
require_once 'includes/artist-functions.php';


$sql = "SELECT artist_id, artist_name, biography, art_style, image
        FROM artists ORDER BY artist_name ASC";

$result = mysqli_query($con, $sql);

include 'includes/header.php';
?>
<link rel="stylesheet" href="artists.css">

<main class="artists-page">
    <section class="artists-intro">
        <span class="artists-kicker">THE MINDS BEHIND THE MASTERPIECES</span>
        <h2>Meet the Artists</h2>
        <p>Discover the artists behind the paintings and explore their styles and stories.</p>
    </section>

    <?php if ($result && mysqli_num_rows($result) > 0): ?>
        <section class="artists-grid">

            <?php while ($artist = mysqli_fetch_assoc($result)): ?>

                <?php
                $name = $artist['artist_name'];

                // Admin-uploaded image first, then the project's portrait for this name
                $file = artistImageFile($artist);

                $imagePath = artistImagePath($artist);
                ?>

                <a class="artist-card"
                   href="artist-details.php?id=<?php echo (int)$artist['artist_id']; ?>">

                    <?php if ($file !== ''): ?>

                        <img
                            src="<?php echo htmlspecialchars($imagePath); ?>"
                            alt="<?php echo htmlspecialchars($name); ?>"
                        >

                    <?php else: ?>

                        <div class="artist-image-placeholder"
                             aria-label="No artist image available">
                            Portrait unavailable
                        </div>

                    <?php endif; ?>

                    <div class="artist-card-body">
                        <h3><?php echo htmlspecialchars($name); ?></h3>

                        <p>
                            <?php echo htmlspecialchars($artist['art_style'] ?? ''); ?>
                        </p>

                        <span class="artist-link">
                            Discover Artist &rarr;
                        </span>
                    </div>

                </a>

            <?php endwhile; ?>

        </section>

    <?php else: ?>

        <p class="artist-empty">
            No artists are available in the database yet.
        </p>

    <?php endif; ?>

</main>

<?php include 'includes/footer.php'; ?>
