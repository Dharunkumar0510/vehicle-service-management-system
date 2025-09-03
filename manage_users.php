<?php
include 'db.php';
session_start();

if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Delete user functionality
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']); // Ensure it's an integer

    // Prevent admin account deletion
    $check_admin = $conn->query("SELECT role FROM users WHERE id=$id")->fetch_assoc();
    if ($check_admin['role'] === 'admin') {
        $_SESSION['error'] = "❌ Cannot delete an admin account!";
    } else {
        $conn->query("DELETE FROM users WHERE id=$id");
        $_SESSION['success'] = "✅ User deleted successfully!";
    }

    header("Location: manage_users.php");
    exit();
}

// Fetch users
$result = $conn->query("SELECT * FROM users");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users</title>
    <style>
        /* Global Styles */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            text-align: center;
        }

        /* Header */
        h2 {
            background-color: #2c3e50;
            color: white;
            padding: 15px;
            margin: 0;
        }

        /* Messages */
        .message {
            padding: 10px;
            font-weight: bold;
            color: white;
            margin-bottom: 10px;
            display: inline-block;
            width: 80%;
            border-radius: 5px;
        }

        .success { background: green; }
        .error { background: red; }

        /* Container */
        .container {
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

        /* Delete Button */
        .delete-btn {
            background: red;
            color: white;
            padding: 8px 12px;
            border-radius: 5px;
            text-decoration: none;
            transition: background 0.3s ease-in-out;
        }

        .delete-btn:hover {
            background: darkred;
        }

        /* Back to Admin Dashboard Button */
        .dashboard-btn {
            display: inline-block;
            background: #3498db;
            color: white;
            padding: 12px 20px;
            margin-top: 20px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 16px;
            transition: background 0.3s;
        }

        .dashboard-btn:hover {
            background: #217dbb;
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

    <h2>Manage Users</h2>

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
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Action</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['email']; ?></td>
                    <td><?php echo ucfirst($row['role']); ?></td>
                    <td>
                        <?php if ($row['role'] !== 'admin'): ?>
                            <a href="?delete=<?php echo $row['id']; ?>" class="delete-btn" 
                               onclick="return confirm('Are you sure you want to delete this user?');">Delete</a>
                        <?php else: ?>
                            ❌ Cannot Delete
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>

        <!-- Back to Admin Dashboard Button -->
        <a href="admin_dashboard.php" class="dashboard-btn">⬅ Back to Admin Dashboard</a>
    </div>

</body>
</html>
