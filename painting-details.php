
<?php
include 'includes/connection-db.php';

// Get Painting ID from URL
$id = 0;

if (isset($_GET['painting_id'])) {
    $id = (int) $_GET['painting_id'];
} elseif (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
}

if ($id <= 0) {
    die("Painting not found.");
}

// Fetch painting details, artist, and category
$sql = "SELECT
            p.*,
            a.artist_name,
            c.category_name
        FROM paintings p
        LEFT JOIN artists a
            ON p.artist_id = a.artist_id
        LEFT JOIN categories c
            ON p.category_id = c.category_id
        WHERE p.painting_id = ?";

$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$painting = mysqli_fetch_assoc($result);

if (!$painting) {
    die("Painting not found.");
}

// Split text into separate lines
function getLines($value) {
    if (empty($value)) {
        return [];
    }

    return preg_split("/\r\n|\n|\r/", trim($value));
}

include 'includes/header.php';
?>

<main class="painting-details-page">

    <!-- Painting Information -->
    <section class="painting-hero">

        <div class="painting-image-box">
            <img src="<?php echo htmlspecialchars($painting['image']); ?>"
                 alt="<?php echo htmlspecialchars($painting['title']); ?>">
        </div>

        <div class="painting-meta">

            <h1><?php echo htmlspecialchars($painting['title']); ?></h1>

            <p>
                <strong>Artist:</strong>
                <?php echo htmlspecialchars($painting['artist_name'] ?? 'Unknown'); ?>
            </p>

            <p>
                <strong>Year:</strong>
                <?php echo htmlspecialchars($painting['year'] ?? 'Unknown'); ?>
            </p>

            <p>
                <strong>Category:</strong>
                <?php echo htmlspecialchars($painting['category_name'] ?? 'Unknown'); ?>
            </p>

            <a href="paintings.php" class="back-link">
                Back to Paintings
            </a>

        </div>

    </section>

    <!-- Story -->
    <?php if (!empty($painting['story'])): ?>
        <section class="details-section">
            <h2>The Story Behind the Painting</h2>
            <p>
                <?php echo nl2br(htmlspecialchars($painting['story'])); ?>
            </p>
        </section>
    <?php endif; ?>

    <!-- Hidden Meanings -->
    <?php $meanings = getLines($painting['hidden_meanings']); ?>

    <?php if (!empty($meanings)): ?>
        <section class="details-section">
            <h2>Hidden Meanings &amp; Symbols</h2>

            <ul>
                <?php foreach ($meanings as $meaning): ?>
                    <?php if (trim($meaning) !== ''): ?>
                        <li><?php echo htmlspecialchars($meaning); ?></li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ul>
        </section>
    <?php endif; ?>

    <!-- Mysteries -->
    <?php $questions = getLines($painting['mysteries']); ?>

    <?php if (!empty($questions)): ?>
        <section class="details-section">
            <h2>Mysteries &amp; Frequently Asked Questions</h2>

            <?php foreach ($questions as $question): ?>
                <?php if (trim($question) !== ''): ?>
                    <p><?php echo htmlspecialchars($question); ?></p>
                <?php endif; ?>
            <?php endforeach; ?>

        </section>
    <?php endif; ?>

    <!-- Colors -->
    <?php if (!empty($painting['colors'])): ?>
        <section class="details-section">
            <h2>Colors</h2>
            <p>
                <?php echo nl2br(htmlspecialchars($painting['colors'])); ?>
            </p>
        </section>
    <?php endif; ?>

    <!-- Symbols -->
    <?php if (!empty($painting['symbols'])): ?>
        <section class="details-section">
            <h2>Important Symbols</h2>
            <p>
                <?php echo nl2br(htmlspecialchars($painting['symbols'])); ?>
            </p>
        </section>
    <?php endif; ?>

    <!-- Clothing -->
    <?php if (!empty($painting['clothing'])): ?>
        <section class="details-section">
            <h2>Clothing &amp; Details</h2>
            <p>
                <?php echo nl2br(htmlspecialchars($painting['clothing'])); ?>
            </p>
        </section>
    <?php endif; ?>

</main>

<?php
mysqli_stmt_close($stmt);
include 'includes/footer.php';
?>
