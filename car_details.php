<?php
include 'includes/header.php'; // make sure this sets up $conn (mysqli object)

// Basic validation for car id
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<p>Invalid Car ID.</p>";
    include 'includes/footer.php';
    exit();
}

$car_id = (int) $_GET['id'];

// ===== Fetch car details safely =====
$car = null;
$car_sql = "SELECT c.*, b.brand_name 
            FROM cars c 
            JOIN brands b ON c.brand_id = b.id 
            WHERE c.id = ? LIMIT 1";

if ($stmt = $conn->prepare($car_sql)) {
    $stmt->bind_param("i", $car_id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res && $res->num_rows === 1) {
        $car = $res->fetch_assoc();
    } else {
        echo "<p>Car not found.</p>";
        include 'includes/footer.php';
        exit();
    }
    $stmt->close();
} else {
    // prepare failed (unexpected)
    echo "<p>Database error fetching car details.</p>";
    // Optionally log: error_log("Prepare failed: " . $conn->error);
    include 'includes/footer.php';
    exit();
}

// ===== Fetch reviews safely =====
// We'll attempt to prepare; if the table doesn't exist or prepare fails,
// we'll catch that and display "No reviews yet" instead of crashing.
$reviews = [];
$reviews_sql = "SELECT id, car_id, user_name, rating, review_text, status, created_at 
                FROM reviews 
                WHERE car_id = ? AND status = 'approved' 
                ORDER BY created_at DESC 
                LIMIT 5";

$can_fetch_reviews = true;
if ($reviews_stmt = $conn->prepare($reviews_sql)) {
    if ($reviews_stmt->bind_param("i", $car_id) && $reviews_stmt->execute()) {
        $reviews_result = $reviews_stmt->get_result();
        if ($reviews_result) {
            while ($r = $reviews_result->fetch_assoc()) {
                $reviews[] = $r;
            }
        }
    }
    $reviews_stmt->close();
} else {
    // Could not prepare reviews query — probably table missing or other DB issue.
    $can_fetch_reviews = false;
    // log for debugging
    error_log("Reviews query prepare failed: " . $conn->error);
}

// ===== Gallery images handling =====
$gallery_images = [];
if (!empty($car['gallery'])) {
    $decoded = json_decode($car['gallery'], true);
    if (is_array($decoded)) $gallery_images = $decoded;
}
if (!empty($car['image_path'])) {
    // ensure main image first
    array_unshift($gallery_images, $car['image_path']);
}
if (empty($gallery_images)) {
    // fallback placeholder
    $gallery_images[] = 'placeholder.png'; // ensure this exists in uploads
}

?>
<section class="hero bg-primary text-white py-5">
    <div class="container">
        <div class="hero-content text-center">
            <h1 class="display-4"><?php echo htmlspecialchars($car['brand_name'] . ' ' . $car['model']); ?></h1>
            <p class="lead">Discover all the details about this amazing vehicle.</p>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <!-- Gallery Slider -->
                <div class="car-gallery mb-4">
                    <div class="main-image-container">
                        <img id="main-image" src="/car_showroom/uploads/<?php echo htmlspecialchars($gallery_images[0]); ?>" alt="Main Car Image" class="img-fluid">
                    </div>
                    <?php if (count($gallery_images) > 1): ?>
                        <div class="thumbnails">
                            <?php foreach ($gallery_images as $index => $image): ?>
                                <img src="/car_showroom/uploads/<?php echo htmlspecialchars($image); ?>" alt="Thumbnail <?php echo $index + 1; ?>" class="thumbnail <?php echo $index === 0 ? 'active' : ''; ?>" onclick="changeImage(this.src, this)">
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Full Specs -->
                <div class="car-specs mb-4">
                    <h2>Full Specifications</h2>
                    <div class="specs-grid">
                        <div class="spec-item"><strong>Year:</strong> <?php echo htmlspecialchars($car['year']); ?></div>
                        <div class="spec-item"><strong>Mileage:</strong> <?php echo htmlspecialchars($car['mileage']); ?> miles</div>
                        <div class="spec-item"><strong>Fuel Type:</strong> <?php echo htmlspecialchars($car['fuel_type']); ?></div>
                        <div class="spec-item"><strong>Transmission:</strong> <?php echo htmlspecialchars($car['transmission']); ?></div>
                        <div class="spec-item"><strong>Color:</strong> <?php echo htmlspecialchars($car['color'] ?? 'N/A'); ?></div>
                        <div class="spec-item"><strong>Status:</strong> <?php echo ucfirst(htmlspecialchars($car['status'] ?? 'published')); ?></div>
                    </div>
                </div>

                <!-- Description -->
                <div class="car-description mb-4">
                    <h2>Description</h2>
                    <p><?php echo nl2br(htmlspecialchars($car['description'] ?? 'No description available.')); ?></p>
                </div>

                <!-- Reviews Block -->
                <div class="car-reviews">
                    <h2>Customer Reviews</h2>

                    <?php if (!$can_fetch_reviews): ?>
                        <p>Reviews currently unavailable. <a href="reviews.php">Be the first to leave a review!</a></p>
                    <?php else: ?>
                        <?php if (!empty($reviews)): ?>
                            <div class="reviews-list">
                                <?php foreach ($reviews as $review): ?>
                                    <div class="review-item">
                                        <div class="review-header">
                                            <strong><?php echo htmlspecialchars($review['user_name']); ?></strong>
                                            <div class="rating">
                                                <?php
                                                $rating = (int)$review['rating'];
                                                for ($i = 1; $i <= 5; $i++): ?>
                                                    <i class="fas fa-star <?php echo $i <= $rating ? 'filled' : ''; ?>"></i>
                                                <?php endfor; ?>
                                            </div>
                                        </div>
                                        <p><?php echo nl2br(htmlspecialchars($review['review_text'])); ?></p>
                                        <small class="text-muted"><?php echo date('M d, Y', strtotime($review['created_at'])); ?></small>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <a href="reviews.php" class="btn btn-outline-primary">View All Reviews</a>
                        <?php else: ?>
                            <p>No reviews yet. <a href="reviews.php">Be the first to leave a review!</a></p>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="car-summary sticky-top">
                    <h2><?php echo htmlspecialchars($car['brand_name'] . ' ' . $car['model']); ?></h2>
                    <div class="price-display">$<?php echo number_format($car['price']); ?></div>

                    <div class="quick-specs">
                        <div class="quick-spec"><i class="fas fa-calendar-alt"></i><span><?php echo htmlspecialchars($car['year']); ?></span></div>
                        <div class="quick-spec"><i class="fas fa-tachometer-alt"></i><span><?php echo htmlspecialchars($car['mileage']); ?> miles</span></div>
                        <div class="quick-spec"><i class="fas fa-gas-pump"></i><span><?php echo htmlspecialchars($car['fuel_type']); ?></span></div>
                        <div class="quick-spec"><i class="fas fa-cogs"></i><span><?php echo htmlspecialchars($car['transmission']); ?></span></div>
                    </div>

                    <div class="cta-buttons">
                        <a href="book_test_drive.php?car_id=<?php echo $car['id']; ?>" class="btn btn-primary btn-lg w-100 mb-3">
                            <i class="fas fa-calendar-check"></i> Book Test Drive
                        </a>
                        <a href="contact.php" class="btn btn-outline-primary btn-lg w-100">
                            <i class="fas fa-envelope"></i> Contact Seller
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function changeImage(src, thumbnail) {
    document.getElementById('main-image').src = src;
    document.querySelectorAll('.thumbnail').forEach(t => t.classList.remove('active'));
    thumbnail.classList.add('active');
}
</script>

<style>
/* (keep your CSS — copy from original or maintain updated styles) */
.car-gallery { background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
.main-image-container { height: 400px; overflow: hidden; }
#main-image { width: 100%; height: 100%; object-fit: cover; transition: opacity 0.3s ease; }
.thumbnails { display:flex; gap:10px; padding:15px; background:#f8f9fa; }
.thumbnail { width:80px; height:60px; object-fit:cover; border-radius:6px; cursor:pointer; border:2px solid transparent; transition: border-color .3s; }
.thumbnail.active { border-color: var(--primary-color); }
.car-specs, .car-description, .car-reviews { background:#fff; padding:2rem; border-radius:12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); margin-bottom:2rem; }
.specs-grid { display:grid; grid-template-columns: repeat(auto-fit, minmax(200px,1fr)); gap:1rem; margin-top:1rem; }
.spec-item { padding:.75rem; background:#f8f9fa; border-radius:6px; font-size:.9rem; }
.review-item { border-bottom:1px solid #eee; padding:1rem 0; }
.review-item:last-child { border-bottom:none; }
.review-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:.5rem; }
.rating .fa-star { color:#ddd; } .rating .fa-star.filled { color:#ffc107; }
.car-summary { background:#fff; padding:2rem; border-radius:12px; box-shadow:0 4px 15px rgba(0,0,0,0.1); top:2rem; }
.price-display { font-size:2rem; font-weight:bold; color:var(--primary-color); margin:1rem 0; }
.quick-specs { margin:1.5rem 0; }
.quick-spec { display:flex; align-items:center; margin-bottom:.75rem; }
.quick-spec i { width:20px; margin-right:10px; color:var(--primary-color); }
.cta-buttons .btn { display:flex; align-items:center; justify-content:center; gap:8px; }
</style>

<?php include 'includes/footer.php'; ?>
