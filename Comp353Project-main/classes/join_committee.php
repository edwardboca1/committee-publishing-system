<?php
include 'header.php';
include 'db.php';

// Verify that the use ris logged in before being able to join a committee
if (!isset($_SESSION['member_id'])) {
    echo "<p>You must <a href='login.php'>log in</a> to join a committee.</p>";
    include 'footer.php';
    exit();
}

$member_id = $_SESSION['member_id'];
$committee_id = $_GET['id'] ?? null;

// Check if the committee id obtained from the url
// (like for example join_committee.php?id=1)
// is there or not and is a number or not
if (!$committee_id || !is_numeric($committee_id)) {
    echo "<h1>Invalid Committee</h1>";
    include 'footer.php';
    exit();
}

// Get all the data for the committee that is selected in the URL
$stmt = $conn->prepare("SELECT CommitteeTitle, CommitteeDescription FROM committee WHERE CommitteeID = ?");
$stmt->bind_param("i", $committee_id);
$stmt->execute();
$committee = $stmt->get_result()->fetch_assoc();

if (!$committee) {
    echo "<h1>Committee Not Found</h1>";
    include 'footer.php';
    exit();
}

// If the user clicks on the join button
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Check if the user is already a member of that committee
    $check = $conn->prepare("SELECT * FROM committeemember WHERE MemberID = ? AND CommitteeID = ?");
    $check->bind_param("ii", $member_id, $committee_id);
    $check->execute();
    $exists = $check->get_result()->num_rows > 0;

    // If the user is already a member, do nothing and just echo a message
    // If the user isn't already a member, adds the user into the table 
    if ($exists) {
        echo "<h2>You are already a member of this committee.</h2>";
    } else {
        // Inserts the user into the committeemember table
        $insert = $conn->prepare("INSERT INTO committeemember(MemberID, CommitteeID) VALUES (?, ?)");
        $insert->bind_param("ii", $member_id, $committee_id);
        $insert->execute();

        echo "<h2>Success!</h2>";
        echo "<p>You have joined the committee: <strong>" . htmlspecialchars($committee['CommitteeTitle']) . "</strong></p>";
    }

    include 'footer.php';
    exit();
}

?>

<!-- Simple UI with button to confirm that the user wants to join the committee -->

<h1>Join Committee</h1>

<p class="muted">Confirm below to join this committee.</p>

<form method="post" action="join_committee.php?id=<?php echo $committee_id; ?>">

    <input type="hidden" name="committee_id" value="<?php echo $committee_id; ?>">

    <p>You are requesting to join:</p>

    <table>
        <tr>
            <th>Committee</th>
            <td><?php echo htmlspecialchars($committee['CommitteeTitle']); ?></td>
        </tr>
        <tr>
            <th>Description</th>
            <td><?php echo htmlspecialchars($committee['CommitteeDescription']); ?></td>
        </tr>
    </table>

    <br>
    <input type="submit" value="Join Committee">
</form>

<?php include 'footer.php'; ?>
