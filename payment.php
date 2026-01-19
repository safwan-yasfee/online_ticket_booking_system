<?php
include("../includes/userheader.php");

// Get booking ID or details from URL or session
// For simplicity, assume booking_id is passed
$booking_id = $_GET['booking_id'] ?? 1; // Placeholder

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
    <title>Payment - Online Ticket Booking</title>
    <link rel="stylesheet" href="payment.css">
</head>
<body>

<div class="container">
    <h2>Payment for Booking #<?php echo htmlspecialchars($booking['id']); ?></h2>

    <div class="booking-summary">
        <h3>Booking Summary</h3>
        <p><strong>Passenger Name:</strong> <?php echo htmlspecialchars($booking['passenger_name']); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($booking['email']); ?></p>
        <p><strong>Phone:</strong> <?php echo htmlspecialchars($booking['phone']); ?></p>
        <p><strong>Flight:</strong> <?php echo htmlspecialchars($flight['flight_name']); ?> (<?php echo htmlspecialchars($flight['flight_code']); ?>)</p>
        <p><strong>From:</strong> <?php echo htmlspecialchars($flight['departure']); ?> to <?php echo htmlspecialchars($flight['arrival']); ?></p>
        <p><strong>Adults (18+):</strong> <?php echo htmlspecialchars($booking['adults']); ?></p>
        <p><strong>Children (under 18):</strong> <?php echo htmlspecialchars($booking['children']); ?></p>
        <p><strong>Total Passengers:</strong> <?php echo htmlspecialchars($booking['passengers']); ?></p>
        <p><strong>Total Price:</strong> $<?php echo htmlspecialchars($flight['price'] * $booking['passengers']); ?></p>
    </div>

    <div class="payment-form">
        <h3>Payment Details</h3>
        <form action="processPayment.php" method="POST">
            <input type="hidden" name="booking_id" value="<?php echo htmlspecialchars($booking['id']); ?>">

            <div class="form-group">
                <label for="card_number">Card Number:</label>
                <input type="text" id="card_number" name="card_number" placeholder="1234 5678 90" required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="expiry_date">Expiry Date:</label>
                    <input type="text" id="expiry_date" name="expiry_date" placeholder="MM/YY" required>
                </div>
                <div class="form-group">
                    <label for="cvv">CVV:</label>
                    <input type="text" id="cvv" name="cvv" placeholder="123" required>
                </div>
            </div>

            <div class="form-group">
                <label for="card_holder">Card Holder Name:</label>
                <input type="text" id="card_holder" name="card_holder" required>
            </div>

            <button type="submit" class="pay-btn">Pay Now</button>
        </form>
    </div>
</div>

<script>
    // Function to allow only numbers
    function onlyNumbers(event) {
        const charCode = event.which ? event.which : event.keyCode;
        if (charCode > 31 && (charCode < 48 || charCode > 57)) {
            event.preventDefault();
            return false;
        }
        return true;
    }

    // Function to allow only letters and spaces
    function onlyLetters(event) {
        const charCode = event.which ? event.which : event.keyCode;
        if (charCode > 31 && (charCode < 65 || charCode > 90) && (charCode < 97 || charCode > 122) && charCode !== 32) {
            event.preventDefault();
            return false;
        }
        return true;
    }

    // Add event listeners
    document.getElementById('card_number').addEventListener('keypress', onlyNumbers);
    document.getElementById('cvv').addEventListener('keypress', onlyNumbers);
    document.getElementById('card_holder').addEventListener('keypress', onlyLetters);
</script>

</body>
</html>

<?php
include("../includes/footer.php");
?>