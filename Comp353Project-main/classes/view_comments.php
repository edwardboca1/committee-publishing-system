<?php

// Include the header and the database file
include 'header.php';
include 'db.php';

// Makes sure that the user is logged in
if (!isset($_SESSION['member_id'])) {
    header("Location: login.php");
    exit();
}

// Sets the variable member_id to the session variable
$member_id = $_SESSION['member_id'];

// Checks if there's a specific id for the comment
// Will use the id to figure out which commends to load
// Also checks if it's a numeric value
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<h1>Invalid text ID</h1>";
    include 'footer.php';
    exit();
}

// Gets the id of the text we want to see the comments of
// Through the php GET (ex: localhost/view_comments.php?id=1)
// would return 1 when doing get
$text_id = intval($_GET['id']);

// Tries to load the text from the database
// using the textID
$sql = "
    SELECT 
        t.Title,
        a.MemberID AS AuthorMemberID
    FROM text t
    JOIN author a ON t.ORCID = a.ORCID
    WHERE t.TextID = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $text_id);
$stmt->execute();
$textRes = $stmt->get_result();

// If the result of the query gives 0 rows, the text wasn't found
// so we just include the footer in the page and then exit
if ($textRes->num_rows === 0) {
    echo "<h1>Text not found</h1>";
    include 'footer.php';
    exit();
}

// sets the result of the query to a variable
// fetch_assoc btw returns the result as column name -> value
// to make it easier to read and deal with the data
$text = $textRes->fetch_assoc();

// Only the author of the text or the admin of the website
// should be able to see comments, so we're checking
// if the user is the author here
$is_author = ($text['AuthorMemberID'] == $member_id);

// Checking if user is admin by checking if MemberID is in
// moderators table in database
$is_admin = false;
$chk = $conn->prepare("SELECT * FROM moderators WHERE MemberID = ?");
$chk->bind_param("i", $member_id);
$chk->execute();
if ($chk->get_result()->num_rows > 0) {
    $is_admin = true;
}

// If user is not author or admin, access is denied
if (!$is_author && !$is_admin) {
    echo "<h1>Access Denied</h1>";
    echo "<p>You do not have permission to view comments for this text.</p>";
    include 'footer.php';
    exit();
}

// Get the comments and whatever else is needed to get displayed
// from the comments table, based on the TextID
// and order them based on when they were posted (newest first) 
$commentsSql = "
    SELECT 
        c.Content,
        c.DateTimePosted,
        m.Name AS CommenterName,
        m.MemberID
    FROM comments c
    JOIN member m ON c.MemberID = m.MemberID
    WHERE c.TextID = ?
    ORDER BY c.DateTimePosted DESC
";

$commentsStmt = $conn->prepare($commentsSql);
$commentsStmt->bind_param("i", $text_id);
$commentsStmt->execute();
$comments = $commentsStmt->get_result();

// The HTML code for the page is here below.
// All the php code that was used above to get the data
// Will be used here to fill up the tables and other
// stuff with data
?>

<h1>Comments for: <?php echo htmlspecialchars($text['Title']); ?></h1>

<?php if ($comments->num_rows === 0): ?>

<p class="muted">No comments yet.</p>

<?php else: ?>

<table>
    <tr>
        <th>Commenter</th>
        <th>Date</th>
        <th>Content</th>
    </tr>

    <?php while ($c = $comments->fetch_assoc()): ?>
        <tr> <!-- htmlspecialchars we're just using here to make sure that the text is echoed as raw text so nothing breaks the html-->
            <td><?php echo htmlspecialchars($c['CommenterName']); ?> (ID: <?php echo $c['MemberID']; ?>)</td>
            <td><?php echo htmlspecialchars($c['DateTimePosted']); ?></td>
            <td><?php echo nl2br(htmlspecialchars($c['Content'])); ?></td>
        </tr>
    <?php endwhile; ?>

</table>

<?php endif; ?>

<p><a href="author_home.php">&laquo; Back to Author Dashboard</a></p>

<?php include 'footer.php'; ?>
