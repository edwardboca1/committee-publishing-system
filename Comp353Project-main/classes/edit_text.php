<?php
include 'header.php';
include 'db.php';

// Checks that the user is logged in
if (!isset($_SESSION['member_id'])) {
    header("Location: login.php");
    exit();
}

$member_id = $_SESSION['member_id'];

// Checks that the text selected in the URL
// has an id set, and that the id is a number
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<h1>Invalid text ID</h1>";
    include 'footer.php';
    exit();
}

$text_id = intval($_GET['id']);

// Check that the user actually owns the text
// by comparing the AuthorMemberID to the ID
// of the person that's logged in right now
$sql = "
    SELECT 
        t.TextID,
        t.Title,
        t.Description,
        a.MemberID AS AuthorMemberID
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

// If the currently logged in user isn't
// the author of the text
// then we don't allow the user to edit that text 
if ($text['AuthorMemberID'] != $member_id) {
    echo "<h1>Access Denied</h1>";
    echo "<p>You are not the author of this text.</p>";
    include 'footer.php';
    exit();
}

// If the user edits the text and then clicks on the button to save changes
// then we do an update statement in the database
// with the changes that the user had made
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $new_title = trim($_POST['title']);
    $new_description = trim($_POST['description']);

    if ($new_title !== "") {
        $update = $conn->prepare("
            UPDATE text 
            SET Title = ?, Description = ?
            WHERE TextID = ?
        ");
        $update->bind_param("ssi", $new_title, $new_description, $text_id);
        $update->execute();

        // Redirect the user after successfully submitting the changes
        // so that it doesn't accidentally submit them again
        header("Location: author_home.php");
        exit();
    }
}

?>

<h1>Edit Text</h1>
<p class="muted">Modify your text details below.</p>

<form method="post">

    <div class="form-group">
        <label for="title">Text Title</label>
        <input type="text" id="title" name="title" 
               value="<?php echo htmlspecialchars($text['Title']); ?>" required>
    </div>

    <div class="form-group">
        <label for="description">Short Description</label>
        <textarea id="description" name="description" rows="5"><?php 
            echo htmlspecialchars($text['Description']); 
        ?></textarea>
    </div>

    <input type="submit" value="Save Changes">
</form>

<?php include 'footer.php'; ?>
