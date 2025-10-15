<?php

include 'components/connect.php';  // Include the database connection file

session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');  // Redirect to login if not logged in
    exit;
}

// Get and sanitize data from the form
$order_id = filter_input(INPUT_POST, 'order_id', FILTER_SANITIZE_NUMBER_INT);
$user_id = $_SESSION['user_id']; // Use the session user_id
$product_id = filter_input(INPUT_POST, 'product_id', FILTER_SANITIZE_NUMBER_INT);
$product_name = filter_input(INPUT_POST, 'product_name', FILTER_SANITIZE_STRING);
$rating = filter_input(INPUT_POST, 'rating', FILTER_SANITIZE_NUMBER_INT);
$review = filter_input(INPUT_POST, 'review', FILTER_SANITIZE_STRING);

// Initialize message array
$messages = [];

// Check if all required fields are set and valid
if ($order_id && $user_id && $product_id && $rating && $review) {
    try {
        // Prepare and execute the SQL statement
        $stmt = $conn->prepare("INSERT INTO `ratings` (user_id, order_id, product_id, product_name, rating, review) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$user_id, $order_id, $product_id, $product_name, $rating, $review]);

        // Add success message
        $messages[] = 'Review submitted successfully!';
    } catch (PDOException $e) {
        // Log the error message
        error_log($e->getMessage());
        // Add error message
        $messages[] = 'An error occurred while submitting your review. Please try again.';
    }
} else {
    // Add error message for invalid input
    $messages[] = 'Please fill in all fields correctly.';
}

// Show alert messages
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review Submission</title>
    <script>
        window.onload = function() {
            const messages = <?php echo json_encode($messages); ?>; // Pass PHP array to JavaScript

            if (messages.length > 0) {
                messages.forEach(function(message) {
                    alert(message); // Show each message as an alert
                });
            }
            window.location.href = 'orders.php'; // Redirect to orders page after alerts
        }
    </script>
</head>
<body>
    <!-- Optionally, you could display a message here as well -->
   
</body>
</html>
