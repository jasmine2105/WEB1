<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Entry</title>
</head>
<body>
    <h2>Order Entry</h2>
    <form action="processororder.php" method="post">
        <label>Customer Name</label><br>
        <input type="text" name="customerName"><br><br>

        <label>Email Address</label><br>
        <input type="email" name="email"><br><br>

        <label>Quantity</label><br>
        <input type="number" name="quantity" min="1"><br><br>

        <label>Product Name</label><br>
        <input type="text" name="productName"><br><br>

        <label>Delivery Notes</label><br>
        <textarea name="deliveryNotes" rows="4" cols="40"></textarea><br><br>

        <button type="submit">Submit Order</button>
    </form>
</body>
</html>



