<?php
// admin_login.php - Admin login form and authentication
session_start();

// If already logged in, go to dashboard
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: admin_dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Please enter both username and password.';
    } else {
        require_once 'secure_connect.php';

        $stmt = $pdo->prepare('SELECT id, password_hash FROM admins WHERE username = :username');
        $stmt->execute(['username' => $username]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password_hash'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $username;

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
    <title>Admin Login</title>
    <link rel="stylesheet" href="sty.css">
</head>
<body>
    <div class="wrapper">
        <form action="admin_login.php" method="POST">
            <div class="hd" style="padding: 30px;">
                <h1>Admin Login</h1>
            </div>

            <!-- Shows an error message here -->
            <?php if (!empty($error)): ?>
                <p style="color: #ffcccc; background: rgba(255,0,0,0.2); padding: 10px; border-radius: 5px; margin-bottom: 15px; text-align: center;">
                    <?php echo htmlspecialchars($error); ?>
                </p>
            <?php endif; ?>

            <div class="input-box">
                <input type="text" name="username" placeholder="Username" required>
            </div>
            <div class="input-box">
                <input type="password" name="password" placeholder="Password" required>
            </div>
            <div class="rem-for">
                <label></label>
                <P style="padding: 1rem">Are you sure?</P>
            </div>
            <button type="submit" class="btt">Login</button>
            <div class="create">
                <p>For admins only! <a href="home.php">Back to home page</a></p>
            </div>
        </form>
    </div>
</body>
</html>
