<!DOCTYPE html>
<html>
<head>
    <title>Transaction Form</title>
</head>
<body>

<h2>Transaction Form</h2>

<form method="POST" action="process.php">
    
    <label>Item Name:</label><br>
    <input type="text" name="item" required><br><br>

    <label>Price:</label><br>
    <input type="number" step="0.01" name="price" required><br><br>

    <label>Quantity:</label><br>
    <input type="number" name="quantity" required><br><br>

    <input type="submit" value="Submit Transaction">

</form>

</body>
</html>