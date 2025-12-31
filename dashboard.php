<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Morya Medical Store</title>
    <style>
        /* Reset some default styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background-color: #f0f4f8;
            color: #333;
        }

        h2 {
            text-align: center;
            margin: 30px 0;
            color: #2c3e50;
        }

        ul {
            list-style: none;
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            padding: 0 20px;
        }

        li {
            background: #ffffff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            transition: transform 0.2s, box-shadow 0.2s;
            text-align: center;
            flex: 1 1 200px;
            max-width: 220px;
        }

        li:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.2);
        }

        a {
            display: block;
            padding: 25px 20px;
            text-decoration: none;
            color: #ffffff;
            font-weight: bold;
            background: linear-gradient(135deg, #27ae60, #2ecc71);
            border-radius: 10px;
            transition: background 0.3s;
        }

        a:hover {
            background: linear-gradient(135deg, #2ecc71, #27ae60);
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            ul {
                flex-direction: column;
                align-items: center;
            }

            li {
                max-width: 90%;
            }
        }
    </style>
</head>
<body>
    <h2>🏥 Morya Medical Store Dashboard</h2>
    <ul>
        <li><a href="add_product.php">Add Product</a></li>
        <li><a href="sales.php">Record Sale</a></li>
        <li><a href="view_products.php">View Products</a></li>
        <li><a href="view_sales.php">View Sales Report</a></li>
    </ul>
</body>
</html>
