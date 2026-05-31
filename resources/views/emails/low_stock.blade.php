<!DOCTYPE html>
<html>
<head>
    <title>Low Stock Alert</title>
</head>
<body>
    <h2>⚠️ Low Stock Alert</h2>

    <p><strong>Product:</strong> {{ $product->name }}</p>
    <p><strong>Current Stock:</strong> {{ $product->quantity }}</p>
    <p><strong>Minimum Stock:</strong> {{ $product->minimum_stock }}</p>

    <p style="color:red;">
        Stock low hai, jaldi reorder karo!
    </p>
</body>
</html>