<?php require_once __DIR__ . "/db.php"; ?>
<?php
// Preload data and handle actions at the top
$statusHtml = '';

// Load departments for dropdown
$depResult = $conn->query("SELECT depCode, depName FROM Departments ORDER BY depName ASC");

// Handle add employee
if (isset($_POST['add_employee'])) {
    $id = $conn->real_escape_string($_POST['empID']);
    $dep = $conn->real_escape_string($_POST['depCode']);
    $fname = $conn->real_escape_string($_POST['empFName']);
    $lname = $conn->real_escape_string($_POST['empLName']);
    $rph = $conn->real_escape_string($_POST['empRPH']);

    // Validate department exists to avoid FK errors
    $depCheck = $conn->query("SELECT 1 FROM Departments WHERE depCode='$dep' LIMIT 1");
    if ($depCheck && $depCheck->num_rows === 0) {
        $statusHtml .= "<p>Failed to add employee: Department does not exist.</p>";
    } else if ($conn->query("INSERT INTO Employees (empID, depCode, empFName, empLName, empRPH) VALUES ('$id','$dep','$fname','$lname','$rph')")) {
        $statusHtml .= "<p>Employee added successfully.</p>";
    } else {
        $statusHtml .= "<p>Failed to add employee: " . $conn->error . "</p>";
    }
}

// Load employees list for display
$empRes = $conn->query("SELECT * FROM Employees ORDER BY empLName ASC, empFName ASC");
?>
<!DOCTYPE html>
<html>
<head><title>Employees Management</title></head>
<body>
    <h2>Employees Management</h2>
    <?php echo $statusHtml; ?>
    <form method="post">
        <fieldset>
            <legend>Add Employee</legend>
            <label for="empID">ID:</label>
            <input id="empID" name="empID" type="number" placeholder="e.g., 1001" required>

            <br><br>
            <label for="depCode">Dept Code:</label>
            <select id="depCode" name="depCode" required>
                <option value="">-- Select Department --</option>
                <?php if ($depResult) { while ($dep = $depResult->fetch_assoc()) { ?>
                    <option value="<?php echo htmlspecialchars($dep['depCode']); ?>">
                        <?php echo htmlspecialchars($dep['depCode'] . " - " . $dep['depName']); ?>
                    </option>
                <?php } } ?>
            </select>

            <br><br>
            <label for="empFName">First name:</label>
            <input id="empFName" name="empFName" type="text" placeholder="e.g., John" required>

            <br><br>
            <label for="empLName">Last name:</label>
            <input id="empLName" name="empLName" type="text" placeholder="e.g., Smith" required>

            <br><br>
            <label for="empRPH">Rate per hour:</label>
            <input id="empRPH" name="empRPH" type="number" step="0.01" min="0" placeholder="e.g., 15.50" required>

            <br><br>
            <button type="submit" name="add_employee">Add Employee</button>
        </fieldset>
    </form>

    <?php
    echo "<table border=1 cellpadding=6 cellspacing=0 width=100%>";
    echo "<caption><strong>Employees</strong></caption>";
    echo "<thead><tr><th>ID</th><th>Dept</th><th>First name</th><th>Last name</th><th>Rate/hr</th></tr></thead>";
    echo "<tbody>";
    if ($empRes) {
        while ($row = $empRes->fetch_assoc()) {
            echo "<tr><td>{$row['empID']}</td><td>{$row['depCode']}</td><td>{$row['empFName']}</td><td>{$row['empLName']}</td><td>{$row['empRPH']}</td></tr>";
        }
    }
    echo "</tbody></table>";
    ?>
    <br><a href="index.php">Back to Menu</a>
</body>
</html>
