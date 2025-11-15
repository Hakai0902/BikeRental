<?php
session_start();
include 'db_connect.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

if (isset($_POST['update_status'])) {
    $booking_id = $_POST['booking_id'];
    $status = $_POST['status'];
    $admin_id = $_SESSION['admin_id']; // Get logged-in admin ID

    // Update booking status and assign admin_id
    $stmt = $conn->prepare("UPDATE bookings SET status = ?, admin_id = ? WHERE id = ?");
    $stmt->bind_param("sii", $status, $admin_id, $booking_id);
    $stmt->execute();
    $stmt->close();

    header("Location: booking_details.php");
    exit;
}

// Fetch booking records with user details
$sql = "SELECT 
            bookings.id, 
            users.first_name, 
            users.last_name, 
            users.contact_number, 
            users.email, 
            bookings.bike_name, 
            bookings.pickup_date, 
            bookings.return_date, 
            bookings.message, 
            bookings.booking_date, 
            bookings.status 
        FROM bookings 
        INNER JOIN users ON bookings.user_id = users.id 
        ORDER BY bookings.booking_date DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Details</title>
    <link rel="stylesheet" type="text/css" href="booking_details.css?v=<?php echo time(); ?>">
</head>
<body>

<h2>Booking Details</h2>

<a href="admin_logout.php">Logout</a>

<?php
if ($result->num_rows > 0) {
    echo "<table>";
    echo "<tr>
            <th>ID</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Contact Number</th>
            <th>Email</th>
            <th>Bike Name</th>
            <th>Pickup Date</th>
            <th>Return Date</th>
            <th>Message</th>
            <th>Booking Date</th>
            <th>Status</th>
            <th>Action</th>
          </tr>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['first_name']}</td>
                <td>{$row['last_name']}</td>
                <td>{$row['contact_number']}</td>
                <td>{$row['email']}</td>
                <td>{$row['bike_name']}</td>
                <td>{$row['pickup_date']}</td>
                <td>{$row['return_date']}</td>
                <td>{$row['message']}</td>
                <td>{$row['booking_date']}</td>
                <td>{$row['status']}</td>
                <td>
                    <form method='post' style='display:inline;'>
                        <input type='hidden' name='booking_id' value='{$row['id']}'>
                        <input type='hidden' name='status' value='Accepted'>
                        <button type='submit' name='update_status'>Accept</button>
                    </form>
                    <form method='post' style='display:inline; margin-left:5px;'>
                        <input type='hidden' name='booking_id' value='{$row['id']}'>
                        <input type='hidden' name='status' value='Rejected'>
                        <button type='submit' name='update_status'>Reject</button>
                    </form>
                </td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "<p>No bookings found.</p>";
}

$conn->close();
?>

</body>
</html>
