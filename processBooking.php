<?php
include("../includes/userheader.php");

// Include database connection
include("../model/db_conn.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $flight_code = $_POST['flight_code'] ?? '';
    $passenger_name = $_POST['passenger_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $passengers = $_POST['passengers'] ?? 1;
    $adults = $_POST['adults'] ?? 0;
    $children = $_POST['children'] ?? 0;
    $date_of_birth = $_POST['date_of_birth'] ?? '';
    $passport = $_POST['passport'] ?? '';
    $address = $_POST['address'] ?? '';

    // Validate required fields
    if (!$flight_code || !$passenger_name || !$email || !$phone) {
        die("All required fields must be filled.");
    }

    // Insert booking into database (assuming bookings table exists)
    $sql = "INSERT INTO bookings (flight_code, passenger_name, email, phone, passengers, adults, children, date_of_birth, passport, address) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("ssssssssss", $flight_code, $passenger_name, $email, $phone, $passengers, $adults, $children, $date_of_birth, $passport, $address);
        if ($stmt->execute()) {
            $booking_id = $conn->insert_id;
            // Redirect to payment
            header("Location: payment.php?booking_id=$booking_id");
            exit;
        } else {
            echo "Error: " . $stmt->error;
        }
    } else {
        echo "Error preparing statement.";
    }
} else {
    echo "Invalid request.";
}

include("../includes/footer.php");
?>