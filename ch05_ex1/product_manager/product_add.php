<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Add Product - Product Manager</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            margin: 0; 
            padding: 0; 
            text-align: center; 
        }
        h1 { 
            margin: 20px 0; 
        }
        .header-hr, .footer-hr { 
            border: none; 
            border-top: 3px solid #000; 
            width: 200px; 
            margin: 10px auto; 
        }
        main {
            width: 500px;
            margin: 0 auto;
            text-align: left;
        }
        .form-container {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 5px;
            border: 1px solid #ddd;
        }
        .form-group {
            display: flex;
            margin-bottom: 15px;
            align-items: center;
        }
        label {
            width: 120px;
            font-weight: bold;
            text-align: right;
            padding-right: 15px;
        }
        input[type="text"], select {
            flex: 1;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }
        input[type="submit"] {
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            margin-left: 135px;
        }
        input[type="submit"]:hover {
            background-color: #0056b3;
        }
        .last_paragraph {
            margin-top: 20px;
            text-align: center;
        }
        .last_paragraph a {
            text-decoration: none;
            color: #007bff;
        }
        .last_paragraph a:hover {
            text-decoration: underline;
        }
        footer { 
            text-align: center; 
            margin-top: 20px; 
            padding: 10px; 
            color: #666; 
        }
    </style>
</head>
<body>
    <h1>Product Manager</h1>
    <div class="header-hr"></div>
    
    <main>
        <h2>Add Product</h2>
        <div class="form-container">
            <!-- ĐẢM BẢO FORM CÓ method="post" -->
            <form action="index.php" method="post" id="add_product_form">
                <input type="hidden" name="action" value="add_product">
                
                <div class="form-group">
                    <label for="category_id">Category:</label>
                    <select name="category_id" id="category_id" required>
                        <!-- THÊM OPTION MẶC ĐỊCH CHỌN CATEGORY -->
                        <option value="">Select a category</option>
                        <?php foreach ($categories as $category) : ?>
                        <option value="<?php echo $category['categoryID']; ?>">
                            <?php echo $category['categoryName']; ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="code">Code:</label>
                    <input type="text" name="code" id="code" required />
                </div>
                
                <div class="form-group">
                    <label for="name">Name:</label>
                    <input type="text" name="name" id="name" required />
                </div>
                
                <div class="form-group">
                    <label for="price">List Price:</label>
                    <input type="text" name="price" id="price" required />
                </div>
                
                <div class="form-group">
                    <label>&nbsp;</label>
                    <input type="submit" value="Add Product" />
                </div>
            </form>
        </div>
        
        <p class="last_paragraph">
            <a href="index.php?action=list_products">View Product List</a>
        </p>
    </main>
    
    <div class="footer-hr"></div>
    <footer>
        <p>&copy; <?php echo date('Y'); ?> My Guitar Shop, Inc.</p>
    </footer>
</body>
</html>