<?php
session_start();
include 'db.php';

// Check if user is logged in
if (!isset($_SESSION['member_id'])) {
    header("Location: login.php");
    exit();
}

$member_id = $_SESSION['member_id'];

// Make sure that the user is a Moderator
$checkAdmin = $conn->prepare("SELECT 1 FROM moderators WHERE MemberID = ?");
$checkAdmin->bind_param("i", $member_id);
$checkAdmin->execute();
$isAdmin = $checkAdmin->get_result()->num_rows > 0;

if (!$isAdmin) {
    echo "<h1>Access Denied</h1>";
    echo "<p>You do not have administrator privileges.</p>";
    exit();
}

// Handle deleting members
if (isset($_GET['delete'])) {
    $deleteID = intval($_GET['delete']);

    // Delete member (no cascade)
    $stmt = $conn->prepare("DELETE FROM member WHERE MemberID = ?");
    $stmt->bind_param("i", $deleteID);

    if ($stmt->execute()) {
        $msg = "Member deleted successfully.";
    } else {
        $msg = "Error deleting member: " . $conn->error;
    }
}

// Handle creating and editing members
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $email = $_POST['email'];
    $org = $_POST['organization'];
    $address = $_POST['address'];

    // Update the member
    if (isset($_POST['member_id']) && $_POST['member_id'] !== "") {
        $id = intval($_POST['member_id']);

        $stmt = $conn->prepare("
            UPDATE member 
            SET Name=?, Username=?, Password=?, PrimaryEmail=?, Organization=?, Address=? 
            WHERE MemberID=?
        ");
        $stmt->bind_param("ssssssi", $name, $username, $password, $email, $org, $address, $id);

        if ($stmt->execute()) {
            $msg = "Member updated successfully.";
        } else {
            $msg = "Error updating member: " . $conn->error;
        }

    } else {
        // Create the member
        $stmt = $conn->prepare("
            INSERT INTO member (Name, Username, Password, PrimaryEmail, Organization, Address)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param("ssssss", $name, $username, $password, $email, $org, $address);

        if ($stmt->execute()) {
            $msg = "New member created successfully.";
        } else {
            $msg = "Error creating member: " . $conn->error;
        }
    }
}

// Get all the members to display on the page
$result = $conn->query("SELECT * FROM member ORDER BY MemberID ASC");

include 'header.php';
?>

<h1>Manage Members</h1>

<?php if (!empty($msg)): ?>
    <p class="alert"><?php echo $msg; ?></p>
<?php endif; ?>

<hr>

<!-- Form to add and/or edit a member -->

<h2>Add / Edit Member</h2>

<form method="POST" action="admin_members.php">
    <input type="hidden" name="member_id" id="member_id">

    <div class="form-group">
        <label>Name</label>
        <input type="text" name="name" id="form_name" required>
    </div>

    <div class="form-group">
        <label>Username</label>
        <input type="text" name="username" id="form_username" required>
    </div>

    <div class="form-group">
        <label>Password (plaintext - matches your DB)</label>
        <input type="text" name="password" id="form_password" required>
    </div>

    <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" id="form_email" required>
    </div>

    <div class="form-group">
        <label>Organization</label>
        <input type="text" name="organization" id="form_org">
    </div>

    <div class="form-group">
        <label>Address</label>
        <input type="text" name="address" id="form_address">
    </div>

    <input type="submit" value="Save Member">
</form>

<hr>

<!-- Table which lists all the members -->

<h2>All Members</h2>

<table border="1" cellpadding="8" width="100%">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Username</th>
        <th>Email</th>
        <th>Organization</th>
        <th>Actions</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?php echo $row['MemberID']; ?></td>
        <td><?php echo htmlspecialchars($row['Name']); ?></td>
        <td><?php echo htmlspecialchars($row['Username']); ?></td>
        <td><?php echo htmlspecialchars($row['PrimaryEmail']); ?></td>
        <td><?php echo htmlspecialchars($row['Organization']); ?></td>

        <td>
            <button onclick="editMember(
                '<?php echo $row['MemberID']; ?>',
                '<?php echo htmlspecialchars($row['Name'], ENT_QUOTES); ?>',
                '<?php echo htmlspecialchars($row['Username'], ENT_QUOTES); ?>',
                '<?php echo htmlspecialchars($row['Password'], ENT_QUOTES); ?>',
                '<?php echo htmlspecialchars($row['PrimaryEmail'], ENT_QUOTES); ?>',
                '<?php echo htmlspecialchars($row['Organization'], ENT_QUOTES); ?>',
                '<?php echo htmlspecialchars($row['Address'], ENT_QUOTES); ?>'
            )">Edit</button>

            <a onclick="return confirm('Delete this member?')" 
               href="admin_members.php?delete=<?php echo $row['MemberID']; ?>">
               Delete
            </a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<script>
function editMember(id, name, username, password, email, org, address) {
    document.getElementById("member_id").value = id;
    document.getElementById("form_name").value = name;
    document.getElementById("form_username").value = username;
    document.getElementById("form_password").value = password;
    document.getElementById("form_email").value = email;
    document.getElementById("form_org").value = org;
    document.getElementById("form_address").value = address;

    window.scrollTo(0, 0);
}
</script>

<?php include 'footer.php'; ?>s
