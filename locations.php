
<?php
require_once 'includes/connection-db.php';
require_once 'includes/museum-functions.php';

// Get all museums (including those with no paintings yet)
$sql = "SELECT
            m.museum_id,
            m.museum_name,
            m.city,
            m.country,
            m.image,
            COUNT(p.painting_id) AS painting_count
        FROM museums m
        LEFT JOIN paintings p
            ON m.museum_id = p.museum_id
        WHERE m.museum_name NOT LIKE 'Private Collection%'
        GROUP BY
            m.museum_id,
            m.museum_name,
            m.city,
            m.country,
            m.image
        ORDER BY m.museum_name ASC";

$result = mysqli_query($con, $sql);

// Get the titles of paintings linked to a museum, grouped by museum
$museumPaintings = [];

$paintingsResult = mysqli_query(
    $con,
    "SELECT museum_id, title
     FROM paintings
     WHERE museum_id IS NOT NULL
     ORDER BY title ASC"
);

if ($paintingsResult) {
    while ($row = mysqli_fetch_assoc($paintingsResult)) {
        $museumPaintings[(int)$row['museum_id']][] = $row['title'];
    }
}

// Number of painting titles shown on each card
$titlesPerCard = 3;

include 'includes/header.php';
?>

<style>
.locations-page {
    padding: 35px 7% 60px;
    background-color: #f5f1e7;
    min-height: 80vh;
}

.locations-intro {
    text-align: center;
    color: #806a54;
    font-size: 23px;
    margin: 0 auto 40px;
}

.locations-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 26px;
}

.location-card {
    display: block;
    text-decoration: none;
    color: inherit;
    background-color: #fffefa;
    border: 1px solid #e5ded1;
    border-radius: 5px;
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    cursor: pointer;
}

.location-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(70, 48, 32, 0.12);
}

.location-card img {
    width: 100%;
    height: 185px;
    object-fit: cover;
    display: block;
}

.location-info {
    padding: 14px 18px 18px;
}

.location-info h2 {
    color: #493629;
    font-size: 22px;
    font-weight: normal;
    margin: 0 0 8px;
}

.location-info p {
    color: #8b7965;
    font-size: 19px;
    margin: 7px 0;
}

.location-count {
    font-size: 18px;
}

.location-paintings {
    font-style: italic;
}

.locations-empty {
    text-align: center;
    color: #806a54;
    font-size: 20px;
    grid-column: 1 / -1;
}

@media (max-width: 900px) {
    .locations-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 600px) {
    .locations-grid {
        grid-template-columns: 1fr;
    }

    .locations-page {
        padding: 25px 5%;
    }
}
</style>

<main class="locations-page">

    <p class="locations-intro">
        Explore the museums and places connected to the artworks in our collection.
    </p>

    <section class="locations-grid">

        <?php if ($result && mysqli_num_rows($result) > 0): ?>

            <?php while ($museum = mysqli_fetch_assoc($result)): ?>

                <?php
                $museumName = trim($museum['museum_name']);
                $imagePath = museumImagePath($museum);
                $titles = $museumPaintings[(int)$museum['museum_id']] ?? [];
                ?>

                <a
                    href="museum-details.php?id=<?php echo (int)$museum['museum_id']; ?>"
                    class="location-card"
                >

                    <?php if ($imagePath !== ''): ?>

                        <img
                            src="<?php echo htmlspecialchars($imagePath); ?>"
                            alt="<?php echo htmlspecialchars($museumName); ?>"
                        >

                    <?php endif; ?>

                    <div class="location-info">

                        <h2>
                            <?php echo htmlspecialchars($museumName); ?>
                        </h2>

                        <p>
                            <?php
                            echo htmlspecialchars(
                                $museum['city'] . ', ' . $museum['country']
                            );
                            ?>
                        </p>

                        <p class="location-count">
                            <?php echo (int)$museum['painting_count']; ?>
                            painting(s) in our collection
                        </p>

                        <?php if (count($titles) > 0): ?>

                            <p class="location-paintings">
                                <?php
                                echo htmlspecialchars(
                                    implode(', ', array_slice($titles, 0, $titlesPerCard))
                                );

                                if (count($titles) > $titlesPerCard) {
                                    echo ' and ' . (count($titles) - $titlesPerCard) . ' more';
                                }
                                ?>
                            </p>

                        <?php endif; ?>

                    </div>

                </a>

            <?php endwhile; ?>

        <?php else: ?>

            <p class="locations-empty">
                No museums have been added yet.
            </p>

        <?php endif; ?>

    </section>

</main>

<?php include 'includes/footer.php'; ?>
