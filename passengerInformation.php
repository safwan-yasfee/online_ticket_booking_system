<?php
include("../includes/userheader.php");

// Get flight code from URL
$flight_code = $_GET['flight'] ?? '';
$adults = $_GET['adults'] ?? 1;
$children = $_GET['children'] ?? 0;

$total_passengers = $adults + $children;

if (!$flight_code) {
    die("Invalid flight selection.");
}

// Include database connection
include("../model/db_conn.php");

// Fetch flight details
$sql = "SELECT * FROM flights WHERE flight_code = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $flight_code);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Flight not found.");
}

$flight = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Passenger Information - Book Ticket</title>
    <link rel="stylesheet" href="passengerInformation.css"> <!-- Reuse CSS -->
</head>
<body>

<div class="container">
    <h2>Passenger Information for Booking</h2>

    <div class="flight-summary">
        <h3>Flight Details</h3>
        <p><strong>Flight Code:</strong> <?php echo htmlspecialchars($flight['flight_code']); ?></p>
        <p><strong>Airline:</strong> <?php echo htmlspecialchars($flight['airline_name']); ?></p>
        <p><strong>From:</strong> <?php echo htmlspecialchars($flight['departure']); ?> to <?php echo htmlspecialchars($flight['arrival']); ?></p>
        <p><strong>Duration:</strong> <?php echo htmlspecialchars($flight['duration']); ?></p>
        <p><strong>Price:</strong> $<?php echo htmlspecialchars($flight['price']); ?></p>
    </div>

    <form action="processBooking.php" method="POST">
        <input type="hidden" name="flight_code" value="<?php echo htmlspecialchars($flight_code); ?>">
        <input type="hidden" name="adults" value="<?php echo htmlspecialchars($adults); ?>">
        <input type="hidden" name="children" value="<?php echo htmlspecialchars($children); ?>">

        <div class="form-group">
            <label for="passenger_name">Full Name:</label>
            <input type="text" id="passenger_name" name="passenger_name" required>
        </div>

        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
        </div>

        <div class="form-group">
            <label for="phone">Phone Number:</label>
            <input type="tel" id="phone" name="phone" required>
        </div>

        <div class="form-group">
            <label for="passengers">Number of Passengers:</label>
            <input type="number" id="passengers" name="passengers" min="1" value="<?php echo htmlspecialchars($total_passengers); ?>" required>
        </div>

        <div class="form-group">
            <label for="date_of_birth">Date of Birth:</label>
            <input type="date" id="date_of_birth" name="date_of_birth" required>
        </div>

        <div class="form-group">
            <label for="passport">Passport Number:</label>
            <input type="text" id="passport" name="passport" required>
        </div>

        <div class="form-group">
            <label for="address">Address:</label>
            <textarea id="address" name="address" rows="3" required></textarea>
        </div>

        <!-- Add more fields as needed, e.g., date of birth, passport, etc. -->

        <button type="submit" class="search-btn">Next</button>
    </form>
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
    document.getElementById('passenger_name').addEventListener('keypress', onlyLetters);
    document.getElementById('phone').addEventListener('keypress', onlyNumbers);
    document.getElementById('passport').addEventListener('keypress', onlyNumbers);
    // Address allows letters and spaces, but also commas, periods, etc.? For simplicity, letters and spaces
    document.getElementById('address').addEventListener('keypress', function(event) {
        const charCode = event.which ? event.which : event.keyCode;
        if (charCode > 31 && (charCode < 65 || charCode > 90) && (charCode < 97 || charCode > 122) && charCode !== 32 && charCode !== 44 && charCode !== 46) { // Allow space, comma, period
            event.preventDefault();
            return false;
        }
        return true;
    });
    // Email allows letters, numbers, special chars by default
</script>

</body>
</html>

<?php
include("../includes/footer.php");
?>