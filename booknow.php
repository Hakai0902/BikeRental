<?php
session_start();
include 'db_connect.php';

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Ensure user is logged in
if (!isset($_SESSION['id'])) {
    echo "You must be logged in to book a bike. <a href='login.php'>Login Here</a>";
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];

// Fetch user details
$sql = "SELECT id, first_name, last_name, contact_number, email FROM users WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if (!$user) {
    echo "User not found.";
    exit();
}

$user_id = $user['id']; // Fetch user ID for booking
$first_name = $user['first_name'] ?? '';
$last_name = $user['last_name'] ?? '';
$contact_number = $user['contact_number'] ?? '';
$email = $user['email'] ?? '';

// Fetch bike options
$bikeOptions = "";
$bikeQuery = "SELECT bike_name FROM bikes";
$bikeResult = $conn->query($bikeQuery);

if ($bikeResult->num_rows > 0) {
    while ($row = $bikeResult->fetch_assoc()) {
        $bikeOptions .= "<option value='" . htmlspecialchars($row['bike_name']) . "'>" . htmlspecialchars($row['bike_name']) . "</option>";
    }
} else {
    $bikeOptions = "<option value=''>No bikes available</option>";
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Now</title>
    <link rel="stylesheet" href="booknow.css">
</head>
<body>
    <div class="container">
        <h1>Book Now</h1>
        <form id="bookingForm" action="process_booking.php" method="POST">
            <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">

            <label for="first-name">First Name:</label>
            <input type="text" id="first-name" name="first_name" value="<?php echo htmlspecialchars($first_name); ?>" readonly>

            <label for="last-name">Last Name:</label>
            <input type="text" id="last-name" name="last_name" value="<?php echo htmlspecialchars($last_name); ?>" readonly>

            <label for="contact">Phone Number:</label>
            <input type="tel" id="contact" name="contact_number" value="<?php echo htmlspecialchars($contact_number); ?>" readonly>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" readonly>

            <label for="bike">Select Bike:</label>
            <select id="bike" name="bike_name" required>
                <option value="">-- Select a Bike --</option>
                <?php echo $bikeOptions; ?>
            </select>

            <label for="pickup-date">Pick-Up Date:</label>
            <input type="date" id="pickup-date" name="pickup_date" required>

            <label for="return-date">Return Date:</label>
            <input type="date" id="return-date" name="return_date" required>

            <label for="message">Message:</label>
            <textarea id="message" name="message" placeholder="Any special requests..."></textarea>

            <button type="submit" class="btn-submit">Book Now</button>
        </form>
    </div>

    <script>
        document.getElementById('bookingForm').addEventListener('submit', function(event) {
            const pickupDate = new Date(document.getElementById('pickup-date').value);
            const returnDate = new Date(document.getElementById('return-date').value);
            const today = new Date();
            today.setHours(0, 0, 0, 0);

            if (pickupDate < today) {
                alert("Pick-Up Date cannot be in the past.");
                event.preventDefault();
                return;
            }

            if (returnDate <= pickupDate) {
                alert("Return Date must be after the Pick-Up Date.");
                event.preventDefault();
                return;
            }
        });
    </script>
</body>
</html>
