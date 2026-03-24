<?php
include 'header.php';
include 'db.php';

// Makes sure that the user is logged in
if (!isset($_SESSION['member_id'])) {
    header("Location: login.php");
    exit();
}

// Sets the variable member_id to the session variable
$member_id = $_SESSION['member_id'];

// Gets all the author info for the currently logged in member
$stmt = $conn->prepare("SELECT ORCID, Name FROM author WHERE MemberID = ?");
$stmt->bind_param("i", $member_id);
$stmt->execute();
$authorRes = $stmt->get_result();

// If we get no rows from the SQL query, that means that
// the user that's currently logged in is not an author 
if ($authorRes->num_rows === 0) {
    echo "<h1>Access Denied</h1>";
    echo "<p>You must be registered as an author to upload texts.</p>";
    include 'footer.php';
    exit();
}

// If the user is an auther, we get the ORCID so we can use it later
$author = $authorRes->fetch_assoc();
$orcid = $author['ORCID'];

$success = false;
$errors = [];

// Logic for when the user clicks on the submit button
// for the new text.
// Checks that the title and description are not empty
// If there are no errors, insert text ito database 
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = trim($_POST['title']);
    $description = trim($_POST['description']);

    if (empty($title)) {
        $errors[] = "Title is required.";
    }

    if (empty($description)) {
        $errors[] = "Description is required.";
    }

    if (empty($errors)) {
        // Insert text without file
        $stmt = $conn->prepare("
            INSERT INTO text (ORCID, Title, Description, NbDownloads, ReviewStatus)
            VALUES (?, ?, ?, 0, 0)
        ");
        $stmt->bind_param("iss", $orcid, $title, $description);

        if ($stmt->execute()) {
            $success = true;
        } else {
            $errors[] = "Database error: " . $stmt->error;
        }
    }
}

?>

<h1>Upload New Text</h1>

<?php if ($success): ?>

    <div class="success-box">
        <h3>Your text was submitted for review!</h3>
        <p><a href="author_home.php">&laquo; Return to Author Home</a></p>
    </div>

<?php else: ?>

    <?php if (!empty($errors)): ?>
        <div class="error-box">
            <strong>The following errors occurred:</strong>
            <ul>
                <?php foreach ($errors as $e): ?>
                    <li><?php echo htmlspecialchars($e); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="upload_text.php">

        <div class="form-group">
            <label for="title">Text title</label>
            <input type="text" id="title" name="title" required
                   value="<?php echo $_POST['title'] ?? ''; ?>">
        </div>

        <div class="form-group">
            <label for="description">Short description</label>
            <textarea id="description" name="description"><?php echo $_POST['description'] ?? ''; ?></textarea>
        </div>

        <div class=">form-group">
      <label for="file" class="form-label fw-bold">Upload file (PDF)</label>
      <input type="file" id="file" name="file" class="form-control">
    </div>

        <input type="submit" value="Submit for Review">
    </form>

<?php endif; ?>

<?php include 'footer.php'; ?>
