<?php
include('db_connection.php');
$sql = "SELECT sales.id, products.name, sales.quantity, sales.total, sales.sale_date
        FROM sales 
        JOIN products ON sales.product_id = products.id";
$result = $conn->query($sql);

echo "<h2>Sales Report</h2>";
echo "<table border='1' cellpadding='10'><tr><th>Sale ID</th><th>Product</th><th>Qty</th><th>Total</th><th>Date</th></tr>";

while ($row = $result->fetch_assoc()) {
    echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['name']}</td>
            <td>{$row['quantity']}</td>
            <td>{$row['total']}</td>
            <td>{$row['sale_date']}</td>
          </tr>";
}

echo "</table>";
?>
