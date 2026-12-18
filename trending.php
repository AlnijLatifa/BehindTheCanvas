
<?php
include 'includes/connection-db.php';
include 'includes/header.php';

// Fetch paintings from the database
$sql = "SELECT paintings.painting_id,
               paintings.title,
               paintings.year,
               paintings.image,
               artists.artist_name
        FROM paintings
        LEFT JOIN artists
        ON paintings.artist_id = artists.artist_id
        ORDER BY paintings.painting_id DESC";

$result = mysqli_query($con, $sql);
?>

<main class="trending-page">

    <section class="trending-hero">
        <p class="trending-subtitle">EXPLORE THE WORLD OF ART</p>
        <h1>Trending Artworks</h1>
        <p>
            Discover remarkable artworks, explore their stories,
            and uncover the beauty behind every masterpiece.
        </p>
    </section>

    <section class="trending-gallery">
        <div class="trending-heading">
            <h2>Artworks to Explore</h2>
            <p>A collection of remarkable masterpieces</p>
        </div>

        <div class="trending-grid">

            <?php if ($result && mysqli_num_rows($result) > 0) { ?>

                <?php while ($painting = mysqli_fetch_assoc($result)) { ?>

                    <article class="trending-card">

                        <div class="trending-image">
                            <img
                                src="<?php echo htmlspecialchars($painting['image']); ?>"
                                alt="<?php echo htmlspecialchars($painting['title']); ?>"
                            >
                        </div>

                        <div class="trending-card-info">
                            <h3>
                                <?php echo htmlspecialchars($painting['title']); ?>
                            </h3>

                            <p>
                                <?php echo htmlspecialchars($painting['artist_name'] ?? 'Unknown Artist'); ?>
                            </p>

                            <a href="painting-details.php?id=<?php echo (int)$painting['painting_id']; ?>">
                                View Details →
                            </a>
                        </div>

                    </article>

                <?php } ?>

            <?php } else { ?>

                <p>No artworks are available at the moment.</p>

            <?php } ?>

        </div>
    </section>

</main>

<?php include 'includes/footer.php'; ?>
