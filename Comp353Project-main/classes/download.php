<?php
session_start();
require 'db.php';

// Checks if the user is logged in
if (!isset($_SESSION['member_id'])) {
    die("You must be logged in to download.");
}

$memberID = $_SESSION['member_id'];
$textID = intval($_GET['id'] ?? 0);

// Checks if the URL has a correct selected text ID
if ($textID <= 0) {
    die("Invalid request.");
}

// Gets the info for the selected text from the database
$sql = "SELECT Title, Description FROM text WHERE TextID = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $textID);
$stmt->execute();
$result = $stmt->get_result();
$text = $result->fetch_assoc();

// If we don't get anything returned from the table
// then that means the text isn't in the database somehow
if (!$text) {
    die("Text not found.");
}

// Record the download in the database
$sql2 = "INSERT INTO downloads (MemberID, TextID, DateDownloaded)
         VALUES (?, ?, NOW())";
$stmt2 = $conn->prepare($sql2);
$stmt2->bind_param("ii", $memberID, $textID);
$stmt2->execute();

// Add to the number of downloads count for that specific text
// that was just downloaded
$conn->query("UPDATE text SET NbDownloads = NbDownloads + 1
              WHERE TextID = $textID");

// Prepare the dynamically generated file
// (It doesn't actually include anything at the moment
// other than the title and the description of the text)
$filename = str_replace(" ", "_", $text['Title']) . ".txt";

$content = "Title: " . $text['Title'] . "\n\n";
$content .= "Description:\n" . $text['Description'] . "\n";

// Send the download of the file to the user
// This will download a .txt file which contains
// the title and the description of the text
header("Content-Type: text/plain");
header("Content-Disposition: attachment; filename=\"$filename\"");
header("Content-Length: " . strlen($content));

echo $content;
exit;
?>
