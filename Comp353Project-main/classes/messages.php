<?php
include 'header.php';
include 'db.php';

// Makes sure that the user is logged in
if (!isset($_SESSION['member_id'])) {
    echo "<p>You must be logged in to access messaging.</p>";
    include 'footer.php';
    exit;
}

$memberID = $_SESSION['member_id'];
// Checks what the user selected action is
// from inbox, outbox, view and send 
$action = $_GET['action'] ?? 'inbox';

// IF a user clicks on the send message button,
// we insert that message into the database
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['send_message'])) {

    $receiver = $_POST['receiver'];
    $subject = $_POST['subject'];
    $body = $_POST['body'];

    $stmt = $conn->prepare("INSERT INTO messages (SenderID, ReceiverID, Subject, Body)
                            VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiss", $memberID, $receiver, $subject, $body);
    $stmt->execute();

    echo "<p class='success'>Message sent successfully!</p>";
    // AFter sending the message, redrirecting the user to the outbox
    $action = "outbox";
}
?>

<h1>Messages</h1>

<!-- Navigation Tabs to select between the inbox, outbox and send message -->
<div class="tabs">
    <a href="messages.php?action=inbox" class="<?= ($action=='inbox')?'active':'' ?>">Inbox</a>
    <a href="messages.php?action=outbox" class="<?= ($action=='outbox')?'active':'' ?>">Outbox</a>
    <a href="messages.php?action=send" class="<?= ($action=='send')?'active':'' ?>">Send Message</a>
</div>

<hr>

<?php

// If user clicks or is on inbox
// get all the messages destined to that user from the database
// and display them on the page
if ($action == 'inbox') {

    $sql = "SELECT m.MessageID, m.Subject, m.Body, m.DateSent, 
                   s.Username AS SenderName
            FROM messages m
            JOIN member s ON m.SenderID = s.MemberID
            WHERE m.ReceiverID = ?
            ORDER BY m.DateSent DESC";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $memberID);
    $stmt->execute();
    $result = $stmt->get_result();

    echo "<h2>Inbox</h2>";

    if ($result->num_rows === 0) {
        echo "<p>No messages.</p>";
    } else {
        echo "<table>
                <tr><th>From</th><th>Subject</th><th>Date</th><th></th></tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['SenderName']}</td>
                    <td>{$row['Subject']}</td>
                    <td>{$row['DateSent']}</td>
                    <td><a href='messages.php?action=view&id={$row['MessageID']}'>View</a></td>
                  </tr>";
        }
        echo "</table>";
    }
}


// If user clicks or is on outbox
// get all the messages that are supposed to be received by that user
// and display them on the page
if ($action == 'outbox') {

    $sql = "SELECT m.MessageID, m.Subject, m.Body, m.DateSent, 
                   r.Username AS ReceiverName
            FROM messages m
            JOIN member r ON m.ReceiverID = r.MemberID
            WHERE m.SenderID = ?
            ORDER BY m.DateSent DESC";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $memberID);
    $stmt->execute();
    $result = $stmt->get_result();

    echo "<h2>Outbox</h2>";

    if ($result->num_rows === 0) {
        echo "<p>No messages sent.</p>";
    } else {
        echo "<table>
                <tr><th>To</th><th>Subject</th><th>Date</th><th></th></tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['ReceiverName']}</td>
                    <td>{$row['Subject']}</td>
                    <td>{$row['DateSent']}</td>
                    <td><a href='messages.php?action=view&id={$row['MessageID']}'>View</a></td>
                  </tr>";
        }
        echo "</table>";
    }
}


// If the user clicks on a specific message
// check if the id of the message is set
// and if we have it, then we can get the message
// from the database using the id of the message
if ($action == 'view' && isset($_GET['id'])) {

    $msgID = $_GET['id'];

    $sql = "SELECT m.*, 
                   s.Username AS SenderName,
                   r.Username AS ReceiverName
            FROM messages m
            JOIN member s ON m.SenderID = s.MemberID
            JOIN member r ON m.ReceiverID = r.MemberID
            WHERE m.MessageID = ? 
              AND (m.ReceiverID = ? OR m.SenderID = ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iii", $msgID, $memberID, $memberID);
    $stmt->execute();
    $msg = $stmt->get_result()->fetch_assoc();

    echo "<h2>View Message</h2>";

    if (!$msg) {
        echo "<p>Message not found or access denied.</p>";
    } else {
        echo "<p><strong>From:</strong> {$msg['SenderName']}</p>";
        echo "<p><strong>To:</strong> {$msg['ReceiverName']}</p>";
        echo "<p><strong>Subject:</strong> {$msg['Subject']}</p>";
        echo "<p><strong>Date:</strong> {$msg['DateSent']}</p>";
        echo "<hr>";
        echo "<p>" . nl2br(htmlspecialchars($msg['Body'])) . "</p>";
    }
}


// If user clicks or is on send message
// display a form where you can select the member and
// the message to send to them
if ($action == 'send') {
?>

<h2>Send Message</h2>

<form method="post" action="messages.php?action=send">
    <div class="form-group">
        <label for="receiver">Send To:</label>
        <select name="receiver" id="receiver" required>
            <option value="">-- Select Member --</option>

            <?php
            $result = $conn->query("SELECT MemberID, Username FROM member ORDER BY Username");
            while ($row = $result->fetch_assoc()) {
                if ($row['MemberID'] != $memberID) {
                    echo "<option value='{$row['MemberID']}'>{$row['Username']}</option>";
                }
            }
            ?>
        </select>
    </div>

    <div class="form-group">
        <label>Subject:</label>
        <input type="text" name="subject">
    </div>

    <div class="form-group">
        <label>Message:</label>
        <textarea name="body" required></textarea>
    </div>

    <input type="submit" name="send_message" value="Send Message">
</form>

<?php
}
include 'footer.php';
?>
