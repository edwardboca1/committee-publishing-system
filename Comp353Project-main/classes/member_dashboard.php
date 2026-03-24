<?php
include 'header.php';
include 'db.php';

// Checks if the user is currently logged in
if (!isset($_SESSION['member_id'])) {
    header("Location: login.php");
    exit();
}

$member_id = $_SESSION['member_id'];

// Get all the info about the member that is currently logged in
$stmt = $conn->prepare("
    SELECT MemberID, Name, Username, Organization, MatrixID, MatrixRenewalDate 
    FROM member 
    WHERE MemberID = ?
");
$stmt->bind_param("i", $member_id);
$stmt->execute();
$profile = $stmt->get_result()->fetch_assoc();

// Get all the info related to downloads
// of the person that is currently logged in
$stmt = $conn->prepare("
    SELECT t.TextID, t.Title, d.DateDownloaded
    FROM downloads d
    JOIN text t ON d.TextID = t.TextID
    WHERE d.MemberID = ?
    ORDER BY d.DateDownloaded DESC
    LIMIT 10
");
$stmt->bind_param("i", $member_id);
$stmt->execute();
$downloads = $stmt->get_result();

// Get all of the donations that have been made in the current year
// by that same person that's currently logged in
$currentYear = date("Y");

$stmt = $conn->prepare("
    SELECT t.Title, d.DonationDate, d.TotalAmount, c.CharityName
    FROM donation d
    JOIN text t ON d.TextID = t.TextID
    LEFT JOIN charity c ON d.CharityID = c.CharityID
    WHERE d.MemberID = ?
    AND YEAR(d.DonationDate) = ?
    ORDER BY d.DonationDate DESC
");
$stmt->bind_param("ii", $member_id, $currentYear);
$stmt->execute();
$donations = $stmt->get_result();

// Get the title of the committees that the member
// is currently participating in
$stmt = $conn->prepare("
    SELECT c.CommitteeTitle
    FROM committeemember cm
    JOIN committee c ON cm.CommitteeID = c.CommitteeID
    WHERE cm.MemberID = ?
");
$stmt->bind_param("i", $member_id);
$stmt->execute();
$committees = $stmt->get_result();

?>

<h1>Member Dashboard</h1>
<p class="muted">
    Showing your data from: <code>member</code>, <code>downloads</code>, 
    <code>donation</code>, and <code>committeemember</code>.
</p>

<!-- Show a summay of the profile with the name, username, org, and matrix info -->

<div class="section-title">Profile Summary</div>
<table>
    <tr>
        <th>Name</th>
        <td><?php echo htmlspecialchars($profile['Name']); ?></td>
    </tr>
    <tr>
        <th>Username</th>
        <td><?php echo htmlspecialchars($profile['Username']); ?></td>
    </tr>
    <tr>
        <th>Organization</th>
        <td><?php echo htmlspecialchars($profile['Organization']); ?></td>
    </tr>
    <tr>
        <th>Matrix ID</th>
        <td>
            <?php echo htmlspecialchars($profile['MatrixID']); ?>
            (valid until <?php echo htmlspecialchars($profile['MatrixRenewalDate']); ?>)
        </td>
    </tr>
</table>

<!-- show a table with all the recent downloads made by the user -->

<div class="section-title">Recent Downloads</div>
<table>
    <tr>
        <th>Title</th>
        <th>Date downloaded</th>
    </tr>

    <?php if ($downloads->num_rows == 0): ?>
        <tr><td colspan="2">No downloads yet.</td></tr>
    <?php else: ?>
        <?php while ($row = $downloads->fetch_assoc()): ?>
            <tr>
                <td>
                    <a href="text_detail.php?id=<?php echo $row['TextID']; ?>">
                        <?php echo htmlspecialchars($row['Title']); ?>
                    </a>
                </td>
                <td><?php echo $row['DateDownloaded']; ?></td>
            </tr>
        <?php endwhile; ?>
    <?php endif; ?>
</table>

<!-- show a table with all the recent donations made by the user -->

<div class="section-title">Donations (<?php echo $currentYear; ?>)</div>
<table>
    <tr>
        <th>Text</th>
        <th>Date</th>
        <th>Total Amount</th>
        <th>Charity</th>
    </tr>

    <?php if ($donations->num_rows == 0): ?>
        <tr><td colspan="4">No donations this year.</td></tr>
    <?php else: ?>
        <?php while ($d = $donations->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($d['Title']); ?></td>
                <td><?php echo $d['DonationDate']; ?></td>
                <td>$<?php echo number_format($d['TotalAmount'], 2); ?></td>
                <td><?php echo htmlspecialchars($d['CharityName'] ?? "None"); ?></td>
            </tr>
        <?php endwhile; ?>
    <?php endif; ?>
</table>

<!-- show a table with all of the committees that the member is participating in -->

<div class="section-title">Committee Participation</div>

<?php if ($committees->num_rows == 0): ?>
    <p class="muted">You are not part of any committees.</p>
<?php else: ?>
    <ul>
        <?php while ($c = $committees->fetch_assoc()): ?>
            <li><?php echo htmlspecialchars($c['CommitteeTitle']); ?> – Active member</li>
        <?php endwhile; ?>
    </ul>
<?php endif; ?>

<?php include 'footer.php'; ?>
