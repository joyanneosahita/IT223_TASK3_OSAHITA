<?php
$conn = new mysqli("localhost", "root", "", "hr_database");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM employee_details_view";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>HR Database View</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f9f9f9; }
        table { width: 100%; border-collapse: collapse; background: white; }
        th { background-color: #2c3e50; color: white; padding: 12px; text-align: left; }
        td { padding: 10px; border: 1px solid #ddd; font-size: 13px; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        tr:hover { background-color: #e9f5ff; }
    </style>
</head>
<body>

    <h2>HR Employee Directory</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Job Title</th>
                <th>Hire Date</th>
                <th>Manager</th>
                <th>Department</th>
                <th>Location</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row["Employee ID"]; ?></td>
                <td><?php echo $row["Name"]; ?></td>
                <td><?php echo $row["Job Title"]; ?></td>
                <td><?php echo $row["Employment Period"]; ?></td>
                <td><?php echo $row["Manager Name"] ? $row["Manager Name"] : 'N/A'; ?></td>
                <td><?php echo $row["Department Name"]; ?></td>
                <td><?php echo $row["Location"]; ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

</body>
</html>
<?php $conn->close(); ?>