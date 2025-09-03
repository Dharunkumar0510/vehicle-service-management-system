<?php
session_start();
include 'db.php';

// Ensure only the admin can access this page
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$admin_name = $_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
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

        /* Navigation */
        nav {
            text-align: center;
            background: #34495e;
            padding: 15px;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-size: 18px;
            margin: 0 15px;
            padding: 10px 15px;
            border-radius: 5px;
            transition: background 0.3s ease-in-out;
        }

        nav a:hover {
            background: #1abc9c;
        }

        /* Dashboard Container */
        .dashboard-container {
            width: 80%;
            margin: 20px auto;
            background: white;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        /* Table Styling */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: white;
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

        /* Responsive */
        @media (max-width: 768px) {
            .dashboard-container {
                width: 95%;
            }
            nav a {
                display: block;
                margin: 10px 0;
            }
        }
    </style>
</head>
<body>

    <h2>Welcome, Admin <?php echo $admin_name; ?>!</h2>

    <nav>
        <a href="manage_users.php">Manage Users</a>
        <a href="manage_services.php">Manage Service Requests</a>
        <a href="manage_inventory.php">Manage Inventory</a>
        <a href="logout.php">Logout</a>
    </nav>

    <div class="dashboard-container">
        <h3>System Overview</h3>
        <table>
            <tr>
                <th>Total Users</th>
                <th>Total Service Requests</th>
                <th>Total Inventory Items</th>
            </tr>
            <tr>
                <td>
                    <?php
                    $users_count = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc();
                    echo $users_count['count'];
                    ?>
                </td>
                <td>
                    <?php
                    $services_count = $conn->query("SELECT COUNT(*) as count FROM service_requests")->fetch_assoc();
                    echo $services_count['count'];
                    ?>
                </td>
                <td>
                    <?php
                    $inventory_count = $conn->query("SELECT COUNT(*) as count FROM inventory")->fetch_assoc();
                    echo $inventory_count['count'];
                    ?>
                </td>
            </tr>
        </table>
    </div>

</body>
</html>
