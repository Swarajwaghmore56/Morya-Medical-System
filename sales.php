<?php
include('db_connection.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];
    $total = $_POST['total'];

    $sql = "INSERT INTO sales (product_id, quantity, total, sale_date) 
            VALUES ('$product_id', '$quantity', '$total', NOW())";

    if ($conn->query($sql) === TRUE) {
        echo "✅ Sale recorded successfully!";
    } else {
        echo "❌ Error: " . $conn->error;
    }
}
?>

<form method="POST">
    <h3>Record Sale</h3>
    <input type="number" name="product_id" placeholder="Product ID" required><br><br>
    <input type="number" name="quantity" placeholder="Quantity" required><br><br>
    <input type="number" name="total" placeholder="Total Amount" required><br><br>
    <button type="submit">Record Sale</button>
</form>
