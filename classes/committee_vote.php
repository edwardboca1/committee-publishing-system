<?php
include 'header.php';
include 'db.php';

if (!isset($_SESSION['member_id'])) {
    header("Location: login.php");
    exit();
}

$member_id = $_SESSION['member_id'];

// If the request method for the server is POST, which means
// that the user clicked on a button with POST,
// then we save the vote
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $discussion_id = intval($_POST['discussion_id']);
    $vote_decision = intval($_POST['vote_decision']);

    // Prevent duplicate voting
    $check = $conn->prepare("SELECT * FROM vote WHERE DiscussionID = ? AND MemberID = ?");
    $check->bind_param("ii", $discussion_id, $member_id);
    $check->execute();
    $exists = $check->get_result();

    if ($exists->num_rows > 0) {
        echo "<h2>You have already voted in this discussion.</h2>";
        include 'footer.php';
        exit();
    }

    // Insert vote into the database
    $insert = $conn->prepare("
        INSERT INTO vote (DiscussionID, MemberID, VoteDecision)
        VALUES (?, ?, ?)
    ");
    $insert->bind_param("iii", $discussion_id, $member_id, $vote_decision);
    $insert->execute();

    echo "<h2>Vote submitted successfully.</h2>";
    echo "<p><a href='committee_discussion.php?id=" . htmlspecialchars($_GET['committee_id'] ?? '') . "'>Back to discussions</a></p>";

    include 'footer.php';
    exit();
}

// Make sure a specific discussion is selected
if (!isset($_GET['discussion_id'])) {
    echo "<h2>No discussion selected.</h2>";
    include 'footer.php';
    exit();
}

$discussion_id = intval($_GET['discussion_id']);

// Get the discussion from the database
$query = "
    SELECT d.DiscussionID, d.Description, t.Title, c.CommitteeTitle, c.CommitteeID
    FROM discussion d
    JOIN text t ON d.TextID = t.TextID
    JOIN committee c ON d.CommitteeID = c.CommitteeID
    WHERE d.DiscussionID = ?
";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $discussion_id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

// If we don't get a result, that means the discussion doesn't exist
if (!$data) {
    echo "<h2>Discussion not found.</h2>";
    include 'footer.php';
    exit();
}
?>

<h1>Cast Your Vote</h1>

<p class="muted">
    Vote on whether this text should be flagged as plagiarized.
</p>

<h3>Text: <?php echo htmlspecialchars($data['Title']); ?></h3>
<p><strong>Discussion:</strong> <?php echo htmlspecialchars($data['Description']); ?></p>
<p><strong>Committee:</strong> <?php echo htmlspecialchars($data['CommitteeTitle']); ?></p>

<form method="post" action="committee_vote.php?committee_id=<?php echo $data['CommitteeID']; ?>">
    <input type="hidden" name="discussion_id" value="<?php echo $data['DiscussionID']; ?>">

    <div class="form-group">
        <label>Vote Decision</label>
        <select name="vote_decision" required>
            <option value="">Choose...</option>
            <option value="1">Yes – Mark as Plagiarized</option>
            <option value="0">No – Not Plagiarized</option>
        </select>
    </div>

    <input type="submit" value="Submit Vote">
</form>

<?php include 'footer.php'; ?>
