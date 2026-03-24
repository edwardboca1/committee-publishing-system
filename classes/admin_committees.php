<?php
session_start();
include 'db.php';

// Make sure that user is logged in
if (!isset($_SESSION['member_id'])) {
    header("Location: login.php");
    exit();
}

$member_id = $_SESSION['member_id'];

// Make sure that memeber is also an admin/mod
$checkAdmin = $conn->prepare("SELECT 1 FROM moderators WHERE MemberID = ?");
$checkAdmin->bind_param("i", $member_id);
$checkAdmin->execute();
$isAdmin = $checkAdmin->get_result()->num_rows > 0;

if (!$isAdmin) {
    echo "<h1>Access Denied</h1>";
    echo "<p>You do not have admin privileges.</p>";
    exit();
}

// 2. If the url contains delete, delete the committee from the database
if (isset($_GET['delete'])) {
    $deleteID = intval($_GET['delete']);

    // must delete from child table first: committeemember
    $conn->query("DELETE FROM committeemember WHERE CommitteeID = $deleteID");

    $stmt = $conn->prepare("DELETE FROM committee WHERE CommitteeID = ?");
    $stmt->bind_param("i", $deleteID);

    if ($stmt->execute()) {
        $msg = "Committee deleted successfully.";
    } else {
        $msg = "Error deleting committee: " . $conn->error;
    }
}

// Create a new committee or edit an existing one
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = $_POST['title'];
    $desc = $_POST['description'];

    if (!empty($_POST['committee_id'])) {
        // UPDATE
        $id = intval($_POST['committee_id']);
        $stmt = $conn->prepare("
            UPDATE committee 
            SET CommitteeTitle=?, CommitteeDescription=? 
            WHERE CommitteeID=?
        ");
        $stmt->bind_param("ssi", $title, $desc, $id);

        if ($stmt->execute()) {
            $msg = "Committee updated successfully.";
        } else {
            $msg = "Error updating committee: " . $conn->error;
        }

    } else { // If there was no committee specified, we assume that
        // the admin wants to create a new one, so we insert it into the database
        $stmt = $conn->prepare("
            INSERT INTO committee (CommitteeTitle, CommitteeDescription)
            VALUES (?, ?)
        ");
        $stmt->bind_param("ss", $title, $desc);

        if ($stmt->execute()) {
            $msg = "New committee created.";
        } else {
            $msg = "Error creating committee: " . $conn->error;
        }
    }
}

// Get all the committees to display them
$result = $conn->query("SELECT * FROM committee ORDER BY CommitteeID ASC");

include 'header.php';
?>

<h1>Manage Committees</h1>

<?php if (!empty($msg)): ?>
    <p class="alert"><?php echo $msg; ?></p>
<?php endif; ?>

<hr>

<!-- Form to add or edit a commmittee -->

<h2>Add / Edit Committee</h2>

<form method="POST" action="admin_committees.php">
    <input type="hidden" name="committee_id" id="committee_id">

    <div class="form-group">
        <label>Committee Title</label>
        <input type="text" name="title" id="form_title" required>
    </div>

    <div class="form-group">
        <label>Description</label>
        <textarea name="description" id="form_desc" rows="4"></textarea>
    </div>

    <input type="submit" value="Save Committee">
</form>

<hr>

<!-- The table that shows all the committees -->

<h2>All Committees</h2>

<table border="1" cellpadding="8" width="100%">
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Description</th>
        <th>Actions</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?php echo $row['CommitteeID']; ?></td>
        <td><?php echo htmlspecialchars($row['CommitteeTitle']); ?></td>
        <td><?php echo htmlspecialchars($row['CommitteeDescription']); ?></td>

        <td>
            <button onclick="editCommittee(
                '<?php echo $row['CommitteeID']; ?>',
                '<?php echo htmlspecialchars($row['CommitteeTitle'], ENT_QUOTES); ?>',
                '<?php echo htmlspecialchars($row['CommitteeDescription'], ENT_QUOTES); ?>'
            )">Edit</button>

            <a onclick="return confirm('Delete this committee?')" 
               href="admin_committees.php?delete=<?php echo $row['CommitteeID']; ?>">
               Delete
            </a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<script>
function editCommittee(id, title, desc) {
    document.getElementById("committee_id").value = id;
    document.getElementById("form_title").value = title;
    document.getElementById("form_desc").value = desc;

    window.scrollTo(0, 0);
}
</script>

<?php include 'footer.php'; ?>
