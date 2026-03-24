<?php
include 'header.php';
include 'db.php';

// Get the search query using the URL
$q = isset($_GET['q']) ? trim($_GET['q']) : "";

// Build SQL
$sql = "
    SELECT t.TextID, t.Title, t.NbDownloads, t.ReviewStatus,
           a.Name AS AuthorName
    FROM text t
    JOIN author a ON t.ORCID = a.ORCID
";

// If there's a search query, then we add this WHERE statement to the sql statement
if ($q !== "") {
    $sql .= " WHERE t.Title LIKE ? OR a.Name LIKE ? ";
}

$sql .= " ORDER BY t.Title ASC";

$stmt = $conn->prepare($sql);

if ($q !== "") {
    $search = "%{$q}%";
    $stmt->bind_param("ss", $search, $search);
}

$stmt->execute();
$result = $stmt->get_result();
?>

<h1>Browse Texts</h1>

<form method="get" action="browse_texts.php">
    <div class="form-group">
        <label for="q">Search by title or author</label>
        <input type="text" id="q" name="q" value="<?php echo htmlspecialchars($q); ?>"
               placeholder="e.g. coastal, harbour, biodiversity">
    </div>
    <input type="submit" value="Search">
</form>

<p class="muted">
    Showing results from the <code>text</code> and <code>author</code> tables.
</p>

<table>
    <tr>
        <th>Title</th>
        <th>Author</th>
        <th>Downloads</th>
        <th>Review Status</th>
    </tr>

<?php if ($result->num_rows === 0): ?>
    <tr><td colspan="4">No results found.</td></tr>

<?php else: ?>
    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td>
            <a href="text_detail.php?id=<?php echo $row['TextID']; ?>">
                <?php echo htmlspecialchars($row['Title']); ?>
            </a>
        </td>
        <td><?php echo htmlspecialchars($row['AuthorName']); ?></td>
        <td><?php echo $row['NbDownloads']; ?></td>
        <td>
            <?php echo $row['ReviewStatus'] == 1 ? "Approved" : "Pending"; ?>
        </td>
    </tr>
    <?php endwhile; ?>
<?php endif; ?>

</table>

<?php include 'footer.php'; ?>
