<?php
// Step 1: Start the session and connect to the database.
require_once 'includes/db.php';

// Step 2: Perform all logic and checks BEFORE any HTML is sent.
// User must be logged in to book a test drive. If not, redirect them now.
if (!isset($_SESSION['loggedin'])) {
    // Build the redirect URL safely.
    $redirect_url = 'login.php';
    if (isset($_GET['car_id'])) {
        $redirect_url .= '?redirect=book_test_drive.php?car_id=' . urlencode($_GET['car_id']);
    }
    header('Location: ' . $redirect_url);
    exit;
}

// Check for car ID.
if (!isset($_GET['car_id']) || !is_numeric($_GET['car_id'])) {
    echo "<p>Invalid Car ID.</p>";
    // Since the header is not yet sent, we can't include it. We just exit.
    exit();
}

// Step 3: Now that all checks and potential redirects are done, include the header.
include 'includes/header.php';

$car_id = $_GET['car_id'];
$user_id = $_SESSION['user_id'];
$message = '';

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $booking_date = $_POST['booking_date'];

    $sql = "INSERT INTO test_drives (user_id, car_id, booking_date, status) VALUES (?, ?, ?, 'Pending')";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iis", $user_id, $car_id, $booking_date);
    
    if ($stmt->execute()) {
        $message = "<p class='message'>Test drive booked successfully! We will contact you shortly to confirm.</p>";
    } else {
        $message = "<p class='error'>Error: Could not book the test drive.</p>";
    }
}
?>

<div class="form-container">
    <h2>Book a Test Drive</h2>
    
    <?php if(!empty($message)) echo $message; ?>
    
    <form action="" method="post">
        <label for="booking_date">Preferred Date:</label>
        <input type="date" id="booking_date" name="booking_date" required min="<?php echo date('Y-m-d'); ?>">
        <button type="submit" class="btn btn-primary">Submit Request</button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>