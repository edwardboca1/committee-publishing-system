<?php
include 'header.php';
include 'db.php';

// Get all the texts that have plagiarism cases against them.
// After getting the info, we populate an html table
// with the info of each text that has a plagiarism case
$sql = "
    SELECT 
        p.PlagiarismID,
        p.PlagiarismStatus,
        t.TextID,
        t.Title,
        c.CommitteeTitle,
        a.Name AS AuthorName
    FROM plagiarism p
    JOIN text t ON p.TextID = t.TextID
    JOIN author a ON t.ORCID = a.ORCID
    JOIN committee c ON p.CommitteeID = c.CommitteeID
    ORDER BY p.PlagiarismStatus, t.Title
";

$result = $conn->query($sql);
?>

<h1>Plagiarized / Flagged Texts</h1>

<p class="muted">
    Below is a list of all texts that are under plagiarism review,<br>
    confirmed plagiarized, or cleared by a committee.
</p>

<table>
    <tr>
        <th>Text Title</th>
        <th>Author</th>
        <th>Committee</th>
        <th>Status</th>
    </tr>

    <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td>
                    <a href="text_detail.php?id=<?php echo $row['TextID']; ?>">
                        <?php echo htmlspecialchars($row['Title']); ?>
                    </a>
                </td>

                <td><?php echo htmlspecialchars($row['AuthorName']); ?></td>
                <td><?php echo htmlspecialchars($row['CommitteeTitle']); ?></td>

                <td>
                    <?php
                        $status = $row['PlagiarismStatus'];

                        if ($status === "Under Review") {
                            echo "<span style='color:orange;'>Under Review</span>";
                        } elseif ($status === "Cleared") {
                            echo "<span style='color:green;'>Cleared</span>";
                        } elseif ($status === "Blacklisted") {
                            echo "<span style='color:red;'>Blacklisted</span>";
                        } else {
                            echo htmlspecialchars($status);
                        }
                    ?>
                </td>

            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr>
            <td colspan="4" class="muted">There are no plagiarism records.</td>
        </tr>
    <?php endif; ?>
</table>

<?php include 'footer.php'; ?>
