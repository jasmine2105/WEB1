<?php
// Validate and display order

$customerName = filter_input(INPUT_POST, 'customerName', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
$quantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);
$productName = filter_input(INPUT_POST, 'productName', FILTER_SANITIZE_STRING);
$deliveryNotes = filter_input(INPUT_POST, 'deliveryNotes', FILTER_SANITIZE_STRING);

$errors = [];

if ($quantity === false || $quantity === null || $quantity < 1) {
    $errors[] = 'Invalid quantity.';
}
if ($email === false || $email === null) {
    $errors[] = 'Invalid email address.';
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Result</title>
</head>
<body>
<?php if (!empty($errors)): ?>
    <?php foreach ($errors as $e): ?>
        <p style="color: red;"><?php echo htmlspecialchars($e); ?></p>
    <?php endforeach; ?>
<?php else: ?>
    <h2>Order Received</h2>
    <p><strong>Customer Name:</strong> <?php echo htmlspecialchars($customerName); ?></p>
    <p><strong>Email:</strong> <?php echo htmlspecialchars((string)$email); ?></p>
    <p><strong>Quantity:</strong> <?php echo htmlspecialchars((string)$quantity); ?></p>
    <p><strong>Product Name:</strong> <?php echo htmlspecialchars((string)$productName); ?></p>
    <p><strong>Delivery Notes:</strong> <?php echo htmlspecialchars((string)$deliveryNotes); ?></p>
<?php endif; ?>
</body>
</html>



