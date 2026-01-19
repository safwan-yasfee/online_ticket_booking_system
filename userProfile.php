<?php
include("../includes/userheader.php");

// Assume user is logged in, get user ID from session
// For demo, assume user_id = 1
$user_id = 1; // Replace with session

// Include database connection
include("../model/db_conn.php");

// Fetch user details
$sql = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("User not found.");
}

$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Profile</title>
    <link rel="stylesheet" href="payment.css"> <!-- Reuse CSS -->
</head>
<body>

<div class="container">
    <h2>User Profile</h2>

    <div class="booking-summary">
        <h3>Personal Information</h3>
        <p><strong>Name:</strong> <?php echo htmlspecialchars($user['name']); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
        <p><strong>Phone:</strong> <?php echo htmlspecialchars($user['phone']); ?></p>
        <p><strong>Age:</strong> <?php echo htmlspecialchars($user['age']); ?></p>
        <p><strong>Date of Birth:</strong> <?php echo htmlspecialchars($user['date_of_birth']); ?></p>
        <p><strong>Gender:</strong> <?php echo htmlspecialchars($user['gender']); ?></p>
        <p><strong>City:</strong> <?php echo htmlspecialchars($user['city']); ?></p>
        <p><strong>Role:</strong> <?php echo htmlspecialchars($user['role']); ?></p>
    </div>

    <div class="actions">
        <a href="home.php">Back to Home</a>
    </div>
</div>

</body>
</html>

<?php
include("../includes/footer.php");
?>