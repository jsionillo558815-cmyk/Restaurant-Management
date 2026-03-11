<?php
require 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    if (isset($_POST['add_customer'])) {
        $first_name = $_POST['first_name'];
        $last_name = $_POST['last_name'];
        $phone_number = !empty($_POST['phone_number']) ? $_POST['phone_number'] : null;
        
        $stmt = $pdo->prepare("INSERT INTO customers (first_name, last_name, phone_number) VALUES (?, ?, ?)");
        $stmt->execute([$first_name, $last_name, $phone_number]);
        header("Location: restopage2.php?tab=customers");
        exit;
    }

    if (isset($_POST['add_menuitem'])) {
        $dish_name = $_POST['dish_name'];
        $price = $_POST['price'];
        $category = !empty($_POST['category']) ? $_POST['category'] : null;
        
        $stmt = $pdo->prepare("INSERT INTO menuitems (dish_name, price, category) VALUES (?, ?, ?)");
        $stmt->execute([$dish_name, $price, $category]);
        header("Location: restopage2.php?tab=menuitems");
        exit;
    }

    if (isset($_POST['add_order'])) {
        $customer_ID = $_POST['customer_ID'];
        $item_ID = $_POST['item_ID'];
        $order_date = $_POST['order_date'];
        $quantity = $_POST['quantity'];
        
        $stmt = $pdo->prepare("INSERT INTO orders (customer_ID, item_ID, order_date, quantity) VALUES (?, ?, ?, ?)");
        $stmt->execute([$customer_ID, $item_ID, $order_date, $quantity]);
        header("Location: restopage2.php?tab=orders");
        exit;
    }
}
?>