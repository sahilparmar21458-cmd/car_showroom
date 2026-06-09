<?php
// Start the session and connect to the database first.
require_once 'includes/db.php';

// --- All PHP logic now runs BEFORE any HTML is output ---

// Check if a car ID is provided in the URL. If not, redirect.
// This is an example of a redirect that might cause the error.
if (isset($_GET['invalid_action'])) {
    header('Location: cars.php'); // This redirect must happen before header.php
    exit();
}

// Now that all logic and potential redirects are done, include the header.
include 'includes/header.php'; 
?>

<div class="container">
    <h2>Our Collection</h2>
    
    <?php
    if (isset($_GET['search_query']) && !empty($_GET['search_query'])) {
        echo "<p>Showing results for: <strong>" . htmlspecialchars($_GET['search_query']) . "</strong></p>";
    } else {
        echo "<p>Browse through our wide selection of quality cars.</p>";
    }
    ?>
    
    <div class="car-grid">
        <?php
        // Base SQL query
        $sql = "SELECT cars.*, brands.brand_name 
                FROM cars 
                JOIN brands ON cars.brand_id = brands.id";

        // Check for a search query
        if (isset($_GET['search_query']) && !empty($_GET['search_query'])) {
            $search_query = $_GET['search_query'];
            $safe_search_query = "%" . $conn->real_escape_string($search_query) . "%";
            
            $sql .= " WHERE cars.model LIKE ? OR brands.brand_name LIKE ?";
            
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ss", $safe_search_query, $safe_search_query);
            $stmt->execute();
            $result = $stmt->get_result();
        } else {
            // Default query for all cars
            $sql .= " ORDER BY created_at DESC";
            $result = $conn->query($sql);
        }

        // Display results
        if ($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<div class='car-card'>";
                echo "<img src='/car_showroom/uploads/" . htmlspecialchars($row['image_path']) . "' alt='Car Image'>";
                echo "<div class='card-content'>";
                echo "<h3>" . htmlspecialchars($row['brand_name']) . " " . htmlspecialchars($row['model']) . "</h3>";
                echo "<p class='price'>$" . number_format($row['price']) . "</p>";
                echo "<div class='specs'><span><i class='fas fa-calendar-alt'></i> " . $row['year'] . "</span><span><i class='fas fa-tachometer-alt'></i> " . htmlspecialchars($row['mileage']) . "</span></div>";
                echo "<a href='car_details.php?id=" . $row['id'] . "' class='btn-details'>View Details</a>";
                echo "</div>";
                echo "</div>";
            }
        } else {
            echo "<p>No cars match your search or are available at the moment.</p>";
        }
        ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>