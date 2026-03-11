<?php
require 'config.php';

$query = "
    SELECT 
        o.order_ID, 
        c.first_name, 
        c.last_name, 
        m.dish_name, 
        o.order_date, 
        o.quantity 
    FROM orders o
    JOIN customers c ON o.customer_ID = c.customer_ID
    JOIN menuitems m ON o.item_ID = m.item_ID
    ORDER BY o.order_date DESC
";
$stmt = $pdo->query($query);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Orders</title>
</head>
<body>
    <h1>Orders</h1>
    <nav>
        <a href="restopage.php">Back to Dashboard</a> | 
        <a href="insert.php?table=orders">Add New Order</a>
    </nav>
    <br>
    <table border="1">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Customer Name</th>
                <th>Dish Name</th>
                <th>Order Date</th>
                <th>Quantity</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $order): ?>
            <tr>
                <td><?= htmlspecialchars($order['order_ID']) ?></td>
                <td><?= htmlspecialchars($order['first_name'] . ' ' . $order['last_name']) ?></td>
                <td><?= htmlspecialchars($order['dish_name']) ?></td>
                <td><?= htmlspecialchars($order['order_date']) ?></td>
                <td><?= htmlspecialchars($order['quantity']) ?></td>
                <td>
                    <a href="update.php?table=orders&id=<?= $order['order_ID'] ?>">Edit</a> | 
                    <a href="delete.php?table=orders&id=<?= $order['order_ID'] ?>" onclick="return confirm('Are you sure you want to delete this order?');">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>


// FOR TESTING PURPOSES ONLY, NOT TO BE USED IN FINAL CODE