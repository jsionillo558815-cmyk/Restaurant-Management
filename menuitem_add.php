<?php
require'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $dish_name = $_POST['dish_name'];
    $price = $_POST['price'];
    $category = !empty($_POST['category']) ? $_POST['category'] : null;

    $stmt = $pdo->prepare("INSERT INTO menuitems (dish_name, price, category) VALUES (?, ?, ?)");
    if ($stmt->execute([$dish_name, $price, $category])) {
        header("Location: restopage.php");
        exit;
    } else {
        $error = "Failed to add menu item.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Menu Item</title>
</head>
<body>
    <h1>Add Menu Item</h1>
    <nav>
        <a href="restopage.php">Back to Dashboard</a>
    </nav>
    <br>
    <?php if (isset($error)) echo "<p>" . htmlspecialchars($error) . "</p>"; ?>
    <form method="POST">
        <label>Dish Name:</label><br>
        <input type="text" name="dish_name" required><br><br>
        
        <label>Price:</label><br>
        <input type="number" step="0.01" name="price" required><br><br>
        
        <label>Category:</label><br>
        <input type="text" name="category"><br><br>
        
        <button type="submit">Add Menu Item</button>
    </form>
</body>
</html>

// FOR TESTING PURPOSES ONLY, NOT TO BE USED IN FINAL CODE