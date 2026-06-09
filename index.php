<?php include 'includes/header.php'; ?>

<section class="hero">
    <div class="hero-content">
        <h1>Find Your Next Ride</h1>
        <p>Premium quality cars with the best prices. Your dream car is just a click away.</p>
        <a href="cars.php" class="btn btn-primary">View Inventory</a>
        <a href="#featured-cars" class="btn btn-secondary">See Featured Cars</a>
    </div>
</section>

<section class="search-bar-section">
    <div class="container">
        <form action="cars.php" method="GET" class="search-form">
            <input type="text" name="search" placeholder="Search by Make or Model (e.g., Audi R8)...">
            <button type="submit" class="btn btn-primary">Search</button>
        </form>
    </div>
</section>

<section class="features-section">
    <div class="container">
        <div class="feature">
            <i class="fas fa-check-circle"></i>
            <h3>Quality Guaranteed</h3>
            <p>Every car passes a rigorous 150-point inspection.</p>
        </div>
        <div class="feature">
            <i class="fas fa-hand-holding-usd"></i>
            <h3>Easy Financing</h3>
            <p>We offer flexible financing options to fit your budget.</p>
        </div>
        <div class="feature">
            <i class="fas fa-exchange-alt"></i>
            <h3>Trade-In Value</h3>
            <p>Get a competitive offer for your current vehicle.</p>
        </div>
    </div>
</section>

<section id="featured-cars" class="car-listing-section">
    <div class="container">
        <h2>Latest Arrivals</h2>
        <div class="car-grid">
            <?php
            // Fetch the 6 newest cars from the DB
            $result = $conn->query("SELECT cars.*, brands.brand_name FROM cars JOIN brands ON cars.brand_id = brands.id ORDER BY created_at DESC LIMIT 6");
            if ($result->num_rows > 0) {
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
                echo "<p>No featured cars available right now.</p>";
            }
            ?>
        </div>
        <div class="text-center">
            <a href="cars.php" class="btn btn-primary">View All Cars</a>
        </div>
    </div>
</section>

<section class="category-section"><?php include 'includes/header.php'; ?>

<section class="hero">
    <div class="hero-content">
        <h1>Find Your Next Ride</h1>
        <p>Premium quality cars with the best prices. Your dream car is just a click away.</p>
        <a href="cars.php" class="btn btn-primary">View Inventory</a>
        <a href="#featured-cars" class="btn btn-secondary">See Featured Cars</a>
    </div>
</section>

<div class="content-wrapper">

    <section class="search-bar-section">
        <div class="container">
            <form action="cars.php" method="GET" class="search-form">
                <input type="text" name="search_query" placeholder="Search by Make or Model (e.g., Audi R8)...">
                <button type="submit" class="btn btn-primary">Search</button>
            </form>
        </div>
    </section>

    <section class="features-section">
        <div class="container">
            <div class="feature">
                <i class="fas fa-check-circle"></i>
                <h3>Quality Guaranteed</h3>
                <p>Every car passes a rigorous 150-point inspection.</p>
            </div>
            <div class="feature">
                <i class="fas fa-hand-holding-usd"></i>
                <h3>Easy Financing</h3>
                <p>We offer flexible financing options to fit your budget.</p>
            </div>
            <div class="feature">
                <i class="fas fa-exchange-alt"></i>
                <h3>Trade-In Value</h3>
                <p>Get a competitive offer for your current vehicle.</p>
            </div>
        </div>
    </section>

    <section id="featured-cars" class="car-listing-section">
        <div class="container">
            <h2>Latest Arrivals</h2>
            <div class="car-grid">
                <?php
                $result = $conn->query("SELECT cars.*, brands.brand_name FROM cars JOIN brands ON cars.brand_id = brands.id ORDER BY created_at DESC LIMIT 6");
                if ($result && $result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<div class='car-card'>";
                        echo "<div class='card-image-container'><img src='/car_showroom/uploads/" . htmlspecialchars($row['image_path']) . "' alt='Car Image'></div>";
                        echo "<div class='card-content'>";
                        echo "<h3>" . htmlspecialchars($row['brand_name']) . " " . htmlspecialchars($row['model']) . "</h3>";
                        echo "<p class='price'>$" . number_format($row['price']) . "</p>";
                        echo "<div class='specs'><span><i class='fas fa-calendar-alt'></i> " . $row['year'] . "</span><span><i class='fas fa-tachometer-alt'></i> " . htmlspecialchars($row['mileage']) . "</span></div>";
                        echo "<a href='car_details.php?id=" . $row['id'] . "' class='btn-details'>View Details</a>";
                        echo "</div>";
                        echo "</div>";
                    }
                } else {
                    echo "<p>No featured cars available right now.</p>";
                }
                ?>
            </div>
            <div class="text-center">
                <a href="cars.php" class="btn btn-primary">View All Cars</a>
            </div>
        </div>
    </section>

    <section class="category-section">
        <div class="container">
            <h2>Browse By Style</h2>
            <div class="category-grid">
                <a href="cars.php?style=SUV" class="category-card" style="background-image: url('assets/images/suv.jpg');">
                    <div class="category-name">SUV</div>
                </a>
                <a href="cars.php?style=Sedan" class="category-card" style="background-image: url('assets/images/sedan.jpg');">
                    <div class="category-name">Sedan</div>
                </a>
                <a href="cars.php?style=Hatchback" class="category-card" style="background-image: url('assets/images/hatchback.jpg');">
                    <div class="category-name">Hatchback</div>
                </a>
                <a href="cars.php?style=Coupe" class="category-card" style="background-image: url('assets/images/coupe.jpg');">
                    <div class="category-name">Coupe</div>
                </a>
            </div>
        </div>
    </section>

</div> <?php include 'includes/footer.php'; ?>
    <div class="container">
        <h2>Browse By Style</h2>
        <div class="category-grid">
            <a href="cars.php?style=SUV" class="category-card" style="background-image: url('assets/images/suv.jpg');">
                <div class="category-name">SUV</div>
            </a>
            <a href="cars.php?style=Sedan" class="category-card" style="background-image: url('assets/images/sedan.jpg');">
                <div class="category-name">Sedan</div>
            </a>
            <a href="cars.php?style=Hatchback" class="category-card" style="background-image: url('assets/images/hatchback.jpg');">
                <div class="category-name">Hatchback</div>
            </a>
            <a href="cars.php?style=Coupe" class="category-card" style="background-image: url('assets/images/coupe.jpg');">
                <div class="category-name">Coupe</div>
            </a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>