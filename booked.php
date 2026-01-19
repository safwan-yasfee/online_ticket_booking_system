<?php

// Include database connection

include("../model/db_conn.php");
 
// Initialize variables to avoid "Undefined Variable" errors

$from = '';

$to = '';

$date = '';

$adults = '';

$children = '';

$class = '';

$result = null; // Initialize result as null
 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 
    $trip_type = $_POST['trip_type'] ?? '';

    $from      = $_POST['from'] ?? '';

    $to        = $_POST['to'] ?? '';

    $date      = $_POST['depart_date'] ?? '';

    $adults    = $_POST['adults'] ?? '';

    $children  = $_POST['children'] ?? '';

    $class     = $_POST['class'] ?? '';
 
    // --- FIX 1: SECURITY (Prepared Statements) ---

    // Prevent SQL Injection by using prepare() instead of putting variables directly in strings

    $sql = "SELECT flight_code, departure, arrival, price 

            FROM flights 

            WHERE departure = ? AND arrival = ?";

    $stmt = $conn->prepare($sql);

    if ($stmt) {

        // "ss" means expecting 2 Strings (from, to)

        $stmt->bind_param("ss", $from, $to);

        $stmt->execute();

        $result = $stmt->get_result();

    } else {

        die("SQL Error: " . $conn->error);

    }

}
 
include("../includes/userheader.php");

?>
 
<!DOCTYPE html>
<html>
<head>
<title>Search Results</title>
<link rel="stylesheet" href="booked.css">
</head>
<body>
 
<div class="container">
<h2>

        Flights from <?php echo htmlspecialchars($from); ?> 

        to <?php echo htmlspecialchars($to); ?>

        (<?php echo htmlspecialchars($date); ?>)
</h2>
 
    <?php

    // FIX 3: Check if result exists AND has rows

    if ($result && $result->num_rows > 0) {

        while($row = $result->fetch_assoc()) {

            // Using array syntax is fine, but direct access is cleaner

    ?>
<div class="flight-card">
<div class="flight-info">
<h3>Flight <?php echo htmlspecialchars($row['flight_code']); ?></h3>
<p>Departure: <?php echo htmlspecialchars($row['departure']); ?></p>
<p>Arrival: <?php echo htmlspecialchars($row['arrival']); ?></p>
<p>Adults: <?php echo htmlspecialchars($adults); ?>, Children: <?php echo htmlspecialchars($children); ?> | <?php echo htmlspecialchars($class); ?></p>
</div>
 
            <div class="price">

                $<?php echo htmlspecialchars($row['price']); ?>
</div>
 
            <a class="book-btn" 

               href="passengerInformation.php?flight=<?php echo htmlspecialchars($row['flight_code']); ?>&adults=<?php echo htmlspecialchars($adults); ?>&children=<?php echo htmlspecialchars($children); ?>">

               Book Ticket
</a>
</div>
<?php

        }

    } else {

        // Handle cases where form wasn't submitted OR no flights found

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            echo "<p>No flights found for this date/route.</p>";

        } else {

            echo "<p>Please search for a flight.</p>";

        }

    }

    ?>
</div>
 
</body>
</html>
 
<?php

include("../includes/footer.php");

?>
 