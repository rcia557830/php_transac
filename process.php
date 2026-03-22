<?php

// ================= USER-DEFINED FUNCTIONS =================

// 1. Compute Subtotal
function computeSubtotal($price, $quantity) {
    return $price * $quantity;
}

// 2. Compute Discount (10% if subtotal > 1000)
function computeDiscount($subtotal) {
    if ($subtotal > 1000) {
        return $subtotal * 0.10;
    }
    return 0;
}

// 3. Compute Tax (12% VAT after discount)
function computeTax($amountAfterDiscount) {
    return $amountAfterDiscount * 0.12;
}

// 4. Compute Final Amount
function computeFinalAmount($subtotal, $discount, $tax) {
    return $subtotal - $discount + $tax;
}

// 5. Format Currency
function formatCurrency($amount) {
    return "₱" . number_format($amount, 2);
}


// ================= GET DATA FROM FORM =================

$item = strtoupper($_POST['item']); // built-in function
$price = $_POST['price'];
$quantity = $_POST['quantity'];


// ================= PROCESS TRANSACTION =================

$subtotal = computeSubtotal($price, $quantity);
$discount = computeDiscount($subtotal);
$tax = computeTax($subtotal - $discount);
$finalAmount = computeFinalAmount($subtotal, $discount, $tax);


// ================= OUTPUT =================

echo "<h2>Transaction Summary</h2>";

echo "Item Name: " . $item . "<br>";
echo "Price: " . formatCurrency($price) . "<br>";
echo "Quantity: " . $quantity . "<br><br>";

echo "Subtotal: " . formatCurrency($subtotal) . "<br>";
echo "Discount: " . formatCurrency($discount) . "<br>";
echo "Tax (12%): " . formatCurrency($tax) . "<br><br>";

echo "<strong>Final Amount to Pay: " . formatCurrency($finalAmount) . "</strong>";

?>