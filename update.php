<?php
require 'config.php';

$editCustomer = null;
$editMenuItem = null;
$editOrder = null;

if (isset($_GET['edit_customer'])) {
    $id = $_GET['edit_customer'];
    $stmt = $pdo->prepare("SELECT * FROM customers WHERE customer_ID = ?");
    $stmt->execute([$id]);
    $editCustomer = $stmt->fetch(PDO::FETCH_ASSOC);
}

if (isset($_GET['edit_menuitem'])) {
    $id = $_GET['edit_menuitem'];
    $stmt = $pdo->prepare("SELECT * FROM menuitems WHERE item_ID = ?");
    $stmt->execute([$id]);
    $editMenuItem = $stmt->fetch(PDO::FETCH_ASSOC);
}

if (isset($_GET['edit_order'])) {
    $id = $_GET['edit_order'];
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE order_ID = ?");
    $stmt->execute([$id]);
    $editOrder = $stmt->fetch(PDO::FETCH_ASSOC);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST['update_customer'])) {
        $id = $_POST['customer_ID'];
        $first_name = $_POST['first_name'];
        $last_name = $_POST['last_name'];
        $phone_number = !empty($_POST['phone_number']) ? $_POST['phone_number'] : null;
        
        $stmt = $pdo->prepare("UPDATE customers SET first_name = ?, last_name = ?, phone_number = ? WHERE customer_ID = ?");
        $stmt->execute([$first_name, $last_name, $phone_number, $id]);
        header("Location: restopage2.php?tab=customers");
        exit;
    }

    if (isset($_POST['update_menuitem'])) {
        $id = $_POST['item_ID'];
        $dish_name = $_POST['dish_name'];
        $price = $_POST['price'];
        $category = !empty($_POST['category']) ? $_POST['category'] : null;
        
        $stmt = $pdo->prepare("UPDATE menuitems SET dish_name = ?, price = ?, category = ? WHERE item_ID = ?");
        $stmt->execute([$dish_name, $price, $category, $id]);
        header("Location: restopage2.php?tab=menuitems");
        exit;
    }

    if (isset($_POST['update_order'])) {
        $id = $_POST['order_ID'];
        $customer_ID = $_POST['customer_ID'];
        $item_ID = $_POST['item_ID'];
        $order_date = $_POST['order_date'];
        $quantity = $_POST['quantity'];
        
        $stmt = $pdo->prepare("UPDATE orders SET customer_ID = ?, item_ID = ?, order_date = ?, quantity = ? WHERE order_ID = ?");
        $stmt->execute([$customer_ID, $item_ID, $order_date, $quantity, $id]);
        header("Location: restopage2.php?tab=orders");
        exit;
    }
}
?>