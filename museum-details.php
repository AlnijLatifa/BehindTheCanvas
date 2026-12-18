
<?php
require_once 'includes/connection-db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Get museum name
$sql = "SELECT museum_name, city, country FROM museums WHERE museum_id = ?";
$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$museum = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$museum) {
    exit('Museum not found.');
}

// Get museum paintings
$sql = "SELECT painting_id, title, year, image
        FROM paintings
        WHERE museum_id = ?
        ORDER BY painting_id ASC";

$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);

$paintings = mysqli_stmt_get_result($stmt);

include 'includes/header.php';
?>

<style>
.museum-paintings-page {
    background: #f5f1e7;
    min-height: 80vh;
    padding: 45px 7%;
}

.museum-paintings-page h1 {
    color: #493629;
    text-align: center;
    font-size: 36px;
    margin-bottom: 35px;
}

.museum-location {
    color: #8b7965;
    text-align: center;
    font-size: 19px;
    margin: -25px 0 35px;
}

.museum-paintings-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 25px;
}

.museum-painting-card {
    background: #fffefa;
    border: 1px solid #e5ded1;
    text-decoration: none;
    overflow: hidden;
    transition: 0.3s;
}

.museum-painting-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(70,48,32,0.12);
}

.museum-painting-card img {
    width: 100%;
    height: 250px;
    object-fit: cover;
    display: block;
}

.museum-painting-card h2 {
    color: #493629;
    font-size: 21px;
    font-weight: normal;
    padding: 0 15px;
}

.museum-painting-card p {
    color: #8b7965;
    padding: 0 15px 12px;
    font-size: 17px;
}

.museum-empty {
    text-align: center;
    color: #806a54;
    font-size: 20px;
}

@media (max-width: 900px) {
    .museum-paintings-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 600px) {
    .museum-paintings-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<main class="museum-paintings-page">

    <h1>
        <?php echo htmlspecialchars($museum['museum_name']); ?>
    </h1>

    <p class="museum-location">
        <?php echo htmlspecialchars($museum['city'] . ', ' . $museum['country']); ?>
    </p>

    <?php if (mysqli_num_rows($paintings) > 0): ?>

        <section class="museum-paintings-grid">

            <?php while ($painting = mysqli_fetch_assoc($paintings)): ?>

                <a
                    class="museum-painting-card"
                    href="painting-details.php?painting_id=<?php echo (int)$painting['painting_id']; ?>"
                >

                    <img
                        src="<?php echo htmlspecialchars($painting['image']); ?>"
                        alt="<?php echo htmlspecialchars($painting['title']); ?>"
                    >

                    <h2>
                        <?php echo htmlspecialchars($painting['title']); ?>
                    </h2>

                    <p>
                        <?php echo htmlspecialchars($painting['year'] ?? ''); ?>
                    </p>

                </a>

            <?php endwhile; ?>

        </section>

    <?php else: ?>

        <p class="museum-empty">
            No paintings are available for this museum.
        </p>

    <?php endif; ?>

</main>

<?php
mysqli_stmt_close($stmt);
include 'includes/footer.php';
?>
