<?php
require 'config.php';

$stmt = $pdo->query("SELECT * FROM customers");
$customers = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $pdo->query("SELECT * FROM menuitems");
$menuitems = $stmt->fetchAll(PDO::FETCH_ASSOC);

$query = "
    SELECT 
        o.order_ID, 
        c.first_name, 
        c.last_name, 
        m.dish_name, 
        o.order_date, 
        o.quantity,
        o.customer_ID,
        o.item_ID
    FROM orders o
    JOIN customers c ON o.customer_ID = c.customer_ID
    JOIN menuitems m ON o.item_ID = m.item_ID
    ORDER BY o.order_date DESC
";
$stmt = $pdo->query($query);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
