<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$conn = mysqli_connect("localhost", "root", "", "medical_store");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Add new product
if (isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];     

    $query = "INSERT INTO products (name, price, quantity) VALUES ('$name', '$price', '$quantity')";
    mysqli_query($conn, $query);
}

// Fetch all products
$result = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Medical Store Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #eef3f7;
            margin: 0;
            padding: 0;
        }

        h2 {
            text-align: center;
            background-color: #4CAF50;
            color: white;
            padding: 15px 0;
            margin: 0;
        }

        .container {
            width: 90%;
            max-width: 1000px;
            margin: 40px auto;
            background: white;
            border-radius: 10px;
            padding: 20px 30px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
            font-size: 16px;
        }

        th {
            background-color: #4CAF50;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f7f7f7;
        }

        .add-form {
            text-align: center;
            margin-top: 20px;
        }

        .add-form input[type="text"],
        .add-form input[type="number"] {
            padding: 8px;
            width: 200px;
            margin: 5px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        .add-form input[type="submit"] {
            padding: 8px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 5px;
            font-weight: bold;
        }

        .add-form input[type="submit"]:hover {
            background-color: #45a049;
        }

        .logout {
            text-align: center;
            margin: 20px;
        }

        .logout a {
            color: white;
            background-color: red;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
        }

        .logout a:hover {
            background-color: darkred;
        }
    </style>
</head>
<body>

<h2>Welcome, <?php echo $_SESSION['username']; ?> 👋 | Medical Store Dashboard</h2>

<div class="container">

    <h3 style="text-align:center;">🩹 Add New Medical Product</h3>
    <form class="add-form" method="POST">
        <input type="text" name="name" placeholder="Product Name" required>
        <input type="number" name="price" placeholder="Price (₹)" required>
        <input type="number" name="quantity" placeholder="Quantity" required>
        <input type="submit" name="add_product" value="Add Product">
    </form>

    <h3 style="text-align:center; margin-top:40px;">💊 Available Products</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Product Name</th>
            <th>Price (₹)</th>
            <th>Quantity</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['price']; ?></td>
                <td><?php echo $row['quantity']; ?></td>
            </tr>
        <?php } ?>
    </table>
</div>

<div class="logout">
    <a href="logout.php">Logout</a>
</div>

</body>
</html>
