<?php
session_start();
include 'db_connect.php';

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if the request is POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate required fields
    if (
        empty($_POST['user_id']) || empty($_POST['bike_name']) ||
        empty($_POST['pickup_date']) || empty($_POST['return_date'])
    ) {
        die("Error: Missing required fields.");
    }

    // Retrieve form data
    $user_id = $_POST['user_id'];
    $bike_name = $_POST['bike_name'];
    $pickup_date = $_POST['pickup_date'];
    $return_date = $_POST['return_date'];
    $message = $_POST['message'] ?? ''; // Optional field
    $booking_date = date("Y-m-d H:i:s"); // Current date-time
    $status = "Pending"; // Default status

    // Validate dates
    if ($pickup_date > $return_date) {
        die("Error: Return date cannot be before the pick-up date.");
    }

    // Insert booking into the database
    $sql = "INSERT INTO bookings (user_id, bike_name, pickup_date, return_date, message, booking_date, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        die("Error preparing statement: " . $conn->error);
    }

    $stmt->bind_param("issssss", $user_id, $bike_name, $pickup_date, $return_date, $message, $booking_date, $status);

    if ($stmt->execute()) {
        // Show alert and redirect only after user clicks OK
        echo "<script>
                alert('Your request is pending.');
                window.location.href = 'home.php';
              </script>";
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

// Close database connection
$conn->close();
?>
