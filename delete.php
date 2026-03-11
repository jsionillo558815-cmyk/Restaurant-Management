<?php
require 'config.php';

if (isset($_GET['delete_customer'])) {
    $id = $_GET['delete_customer'];
    $stmt = $pdo->prepare("DELETE FROM customers WHERE customer_ID = ?");
    $stmt->execute([$id]);
    header("Location: restopage2.php?tab=customers");
    exit;
}

if (isset($_GET['delete_menuitem'])) {
    $id = $_GET['delete_menuitem'];
    $stmt = $pdo->prepare("DELETE FROM menuitems WHERE item_ID = ?");
    $stmt->execute([$id]);
    header("Location: restopage2.php?tab=menuitems");
    exit;
}

if (isset($_GET['delete_order'])) {
    $id = $_GET['delete_order'];
    $stmt = $pdo->prepare("DELETE FROM orders WHERE order_ID = ?");
    $stmt->execute([$id]);
    header("Location: restopage2.php?tab=orders");
    exit;
}
?>