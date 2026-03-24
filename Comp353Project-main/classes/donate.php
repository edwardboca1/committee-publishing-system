<?php
include 'header.php';
include 'db.php';

if (!isset($_SESSION['member_id'])) {
    header("Location: login.php");
    exit();
}

$member_id = $_SESSION['member_id'];

// Check if the user clicked on the donation button
// If so, collect all the data from the forms and put it into variables
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $text_id       = intval($_POST['text_id']);
    $charity_id    = intval($_POST['charity_id']);
    $amount        = floatval($_POST['amount']);
    $charity_pct   = floatval($_POST['charity_pct']);
    $cfp_pct       = floatval($_POST['cfp_pct']);
    $author_pct    = floatval($_POST['author_pct']);

    // Since there's multiple checks and multiple possible errors
    // we have an array to collect all of them
    $errors = [];

    if ($charity_pct < 60) {
        $errors[] = "Charity percentage must be at least 60%";
    }

    if (($charity_pct + $cfp_pct + $author_pct) != 100) {
        $errors[] = "Percentages must add up to 100%.";
    }

    if ($amount <= 0) {
        $errors[] = "Donation amount must be at least $1.";
    }

    // If we have no errors, insert the data into the database
    if (empty($errors)) {
        $stmt = $conn->prepare("
            INSERT INTO donation 
            (MemberID, TextID, DonationDate, TotalAmount, CharityPercentage, CharityID, CFPPercentage, AuthorPercentage)
            VALUES (?, ?, NOW(), ?, ?, ?, ?, ?)
        ");

        $stmt->bind_param("iissiii", 
            $member_id, $text_id, $amount, 
            $charity_pct, $charity_id, $cfp_pct, $author_pct
        );

        $stmt->execute();

        echo "<h2>Thank you for your donation!</h2>";
        echo "<p><a href='member_dashboard.php'>Return to Dashboard</a></p>";

        include 'footer.php';
        exit();
    }

    // If we had at least one error, it's not going to run the logic above
    // so instead it's just going to print out all the errors
    foreach ($errors as $e) {
        echo "<p style='color:red;'>$e</p>";
    }
}

// Get all the texts and the charities so you can select from
// them inside the drop down menu
$texts = $conn->query("SELECT TextID, Title FROM text ORDER BY Title");

$charities = $conn->query("SELECT CharityID, CharityName FROM charity ORDER BY CharityName");
?>

<h1>Make a Donation</h1>
<p class="muted">
    Donations help support the author, children's charities, and the CFP platform.  
    According to CFP rules, <strong>at least 60% must go to a children's charity</strong>.
</p>

<form method="post" action="donate.php">

    <!-- Dropdown to select the text -->
    <div class="form-group">
        <label for="text_id">Select Title</label>
        <select id="text_id" name="text_id" required>
            <option value="">Choose a text...</option>
            <?php while ($t = $texts->fetch_assoc()): ?>
                <option value="<?php echo $t['TextID']; ?>">
                    <?php echo htmlspecialchars($t['Title']); ?>
                </option>
            <?php endwhile; ?>
        </select>
    </div>

    <!-- Dropdown to select the charity -->
    <div class="form-group">
        <label for="charity_id">Select Charity</label>
        <select id="charity_id" name="charity_id" required>
            <option value="">Choose a charity...</option>
            <?php while ($c = $charities->fetch_assoc()): ?>
                <option value="<?php echo $c['CharityID']; ?>">
                    <?php echo htmlspecialchars($c['CharityName']); ?>
                </option>
            <?php endwhile; ?>
        </select>
    </div>

    <!-- The amount of money to donate -->
    <div class="form-group">
        <label for="amount">Total Donation Amount ($)</label>
        <input type="number" id="amount" name="amount" min="1" step="0.01" required>
    </div>

    <h2 class="section-title">Allocate Donation (%)</h2>
    <p class="muted">Charity must receive at least 60%.</p>

    <!-- The different percentages to divide  -->
    <div class="form-group">
        <label for="charity_pct">Charity (%)</label>
        <input type="number" id="charity_pct" name="charity_pct" min="60" max="100" required>
    </div>

    <div class="form-group">
        <label for="cfp_pct">CFP (%)</label>
        <input type="number" id="cfp_pct" name="cfp_pct" min="0" max="100" required>
    </div>

    <div class="form-group">
        <label for="author_pct">Author (%)</label>
        <input type="number" id="author_pct" name="author_pct" min="0" max="100" required>
    </div>

    <p class="muted">
        Note: The three percentages must add up to 100%. This is validated in PHP.
    </p>

    <input type="submit" value="Submit Donation">

</form>

<?php include 'footer.php'; ?>
