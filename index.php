<?php include 'includes/connection-db.php'; ?>
<?php include 'includes/header.php'; ?>

<?php
$sql = "SELECT
    p.painting_id,
    p.title,
    p.image,
    a.artist_name
FROM paintings p
INNER JOIN artists a
    ON p.artist_id = a.artist_id
WHERE p.is_featured = 1
ORDER BY p.painting_id";

$result = mysqli_query($con, $sql);

if (!$result) {
    die("Query Error: " . mysqli_error($con));
}
?>

<main>

    <!-- Hero Section -->
    <section id="hero">

        <div class="hero-content">

            <h2>Every Painting Has a Story.</h2>

            <p>
                Discover the stories, mysteries, and hidden meanings
                behind the world's most famous paintings.
            </p>

            <a href="paintings.php" class="hero-button">
                Explore Paintings
            </a>

        </div>

        <img src="images/monalisa.jpeg" alt="Mona Lisa painting">

    </section>



<!-- Featured Paintings Section -->
<section id="featured">

    <div class="section-heading">
        <h2>Explore Famous Masterpieces</h2>
        <p>Discover the stories behind timeless works of art.</p>
    </div>

    <div class="painting-container">

        <?php if ($result && mysqli_num_rows($result) > 0): ?>

            <?php while ($painting = mysqli_fetch_assoc($result)): ?>

                <a href="painting-details.php?id=<?php echo $painting['painting_id']; ?>"
                   class="painting-card">

                    <img src="<?php echo htmlspecialchars($painting['image']); ?>"
                         alt="<?php echo htmlspecialchars($painting['title']); ?>">

                    <h3><?php echo htmlspecialchars($painting['title']); ?></h3>

                    <p><?php echo htmlspecialchars($painting['artist_name']); ?></p>

                </a>

            <?php endwhile; ?>

        <?php else: ?>
            <p>No featured paintings available.</p>
        <?php endif; ?>

    </div>
</section>



    <!-- Behind the Mystery Section -->
    <section id="mystery">

        <div class="mystery-content">

            <h2>Behind the Mystery</h2>

            <h3>
                What Makes the Mona Lisa's Smile So Mysterious?
            </h3>

            <p>
                Discover the hidden details, artistic techniques,
                and fascinating theories behind one of the
                world's most famous paintings.
            </p>

            <a href="painting-details.php?id=5" class="mystery-button">
                Discover More
            </a>

        </div>

        <img src="images/monalisa.jpeg" alt="Mona Lisa painting">

    </section>

</main>

<?php include 'includes/footer.php'; ?>
