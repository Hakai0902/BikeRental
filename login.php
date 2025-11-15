<?php
session_start(); 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include 'db_connect.php';

    $errors = [];

    if (empty($_POST['username'])) {
        $errors[] = "Username is required.";
    } else {
        $username = $_POST['username'];
    }

    if (empty($_POST['password'])) {
        $errors[] = "Password is required.";
    } else {
        $password = $_POST['password'];
    }

    if (empty($errors)) {
        // Fetch user data including email
        $stmt = $conn->prepare("SELECT id, username, email, password FROM users WHERE username = ?");
        $stmt->bind_param("s", $username); 
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();

            if (password_verify($password, $user['password'])) {
                // ✅ Set session variables
                $_SESSION['username'] = $user['username'];
                $_SESSION['id'] = $user['id']; 
                $_SESSION['email'] = $user['email']; // ✅ Now email is set

                header("Location: home.php");
                exit;
            } else {
                $errors[] = "Incorrect password.";
            }
        } else {
            $errors[] = "User not found.";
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
    <title>Login</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>
    <div class="container">
        <h1>Login</h1>
        <?php if (!empty($errors)): ?>
            <ul style="color: red;">
                <?php foreach ($errors as $error): ?>
                    <li><?php echo $error; ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
        <form action="login.php" method="post">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">Login</button>
        </form>
        <div class="form-link">
            Don't have an account? <a href="signup.php">Signup here</a>
        </div>
    </div>
</body>
</html>