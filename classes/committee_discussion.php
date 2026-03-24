<?php
include 'header.php';
include 'db.php';

// Check if a committee is selected using the URL
if (!isset($_GET['id'])) {
    echo "<h2>No committee selected.</h2>";
    include 'footer.php';
    exit();
}

$committee_id = intval($_GET['id']);

// Load committee information into the page
$stmt = $conn->prepare("SELECT * FROM committee WHERE CommitteeID = ?");
$stmt->bind_param("i", $committee_id);
$stmt->execute();
$committee = $stmt->get_result()->fetch_assoc();

if (!$committee) {
    echo "<h2>Committee not found.</h2>";
    include 'footer.php';
    exit();
}
?>

<h1>Committee Discussions: <?php echo htmlspecialchars($committee['CommitteeTitle']); ?></h1>

<p class="muted">
    Below are the active discussions for this committee.
</p>

<table>
    <tr>
        <th>Text</th>
        <th>Description</th>
        <th>Actions</th>
    </tr>

<?php
// Get the discussions for this specific committee using the database
$query = "
    SELECT d.DiscussionID, d.Description, t.Title
    FROM discussion d
    JOIN text t ON d.TextID = t.TextID
    WHERE d.CommitteeID = ?
";

$stmt2 = $conn->prepare($query);
$stmt2->bind_param("i", $committee_id);
$stmt2->execute();
$result = $stmt2->get_result();

if ($result->num_rows === 0) {
    echo "
    <tr>
        <td colspan='3' class='muted'>No discussions available for this committee.</td>
    </tr>";
}

while ($row = $result->fetch_assoc()):
?>
    <tr>
        <td><?php echo htmlspecialchars($row['Title']); ?></td>
        <td><?php echo htmlspecialchars($row['Description']); ?></td>
        <td>
            <a href="committee_vote.php?discussion_id=<?php echo $row['DiscussionID']; ?>">
                Vote
            </a>
        </td>
    </tr>

<?php endwhile; ?>

</table>

<?php include 'footer.php'; ?>
