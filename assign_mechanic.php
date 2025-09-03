<?php
include 'db.php';
session_start();

// Ensure only admin or staff can access this page
if (!isset($_SESSION['user']) || !in_array($_SESSION['role'], ['admin', 'staff'])) {
    header("Location: login.php");
    exit();
}

$message = "";

// Handle form submission securely
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['service_id'], $_POST['mechanic'])) {
    $service_id = intval($_POST['service_id']);
    $mechanic = trim($_POST['mechanic']);

    if (!empty($service_id) && !empty($mechanic)) {
        $stmt = $conn->prepare("UPDATE service_requests SET assigned_mechanic = ?, status = 'In Progress' WHERE id = ?");
        $stmt->bind_param("si", $mechanic, $service_id);

        if ($stmt->execute()) {
            $message = "✅ Mechanic assigned successfully!";
        } else {
            $message = "❌ Error assigning mechanic: " . $conn->error;
        }
        $stmt->close();
    } else {
        $message = "❌ Please select a service and enter a mechanic's name!";
    }
}

// Fetch pending service requests
$result = $conn->query("SELECT * FROM service_requests WHERE status='Pending'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assign Mechanic - Vehicle Service</title>
    <style>
        /* Global Styles */
        body {
            font-family: 'Arial', sans-serif;
            background-color: #ecf0f1;
            margin: 0;
            padding: 0;
            text-align: center;
        }

        /* Header */
        h2 {
            background: #2c3e50;
            color: white;
            padding: 15px;
            margin: 0;
            font-size: 24px;
        }

        /* Message Box */
        .message {
            margin: 15px auto;
            padding: 10px;
            font-weight: bold;
            color: white;
            width: 80%;
            border-radius: 5px;
            text-align: center;
        }
        .success { background: #27ae60; }
        .error { background: #c0392b; }

        /* Form Styling */
        .form-container {
            width: 50%;
            margin: 30px auto;
            padding: 20px;
            background: white;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.2);
            border-radius: 10px;
            text-align: center;
        }

        select, input[type="text"] {
            width: 90%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #bdc3c7;
            border-radius: 5px;
            font-size: 16px;
        }

        .assign-btn {
            background: #2980b9;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: background 0.3s;
        }

        .assign-btn:hover {
            background: #1c5980;
        }

        /* Dashboard Button */
        .dashboard-btn {
            background: #2ecc71;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            text-decoration: none;
            display: inline-block;
            margin-top: 15px;
        }

        .dashboard-btn:hover {
            background: #27ae60;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .form-container {
                width: 90%;
            }
        }
    </style>
</head>
<body>

    <h2>Assign Mechanic</h2>

    <!-- Display Success or Error Messages -->
    <?php if (!empty($message)): ?>
        <div class="message <?php echo (strpos($message, '✅') !== false) ? 'success' : 'error'; ?>">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <!-- Assign Mechanic Form -->
    <div class="form-container">
        <form method="post">
            <label for="service_id"><b>Select Service:</b></label>
            <select name="service_id" required>
                <option value="">-- Select Service --</option>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <option value="<?php echo htmlspecialchars($row['id']); ?>">
                        ID: <?php echo htmlspecialchars($row['id']); ?> - <?php echo htmlspecialchars($row['vehicle']); ?> (<?php echo htmlspecialchars($row['service_type']); ?>)
                    </option>
                <?php endwhile; ?>
            </select>

            <input type="text" name="mechanic" placeholder="Enter Mechanic's Name" required>
            <button type="submit" class="assign-btn">Assign Mechanic</button>
        </form>

        <!-- Back to Dashboard Button -->
        <a href="staff_dashboard.php" class="dashboard-btn">⬅ Back to Dashboard</a>
    </div>

</body>
</html>
