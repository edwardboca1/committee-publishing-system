<?php
include 'header.php';
include 'db.php';

// If a user clicks on the signup button,
// we validate the form and then if everything's
// good, insert it into the database 
$errors = [];
$success = false;

// Check if the user clicked on the sign up button
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Collect form values
    $name = trim($_POST['name']);
    $organization = trim($_POST['organization']);
    $address = trim($_POST['address']);
    $primary_email = trim($_POST['primary_email']);
    $recovery_email = trim($_POST['recovery_email']);
    $reference_member = trim($_POST['reference_member']);
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $role = $_POST['role'] ?? 'member'; // only 'member' or 'author'

    // Check for duplicate usernames because usernames are unique
    $chk = $conn->prepare("SELECT Username FROM member WHERE Username = ?");
    $chk->bind_param("s", $username);
    $chk->execute();
    $exists = $chk->get_result();

    if ($exists->num_rows > 0) {
        $errors[] = "This username is already taken.";
    }

    // The ID of the reference member must exist in the database
    // so we're checking here to make sure it's a real member
    // that was a reference, and not just some random number
    if (!empty($reference_member)) {
        $chk2 = $conn->prepare("SELECT MemberID FROM member WHERE MemberID = ?");
        $chk2->bind_param("i", $reference_member);
        $chk2->execute();
        $refCheck = $chk2->get_result();

        if ($refCheck->num_rows == 0) {
            $errors[] = "Reference Member ID does not exist.";
        }
    } else {
        // If the user didn't enter a reference member ID,
        // then we just set it to null in the table
        $reference_member = null;
    }


    // The matrix ID generation is just random for now
    // might have to fix that in the future
    $matrixID = "MX" . rand(100, 999);  
    $matrixRenew = date("Y-m-d", strtotime("+1 year"));

    // IF there's no errors, then we insert the data into the datbaase 
    if (empty($errors)) {

        $hashedPw = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("
            INSERT INTO member 
            (ReferenceMemberID, MatrixID, MatrixRenewalDate, Password, Name, Organization, Address, PrimaryEmail, RecoveryEmail, Username)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->bind_param(
            "isssssssss",
            $reference_member,
            $matrixID,
            $matrixRenew,
            $hashedPw,
            $name,
            $organization,
            $address,
            $primary_email,
            $recovery_email,
            $username
        );

        if ($stmt->execute()) {

            $newMemberID = $stmt->insert_id;

            // If the role author is chosen, then we also insert into author table
            if ($role === "author") {
                $stmtA = $conn->prepare("
                    INSERT INTO author (ORCID, MemberID, Name) 
                    VALUES (NULL, ?, ?)
                ");
                $stmtA->bind_param("is", $newMemberID, $name);
                $stmtA->execute();
            }

            $success = true;

        } else {
            $errors[] = "Database error: " . $stmt->error;
        }
    }
}
?>

<h1>Member Registration</h1>

<?php if ($success): ?>

    <div class="success-box">
        <h3>Account Created Successfully!</h3>
        <p>You may now <a href="login.php">log in</a>.</p>
    </div>

<?php else: ?>

    <?php if (!empty($errors)): ?>
        <div class="error-box">
            <strong>Please fix the following errors:</strong>
            <ul>
                <?php foreach ($errors as $e): ?>
                    <li><?php echo htmlspecialchars($e); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <p>
        Membership is free. Please fill in the form below.
        An existing member must introduce you (Reference Member ID).
    </p>

    <!-- The form for the registration. That's where we get all the stuff using POST when the user clicks on the button -->

    <form method="post" action="signup.php">

        <div class="form-group">
            <label for="name">Full name</label>
            <input type="text" id="name" name="name" required 
                   value="<?php echo $_POST['name'] ?? ''; ?>">
        </div>

        <div class="form-group">
            <label for="organization">Organization</label>
            <input type="text" id="organization" name="organization"
                   value="<?php echo $_POST['organization'] ?? ''; ?>">
        </div>

        <div class="form-group">
            <label for="address">Postal address</label>
            <textarea id="address" name="address"><?php echo $_POST['address'] ?? ''; ?></textarea>
        </div>

        <div class="form-group">
            <label for="primary_email">Primary email</label>
            <input type="email" id="primary_email" name="primary_email" required
                   value="<?php echo $_POST['primary_email'] ?? ''; ?>">
        </div>

        <div class="form-group">
            <label for="recovery_email">Recovery email</label>
            <input type="email" id="recovery_email" name="recovery_email" required
                   value="<?php echo $_POST['recovery_email'] ?? ''; ?>">
        </div>

        <div class="form-group">
            <label for="reference_member">Reference Member ID</label>
            <input type="number" id="reference_member" name="reference_member"
                   placeholder="MemberID of the person introducing you"
                   value="<?php echo $_POST['reference_member'] ?? ''; ?>">
        </div>

        <div class="form-group">
            <label for="username">Choose a username</label>
            <input type="text" id="username" name="username" required
                   value="<?php echo $_POST['username'] ?? ''; ?>">
        </div>

        <div class="form-group">
            <label for="password">Choose a password</label>
            <input type="password" id="password" name="password" required>
        </div>

        <!-- ROLE SELECTION -->
        <div class="form-group">
            <label for="role">Select Role</label>
            <select id="role" name="role" required>
                <option value="member" <?php if(($_POST['role']??'')==='member') echo 'selected'; ?>>
                    Regular Member
                </option>
                <option value="author" <?php if(($_POST['role']??'')==='author') echo 'selected'; ?>>
                    Author
                </option>
            </select>
        </div>

        <input type="submit" value="Create Account">
    </form>

<?php endif; ?>

<?php include 'footer.php'; ?>
