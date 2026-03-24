<?php
session_start();
include 'db.php';

// Check if user is logged in
if (!isset($_SESSION['member_id'])) {
    header("Location: login.php");
    exit();
}

$member_id = $_SESSION['member_id'];

// Check if user is an admin or a mod
$checkAdmin = $conn->prepare("SELECT * FROM moderators WHERE MemberID = ?");
$checkAdmin->bind_param("i", $member_id);
$checkAdmin->execute();
$resultAdmin = $checkAdmin->get_result();

if ($resultAdmin->num_rows == 0) {
    echo "<h1>Access Denied</h1><p>You do not have administrator privileges.</p>";
    exit();
}

// IF the admin wants to delete a comment, get the specific comment
// using the url, and then delete that comment
if (isset($_GET['delete_comment'])) {
    $cid = intval($_GET['delete_comment']);
    $stmt = $conn->prepare("DELETE FROM comments WHERE CommentID = ?");
    $stmt->bind_param("i", $cid);
    $stmt->execute();
    header("Location: admin_moderation.php?msg=comment_deleted");
    exit();
}

// If the admin wants to delete a message, get the specific message to delete
// using the url, and then delete it
if (isset($_GET['delete_message'])) {
    $mid = intval($_GET['delete_message']);
    $stmt = $conn->prepare("DELETE FROM messages WHERE MessageID = ?");
    $stmt->bind_param("i", $mid);
    $stmt->execute();
    header("Location: admin_moderation.php?msg=message_deleted");
    exit();
}

// Get all the comments and the name of the uathor for a specific text
$sql_comments = "
SELECT 
    c.CommentID,
    c.Content,
    c.DateTimePosted,
    m.Name AS MemberName,
    t.Title AS TextTitle
FROM comments c
JOIN member m ON c.MemberID = m.MemberID
JOIN text t ON c.TextID = t.TextID
ORDER BY c.DateTimePosted DESC
";
$comments = $conn->query($sql_comments);

// Get all messages from the database
$sql_messages = "
SELECT 
    msg.MessageID,
    msg.Subject,
    msg.Body,
    msg.DateSent,
    s.Name AS SenderName,
    r.Name AS ReceiverName
FROM messages msg
JOIN member s ON msg.SenderID = s.MemberID
JOIN member r ON msg.ReceiverID = r.MemberID
ORDER BY msg.DateSent DESC
";

$messages = $conn->query($sql_messages);

include 'header.php';
?>

<h1>Content Moderation Panel</h1>
<p class="muted">Moderate user comments, private messages, and other content.</p>

<?php if (isset($_GET['msg'])): ?>
<p style="color:green;">
    <?php
        if ($_GET['msg'] === "comment_deleted") echo "Comment deleted successfully.";
        if ($_GET['msg'] === "message_deleted") echo "Message deleted successfully.";
    ?>
</p>
<?php endif; ?>

<hr>

<!-- Section to moderate the comments -->

<h2>Comments Moderation</h2>

<?php if ($comments->num_rows === 0): ?>
    <p>No comments available.</p>
<?php else: ?>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>Comment ID</th>
        <th>Member</th>
        <th>Text Title</th>
        <th>Content</th>
        <th>Date</th>
        <th>Action</th>
    </tr>

    <?php while ($row = $comments->fetch_assoc()): ?>
    <tr>
        <td><?php echo $row['CommentID']; ?></td>
        <td><?php echo htmlspecialchars($row['MemberName']); ?></td>
        <td><?php echo htmlspecialchars($row['TextTitle']); ?></td>
        <td><?php echo nl2br(htmlspecialchars($row['Content'])); ?></td>
        <td><?php echo $row['DateTimePosted']; ?></td>
        <td>
            <a href="admin_moderation.php?delete_comment=<?php echo $row['CommentID']; ?>"
               style="color:red; font-weight:bold;"
               onclick="return confirm('Delete this comment?');">Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>

</table>

<?php endif; ?>

<hr>

<!-- Section to moderate private messages -->

<h2>Private Messages Moderation</h2>

<?php if ($messages->num_rows === 0): ?>
    <p>No messages found.</p>
<?php else: ?>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>Message ID</th>
        <th>Sender</th>
        <th>Receiver</th>
        <th>Subject</th>
        <th>Body</th>
        <th>Date Sent</th>
        <th>Action</th>
    </tr>

    <?php while ($row = $messages->fetch_assoc()): ?>
    <tr>
        <td><?php echo $row['MessageID']; ?></td>
        <td><?php echo htmlspecialchars($row['SenderName']); ?></td>
        <td><?php echo htmlspecialchars($row['ReceiverName']); ?></td>
        <td><?php echo htmlspecialchars($row['Subject']); ?></td>
        <td><?php echo nl2br(htmlspecialchars($row['Body'])); ?></td>
        <td><?php echo $row['DateSent']; ?></td>
        <td>
            <a href="admin_moderation.php?delete_message=<?php echo $row['MessageID']; ?>"
               style="color:red; font-weight:bold;"
               onclick="return confirm('Delete this message?');">Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>

</table>

<?php endif; ?>

<?php include 'footer.php'; ?>
