<?php
// contact.php – Contact page with server‑side processing and database storage

// ------------------------------------------------------------
// 1. Start the session (useful for feedback messages)
// ------------------------------------------------------------
session_start();

// ------------------------------------------------------------
// 2. Handle form submission ONLY when it's a POST request
// ------------------------------------------------------------
$errors = [];                 // Will hold validation errors
$successMessage = '';         // Will hold success message

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get and sanitize input
    $name    = htmlspecialchars(trim($_POST['name'] ?? ''));
    $email   = htmlspecialchars(trim($_POST['email'] ?? ''));
    $message = htmlspecialchars(trim($_POST['message'] ?? ''));

    // Server‑side validation (in case JavaScript is bypassed)
    if ($name === '') {
        $errors[] = 'Name is required.';
    }
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'A valid email is required.';
    }
    if ($message === '') {
        $errors[] = 'Message cannot be empty.';
    }

    // If no errors, save to database
    if (empty($errors)) {
        require_once 'secure_connect.php';   // Database connection

        // Prepared statement to prevent SQL injection
        $stmt = $pdo->prepare("INSERT INTO contacts (name, email, message, created_at) VALUES (:name, :email, :message, NOW())");
        $stmt->execute([
            'name'    => $name,
            'email'   => $email,
            'message' => $message
        ]);

        $successMessage = 'Thank you, ' . $name . '! Your message has been received.';
        // Clear form values (they will be empty in the HTML because we redirect, but we'll just show success)
        $_POST = [];   // Clear POST array so form fields reappear empty
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MotorVehicles - Contact</title>
    <link rel="stylesheet" href="css/contact.css">
    <!-- Include your JavaScript (mobile nav, dark mode, form validation) -->
    <script src="js/mobile-nav.js" defer></script>
    <script src="js/dark-mode.js" defer></script>
    <script src="js/form-validation.js" defer></script>
</head>
<body>
    <header>
        <div class="container">
            <div class="logo">MotorVehicles</div>
            <nav>
                <ul>
                    <li><a href="home.php">Home</a></li>
                    <li><a href="cars.php">Cars</a></li>
                    <li><a href="motorcycles.php">Motorcycles</a></li>
                    <li><a href="services.php">Services</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    <li><a href="about.php">About</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="page-title">
        <h1>Contact Us</h1>
        <p>We'd love to hear from you</p>
    </div>

    <div class="container contact-wrapper">
        <div class="contact-info">
            <h3>Get in Touch</h3>
            <p><i>📍</i> 123 Vehicle St, Auto City, AC 12345</p>
            <p><i>📞</i> (555) 123-4567</p>
            <p><i>✉️</i> info@motorvehicles.com</p>
            <p><i>🕒</i> Mon-Fri: 9am - 6pm, Sat: 10am - 4pm</p>
        </div>
        <div class="contact-form">
            <h3>Send a Message</h3>

            <!-- Show success message -->
            <?php if ($successMessage): ?>
                <p style="color: green; font-weight: bold; margin-bottom: 1rem;"><?php echo $successMessage; ?></p>
            <?php endif; ?>

            <!-- Show errors -->
            <?php if (!empty($errors)): ?>
                <ul style="color: red; margin-bottom: 1rem;">
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo $error; ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <form method="POST" action="contact.php">
                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" id="name" name="name" required
                           value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required
                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>
                <div class="form-group">
                    <label for="message">Message</label>
                    <textarea id="message" name="message" required><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                </div>
                <button type="submit">Send Message</button>
            </form>
        </div>
    </div>

    <footer>
        <div class="container">
            <p>&copy; 2026 MotorVehicles. All rights reserved.</p>
        </div>
    </footer>
    <script src="js/nav.js"></script>
    
    <script src="js/dark-mode.js"></script>
    <script src="js/active.js"></script> 
</body>
</html>
