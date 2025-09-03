
<?php
include 'db.php';
session_start();

if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'customer') {
    header("Location: login.php");
}

$email = $_SESSION['email'];
$result = $conn->query("SELECT * FROM service_requests WHERE customer_email='$email'");

echo "<h2>Service Status</h2>";
echo "<table border='1'><tr><th>ID</th><th>Vehicle</th><th>Service Type</th><th>Status</th><th>Assigned Mechanic</th></tr>";
while ($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['vehicle']}</td>
        <td>{$row['service_type']}</td>
        <td>{$row['status']}</td>
        <td>{$row['assigned_mechanic']}</td>
    </tr>";
}
echo "</table>";
?>
