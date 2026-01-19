<?php
include("../includes/userheader.php");

// Include database connection
include("../model/db_conn.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $booking_id = $_POST['booking_id'] ?? '';
    $card_number = $_POST['card_number'] ?? '';
    $expiry_date = $_POST['expiry_date'] ?? '';
    $cvv = $_POST['cvv'] ?? '';
    $card_holder = $_POST['card_holder'] ?? '';

    // Simulate payment processing
    // In a real app, integrate with payment gateway like Stripe, PayPal, etc.

    if (!$booking_id || !$card_number || !$expiry_date || !$cvv || !$card_holder) {
        die("All payment fields are required.");
    }

    // Here, you would process the payment
    // For demo, assume success

    // Update booking status or add payment record
    // For simplicity, just show success
    ?>

    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Payment Successful</title>
        <link rel="stylesheet" href="payment.css">
    </head>
    <body>

    <div class="container">
        <h2>Payment Successful!</h2>
        <p>Your payment for Booking #<?php echo htmlspecialchars($booking_id); ?> has been processed.</p>
        <p>You will receive a confirmation email shortly.</p>
        <a href="viewBooking.php?booking_id=<?php echo htmlspecialchars($booking_id); ?>" class="view-btn">View Booking Details</a>
        <br><br>
        <a href="home.php">Back to Home</a>
    </div>

    </body>
    </html>

    <?php
} else {
    echo "Invalid request.";
}

include("../includes/footer.php");
?>