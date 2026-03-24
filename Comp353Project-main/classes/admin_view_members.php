<?php
session_start();
include 'db.php';

// Make sure user is logged in
if (!isset($_SESSION['member_id'])) {
    header("Location: login.php");
    exit();
}

$member_id = $_SESSION['member_id'];

// Check if admin
$checkAdmin = $conn->prepare("SELECT 1 FROM moderators WHERE MemberID = ?");
$checkAdmin->bind_param("i", $member_id);
$checkAdmin->execute();
$isAdmin = $checkAdmin->get_result()->num_rows > 0;

if (!$isAdmin) {
    echo "<h1>Access Denied</h1>";
    echo "<p>You do not have administrator privileges.</p>";
    exit();
}

// Get all of the members with a bunch of extra details

$sql = "
SELECT 
    m.MemberID,
    m.Username,
    m.Name,
    m.Organization,
    m.PrimaryEmail,

    -- Is the member an author?
    (SELECT COUNT(*) 
     FROM author a 
     WHERE a.MemberID = m.MemberID) AS IsAuthor,

    -- Is the member a moderator?
    (SELECT COUNT(*) 
     FROM moderators md 
     WHERE md.MemberID = m.MemberID) AS IsAdmin,

    -- Number of downloads
    (SELECT COUNT(*) 
     FROM downloads d
     WHERE d.MemberID = m.MemberID) AS DownloadCount,

    -- Total donated
    (SELECT IFNULL(SUM(dn.TotalAmount), 0)
     FROM donation dn
     WHERE dn.MemberID = m.MemberID) AS TotalDonations

FROM member m
ORDER BY m.MemberID;
";
$result = $conn->query($sql);

include 'header.php';
?>

<!-- Table that shows all the members -->
<h1>All Members</h1>
<p class="muted">Detailed information for all registered CFP members.</p>

<hr>

<table border="1" cellpadding="8" width="100%">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Username</th>
        <th>Email</th>
        <th>Organization</th>
        <th>Downloads</th>
        <th>Donations ($)</th>
        <th>Author?</th>
        <th>Admin?</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()): ?>

    <tr>
        <td><?php echo $row['MemberID']; ?></td>
        <td><?php echo htmlspecialchars($row['Name']); ?></td>
        <td><?php echo htmlspecialchars($row['Username']); ?></td>
        <td><?php echo htmlspecialchars($row['PrimaryEmail']); ?></td>
        <td><?php echo htmlspecialchars($row['Organization']); ?></td>

        <td><?php echo $row['DownloadCount']; ?></td>
        <td><?php echo number_format($row['TotalDonations'], 2); ?></td>

        <td><?php echo ($row['IsAuthor'] > 0 ? "✔ Yes" : "- No"); ?></td>
        <td><?php echo ($row['IsAdmin'] > 0 ? "✔ Yes" : "- No"); ?></td>
    </tr>

    <?php endwhile; ?>
</table>

<?php include 'footer.php'; ?>
