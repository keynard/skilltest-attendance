<?php require_once __DIR__ . "/db.php"; ?>
<?php
$res = $conn->query("SELECT e.empID, e.empFName, e.empLName, e.empRPH, a.attDate, a.attTimeIn, a.attTimeOut 
                         FROM Employees e 
                         JOIN Attendance a ON e.empID=a.empID
                         ORDER BY a.attDate DESC, a.attTimeIn DESC");
?>
<!DOCTYPE html>
<html>
<head><title>Attendance Monitoring</title></head>
<body>
    <h2>Attendance Monitoring</h2>
    <?php
    echo "<table border=1 cellpadding=6 cellspacing=0 width=100%>";
    echo "<caption><strong>Attendance Summary</strong></caption>";
    echo "<thead><tr><th>Emp ID</th><th>Name</th><th>Date</th><th>Time In</th><th>Time Out</th><th>Hours</th><th>Salary</th></tr></thead>";
    echo "<tbody>";
    if ($res) {
        while ($row = $res->fetch_assoc()) {
            $hours = (strtotime($row['attTimeOut']) - strtotime($row['attTimeIn'])) / 3600;
            $hoursFmt = number_format($hours, 2);
            $salary = $hours * $row['empRPH'];
            $salaryFmt = number_format($salary, 2);
            echo "<tr><td>{$row['empID']}</td><td>{$row['empFName']} {$row['empLName']}</td><td>{$row['attDate']}</td><td>{$row['attTimeIn']}</td><td>{$row['attTimeOut']}</td><td>$hoursFmt</td><td>$salaryFmt</td></tr>";
        }
    }
    echo "</tbody></table>";
    ?>
    <br><a href="index.php">Back to Menu</a>
</body>
</html>
