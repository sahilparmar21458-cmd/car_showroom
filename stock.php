<?php
require_once 'includes/db.php';
include 'includes/header.php';

// Get stock statistics
$total_cars = $conn->query("SELECT COUNT(*) as count FROM cars")->fetch_assoc()['count'];
$available_cars = $conn->query("SELECT COUNT(*) as count FROM cars WHERE status = 'available'")->fetch_assoc()['count'];
$sold_cars = $conn->query("SELECT COUNT(*) as count FROM cars WHERE status = 'sold'")->fetch_assoc()['count'];
$reserved_cars = $conn->query("SELECT COUNT(*) as count FROM cars WHERE status = 'reserved'")->fetch_assoc()['count'];

// Filter
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';
?>

<section class="hero bg-primary text-white py-5">
    <div class="container">
        <div class="hero-content text-center">
            <h1 class="display-4">Car Stock & Inventory</h1>
            <p class="lead">Check our current inventory and availability</p>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <!-- Stock Statistics -->
        <div class="row mb-5">
            <div class="col-md-3">
                <div class="card text-center stock-card">
                    <div class="card-body">
                        <i class="fas fa-car fa-3x text-primary mb-3"></i>
                        <h5 class="card-title">Total Cars</h5>
                        <h2 class="text-primary"><?php echo $total_cars; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center stock-card">
                    <div class="card-body">
                        <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                        <h5 class="card-title">Available</h5>
                        <h2 class="text-success"><?php echo $available_cars; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center stock-card">
                    <div class="card-body">
                        <i class="fas fa-clock fa-3x text-warning mb-3"></i>
                        <h5 class="card-title">Reserved</h5>
                        <h2 class="text-warning"><?php echo $reserved_cars; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center stock-card">
                    <div class="card-body">
                        <i class="fas fa-times-circle fa-3x text-danger mb-3"></i>
                        <h5 class="card-title">Sold</h5>
                        <h2 class="text-danger"><?php echo $sold_cars; ?></h2>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="get" class="row g-3">
                    <div class="col-md-6">
                        <label for="status" class="form-label">Status</label>
                        <select name="status" id="status" class="form-select">
                            <option value="">All Statuses</option>
                            <option value="available" <?php echo $status_filter == 'available' ? 'selected' : ''; ?>>Available</option>
                            <option value="reserved" <?php echo $status_filter == 'reserved' ? 'selected' : ''; ?>>Reserved</option>
                            <option value="sold" <?php echo $status_filter == 'sold' ? 'selected' : ''; ?>>Sold</option>
                        </select>
                    </div>
                    <div class="col-md-6 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">Filter</button>
                        <a href="stock.php" class="btn btn-secondary">Clear</a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Stock Table -->
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">Current Inventory</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Brand & Model</th>
                                <th>Year</th>
                                <th>Price</th>
                                <th>Mileage</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Build query with filters
                            $sql = "SELECT c.*, b.brand_name FROM cars c JOIN brands b ON c.brand_id = b.id WHERE 1=1";
                            $params = [];
                            $types = '';

                            if (!empty($status_filter)) {
                                $sql .= " AND c.status = ?";
                                $params[] = $status_filter;
                                $types .= 's';
                            }



                            $sql .= " ORDER BY c.created_at DESC";

                            $stmt = $conn->prepare($sql);
                            if (!empty($params)) {
                                $stmt->bind_param($types, ...$params);
                            }
                            $stmt->execute();
                            $result = $stmt->get_result();

                            if ($result->num_rows > 0) {
                                while($car = $result->fetch_assoc()) {
                                    $status_class = match($car['status']) {
                                        'available' => 'success',
                                        'reserved' => 'warning',
                                        'sold' => 'danger',
                                        default => 'secondary'
                                    };
                                    $status_icon = match($car['status']) {
                                        'available' => 'check-circle',
                                        'reserved' => 'clock',
                                        'sold' => 'times-circle',
                                        default => 'question-circle'
                                    };

                                    echo "<tr>";
                                    echo "<td><img src='/car_showroom/uploads/" . htmlspecialchars($car['image_path']) . "' alt='Car' style='width: 80px; height: 60px; object-fit: cover; border-radius: 5px;'></td>";
                                    echo "<td><strong>" . htmlspecialchars($car['brand_name']) . " " . htmlspecialchars($car['model']) . "</strong></td>";
                                    echo "<td>" . htmlspecialchars($car['year']) . "</td>";
                                    echo "<td>$" . number_format($car['price']) . "</td>";
                                    echo "<td>" . htmlspecialchars($car['mileage']) . "</td>";
                                    echo "<td><span class='badge bg-" . $status_class . "'><i class='fas fa-" . $status_icon . "'></i> " . ucfirst($car['status']) . "</span></td>";
                                    echo "<td><a href='car_details.php?id=" . $car['id'] . "' class='btn btn-sm btn-outline-primary'>View Details</a></td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='7' class='text-center'>No cars found matching your criteria.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>


    </div>
</section>

<style>
.stock-card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 8px 32px rgba(0,0,0,0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.stock-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 40px rgba(0,0,0,0.15);
}

.table th {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    font-weight: 600;
    border: none;
}

.table td {
    vertical-align: middle;
}

.badge {
    font-size: 0.8rem;
    padding: 0.5rem 0.75rem;
}

.card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.card-header {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-bottom: none;
    border-radius: 15px 15px 0 0 !important;
    font-weight: 600;
}

.btn-outline-primary:hover {
    background-color: #007bff;
    border-color: #007bff;
}
</style>

<?php include 'includes/footer.php'; ?>
