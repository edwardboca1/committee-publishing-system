<?php
session_start();
include 'db.php';

// MAke sure that the user is logged in
if (!isset($_SESSION['member_id'])) {
    header("Location: login.php");
    exit();
}

$member_id = $_SESSION['member_id'];

// Make sure that the member is also an admin
$checkAdmin = $conn->prepare("SELECT 1 FROM moderators WHERE MemberID = ?");
$checkAdmin->bind_param("i", $member_id);
$checkAdmin->execute();
$isAdmin = $checkAdmin->get_result()->num_rows > 0;

if (!$isAdmin) {
    echo "<h1>Access Denied</h1>";
    echo "<p>You do not have administrator privileges.</p>";
    exit();
}

// Delete the selected charity
if (isset($_GET['delete'])) {
    $deleteID = intval($_GET['delete']);

    // Delete all the references in donations, related to that charity
    $conn->query("UPDATE donation SET CharityID = NULL WHERE CharityID = $deleteID");

    // Delete the actual charity
    $stmt = $conn->prepare("DELETE FROM charity WHERE CharityID = ?");
    $stmt->bind_param("i", $deleteID);

    if ($stmt->execute()) {
        $msg = "Charity deleted successfully.";
    } else {
        $msg = "Error deleting charity: " . $conn->error;
    }
}

// Create or edit charity depending on whether a charity is selected or not
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['charity_name'];

    if (!empty($_POST['charity_id'])) {
        $id = intval($_POST['charity_id']);

        $stmt = $conn->prepare("
            UPDATE charity 
            SET CharityName=? 
            WHERE CharityID=?
        ");
        $stmt->bind_param("si", $name, $id);

        if ($stmt->execute()) {
            $msg = "Charity updated successfully.";
        } else {
            $msg = "Error updating charity: " . $conn->error;
        }

    } else { // If no charity is selected, then we insert a new one
        $stmt = $conn->prepare("INSERT INTO charity (CharityName) VALUES (?)");
        $stmt->bind_param("s", $name);

        if ($stmt->execute()) {
            $msg = "New charity created successfully.";
        } else {
            $msg = "Error creating charity: " . $conn->error;
        }
    }
}

// Get all charities
$result = $conn->query("SELECT * FROM charity ORDER BY CharityID ASC");

include 'header.php';
?>

<h1>Manage Charitable Organizations</h1>

<?php if (!empty($msg)): ?>
    <p class="alert"><?php echo $msg; ?></p>
<?php endif; ?>

<hr>

<!-- Form to add a new charity or edit an existing one -->

<h2>Add / Edit Charity</h2>

<form method="POST" action="admin_charities.php">
    <input type="hidden" name="charity_id" id="charity_id">

    <div class="form-group">
        <label>Charity Name</label>
        <input type="text" name="charity_name" id="form_name" required>
    </div>

    <input type="submit" value="Save Charity">
</form>

<hr>

<!-- Table containing all of the charities -->

<h2>All Charities</h2>

<table border="1" cellpadding="8" width="100%">
    <tr>
        <th>ID</th>
        <th>Charity Name</th>
        <th>Actions</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?php echo $row['CharityID']; ?></td>
        <td><?php echo htmlspecialchars($row['CharityName']); ?></td>

        <td>
            <button onclick="editCharity(
                '<?php echo $row['CharityID']; ?>',
                '<?php echo htmlspecialchars($row['CharityName'], ENT_QUOTES); ?>'
            )">Edit</button>

            <a onclick="return confirm('Delete this charity?')" 
               href="admin_charities.php?delete=<?php echo $row['CharityID']; ?>">
               Delete
            </a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<script>
function editCharity(id, name) {
    document.getElementById("charity_id").value = id;
    document.getElementById("form_name").value = name;

    window.scrollTo(0, 0);
}
</script>

<?php include 'footer.php'; ?>
