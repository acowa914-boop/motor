<?php
// admin_dashboard.php – Admin dashboard with contact messages
session_start();

// Security check: only logged‑in admins can access this page
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin_login.php');
    exit;
}

require_once 'secure_connect.php';   // Database connection
$username = $_SESSION['admin_username'] ?? 'Admin';

// ------------------------------------------------------------
// Handle "Mark as Read" action
// ------------------------------------------------------------
if (isset($_GET['mark_read']) && is_numeric($_GET['mark_read'])) {
    $id = (int)$_GET['mark_read'];
    $stmt = $pdo->prepare("UPDATE contacts SET is_read = 1 WHERE id = :id");
    $stmt->execute(['id' => $id]);
    header('Location: admin_dashboard.php');   // Refresh to avoid re‑submission
    exit;
}

// ------------------------------------------------------------
// Handle "Delete" action
// ------------------------------------------------------------
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM contacts WHERE id = :id");
    $stmt->execute(['id' => $id]);
    header('Location: admin_dashboard.php');
    exit;
}

// ------------------------------------------------------------
// Fetch all messages, newest first
// ------------------------------------------------------------
$stmt = $pdo->query("SELECT * FROM contacts ORDER BY created_at DESC");
$messages = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - MotorVehicles</title>
    <link rel="stylesheet" href="css/about.css">
    <link rel="stylesheet" href="css/dashboard.css">
    <style>
        .dashboard { max-width: 1000px; margin: 30px auto; background: #fff; padding: 2rem; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        .dashboard h2 { color: #f4b41a; }
        table { width: 100%; border-collapse: collapse; margin-top: 2rem; }
        th, td { padding: 0.75rem; border-bottom: 1px solid #ddd; text-align: left; }
        th { background: #f4b41a; color: #222; }
        .unread { background-color: #fff9e6; font-weight: bold; }
        .actions a { margin-right: 10px; text-decoration: none; color: #222; font-weight: bold; }
        .actions a:hover { text-decoration: underline; }
        .logout-btn { display: inline-block; background: #222; color: #fff; padding: 0.5rem 1rem; border-radius: 5px; text-decoration: none; margin-top: 1rem; }
        .logout-btn:hover { background: #444; }
        .no-messages { color: #666; }
    </style>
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

    <div class="dashboard">
        <h2>Welcome, <?php echo htmlspecialchars($username); ?>!</h2>
        <p>Here are the messages from your website visitors.</p>
        <a href="admin_logout.php" class="logout-btn">Log Out</a>

        <?php if (count($messages) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Message</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($messages as $msg): ?>
                        <tr class="<?php echo $msg['is_read'] ? '' : 'unread'; ?>">
                            <td><?php echo date('M d, Y H:i', strtotime($msg['created_at'])); ?></td>
                            <td><?php echo htmlspecialchars($msg['name']); ?></td>
                            <td><?php echo htmlspecialchars($msg['email']); ?></td>
                            <td><?php echo nl2br(htmlspecialchars($msg['message'])); ?></td>
                            <td><?php echo $msg['is_read'] ? 'Read' : 'Unread'; ?></td>
                            <td class="actions">
                                <?php if (!$msg['is_read']): ?>
                                    <a href="?mark_read=<?php echo $msg['id']; ?>">Mark Read</a>
                                <?php endif; ?>
                                <a href="?delete=<?php echo $msg['id']; ?>" onclick="return confirm('Delete this message?')">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="no-messages">No messages yet.</p>
        <?php endif; ?>
    </div>
    <script src="js/dark-mode.js"></script>
</body>
</html>
