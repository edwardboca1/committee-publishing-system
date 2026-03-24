<?php
include 'header.php';
include 'db.php';

// Check if the user is logged in
if (!isset($_SESSION['member_id'])) {
    header("Location: login.php");
    exit();
}

$member_id = $_SESSION['member_id'];

// Check if the user is an author, so we can load the author specific stuff
// By checking whether the memberID corresponds to an ORCID
$stmt = $conn->prepare("SELECT ORCID, Name FROM author WHERE MemberID = ?");
$stmt->bind_param("i", $member_id);
$stmt->execute();
$authorData = $stmt->get_result();

if ($authorData->num_rows == 0) {
    echo "<h1>Access Denied</h1>";
    echo "<p>You are not registered as an author.</p>";
    include 'footer.php';
    exit();
}

$author = $authorData->fetch_assoc();
$orcid = $author['ORCID'];
$authorName = $author['Name'];

// Get all of the texts using the ORCID (author ID)
$stmt = $conn->prepare("
    SELECT t.TextID, t.Title, t.NbDownloads, t.ReviewStatus
    FROM text t
    WHERE t.ORCID = ?
");
$stmt->bind_param("i", $orcid);
$stmt->execute();
$texts = $stmt->get_result();

// Get all of the donations for a specific text using the text ID
function getTotalDonations($conn, $textID) {
    $q = $conn->prepare("SELECT SUM(TotalAmount) AS total FROM donation WHERE TextID = ?");
    $q->bind_param("i", $textID);
    $q->execute();
    $result = $q->get_result()->fetch_assoc();
    return $result['total'] ?? 0;
}

?>

<h1>Author Home</h1>
<p class="muted">
    Showing your texts, download statistics, and contributions.
</p>

<!-- The profile of the author -->

<div class="section-title">Author Profile</div>
<table>
    <tr>
        <th>Name</th>
        <td><?php echo htmlspecialchars($authorName); ?></td>
    </tr>
    <tr>
        <th>ORCID</th>
        <td><?php echo htmlspecialchars($orcid); ?></td>
    </tr>
    <tr>
        <th>Member ID</th>
        <td><?php echo htmlspecialchars($member_id); ?></td>
    </tr>
</table>

<!-- The texts written by this specific author-->

<div class="section-title">My Texts</div>

<table>
    <tr>
        <th>Title</th>
        <th>Downloads</th>
        <th>Total Contributions</th>
        <th>Status</th>
        <th>Actions</th>
    </tr>

    <?php if ($texts->num_rows == 0): ?>
        <tr>
            <td colspan="5">You have not submitted any texts yet.</td>
        </tr>
    <?php else: ?>
        <?php while ($t = $texts->fetch_assoc()): 
            $textID = $t['TextID'];
            $donTotal = getTotalDonations($conn, $textID);
        ?>
        <tr>
            <td>
                <a href="text_detail.php?id=<?php echo $textID; ?>">
                    <?php echo htmlspecialchars($t['Title']); ?>
                </a>
            </td>

            <td><?php echo $t['NbDownloads']; ?></td>

            <td>$<?php echo number_format($donTotal, 2); ?></td>

            <td>
                <?php echo ($t['ReviewStatus'] == 1) ? "Approved" : "Pending"; ?>
            </td>

            <td>
                <a href="edit_text.php?id=<?php echo $textID; ?>">Edit</a> |
                <a href="view_comments.php?id=<?php echo $textID; ?>">Comments</a>
            </td>
        </tr>
        <?php endwhile; ?>
    <?php endif; ?>
</table>

<!-- SPot on the page to upload a new text -->

<div class="section-title">Upload New Text</div>

<form method="post" action="upload_text.php" enctype="multipart/form-data">

    <div class="form-group">
        <label for="title">Text title</label>
        <input type="text" id="title" name="title" required>
    </div>

    <div class="form-group">
        <label for="description">Short description</label>
        <textarea id="description" name="description"></textarea>
    </div>

    <input type="submit" value="Submit for Review">
</form>

<?php include 'footer.php'; ?>
