<?php 
// Start a session only if not started yet
// We need a session for the session variables
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CopyForward Publishing System (CFP)</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="wrapper">
    <header class="site-header">
        <div class="container">
            <div>
                <div class="site-title">CopyForward Publishing System</div>
            </div>

            <div class="muted">
                <?php if (isset($_SESSION['username'])): ?>
                    Signed in as <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <nav class="navbar">
        <div class="container">

            <a href="index.php">Home</a>
            <a href="browse_texts.php">Browse Texts</a>

            <?php if (isset($_SESSION['member_id'])): ?>

                <a href="member_dashboard.php">Dashboard</a>
                <a href="donate.php">Donations</a>
                <a href="committees.php">Committees</a>
                <a href="messages.php">Messages</a>

                <?php if (!empty($_SESSION['is_author']) || !empty($_SESSION['is_admin'])): ?>
                    <a href="plagiarized_texts.php">Plagiarized Texts</a>
                <?php endif; ?>

                <?php if (!empty($_SESSION['is_author'])): ?>
                    <a href="author_home.php">Author Area</a>
                <?php endif; ?>

                <?php if (!empty($_SESSION['is_admin'])): ?>
                    <a href="admin_dashboard.php">Admin</a>
                <?php endif; ?>

                <a href="logout.php">Logout</a>

            <?php else: ?>

                <a href="login.php">Login</a>
                <a href="signup.php">Sign Up</a>

            <?php endif; ?>

        </div>
    </nav>

    <main>
        <div class="main-container">
