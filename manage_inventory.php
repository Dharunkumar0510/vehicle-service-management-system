<?php
include 'db.php';
session_start();

// Ensure only the admin can access this page
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$message = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $part_name = trim($_POST['part_name']);
    $quantity = intval($_POST['quantity']);
    
    if (!empty($part_name) && $quantity > 0) {
        $sql = "INSERT INTO inventory (part_name, quantity) VALUES ('$part_name', '$quantity')";
        if ($conn->query($sql)) {
            $message = "✅ Part added successfully!";
        } else {
            $message = "❌ Error adding part!";
        }
    } else {
        $message = "❌ Please enter valid values!";
    }
}

// Fetch all inventory items
$result = $conn->query("SELECT * FROM inventory");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Inventory</title>
    <style>
        /* Global Styles */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        /* Header */
        h2 {
            text-align: center;
            background-color: #2c3e50;
            color: white;
            padding: 15px;
            margin: 0;
        }

        /* Message Box */
        .message {
            text-align: center;
            padding: 10px;
            font-weight: bold;
            margin: 10px auto;
            color: white;
            width: 80%;
            border-radius: 5px;
        }

        .success { background: green; }
        .error { background: red; }

        /* Form Styling */
        .form-container {
            width: 50%;
            margin: 20px auto;
            padding: 20px;
            background: white;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            text-align: center;
        }

        input[type="text"], input[type="number"] {
            width: 90%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .add-btn {
            background: #27ae60;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s ease-in-out;
        }

        .add-btn:hover {
            background: #219150;
        }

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
            background-color: #3498db;
            color: white;
        }

        /* Admin Dashboard Button */
        .dashboard-link {
            display: block;
            width: 200px;
            text-align: center;
            margin: 20px auto;
            padding: 10px;
            background: #e67e22;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s ease-in-out;
        }

        .dashboard-link:hover {
            background: #d35400;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .form-container {
                width: 90%;
            }
            .container {
                width: 95%;
            }
        }
    </style>
</head>
<body>

    <h2>Manage Inventory</h2>

    <!-- Display Success or Error Messages -->
    <?php if (!empty($message)): ?>
        <div class="message <?php echo (strpos($message, '✅') !== false) ? 'success' : 'error'; ?>">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <!-- Add Part Form -->
    <div class="form-container">
        <form method="post">
            <input type="text" name="part_name" placeholder="Enter Part Name" required>
            <input type="number" name="quantity" placeholder="Enter Quantity" required>
            <button type="submit" class="add-btn">Add Part</button>
        </form>
    </div>

    <!-- Inventory Table -->
    <div class="container">
        <table>
            <tr>
                <th>ID</th>
                <th>Part Name</th>
                <th>Quantity</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['part_name']; ?></td>
                    <td><?php echo $row['quantity']; ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>

    <!-- Redirect to Admin Dashboard -->
    <a href="admin_dashboard.php" class="dashboard-link">🔙 Go to Admin Dashboard</a>

</body>
</html>
