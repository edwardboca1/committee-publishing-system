<?php
include 'db.php';
session_start();

// If the user clicks on the login button
// validate that the data is good and then
// if the login is successful,
// set the session variables and redirect
// the user to the member dashboard
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $hashedPw = password_hash($password, PASSWORD_DEFAULT);
    echo($username);
    echo($password);

    // Fetch member by username
    $query = "SELECT * FROM member WHERE Username=?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $member = $result->fetch_assoc();
    echo($member);

    $valid = false;

    if ($member) {
        $storedPassword = $member['Password'];

        // Decide if password is hashed (bcrypt hashes always start with $2y$ or $2b$)
        if (strlen($storedPassword) > 20 && (strpos($storedPassword, '$2y$') === 0 || strpos($storedPassword, '$2b$') === 0)) {
            // Verify hashed password
            if (password_verify($password, $storedPassword)) {
                $valid = true;
            }
        } else {
            // Compare plain text password
            if ($password === $storedPassword) {
                $valid = true;
            }
        }
    }

    if ($valid) {
        // Store session info
        $_SESSION['member_id'] = $member['MemberID'];
        $_SESSION['username'] = $member['Username'];

        // Check if the member is an author and add boolean as session variable
        $checkAuthor = $conn->prepare("SELECT * FROM author WHERE MemberID = ?");
        $checkAuthor->bind_param("i", $member['MemberID']);
        $checkAuthor->execute();
        $_SESSION['is_author'] = ($checkAuthor->get_result()->num_rows > 0);

        // Check if member is an admin/moderator and add boolean as session avriable
        $checkAdmin = $conn->prepare("SELECT * FROM moderators WHERE MemberID = ?");
        $checkAdmin->bind_param("i", $member['MemberID']);
        $checkAdmin->execute();
        $_SESSION['is_admin'] = ($checkAdmin->get_result()->num_rows > 0);

        // Redirect to dashboard after the login process if the user
        // successfully logged in
        header("Location: member_dashboard.php");
        exit;

    } else {
        // If the user didn't log in, set an error message and don't redirect so
        // it stays on the login page
        $error = "Invalid username or password.";
    }
}

include 'header.php';
?>

<h1>Member Login</h1>
<p>Please sign in with your CFP username and password.</p>

<?php if (!empty($error)): ?>
    <p style="color: red;"><?php echo $error; ?></p>
<?php endif; ?>

<!-- User Login form  -->

<form method="post" action="login.php">
    <div class="form-group">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" required>
    </div>

    <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
    </div>

    <input type="submit" value="Login">

    <p class="muted" style="margin-top:0.5rem;">
        New member? <a href="signup.php">Sign up here</a>.
    </p>
</form>

<?php include 'footer.php'; ?>
