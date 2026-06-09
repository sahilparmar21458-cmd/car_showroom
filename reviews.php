<?php
include 'includes/header.php';

// Generate CSRF token if not set
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Check if reviews table exists
$table_exists = $conn->query("SHOW TABLES LIKE 'reviews'")->num_rows > 0;

if (!$table_exists) {
    echo '<div class="alert alert-warning text-center mt-5">Reviews table not found. Please run the migration: <code>migrations/002_create_reviews_and_contacts.sql</code></div>';
    include 'includes/footer.php';
    exit;
}

// Handle form submission
$message = '';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF check
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $errors[] = 'Invalid request.';
    } else {
        $user_name = trim($_POST['user_name'] ?? '');
        $rating = (int)($_POST['rating'] ?? 0);
        $review_text = trim($_POST['review_text'] ?? '');
        $car_id = !empty($_POST['car_id']) ? (int)$_POST['car_id'] : null;

        // Validation
        if (empty($user_name)) $errors[] = 'Name is required.';
        if ($rating < 1 || $rating > 5) $errors[] = 'Rating must be between 1 and 5.';
        if (empty($review_text)) $errors[] = 'Review text is required.';

        if (empty($errors)) {
            $stmt = $conn->prepare("INSERT INTO reviews (car_id, user_name, rating, review_text, status) VALUES (?, ?, ?, ?, 'pending')");
            $stmt->bind_param("isis", $car_id, $user_name, $rating, $review_text);
            if ($stmt->execute()) {
                $message = '<div class="alert alert-success">Thank you for your review! It will be published after approval.</div>';
            } else {
                $message = '<div class="alert alert-danger">Error submitting review. Please try again.</div>';
            }
            $stmt->close();
        } else {
            $message = '<div class="alert alert-danger"><ul>';
            foreach ($errors as $error) {
                $message .= '<li>' . htmlspecialchars($error) . '</li>';
            }
            $message .= '</ul></div>';
        }
    }
}

// Get average rating and total reviews
$result = $conn->query("SELECT AVG(rating) as avg_rating, COUNT(*) as total_reviews FROM reviews WHERE status = 'approved'");
$rating_data = $result->fetch_assoc();
$avg_rating = round($rating_data['avg_rating'] ?? 0, 1);
$total_reviews = $rating_data['total_reviews'] ?? 0;

// Pagination
$limit = 10;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $limit;

// Get paginated reviews
$sql = "SELECT r.*, c.model AS car_model, b.brand_name FROM reviews r LEFT JOIN cars c ON r.car_id = c.id LEFT JOIN brands b ON c.brand_id = b.id WHERE r.status = 'approved' ORDER BY r.created_at DESC LIMIT ? OFFSET ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $limit, $offset);
$stmt->execute();
$reviews_result = $stmt->get_result();

// Get total approved reviews for pagination
$total_result = $conn->query("SELECT COUNT(*) as total FROM reviews WHERE status = 'approved'");
$total_reviews_count = $total_result->fetch_assoc()['total'];
$total_pages = ceil($total_reviews_count / $limit);
?>

<section class="hero bg-primary text-white py-5">
    <div class="container">
        <div class="hero-content text-center">
            <h1 class="display-4">Customer Reviews</h1>
            <p class="lead">See what our customers are saying about their experience with us.</p>
        </div>
    </div>
</section>

<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="text-center mb-5">
                    <h2>Average Rating</h2>
                    <div class="rating-stars mb-2">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <i class="fas fa-star <?php echo $i <= $avg_rating ? 'text-warning' : 'text-muted'; ?>"></i>
                        <?php endfor; ?>
                    </div>
                    <p class="h4"><?php echo $avg_rating; ?> out of 5 (<?php echo $total_reviews; ?> reviews)</p>
                </div>

                <div class="card shadow mb-5">
                    <div class="card-body">
                        <h3 class="card-title mb-4">Share Your Experience</h3>
                        <?php echo $message; ?>
                        <form method="post" action="reviews.php">
                            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                            <div class="mb-3">
                                <input type="text" name="user_name" class="form-control" placeholder="Your Name" required>
                            </div>
                            <div class="mb-3">
                                <select name="car_id" class="form-select">
                                    <option value="">Select a Car (Optional)</option>
                                    <?php
                                    $cars_result = $conn->query("SELECT id, model, brand_name FROM cars JOIN brands ON cars.brand_id = brands.id ORDER BY brand_name, model");
                                    while ($car = $cars_result->fetch_assoc()) {
                                        echo "<option value='" . $car['id'] . "'>" . htmlspecialchars($car['brand_name'] . ' ' . $car['model']) . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Rating:</label>
                                <div class="rating-input">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <input type="radio" name="rating" value="<?php echo $i; ?>" id="star<?php echo $i; ?>" required>
                                        <label for="star<?php echo $i; ?>" class="me-1"><i class="fas fa-star"></i></label>
                                    <?php endfor; ?>
                                </div>
                            </div>
                            <div class="mb-3">
                                <textarea name="review_text" class="form-control" rows="4" placeholder="Your Review" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Submit Review</button>
                        </form>
                    </div>
                </div>

                <div class="reviews-list">
                    <?php if ($reviews_result->num_rows > 0): ?>
                        <?php while ($review = $reviews_result->fetch_assoc()): ?>
                            <div class="card shadow mb-3">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h5 class="card-title mb-0"><?php echo htmlspecialchars($review['user_name']); ?></h5>
                                        <div class="review-rating">
                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                                <i class="fas fa-star <?php echo $i <= $review['rating'] ? 'text-warning' : 'text-muted'; ?>"></i>
                                            <?php endfor; ?>
                                        </div>
                                    </div>
                                    <?php if ($review['car_id']): ?>
                                        <p class="text-primary fw-bold mb-2"><?php echo htmlspecialchars($review['brand_name'] . ' ' . $review['car_model']); ?></p>
                                    <?php endif; ?>
                                    <p class="card-text"><?php echo nl2br(htmlspecialchars($review['review_text'])); ?></p>
                                    <small class="text-muted"><?php echo date('M d, Y', strtotime($review['created_at'])); ?></small>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p class="text-center">No reviews yet. Be the first to leave a review!</p>
                    <?php endif; ?>
                </div>

                <?php if ($total_pages > 1): ?>
                    <nav aria-label="Review pagination" class="mt-4">
                        <ul class="pagination justify-content-center">
                            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                                    <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                                </li>
                            <?php endfor; ?>
                        </ul>
                    </nav>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<style>
.rating-input {
    display: flex;
    align-items: center;
}
.rating-input input[type="radio"] {
    display: none;
}
.rating-input label {
    cursor: pointer;
    font-size: 1.5rem;
    color: #ddd;
}
.rating-input input[type="radio"]:checked ~ label,
.rating-input label:hover,
.rating-input label:hover ~ label {
    color: #ffc107;
}
</style>

<?php include 'includes/footer.php'; ?>
