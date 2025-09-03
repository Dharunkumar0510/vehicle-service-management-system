<?php
include 'db.php';
session_start();

// Ensure only the admin can access this page
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Approve service request
if (isset($_GET['approve'])) {
    $id = intval($_GET['approve']); // Ensure it's an integer

    // Correct binding type for status (string)
    $stmt = $conn->prepare("UPDATE service_requests SET status=? WHERE id=?");
    $approved_status = "Approved"; // Ensure this matches allowed DB values
    $stmt->bind_param("si", $approved_status, $id);
    
    if ($stmt->execute()) {
        $_SESSION['success'] = "Service Request ID $id Approved!";
    } else {
        $_SESSION['error'] = "Error approving request.";
    }

    $stmt->close();
    header("Location: manage_services.php"); // Redirect to refresh the page
    exit();
}

// Fetch all service requests
$result = $conn->query("SELECT * FROM service_requests");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Service Requests</title>
    <style>
        /* Global Styles */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        /* Header */
        .header {
            text-align: center;
            background-color: #2c3e50;
            color: white;
            padding: 15px;
            margin: 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .dashboard-btn {
            text-decoration: none;
            background: #e67e22;
            color: white;
            padding: 10px 15px;
            border-radius: 5px;
            font-weight: bold;
            transition: background 0.3s ease-in-out;
        }

        .dashboard-btn:hover {
            background: #d35400;
        }

        /* Messages */
        .message {
            text-align: center;
            padding: 10px;
            font-weight: bold;
            color: white;
            margin-bottom: 10px;
        }

        .success { background: green; }
        .error { background: red; }

        /* Table Styling */
        .container {
            width: 80%;
            margin: 20px auto;
            background: white;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #1abc9c;
            color: white;
        }

        /* Approve Button */
        .approve-btn {
            background: #3498db;
            color: white;
            padding: 8px 12px;
            border-radius: 5px;
            text-decoration: none;
            transition: background 0.3s ease-in-out;
        }

        .approve-btn:hover {
            background: #2980b9;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container {
                width: 95%;
            }
        }
    </style>
</head>
<body>

    <div class="header">
        <h2>Manage Service Requests</h2>
        <a href="admin_dashboard.php" class="dashboard-btn">⬅ Back to Dashboard</a>
    </div>

    <!-- Display Success or Error Messages -->
    <?php if (isset($_SESSION['success'])): ?>
        <div class="message success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['error'])): ?>
        <div class="message error"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <div class="container">
        <table>
            <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Vehicle</th>
                <th>Service Type</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['customer_email']; ?></td>
                    <td><?php echo $row['vehicle']; ?></td>
                    <td><?php echo $row['service_type']; ?></td>
                    <td><?php echo $row['status']; ?></td>
                    <td>
                        <?php if ($row['status'] !== 'Approved'): ?>
                            <a href="?approve=<?php echo $row['id']; ?>" class="approve-btn" 
                               onclick="return confirm('Approve this service request?');">Approve</a>
                        <?php else: ?>
                            ✅ Approved
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>

</body>
</html>
