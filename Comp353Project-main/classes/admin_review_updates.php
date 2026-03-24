<?php
session_start();
include 'db.php';

// Make sure that the user is logged in
if (!isset($_SESSION['member_id'])) {
    header("Location: login.php");
    exit();
}

$member_id = $_SESSION['member_id'];

// Make sure that user is an admin/mod
$checkAdmin = $conn->prepare("SELECT * FROM moderators WHERE MemberID = ?");
$checkAdmin->bind_param("i", $member_id);
$checkAdmin->execute();
$resultAdmin = $checkAdmin->get_result();

if ($resultAdmin->num_rows == 0) {
    echo "<h1>Access Denied</h1><p>You do not have administrator privileges.</p>";
    exit();
}

// APprove the text as an admin
if (isset($_GET['approve'])) {
    $textID = intval($_GET['approve']);

    $stmt = $conn->prepare("UPDATE text SET ReviewStatus = 1 WHERE TextID = ?");
    $stmt->bind_param("i", $textID);
    $stmt->execute();

    header("Location: admin_review_updates.php?msg=approved");
    exit();
}

// Deny the text as an admin and delete from text
if (isset($_GET['reject'])) {
    $textID = intval($_GET['reject']);
    $stmt = $conn->prepare("DELETE FROM text WHERE TextID = ?");
    $stmt->bind_param("i", $textID);
    $stmt->execute();

    header("Location: admin_review_updates.php?msg=rejected");
    exit();
}

// Get all of the texts that haven't been reviewed yet
$sql = "
SELECT 
    t.TextID,
    t.Title,
    t.Description,
    t.ORCID,
    a.Name AS AuthorName,
    a.MemberID AS AuthorMemberID,
    t.ReviewStatus
FROM text t
JOIN author a ON t.ORCID = a.ORCID
WHERE t.ReviewStatus = 0
ORDER BY t.TextID;
";

$pending = $conn->query($sql);

include 'header.php';
?>

<h1>Review Pending Text Submissions</h1>
<p class="muted">Approve or reject newly uploaded or updated manuscripts.</p>

<?php if (isset($_GET['msg'])): ?>
    <p style="color:green;">
        <?php 
            if ($_GET['msg'] === 'approved') echo "Text approved successfully.";
            if ($_GET['msg'] === 'rejected') echo "Text rejected and removed.";
        ?>
    </p>
<?php endif; ?>

<?php if ($pending->num_rows === 0): ?>
    <p><strong>No pending submissions.</strong></p>
<?php else: ?>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>Text ID</th>
        <th>Title</th>
        <th>Description</th>
        <th>Author Name</th>
        <th>Author MemberID</th>
        <th>Actions</th>
    </tr>

    <?php while ($row = $pending->fetch_assoc()): ?>
    <tr>
        <td><?php echo htmlspecialchars($row['TextID']); ?></td>
        <td><?php echo htmlspecialchars($row['Title']); ?></td>
        <td><?php echo htmlspecialchars($row['Description']); ?></td>
        <td><?php echo htmlspecialchars($row['AuthorName']); ?></td>
        <td><?php echo htmlspecialchars($row['AuthorMemberID']); ?></td>
        <td>
            <a href="admin_review_updates.php?approve=<?php echo $row['TextID']; ?>"
               style="color:green; font-weight:bold;">Approve</a>
            |
            <a href="admin_review_updates.php?reject=<?php echo $row['TextID']; ?>"
               onclick="return confirm('Are you sure you want to reject this submission?');"
               style="color:red; font-weight:bold;">Reject</a>
        </td>
    </tr>
    <?php endwhile; ?>

</table>

<?php endif; ?>

<?php include 'footer.php'; ?>
