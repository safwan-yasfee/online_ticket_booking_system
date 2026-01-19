<?php
include("../includes/userheader.php");

// Get booking ID from URL
$booking_id = $_GET['booking_id'] ?? '';

if (!$booking_id) {
    die("Invalid booking ID.");
}

// Include database connection
include("../model/db_conn.php");

// Fetch booking details
$sql = "SELECT * FROM bookings WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $booking_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Booking not found.");
}

$booking = $result->fetch_assoc();

// Fetch flight details
$flight_code = $booking['flight_code'];
$sql_flight = "SELECT * FROM flights WHERE flight_code = ?";
$stmt_flight = $conn->prepare($sql_flight);
$stmt_flight->bind_param("s", $flight_code);
$stmt_flight->execute();
$result_flight = $stmt_flight->get_result();
$flight = $result_flight->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Booking - Online Ticket</title>
    <link rel="stylesheet" href="payment.css"> <!-- Reuse CSS -->
</head>
<body>

<div class="container">
    <h2>Booking Details - Ticket #<?php echo htmlspecialchars($booking['id']); ?></h2>

    <div class="booking-summary">
        <h3>Passenger Information</h3>
        <p><strong>Name:</strong> <?php echo htmlspecialchars($booking['passenger_name']); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($booking['email']); ?></p>
        <p><strong>Phone:</strong> <?php echo htmlspecialchars($booking['phone']); ?></p>
        <p><strong>Date of Birth:</strong> <?php echo htmlspecialchars($booking['date_of_birth']); ?></p>
        <p><strong>Passport:</strong> <?php echo htmlspecialchars($booking['passport']); ?></p>
        <p><strong>Address:</strong> <?php echo htmlspecialchars($booking['address']); ?></p>
        <p><strong>Adults (18+):</strong> <?php echo htmlspecialchars($booking['adults']); ?></p>
        <p><strong>Children (under 18):</strong> <?php echo htmlspecialchars($booking['children']); ?></p>
        <p><strong>Total Passengers:</strong> <?php echo htmlspecialchars($booking['passengers']); ?></p>
        <p><strong>Booking Date:</strong> <?php echo htmlspecialchars($booking['booking_date']); ?></p>
    </div>

    <div class="booking-summary">
        <h3>Flight Information</h3>
        <p><strong>Flight Name:</strong> <?php echo htmlspecialchars($flight['flight_name']); ?></p>
        <p><strong>Flight Code:</strong> <?php echo htmlspecialchars($flight['flight_code']); ?></p>
        <p><strong>Airline:</strong> <?php echo htmlspecialchars($flight['airline_name']); ?></p>
        <p><strong>From:</strong> <?php echo htmlspecialchars($flight['departure']); ?></p>
        <p><strong>To:</strong> <?php echo htmlspecialchars($flight['arrival']); ?></p>
        <p><strong>Duration:</strong> <?php echo htmlspecialchars($flight['duration']); ?></p>
        <p><strong>Price per Ticket:</strong> $<?php echo htmlspecialchars($flight['price']); ?></p>
        <p><strong>Total Price:</strong> $<?php echo htmlspecialchars($flight['price'] * $booking['passengers']); ?></p>
    </div>

    <div class="actions">
        <button class="view-btn" onclick="window.location.href='userProfile.php'">View Profile</button>
        <button class="view-btn" onclick="window.location.href='logout.php'">Log Out</button>
        <br><br>
        <a href="home.php">Back to Home</a>
    </div>
</div>

</body>
</html>

<?php
include("../includes/footer.php");
?>