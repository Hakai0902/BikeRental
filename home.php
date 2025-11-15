<?php
session_start();
include 'db_connect.php';

// Redirect if the user is not logged in
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

$userEmail = $_SESSION['email'];
$statusMessage = '';

// Step 1: Get the user details from the users table
$userQuery = "SELECT id, first_name, last_name, username, email, contact_number FROM users WHERE email = ?";
if ($stmt = $conn->prepare($userQuery)) {
    $stmt->bind_param("s", $userEmail);
    $stmt->execute();
    $stmt->bind_result($userId, $firstName, $lastName, $username, $email, $contactNumber);
    $stmt->fetch();
    $stmt->close();
} else {
    die("Prepare failed: " . $conn->error);
}

// Step 2: If user_id exists, get the latest booking status
if ($userId) {
    $statusQuery = "SELECT status FROM bookings WHERE user_id = ? ORDER BY booking_date DESC LIMIT 1";
    if ($stmt = $conn->prepare($statusQuery)) {
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $stmt->bind_result($status);

        if ($stmt->fetch()) {
            if ($status === 'Accepted') {
                $statusMessage = "Booking Successful! Your booking has been accepted.";
            } elseif ($status === 'Rejected') {
                $statusMessage = "Bike Unavailable! Unfortunately, your booking has been rejected.";
            }
        }

        $stmt->close();
    } else {
        die("Prepare failed: " . $conn->error);
    }

    // Step 3: Get the booking history
    $historyQuery = "SELECT id, bike_name, pickup_date, return_date, message, booking_date, status FROM bookings WHERE user_id = ? ORDER BY booking_date DESC";
    if ($stmt = $conn->prepare($historyQuery)) {
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $bookingHistory = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
    } else {
        die("Prepare failed: " . $conn->error);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Motorcycle Rental System</title>
    <link rel="stylesheet" href="home.css?v=<?php echo time(); ?>">
    <style>
        .profile-icon {
            display: inline-block;
            width: 30px;
            height: 30px;
            background-color: #555;
            border-radius: 50%;
            position: absolute;
            top: 15px;
            left: 15px;
            cursor: pointer;
        }

        .profile-icon:before {
            content: '\1F464'; /* Unicode for person icon */
            font-size: 25px;
            color: white;
            display: block;
            text-align: center;
            line-height: 30px;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgb(0,0,0);
            background-color: rgba(0,0,0,0.4);
            padding-top: 60px;
        }

        .modal-content {
            background-color: #fefefe;
            margin: 5% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
            max-width: 600px;
            border-radius: 8px;
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
        }

        .close:hover,
        .close:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
        }

        .profile-info, .booking-history {
            margin-bottom: 20px;
        }

        .booking-history table {
            width: 100%;
            border-collapse: collapse;
        }

        .booking-history th, .booking-history td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        .booking-history th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>

<header>
    <div class="navbar">
        <h1>Motorcycle Rental System</h1>
        <nav>
            <ul>
                <li><a href="home.php">Home</a></li>
                <li><a href="about.php">About Us</a></li>
                <li><a href="booking.php">Booking Rates</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </nav>
        <a href="userlogout.php" class="logout-btn">LOG OUT</a>
        
        <!-- Profile Icon -->
        <div class="profile-icon" onclick="showUserProfile()"></div>
    </div>
</header>

<section class="hero">
    <div class="hero-content">
        <h2>Welcome to our Motorcycle Rental Service, <?php echo htmlspecialchars($firstName); ?>!</h2>
        <p>Your adventure begins here. Rent a motorcycle and explore the open road with ease and comfort.</p>
        <a href="booking.php" class="btn">Book Now</a>
    </div>
</section>

<?php if (!empty($statusMessage)): ?>
    <script>
        alert("<?php echo addslashes($statusMessage); ?>");
    </script>
<?php endif; ?>

<!-- User Profile Modal -->
<div id="userProfileModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeUserProfile()">&times;</span>
        <h2>User Profile</h2>
        <div class="profile-info">
            <p><strong>First Name:</strong> <?php echo htmlspecialchars($firstName); ?></p>
            <p><strong>Last Name:</strong> <?php echo htmlspecialchars($lastName); ?></p>
            <p><strong>Username:</strong> <?php echo htmlspecialchars($username); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
            <p><strong>Contact Number:</strong> <?php echo htmlspecialchars($contactNumber); ?></p>
        </div>
        <h2>Booking History</h2>
        <div class="booking-history">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Bike Name</th>
                        <th>Pickup Date</th>
                        <th>Return Date</th>
                        <th>Message</th>
                        <th>Booking Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bookingHistory as $booking): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($booking['id']); ?></td>
                        <td><?php echo htmlspecialchars($booking['bike_name']); ?></td>
                        <td><?php echo htmlspecialchars($booking['pickup_date']); ?></td>
                        <td><?php echo htmlspecialchars($booking['return_date']); ?></td>
                        <td><?php echo htmlspecialchars($booking['message']); ?></td>
                        <td><?php echo htmlspecialchars($booking['booking_date']); ?></td>
                        <td><?php echo htmlspecialchars($booking['status']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    function showUserProfile() {
        document.getElementById('userProfileModal').style.display = 'block';
    }

    function closeUserProfile() {
        document.getElementById('userProfileModal').style.display = 'none';
    }
</script>

</body>
</html>