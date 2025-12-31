<?php
include('db_connection.php');
$result = $conn->query("SELECT * FROM products");

echo "<h2>Product List</h2>";
echo "<table border='1' cellpadding='10'><tr><th>ID</th><th>Name</th><th>Price</th><th>Quantity</th></tr>";

while ($row = $result->fetch_assoc()) {
    echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['name']}</td>
            <td>{$row['price']}</td>
            <td>{$row['quantity']}</td>
          </tr>";
}

echo "</table>";
?>
