<?php
// Start the session and connect to DB first
require_once 'includes/db.php';

// Check for login status BEFORE any HTML is sent.
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('location: login.php?redirect=booking.php');
    exit;
}

// Now, include the header file.
include 'includes/header.php';

$message = '';
// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Assign variables
    $user_id = $_SESSION['user_id'];
    $car_id = filter_input(INPUT_POST, 'car_id', FILTER_SANITIZE_NUMBER_INT);
    
    // --- THIS IS THE FIX ---
    // Replace FILTER_SANITIZE_STRING with htmlspecialchars for better security
    $pickup_location = htmlspecialchars($_POST['pickup_location']);
    $dropoff_location = htmlspecialchars($_POST['dropoff_location']);
    // --- END OF FIX ---
    
    $pickup_date = $_POST['pickup_date'];
    $pickup_time = $_POST['pickup_time'];
    $dropoff_date = $_POST['dropoff_date'];

    // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO bookings (user_id, car_id, pickup_location, dropoff_location, pickup_date, pickup_time, dropoff_date) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iisssss", $user_id, $car_id, $pickup_location, $dropoff_location, $pickup_date, $pickup_time, $dropoff_date);

    // Execute the query
    if ($stmt->execute()) {
        $message = "<p class='message'>Booking successful! We will contact you shortly to confirm the details.</p>";
    } else {
        $message = "<p class='error'>Booking failed. Please try again.</p>";
    }
    $stmt->close();
}
?>

<div class="form-container">
    <h2>Book Your Car</h2>
    <p>Please fill out the form below to reserve your vehicle.</p>
    
    <?php echo $message; // Display success or error message ?>

    <form action="booking.php" method="post">
        
        <label for="car_id">Select a Car:</label>
        <select name="car_id" id="car_id" required>
            <option value="">-- Choose a Car --</option>
            <?php
            // Fetch cars to populate the dropdown
            $result = $conn->query("SELECT cars.id, cars.model, brands.brand_name FROM cars JOIN brands ON cars.brand_id = brands.id ORDER BY brands.brand_name, cars.model");
            while ($row = $result->fetch_assoc()) {
                echo "<option value='" . $row['id'] . "'>" . htmlspecialchars($row['brand_name'] . ' ' . $row['model']) . "</option>";
            }
            ?>
        </select>
        
        <label for="pickup_location">Pickup Location:</label>
        <input type="text" name="pickup_location" id="pickup_location" placeholder="e.g., Jalalpore Bus Stand" required>
        
        <label for="dropoff_location">Drop-off Location:</label>
        <input type="text" name="dropoff_location" id="dropoff_location" placeholder="e.g., City Center" required>

        <label for="pickup_date">Pickup Date:</label>
        <input type="date" name="pickup_date" id="pickup_date" required>
        
        <label for="pickup_time">Pickup Time:</label>
        <input type="time" name="pickup_time" id="pickup_time" required>

        <label for="dropoff_date">Drop-off Date:</label>
        <input type="date" name="dropoff_date" id="dropoff_date" required>

        <button type="submit" class="btn btn-primary">Reserve Now</button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>