<?php
session_start();
include 'db.php';

// Make sure that user is logged in
if (!isset($_SESSION['member_id'])) {
    header("Location: login.php");
    exit();
}

$member_id = $_SESSION['member_id'];

// Check if this member is an admin/mod
$checkAdmin = $conn->prepare("SELECT * FROM moderators WHERE MemberID = ?");
$checkAdmin->bind_param("i", $member_id);
$checkAdmin->execute();
$resultAdmin = $checkAdmin->get_result();

if ($resultAdmin->num_rows == 0) {
    echo "<h1>Access Denied</h1>";
    echo "<p>You do not have administrator privileges.</p>";
    exit();
}

include 'header.php';
?>

<h1>Administrator Dashboard</h1>
<p class="muted">Welcome, system administrator. Use the tools below to manage CFP.</p>

<hr>

<!-- Creating, edidting, displaying members and everything  -->

<h2>Manage System Entities</h2>
<p>Create / Delete / Edit / Display Members, Committees, and Charitable Organizations</p>

<div class="flex-row">
    <div class="card">
        <div class="card-title">Manage Members</div>
        <p>Edit or delete member profiles.</p>
        <p><a href="admin_members.php">Go to Member Management &raquo;</a></p>
    </div>

    <div class="card">
        <div class="card-title">Manage Committees</div>
        <p>Create or update CFP committees.</p>
        <p><a href="admin_committees.php">Go to Committee Management &raquo;</a></p>
    </div>

    <div class="card">
        <div class="card-title">Manage Charitable Organizations</div>
        <p>Add, edit, or remove charities used for donations.</p>
        <p><a href="admin_charities.php">Go to Charities Management &raquo;</a></p>
    </div>
</div>

<hr>

<!-- Place where you can access all the info about everyone   -->

<h2>System Records & Details</h2>
<p>Access full information about members, authors, organizations, and text submissions.</p>

<div class="flex-row">
    <div class="card">
        <div class="card-title">All Members</div>
        <p>View detailed member profiles and activity.</p>
        <p><a href="admin_view_members.php">View All Members &raquo;</a></p>
    </div>

    <div class="card">
        <div class="card-title">All Authors</div>
        <p>View author profiles, ORCID, and hosted texts.</p>
        <p><a href="admin_view_authors.php">View All Authors &raquo;</a></p>
    </div>

    <div class="card">
        <div class="card-title">All Texts</div>
        <p>Access list of all published or pending texts.</p>
        <p><a href="admin_view_texts.php">View All Texts &raquo;</a></p>
    </div>
</div>

<hr>

<!-- Where the admin/mod can do content moderation -->

<h2>Content Review & Moderation</h2>
<p>Approve new text submissions, review updated versions, and moderate inappropriate content.</p>

<div class="flex-row">
    <div class="card">
        <div class="card-title">Pending Text Updates</div>
        <p>Review new uploads and updated manuscripts.</p>
        <p><a href="admin_review_updates.php">Review Updates &raquo;</a></p>
    </div>

    <div class="card">
        <div class="card-title">Flagged or Inappropriate Content</div>
        <p>Moderate comments, messages, and texts reported for violations.</p>
        <p><a href="admin_moderation.php">Moderation Tools &raquo;</a></p>
    </div>
</div>

<hr>

<?php include 'footer.php'; ?>
