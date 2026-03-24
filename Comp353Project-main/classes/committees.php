<?php
include 'header.php';
include 'db.php';

// Make sure that the user is logged in
$logged_in = isset($_SESSION['member_id']);
$member_id = $logged_in ? $_SESSION['member_id'] : null;

// Get all info about committees from the database
$sql = "SELECT CommitteeID, CommitteeTitle, CommitteeDescription FROM committee ORDER BY CommitteeID";
$result = $conn->query($sql);
?>

<h1>CFP Committees</h1>
<p class="muted">
    Committees help maintain content quality and evaluate plagiarism cases.
</p>

<table>
    <tr>
        <th>Committee</th>
        <th>Description</th>
        <th>Actions</th>
    </tr>

    <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['CommitteeTitle']); ?></td>

                <td><?php echo htmlspecialchars($row['CommitteeDescription']); ?></td>

                <td>
                    <?php if ($logged_in): ?>
                        <a href="join_committee.php?id=<?php echo $row['CommitteeID']; ?>">Join</a> |
                        <a href="committee_discussion.php?id=<?php echo $row['CommitteeID']; ?>">View Discussions</a>
                    <?php else: ?>
                        <span class="muted">Login required</span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr><td colspan="3">No committees found.</td></tr>
    <?php endif; ?>

</table>

<?php include 'footer.php'; ?>
