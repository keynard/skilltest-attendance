<?php require_once __DIR__ . "/db.php"; ?>
<!DOCTYPE html>
<html>
<head><title>Attendance Recording</title></head>
<body>
    <h2>Attendance Recording</h2>
    <form method="post">
        <fieldset>
            <legend>Record Attendance</legend>
            <label for="empID">Employee ID:</label>
            <input id="empID" name="empID" type="number" placeholder="e.g., 1001" required>
            
            <br><br>
            <label for="attDate">Date:</label>
            <input id="attDate" type="date" name="attDate" value="<?php echo date('Y-m-d'); ?>" required>
            
            <br><br>
            <label for="attTimeIn">Time In:</label>
            <input id="attTimeIn" type="time" name="attTimeIn" required>
            
            <br><br>
            <label for="attTimeOut">Time Out:</label>
            <input id="attTimeOut" type="time" name="attTimeOut" required>
            
            <br><br>
            <label for="attStat">Status:</label>
            <select id="attStat" name="attStat" required>
                <option value="">-- Select Status --</option>
                <option value="Present">Present</option>
                <option value="Absent">Absent</option>
                <option value="Late">Late</option>
                <option value="On Leave">On Leave</option>
            </select>
            
            <br><br>
            <button type="submit" name="add_attendance">Record</button>
        </fieldset>
    </form>

    <?php
    if (isset($_POST['add_attendance'])) {
        $id = $_POST['empID'];
        $date = $_POST['attDate'];
        $timeIn = $_POST['attTimeIn'];
        $timeOut = $_POST['attTimeOut'];
        $stat = $_POST['attStat'];
        if ($conn->query("INSERT INTO Attendance(empID,attDate,attTimeIn,attTimeOut,attStat) VALUES ('$id','$date','$timeIn','$timeOut','$stat')")) {
            echo "<p>Attendance recorded successfully.</p>";
        } else {
            echo "<p>Failed to record attendance.</p>";
        }
    }

    $res = $conn->query("SELECT * FROM Attendance ORDER BY attDate DESC, attTimeIn DESC");
    echo "<table border=1 cellpadding=6 cellspacing=0 width=100%>";
    echo "<caption><strong>Attendance Records</strong></caption>";
    echo "<thead><tr><th>ID</th><th>Emp ID</th><th>Date</th><th>Time In</th><th>Time Out</th><th>Status</th></tr></thead>";
    echo "<tbody>";
    while ($row = $res->fetch_assoc()) {
        echo "<tr><td>{$row['attRN']}</td><td>{$row['empID']}</td><td>{$row['attDate']}</td><td>{$row['attTimeIn']}</td><td>{$row['attTimeOut']}</td><td>{$row['attStat']}</td></tr>";
    }
    echo "</tbody></table>";
    ?>
    <br><a href="index.php">Back to Menu</a>
</body>
</html>

