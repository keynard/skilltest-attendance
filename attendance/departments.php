<?php
include "db.php";

// Initialize state and feedback
$isEditing = false;
$editDept = null;
$statusHtml = '';

// Handle update
if (isset($_POST['update_department'])) {
    $code = $conn->real_escape_string($_POST['depCode']);
    $name = $conn->real_escape_string($_POST['depName']);
    $head = $conn->real_escape_string($_POST['depHead']);
    $tel  = $conn->real_escape_string($_POST['depTelNo']);

    $sql = "UPDATE Departments SET depName='$name', depHead='$head', depTelNo='$tel' WHERE depCode='$code'";
    if ($conn->query($sql)) {
        $statusHtml .= "<p style='color:green;'>Department updated successfully.</p>";
    } else {
        $statusHtml .= "<p style='color:red;'>Failed to update department: " . $conn->error . "</p>";
    }
}

// Handle delete
if (isset($_POST['delete_department']) && isset($_POST['depCode'])) {
    $delCode = $conn->real_escape_string($_POST['depCode']);
    if ($conn->query("DELETE FROM Departments WHERE depCode='$delCode'")) {
        $statusHtml .= "<p style='color:green;'>Department $delCode deleted.</p>";
    } else {
        $statusHtml .= "<p style='color:red;'>Failed to delete department: " . $conn->error . "</p>";
    }
}

// Handle add
if (isset($_POST['add_department'])) {
    $code = $conn->real_escape_string($_POST['depCode']);
    $name = $conn->real_escape_string($_POST['depName']);
    $head = $conn->real_escape_string($_POST['depHead']);
    $tel  = $conn->real_escape_string($_POST['depTelNo']);

    $sql = "INSERT INTO Departments (depCode, depName, depHead, depTelNo) 
            VALUES ('$code', '$name', '$head', '$tel')";

    if ($conn->query($sql)) {
        $statusHtml .= "<p style='color:green;'>Department added successfully.</p>";
    } else {
        $statusHtml .= "<p style='color:red;'>Failed to add department: " . $conn->error . "</p>";
    }
}

// If editing, load record
if (isset($_GET['edit'])) {
    $editCode = $conn->real_escape_string($_GET['edit']);
    $resEdit = $conn->query("SELECT * FROM Departments WHERE depCode='$editCode' LIMIT 1");
    if ($resEdit && $resEdit->num_rows === 1) {
        $editDept = $resEdit->fetch_assoc();
        $isEditing = true;
    }
}

// Load list for display
$res = $conn->query("SELECT * FROM Departments ORDER BY depName ASC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Departments Management</title>
</head>
<body>
    <h2>Departments Management</h2>
    <?php echo $statusHtml; ?>

     <!-- Add/Edit Department Form -->
     <form method="post" action="">
         <fieldset>
             <legend><?php echo $isEditing ? 'Edit Department' : 'Add Department'; ?></legend>
             <label for="depCode">Code:</label>
             <input id="depCode" name="depCode" type="number" placeholder="e.g., 1" value="<?php echo $isEditing ? htmlspecialchars($editDept['depCode']) : ''; ?>" <?php echo $isEditing ? 'readonly' : 'required'; ?>>
            <br><br>

             <label for="depName">Dept Name:</label>
             <input id="depName" name="depName" type="text" placeholder="e.g., Human Resources" value="<?php echo $isEditing ? htmlspecialchars($editDept['depName']) : ''; ?>" required>
            <br><br>

             <label for="depHead">Head:</label>
             <input id="depHead" name="depHead" type="text" placeholder="e.g., Jane Doe" value="<?php echo $isEditing ? htmlspecialchars($editDept['depHead']) : ''; ?>" required>
            <br><br>

             <label for="depTelNo">Tel:</label>
             <input id="depTelNo" name="depTelNo" type="tel" placeholder="e.g., +1 555 123 4567" value="<?php echo $isEditing ? htmlspecialchars($editDept['depTelNo']) : ''; ?>" required>
            <br><br>

             <?php if ($isEditing) { ?>
                 <button type="submit" name="update_department">Update Department</button>
                 <a href="departments.php">Cancel</a>
             <?php } else { ?>
                 <button type="submit" name="add_department">Add Department</button>
             <?php } ?>
        </fieldset>
    </form>

    <?php
    // Display departments (data already loaded at top)

	if ($res && $res->num_rows > 0) {
		echo "<table border=1 cellpadding=6 cellspacing=0 width=100%>";
		echo "<caption><strong>Department List</strong></caption>";
		echo "<thead><tr><th>Code</th><th>Name</th><th>Head</th><th>Tel</th><th>Actions</th></tr></thead>";
		echo "<tbody>";
		while ($row = $res->fetch_assoc()) {
			$code = htmlspecialchars($row['depCode']);
			$name = htmlspecialchars($row['depName']);
			$head = htmlspecialchars($row['depHead']);
			$tel  = htmlspecialchars($row['depTelNo']);
			echo "<tr>";
			echo "<td>$code</td><td>$name</td><td>$head</td><td>$tel</td>";
        echo "<td>";
        // Edit button (GET)
        echo "<form method=\"get\" action=\"departments.php\" style=\"display:inline; margin-right:6px;\">";
        echo "<input type=\"hidden\" name=\"edit\" value=\"$code\">";
        echo "<button type=\"submit\">Edit</button>";
        echo "</form>";
			echo "<form method=\"post\" action=\"\" onsubmit=\"return confirm('Delete department $code?');\" style=\"display:inline\">";
			echo "<input type=\"hidden\" name=\"depCode\" value=\"$code\">";
			echo "<button type=\"submit\" name=\"delete_department\">Delete</button>";
			echo "</form>";
			echo "</td>";
			echo "</tr>";
		}
		echo "</tbody></table>";
	} else {
		echo "<p>No departments found.</p>";
	}
    ?>

    <br>
    <form method="get" action="index.php" style="display:inline;">
        <button type="submit">Back to Menu</button>
    </form>
</body>
</html>
