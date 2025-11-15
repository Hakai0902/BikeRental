<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include 'db_connect.php';

    $first_name = $last_name = $username = $contact_number = $email = $password = "";
    $errors = [];

    $first_name = !empty($_POST['first-name']) ? $conn->real_escape_string($_POST['first-name']) : $errors[] = "First name is required.";
    $last_name = !empty($_POST['last-name']) ? $conn->real_escape_string($_POST['last-name']) : $errors[] = "Last name is required.";
    $username = !empty($_POST['username']) ? $conn->real_escape_string($_POST['username']) : $errors[] = "Username is required.";

    if (!empty($_POST['contact-number'])) {
        if (preg_match('/^\d{10}$/', $_POST['contact-number'])) {
            $contact_number = $conn->real_escape_string($_POST['contact-number']);
        } else {
            $errors[] = "Invalid contact number.";
        }
    } else {
        $errors[] = "Contact number is required.";
    }

    if (!empty($_POST['email'])) {
        if (filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
            $email = $conn->real_escape_string($_POST['email']);
        } else {
            $errors[] = "Invalid email format.";
        }
    } else {
        $errors[] = "Email is required.";
    }

    if (!empty($_POST['password'])) {
        if (strlen($_POST['password']) >= 8) {
            $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
        } else {
            $errors[] = "Password must be at least 8 characters.";
        }
    } else {
        $errors[] = "Password is required.";
    }

    if (empty($errors)) {
        $check_sql = "SELECT * FROM admins WHERE username = ? OR email = ?";
        $stmt = $conn->prepare($check_sql);
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $errors[] = "Username or Email already exists. Please choose a different one.";
        } else {
 
            $sql = "INSERT INTO admins (first_name, last_name, username, contact_number, email, password) 
                    VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssssss", $first_name, $last_name, $username, $contact_number, $email, $password);

            if ($stmt->execute()) {
                echo "<script>alert('Admin signup successful! You can now login.'); window.location='admin_login.php';</script>";
                exit();
            } else {
                $errors[] = "Error: " . $stmt->error;
            }
        }
        $stmt->close();
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Signup</title>
    <link rel="stylesheet" href="signup.css">
</head>
<body>
    <div class="container">
        <h1>Signup</h1>
        <?php if (!empty($errors)): ?>
            <ul style="color: red;">
                <?php foreach ($errors as $error): ?>
                    <li><?php echo $error; ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
        <form action="admin_signup.php" method="post">
            <label for="first-name">First Name:</label>
            <input type="text" id="first-name" name="first-name" required>

            <label for="last-name">Last Name:</label>
            <input type="text" id="last-name" name="last-name" required>

            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>

            <label for="contact">Contact Number:</label>
            <input type="tel" id="contact" name="contact-number" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">Signup</button>
        </form>
        <div class="form-link">
            Already have an account? <a href="admin_login.php">Login here</a>
        </div>
    </div>
</body>
</html>
