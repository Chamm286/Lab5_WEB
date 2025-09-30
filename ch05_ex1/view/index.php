<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>My Guitar Shop</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .page {
            display: flex;
            justify-content: center;
            margin-top: 20px;
        }
        .sidebar {
            width: 200px;
            padding-right: 20px;
            border-right: 1px solid #ccc;
        }
        .sidebar h2 {
            margin-bottom: 10px;
        }
        .sidebar ul {
            list-style: none;
            padding: 0;
        }
        .sidebar li {
            margin: 6px 0;
        }
        .sidebar a {
            text-decoration: none;
            color: blue;
        }
        .content {
            padding-left: 20px;
            flex-grow: 1;
        }
        .content h2 {
            margin-bottom: 10px;
        }
        hr {
            margin: 15px 0;
        }
        table {
            margin: 0 auto;
            border-collapse: collapse;
            width: 600px;
        }
        th, td {
            border: 1px solid #999;
            padding: 8px;
            text-align: center;
        }
        th {
            background: #f2f2f2;
        }
        footer {
            text-align: center;
            margin-top: 25px;
            color: gray;
        }
    </style>
</head>
<body>
    <h1 style="text-align:center;">My Guitar Shop</h1>

    <div class="page">
        <!-- Sidebar: Categories -->
        <div class="sidebar">
            <h2>Categories</h2>
            <ul>
                <?php foreach ($categories as $category) : ?>
                    <li>
                        <a href="?category_id=<?php echo $category['categoryID']; ?>">
                            <?php echo $category['categoryName']; ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <!-- Content: Products -->
        <div class="content">
            <h2><?php echo $category_name; ?></h2>
            <hr>
            <table>
                <tr>
                    <th>Ảnh</th>
                    <th>Tên sản phẩm</th>
                    <th>Giá</th>
                </tr>
                <?php foreach ($products as $product) : ?>
                    <tr>
                        <td>
                            <img src="../images/<?php echo $product['productCode']; ?>.png"
                                 alt="<?php echo $product['productName']; ?>"
                                 width="100">
                        </td>
                        <td><?php echo $product['productName']; ?></td>
                        <td><?php echo number_format($product['listPrice'], 2); ?> $</td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </div>

    <footer>
        <p>&copy; 2025 My Guitar Shop, Inc.</p>
    </footer>
</body>
</html>
