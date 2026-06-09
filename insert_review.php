<?php
require_once 'includes/db.php';

// Function to insert a review
function insertReview($car_id, $user_name, $rating, $review_text) {
    global $conn;

    // Prepare the SQL statement
    $stmt = $conn->prepare("INSERT INTO reviews (car_id, user_name, rating, review_text, status) VALUES (?, ?, ?, ?, 'pending')");

    if (!$stmt) {
        return "Prepare failed: " . $conn->error;
    }

    // Bind parameters
    $stmt->bind_param("isis", $car_id, $user_name, $rating, $review_text);

    // Execute the statement
    if ($stmt->execute()) {
        $stmt->close();
        return "Review inserted successfully.";
    } else {
        $error = "Execute failed: " . $stmt->error;
        $stmt->close();
        return $error;
    }
}

// Example usage (you can remove this in production)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $car_id = isset($_POST['car_id']) ? (int)$_POST['car_id'] : null;
    $user_name = trim($_POST['user_name'] ?? '');
    $rating = (int)($_POST['rating'] ?? 0);
    $review_text = trim($_POST['review_text'] ?? '');

    // Basic validation
    if (empty($user_name) || $rating < 1 || $rating > 5 || empty($review_text)) {
        echo "Invalid input.";
    } else {
        echo insertReview($car_id, $user_name, $rating, $review_text);
    }
} else {
    echo "This script is for inserting reviews via POST request.";
}

$conn->close();
?>
