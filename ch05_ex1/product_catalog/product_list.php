<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>My Guitar Shop</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; text-align: center; }
        h1 { margin: 20px 0; }
        .header-hr, .footer-hr { 
            border: none; 
            border-top: 3px solid #000; 
            width: 60%; 
            margin: 10px auto; 
        }
        .container { 
            display: flex; 
            width: 800px; 
            margin: 0 auto; 
            justify-content: center; 
        }
        aside { width: 200px; text-align: left; padding-right: 20px; }
        aside h1 { margin-bottom: 10px; font-size: 1.2em; }
        aside ul { list-style: none; padding: 0; margin: 0; }
        aside li { margin-bottom: 5px; }
        aside a { text-decoration: none; color: blue; }
        aside a:hover { text-decoration: underline; }
        section { width: 400px; text-align: left; padding-left: 20px; }
        section h1 { margin-bottom: 10px; font-size: 1.2em; }
        section ul { list-style: none; padding: 0; margin: 0; }
        section li { margin-bottom: 8px; }
        section a { text-decoration: none; color: blue; }
        section a:hover { text-decoration: underline; }
        footer { text-align: center; margin-top: 20px; padding: 10px; color: #666; }
    </style>
</head>
<body>
    <h1>My Guitar Shop</h1>
    <div class="header-hr"></div>
    
    <div class="container">
        <aside>
            <h1>Categories</h1>
            <nav>
                <ul>
                    <?php foreach ($categories as $category) : ?>
                    <li>
                        <a href="?category_id=<?php echo $category['categoryID']; ?>">
                            <?php echo $category['categoryName']; ?>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </nav>
        </aside>

        <section>
            <h1><?php echo $category_name; ?></h1>
            <nav>
                <ul>
                    <?php foreach ($products as $product) : ?>
                    <li>
                        <a href="?action=view_product&product_id=<?php echo $product['productID']; ?>">
                            <?php echo $product['productName']; ?>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </nav>
        </section>
    </div>
    
    <div class="footer-hr"></div>
    <footer>
        <p>&copy; <?php echo date('Y'); ?> My Guitar Shop, Inc.</p>
    </footer>
</body>
</html>