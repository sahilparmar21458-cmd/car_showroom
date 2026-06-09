<?php
require_once 'includes/db.php';

$sql = file_get_contents('migrations/002_create_reviews_and_contacts.sql');

if ($conn->multi_query($sql)) {
    echo "Migration executed successfully.";
} else {
    echo "Error executing migration: " . $conn->error;
}

$conn->close();
?>
