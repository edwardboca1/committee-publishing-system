<?php
include 'header.php';
include 'db.php';

// Checks that the link the user is on has a correct id
// for the text, and that it's numeric
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<h1>Invalid text ID</h1>";
    include 'footer.php';
    exit();
}

// intval just typecasts the id to an integer
$text_id = intval($_GET['id']);

// Get the text info from the text table
// and get some extra stuff from the author table
// so we can populate the html with details about the text
$sql = "
    SELECT 
        t.TextID,
        t.Title,
        t.Description,
        t.NbDownloads,
        t.ReviewStatus,
        a.ORCID,
        a.Name AS AuthorName
    FROM text t
    JOIN author a ON t.ORCID = a.ORCID
    WHERE t.TextID = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $text_id);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    echo "<h1>Text not found</h1>";
    include 'footer.php';
    exit();
}

$text = $res->fetch_assoc();

// Get the information about comments on the specific
// text that is being loaded
$com_sql = "
    SELECT c.Content, c.DateTimePosted, m.Name
    FROM comments c
    JOIN member m ON c.MemberID = m.MemberID
    WHERE c.TextID = ?
    ORDER BY c.DateTimePosted DESC
";

$com_stmt = $conn->prepare($com_sql);
$com_stmt->bind_param("i", $text_id);
$com_stmt->execute();
$comments = $com_stmt->get_result();

// Logic for when the user clicks on the Post Cmoment button
// Checks if user is logged in, trims the comment
// and if it's not empty, it inserts it into the comments table
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_SESSION['member_id'])) {

    $comment = trim($_POST['comment']);

    if (!empty($comment)) {
        $insert = $conn->prepare("
            INSERT INTO comments (TextID, MemberID, DateTimePosted, Content)
            VALUES (?, ?, NOW(), ?)
        ");
        $insert->bind_param("iis", $text_id, $_SESSION['member_id'], $comment);
        $insert->execute();

        // Refresh page to show the new comment
        header("Location: text_detail.php?id=" . $text_id);
        exit();
    }
}

?>

<h1><?php echo htmlspecialchars($text['Title']); ?></h1>

<p class="muted">
    Written by <strong><?php echo htmlspecialchars($text['AuthorName']); ?></strong><br>
    Downloads: <strong><?php echo $text['NbDownloads']; ?></strong><br>
    Status: 
    <?php echo $text['ReviewStatus'] ? "<span class='green'>Approved</span>" : "<span class='red'>Pending Review</span>"; ?>
</p>

<h3>Description</h3>

<?php if (isset($_SESSION['member_id'])): ?>
    <p>
        <a href="download.php?id=<?php echo $text['TextID']; ?>"
           style="display:inline-block; padding:10px 16px; background:#007bff;
                  color:white; border-radius:5px; text-decoration:none;">
            Download Text
        </a>
    </p>
<?php else: ?>
    <p class="muted">
        <em>You must <a href="login.php">log in</a> to download this text.</em>
    </p>
<?php endif; ?>

<hr>

<!-- Comments section goes here, below the details of the text -->

<h2>Comments</h2>

<?php if ($comments->num_rows === 0): ?>
    <p class="muted">No comments yet.</p>
<?php else: ?>
<table>
    <tr>
        <th>Member</th>
        <th>Comment</th>
        <th>Date</th>
    </tr>
    <?php while ($c = $comments->fetch_assoc()): ?>
        <tr>
            <td><?php echo htmlspecialchars($c['Name']); ?></td>
            <td><?php echo nl2br(htmlspecialchars($c['Content'])); ?></td>
            <td><?php echo $c['DateTimePosted']; ?></td>
        </tr>
    <?php endwhile; ?>
</table>
<?php endif; ?>

<hr>

<!-- Form to leave a comment goes here, below the comments themselves -->

<?php if (isset($_SESSION['member_id'])): ?>

<h3>Leave a Comment</h3>

<form method="post">
    <div class="form-group">
        <textarea name="comment" rows="4" required></textarea>
    </div>

    <input type="submit" value="Post Comment">
</form>

<?php else: ?>
    <p class="muted"><a href="login.php">Log in</a> to post a comment.</p>
<?php endif; ?>

<?php include 'footer.php'; ?>
