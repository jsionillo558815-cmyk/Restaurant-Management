<?php
require 'config.php';
$action = $_GET['action'] ?? 'list';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($action == 'add') {
        $first_name = $_POST['first_name'];
        $last_name = $_POST['last_name'];
        $phone_number = !empty($_POST['phone_number']) ? $_POST['phone_number'] : null;
        $stmt = $pdo->prepare("INSERT INTO customers (first_name, last_name, phone_number) VALUES (?, ?, ?)");
        $stmt->execute([$first_name, $last_name, $phone_number]);
        header("Location: customers.php");
        exit;
    } elseif ($action == 'edit') {
        $id = $_POST['id'];
        $first_name = $_POST['first_name'];
        $last_name = $_POST['last_name'];
        $phone_number = !empty($_POST['phone_number']) ? $_POST['phone_number'] : null;
        $stmt = $pdo->prepare("UPDATE customers SET first_name = ?, last_name = ?, phone_number = ? WHERE customer_ID = ?");
        $stmt->execute([$first_name, $last_name, $phone_number, $id]);
        header("Location: customers.php");
        exit;
    }
}

if ($action == 'delete' && isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("DELETE FROM customers WHERE customer_ID = ?");
    $stmt->execute([$id]);
    header("Location: customers.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head><title>Manage Customers</title></head>
<body>
<?php if ($action == 'add'): ?>
    <h1>Add Customer</h1>
    <nav><a href="customers.php">Back to Customers</a></nav>
    <br>
    <form method="POST" action="customers.php?action=add">
        <label>First Name:</label><br>
        <input type="text" name="first_name" required><br><br>
        <label>Last Name:</label><br>
        <input type="text" name="last_name" required><br><br>
        <label>Phone Number:</label><br>
        <input type="text" name="phone_number"><br><br>
        <button type="submit">Add Customer</button>
    </form>
<?php elseif ($action == 'edit'): 
    $id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM customers WHERE customer_ID = ?");
    $stmt->execute([$id]);
    $customer = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$customer) die("Customer not found.");
?>
    <h1>Edit Customer</h1>
    <nav><a href="customers.php">Back to Customers</a></nav>
    <br>
    <form method="POST" action="customers.php?action=edit">
        <input type="hidden" name="id" value="<?= htmlspecialchars($customer['customer_ID']) ?>">
        <label>First Name:</label><br>
        <input type="text" name="first_name" value="<?= htmlspecialchars($customer['first_name']) ?>" required><br><br>
        <label>Last Name:</label><br>
        <input type="text" name="last_name" value="<?= htmlspecialchars($customer['last_name']) ?>" required><br><br>
        <label>Phone Number:</label><br>
        <input type="text" name="phone_number" value="<?= htmlspecialchars($customer['phone_number'] ?? '') ?>"><br><br>
        <button type="submit">Update Customer</button>
    </form>
<?php else: 
    $stmt = $pdo->query("SELECT * FROM customers");
    $customers = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
    <h1>Customers</h1>
    <nav>
        <a href="restopage.php">Back to Dashboard</a> | 
        <a href="customers.php?action=add">Add New Customer</a>
    </nav>
    <br>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Phone Number</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($customers as $customer): ?>
            <tr>
                <td><?= htmlspecialchars($customer['customer_ID']) ?></td>
                <td><?= htmlspecialchars($customer['first_name']) ?></td>
                <td><?= htmlspecialchars($customer['last_name']) ?></td>
                <td><?= htmlspecialchars($customer['phone_number']) ?></td>
                <td>
                    <a href="customers.php?action=edit&id=<?= $customer['customer_ID'] ?>">Edit</a> | 
                    <a href="customers.php?action=delete&id=<?= $customer['customer_ID'] ?>" onclick="return confirm('Are you sure you want to delete this customer?');">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
</body>
</html>


// FOR TESTING PURPOSES ONLY, NOT TO BE USED IN FINAL CODE