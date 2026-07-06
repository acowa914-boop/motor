<?php
// admin_login.php - Admin login form and authentication
session_start(); // Start the session to remember the login

// If the user is already logged in, redirect to the dashboard
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: admin_dashboard.php');
    exit;
}

$error = ''; // Variable to hold login error message

// Check if the form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the submitted username and password
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Please enter both username and password.';
    } else {
        // Include the database connection
        require_once 'secure_connect.php';

        // Prepare a SQL statement to find the user (prevents SQL injection)
        $stmt = $pdo->prepare('SELECT id, password_hash FROM admins WHERE username = :username');
        $stmt->execute(['username' => $username]);
        $admin = $stmt->fetch();

        // Verify the password if the user exists
        if ($admin && password_verify($password, $admin['password_hash'])) {
            // Login successful: store user info in the session
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $username;

            // Redirect to the protected admin dashboard
            header('Location: admin_dashboard.php');
            exit;
        } else {
            $error = 'Invalid username or password.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - MotorVehicles</title>
    <link rel="stylesheet" href="css/about.css"> <!-- Use your existing CSS -->
    <link rel="stylesheet" href="css/admin_login.css">
</head>
<body>
    <header>
        <div class="container">
            <div class="logo">MotorVehicles</div>
            <nav>
                <ul>
                    <li><a href="home.html">Home</a></li>
                    <li><a href="cars.html">Cars</a></li>
                    <li><a href="motorcycles.html">Motorcycles</a></li>
                    <li><a href="services.html">Services</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    <li><a href="about.html">About</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="login-container">
        <h2>Admin Login</h2>
        <?php if ($error): ?>
            <p class="error"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>
        <form method="POST" action="admin_login.php">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit">Log In</button>
        </form>
    </div>
</body>
</html>
