<?php
session_start();
include 'db.php';

// Make sure that the user is logged in
if (!isset($_SESSION['member_id'])) {
    header("Location: login.php");
    exit();
}

$member_id = $_SESSION['member_id'];

// Check if the user is an admin/moderator, since that's the only people that should be able to access this page
$checkAdmin = $conn->prepare("SELECT * FROM moderators WHERE MemberID = ?");
$checkAdmin->bind_param("i", $member_id);
$checkAdmin->execute();
$resultAdmin = $checkAdmin->get_result();

// If the user is not an admin/mod, don't let them in
if ($resultAdmin->num_rows == 0) {
    echo "<h1>Access Denied</h1><p>You do not have administrator privileges.</p>";
    exit();
}

// Get all the texts with their download count and author info
$sql = "
SELECT 
    t.TextID,
    t.Title,
    t.Description,
    t.ORCID,
    t.ReviewStatus,

    a.Name AS AuthorName,
    a.MemberID AS AuthorMemberID,

    -- count downloads from downloads table
    (SELECT COUNT(*) FROM downloads d WHERE d.TextID = t.TextID) AS DownloadCount

FROM text t
JOIN author a ON t.ORCID = a.ORCID
ORDER BY t.TextID;
";

$result = $conn->query($sql);

include 'header.php';
?>

<h1>All Texts</h1>
<p class="muted">List of all published and pending texts, including review status and download counts.</p>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>Text ID</th>
        <th>Title</th>
        <th>Description</th>
        <th>Author (Name)</th>
        <th>Author MemberID</th>
        <th>Review Status</th>
        <th>Downloads</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?php echo htmlspecialchars($row['TextID']); ?></td>
        <td><?php echo htmlspecialchars($row['Title']); ?></td>
        <td><?php echo htmlspecialchars($row['Description']); ?></td>
        <td><?php echo htmlspecialchars($row['AuthorName']); ?></td>
        <td><?php echo htmlspecialchars($row['AuthorMemberID']); ?></td>

        <td>
            <?php 
                echo ($row['ReviewStatus'] == 1) 
                    ? "<span style='color:green;'>Approved</span>"
                    : "<span style='color:red;'>Pending</span>";
            ?>
        </td>

        <td><?php echo htmlspecialchars($row['DownloadCount']); ?></td>
    </tr>
    <?php endwhile; ?>

</table>

<?php include 'footer.php'; ?>
