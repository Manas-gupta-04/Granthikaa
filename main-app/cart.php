<?php
session_start();

// Add to cart logic
if (isset($_POST['add_to_cart'])) {
    $id = $_POST['id'];
    $title = $_POST['title'];

    // Remove ₹ or any non-numeric characters before storing
    $price = floatval(preg_replace('/[^\d.]/', '', $_POST['price']));
    $quantity = intval($_POST['quantity']);

    if ($quantity < 1) { 
        $quantity = 1; 
    }

    $item = [
        "id" => $id,
        "title" => $title,
        "price" => $price, // Always store numeric value
        "quantity" => $quantity
    ];

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    $found = false;
    foreach ($_SESSION['cart'] as &$cart_item) {
        if ($cart_item['id'] == $id) {
            $cart_item['quantity'] += $quantity;
            $found = true;
            break;
        }
    }
    if (!$found) {
        $_SESSION['cart'][] = $item;
    }
}

// Remove from cart
if (isset($_GET['remove'])) {
    foreach ($_SESSION['cart'] as $key => $cart_item) {
        if ($cart_item['id'] == $_GET['remove']) {
            unset($_SESSION['cart'][$key]);
        }
    }
    $_SESSION['cart'] = array_values($_SESSION['cart']);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Shopping Cart</title>
    <style>
        table { border-collapse: collapse; width: 80%; margin: auto; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: center; }
        th { background: #f4b183; }
        a { text-decoration: none; color: red; }
    </style>
</head>
<body>
<h2 style="text-align:center;">Your Shopping Cart</h2>
<a href="index.php" style="margin-left:10%;">⬅ Continue Shopping</a><br><br>

<?php if (!empty($_SESSION['cart'])): ?>
<table>
    <tr>
        <th>Book</th>
        <th>Price</th>
        <th>Quantity</th>
        <th>Subtotal</th>
        <th>Remove</th>
    </tr>
    <?php 
    $total = 0; 
    foreach ($_SESSION['cart'] as $item): 
        $price = (float) $item['price'];
        $quantity = (int) $item['quantity'];
        $subtotal = $price * $quantity;
        $total += $subtotal;
    ?>
    <tr>
        <td><?= htmlspecialchars($item['title']) ?></td>
        <td>₹<?= number_format($price, 2) ?></td>
        <td><?= $quantity ?></td>
        <td>₹<?= number_format($subtotal, 2) ?></td>
        <td><a href="cart.php?remove=<?= urlencode($item['id']) ?>">❌</a></td>
    </tr>
    <?php endforeach; ?>
    <tr>
        <th colspan="3">Total</th>
        <th colspan="2">₹<?= number_format($total, 2) ?></th>
    </tr>
</table>
<?php else: ?>
<p style="text-align:center;">Cart is empty.</p>
<?php endif; ?>
</body>
</html>

