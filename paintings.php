<?php
require_once 'includes/connection-db.php';

// 1. Fetch all categories from the database for the filter buttons
$categories = [];
$catSql = "SELECT category_id, category_name FROM categories ORDER BY category_name ASC";
$catResult = mysqli_query($con, $catSql);
if ($catResult) {
    while ($catRow = mysqli_fetch_assoc($catResult)) {
        $categories[] = $catRow['category_name'];
    }
}

// 2. Fetch all paintings with their artist name and category name
$sql = "SELECT
            p.painting_id,
            p.title,
            p.year,
            p.image,
            a.artist_name,
            c.category_name
        FROM paintings p
        LEFT JOIN artists a ON p.artist_id = a.artist_id
        LEFT JOIN categories c ON p.category_id = c.category_id
        ORDER BY p.painting_id ASC";

$result = mysqli_query($con, $sql);

include 'includes/header.php';
?>

<main id="paintings-page">

    <section id="featured">

        <div class="section-heading">
            <h2>Explore Famous Paintings</h2>
            <p>
                Discover the stories and hidden meanings behind famous masterpieces.
            </p>
        </div>

        <!-- Search & Category Filter Controls -->
        <div class="gallery-controls" aria-label="Search and filter paintings">
            <input
                type="text"
                id="searchInput"
                class="search-input"
                placeholder="Search by painting title or artist..."
            >

            <div class="filter-buttons" id="filterButtons">
                <button type="button" class="filter-btn active" data-category="all">All</button>
                <?php foreach ($categories as $categoryName): ?>
                    <button
                        type="button"
                        class="filter-btn"
                        data-category="<?php echo htmlspecialchars($categoryName); ?>"
                    >
                        <?php echo htmlspecialchars($categoryName); ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Dynamic Paintings Grid from MySQL -->
        <div class="painting-container" id="paintingsGrid">
            <?php if ($result && mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <?php
                        $paintingId   = (int) $row['painting_id'];
                        $title        = $row['title'] ?? 'Untitled';
                        $year         = $row['year'] ?? '';
                        $image        = $row['image'] ?? '';
                        $artistName   = $row['artist_name'] ?? 'Unknown Artist';
                        $categoryName = $row['category_name'] ?? 'Uncategorized';
                        $metaLabel    = $year !== '' ? $categoryName . ' · ' . $year : $categoryName;
                    ?>
                    <a href="painting-details.php?painting_id=<?php echo $paintingId; ?>"
                       class="painting-card"
                       data-category="<?php echo htmlspecialchars($categoryName); ?>"
                       data-title="<?php echo htmlspecialchars($title); ?>"
                       data-artist="<?php echo htmlspecialchars($artistName); ?>">
                        <img src="<?php echo htmlspecialchars($image); ?>"
                             alt="<?php echo htmlspecialchars($title); ?>">
                        <span class="painting-category"><?php echo htmlspecialchars($metaLabel); ?></span>
                        <h3><?php echo htmlspecialchars($title); ?></h3>
                        <p><?php echo htmlspecialchars($artistName); ?></p>
                    </a>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="no-results">No paintings found in the database.</p>
            <?php endif; ?>
        </div>

        <p id="noResultsMsg" class="no-results" style="display: none;">
            No paintings match your search or filter.
        </p>

    </section>

</main>

<script src="script.js"></script>
<?php include 'includes/footer.php'; ?>