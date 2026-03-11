<?php
require 'config.php';

require 'insert.php';
require 'update.php';
require 'delete.php';

require 'select.php';

$tab = $_GET['tab'] ?? 'customers';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Simple PDO CRUD</title>
</head>
<body>
    <h2>Simple PDO CRUD - Restaurant Management</h2>

    <nav>
        <a href="?tab=customers">Customers</a> | 
        <a href="?tab=menuitems">Menu Items</a> | 
        <a href="?tab=orders">Orders</a>
    </nav>
    <br>

    <?php if ($tab == 'customers'): ?>
        
        <!-- ADD / UPDATE FORM -->
        <h3><?= $editCustomer ? 'Update Customer' : 'Add Customer' ?></h3>
        <form method="POST">
            <?php if (!empty($editCustomer)): ?>
                <input type="hidden" name="customer_ID" value="<?= $editCustomer['customer_ID'] ?>">
            <?php endif; ?>

            <label>First Name:</label><br>
            <input type="text" name="first_name" value="<?= !empty($editCustomer) ? htmlspecialchars($editCustomer['first_name']) : '' ?>" required><br><br>

            <label>Last Name:</label><br>
            <input type="text" name="last_name" value="<?= !empty($editCustomer) ? htmlspecialchars($editCustomer['last_name']) : '' ?>" required><br><br>

            <label>Phone Number:</label><br>
            <input type="text" name="phone_number" value="<?= !empty($editCustomer) ? htmlspecialchars($editCustomer['phone_number']) : '' ?>"><br><br>

            <?php if (!empty($editCustomer)): ?>
                <button type="submit" name="update_customer">Update Customer</button>
                <a href="restopage.php?tab=customers">Cancel</a>
            <?php else: ?>
                <button type="submit" name="add_customer">Add Customer</button>
            <?php endif; ?>
        </form>

        <hr>

        <!-- CUSTOMERS TABLE -->
        <h3>Customers List</h3>
        <table border="1" cellpadding="10">
            <tr>
                <th>customer_ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Phone Number</th>
                <th>Action</th>
            </tr>
            <?php foreach ($customers as $customer): ?>
            <tr>
                <td><?= htmlspecialchars($customer['customer_ID']) ?></td>
                <td><?= htmlspecialchars($customer['first_name']) ?></td>
                <td><?= htmlspecialchars($customer['last_name']) ?></td>
                <td><?= htmlspecialchars($customer['phone_number']) ?></td>
                <td>
                    <a href="?tab=customers&edit_customer=<?= $customer['customer_ID'] ?>">Edit</a> |
                    <a href="?delete_customer=<?= $customer['customer_ID'] ?>" onclick="return confirm('Are you sure?');">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>

     <!-- MENU ITEMS SECTION             -->
    <?php elseif ($tab == 'menuitems'): ?>
        
        <!-- ADD / UPDATE FORM -->
        <h3><?= $editMenuItem ? 'Update Menu Item' : 'Add Menu Item' ?></h3>
        <form method="POST">
            <?php if (!empty($editMenuItem)): ?>
                <input type="hidden" name="item_ID" value="<?= $editMenuItem['item_ID'] ?>">
            <?php endif; ?>

            <label>Dish Name:</label><br>
            <input type="text" name="dish_name" value="<?= !empty($editMenuItem) ? htmlspecialchars($editMenuItem['dish_name']) : '' ?>" required><br><br>

            <label>Price:</label><br>
            <input type="number" step="0.01" name="price" value="<?= !empty($editMenuItem) ? htmlspecialchars($editMenuItem['price']) : '' ?>" required><br><br>

            <label>Category:</label><br>
            <input type="text" name="category" value="<?= !empty($editMenuItem) ? htmlspecialchars($editMenuItem['category']) : '' ?>"><br><br>

            <?php if (!empty($editMenuItem)): ?>
                <button type="submit" name="update_menuitem">Update Menu Item</button>
                <a href="restopage.php?tab=menuitems">Cancel</a>
            <?php else: ?>
                <button type="submit" name="add_menuitem">Add Menu Item</button>
            <?php endif; ?>
        </form>

        <hr>

        <!-- MENU ITEMS TABLE -->
        <h3>Menu Items List</h3>
        <table border="1" cellpadding="10">
            <tr>
                <th>item_ID</th>
                <th>Dish Name</th>
                <th>Price</th>
                <th>Category</th>
                <th>Action</th>
            </tr>
            <?php foreach ($menuitems as $item): ?>
            <tr>
                <td><?= htmlspecialchars($item['item_ID']) ?></td>
                <td><?= htmlspecialchars($item['dish_name']) ?></td>
                <td><?= htmlspecialchars($item['price']) ?></td>
                <td><?= htmlspecialchars($item['category']) ?></td>
                <td>
                    <a href="?tab=menuitems&edit_menuitem=<?= $item['item_ID'] ?>">Edit</a> |
                    <a href="?delete_menuitem=<?= $item['item_ID'] ?>" onclick="return confirm('Are you sure?');">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>

    <!-- ORDERS SECTION                 -->
    <?php elseif ($tab == 'orders'): ?>
        
        <!-- ADD / UPDATE FORM -->
        <h3><?= $editOrder ? 'Update Order' : 'Add Order' ?></h3>
        <form method="POST">
            <?php if (!empty($editOrder)): ?>
                <input type="hidden" name="order_ID" value="<?= $editOrder['order_ID'] ?>">
            <?php endif; ?>

            <label>Customer:</label><br>
            <select name="customer_ID" required>
                <option value="">Select a Customer</option>
                <?php foreach ($customers as $c): ?>
                    <option value="<?= htmlspecialchars($c['customer_ID']) ?>" <?= (!empty($editOrder) && $editOrder['customer_ID'] == $c['customer_ID']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($c['first_name'] . ' ' . $c['last_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select><br><br>
            
            <label>Menu Item:</label><br>
            <select name="item_ID" required>
                <option value="">Select a Dish</option>
                <?php foreach ($menuitems as $m): ?>
                    <option value="<?= htmlspecialchars($m['item_ID']) ?>" <?= (!empty($editOrder) && $editOrder['item_ID'] == $m['item_ID']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($m['dish_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select><br><br>
            
            <label>Order Date:</label><br>
            <input type="datetime-local" name="order_date" value="<?= !empty($editOrder) ? htmlspecialchars(date('Y-m-d\TH:i', strtotime($editOrder['order_date']))) : '' ?>" required><br><br>
            
            <label>Quantity:</label><br>
            <input type="number" name="quantity" min="1" value="<?= !empty($editOrder) ? htmlspecialchars($editOrder['quantity']) : '' ?>" required><br><br>

            <?php if (!empty($editOrder)): ?>
                <button type="submit" name="update_order">Update Order</button>
                <a href="restopage.php?tab=orders">Cancel</a>
            <?php else: ?>
                <button type="submit" name="add_order">Add Order</button>
            <?php endif; ?>
        </form>

        <hr>

        <!-- ORDERS TABLE -->
        <h3>Orders List</h3>
        <table border="1" cellpadding="10">
            <tr>
                <th>order_ID</th>
                <th>Customer Name</th>
                <th>Dish Name</th>
                <th>Date</th>
                <th>Quantity</th>
                <th>Action</th>
            </tr>
            <?php foreach ($orders as $order): ?>
            <tr>
                <td><?= htmlspecialchars($order['order_ID']) ?></td>
                <td><?= htmlspecialchars($order['first_name'] . ' ' . $order['last_name']) ?></td>
                <td><?= htmlspecialchars($order['dish_name']) ?></td>
                <td><?= htmlspecialchars($order['order_date']) ?></td>
                <td><?= htmlspecialchars($order['quantity']) ?></td>
                <td>
                    <a href="?tab=orders&edit_order=<?= $order['order_ID'] ?>">Edit</a> |
                    <a href="?delete_order=<?= $order['order_ID'] ?>" onclick="return confirm('Are you sure?');">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>

</body>
</html>