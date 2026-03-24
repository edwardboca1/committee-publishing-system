<?php
session_start();
include 'db.php';

// Make sure that the user is logged in
if (!isset($_SESSION['member_id'])) {
    header("Location: login.php");
    exit();
}

$member_id = $_SESSION['member_id'];

// Check if the user is an admin/mod since those are the only people that should
// be able to see that page
$checkAdmin = $conn->prepare("SELECT * FROM moderators WHERE MemberID = ?");
$checkAdmin->bind_param("i", $member_id);
$checkAdmin->execute();
$resultAdmin = $checkAdmin->get_result();

if ($resultAdmin->num_rows == 0) {
    echo "<h1>Access Denied</h1><p>You do not have administrator privileges.</p>";
    exit();
}

// Get all the info about authors, including the number of texts written
$sql = "
SELECT 
    a.ORCID,
    a.MemberID,
    a.Name AS AuthorName,
    m.Username,
    m.PrimaryEmail,
    m.Organization,
    (SELECT COUNT(*) FROM text t WHERE t.ORCID = a.ORCID) AS TextCount
FROM author a
JOIN member m ON a.MemberID = m.MemberID
ORDER BY a.ORCID;
";

$result = $conn->query($sql);

include 'header.php';
?>

<h1>All Authors</h1>
<p class="muted">List of all system authors with their profile and publication counts.</p>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>ORCID</th>
        <th>Author Name</th>
        <th>Member ID</th>
        <th>Username</th>
        <th>Email</th>
        <th>Organization</th>
        <th>Number of Texts</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?php echo htmlspecialchars($row['ORCID']); ?></td>
        <td><?php echo htmlspecialchars($row['AuthorName']); ?></td>
        <td><?php echo htmlspecialchars($row['MemberID']); ?></td>
        <td><?php echo htmlspecialchars($row['Username']); ?></td>
        <td><?php echo htmlspecialchars($row['PrimaryEmail']); ?></td>
        <td><?php echo htmlspecialchars($row['Organization']); ?></td>
        <td><?php echo htmlspecialchars($row['TextCount']); ?></td>
    </tr>
    <?php endwhile; ?>
</table>

<?php include 'footer.php'; ?>
