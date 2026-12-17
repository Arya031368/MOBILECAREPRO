
<?php
session_start();

// Connect to the database
require_once __DIR__ . '/../db.php';

// Check whether the user is an admin
if (!isset($_SESSION['user_id']) || 
    !isset($_SESSION['role']) || 
    $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Fetch all customer orders
$sql = "SELECT 
            orders.id,
            orders.user_id,
            users.name AS customer_name,
            users.email,
            orders.total,
            orders.payment_method
        FROM orders
        LEFT JOIN users ON orders.user_id = users.id
        ORDER BY orders.id DESC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Unable to fetch orders: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Manage Orders</title>

    <style>
        body {
            margin: 0;
            padding: 25px;
            font-family: Arial, sans-serif;
            background: #0f172a;
            color: white;
        }

        h1 {
            color: #ff7a00;
            text-align: center;
        }

        .container {
            max-width: 1100px;
            margin: 30px auto;
            background: #1e293b;
            padding: 25px;
            border-radius: 12px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th, td {
            padding: 14px;
            border-bottom: 1px solid #475569;
            text-align: left;
        }

        th {
            background: #2563eb;
            color: white;
        }

        tr:hover {
            background: #334155;
        }

        .back {
            display: inline-block;
            padding: 10px 18px;
            background: #ff7a00;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }

        .empty {
            text-align: center;
            padding: 20px;
        }
    </style>
</head>

<body>

<h1>Admin Order Management</h1>

<div class="container">

    <a href="admin-dashboard.php" class="back">
        Back to Dashboard
    </a>

    <h2>Customer Orders</h2>

    <table>
        <tr>
            <th>Order ID</th>
            <th>Customer</th>
            <th>Email</th>
            <th>Total Amount</th>
            <th>Payment Method</th>
        </tr>

        <?php if (mysqli_num_rows($result) > 0): ?>

            <?php while ($order = mysqli_fetch_assoc($result)): ?>

                <tr>
                    <td><?php echo htmlspecialchars($order['id']); ?></td>

                    <td><?php echo htmlspecialchars($order['customer_name'] ?? 'Unknown'); ?></td>

                    <td><?php echo htmlspecialchars($order['email'] ?? ''); ?></td>

                    <td>₹<?php echo htmlspecialchars($order['total']); ?></td>

                    <td><?php echo htmlspecialchars($order['payment_method']); ?></td>
                </tr>

            <?php endwhile; ?>

        <?php else: ?>

            <tr>
                <td colspan="5" class="empty">
                    No orders found.
                </td>
            </tr>

        <?php endif; ?>

    </table>

</div>

</body>
</html>
