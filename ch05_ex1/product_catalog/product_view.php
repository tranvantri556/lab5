<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title><?php echo $name; ?> - My Guitar Shop</title>
    <style>
        hr {
            border: 2px solid #000;
        }
        .container { 
            display: flex; 
            width: 800px; 
            margin: 0 auto; 
        }
        aside { width: 200px; text-align: left;}
        aside h1 { margin-bottom: 10px; font-size: 1.2em; }
        aside ul { list-style: none; padding: 0;}
        aside li { margin-bottom: 5px; }
        aside a { text-decoration: none; color: blue; }
        aside a:hover { text-decoration: underline; }
        section { width: 400px; text-align: left; padding-left: 20px; }
        section h1 { margin-bottom: 10px; font-size: 1.2em; }
        .product-detail p { margin-bottom: 10px;}
    </style>
</head>
<body>
    <?php include '../View/header.php'; ?>
    <hr>
    <div class="container">
        <aside>
            <h1>Categories</h1>
            <nav>
                <ul>
                    <?php foreach($categories as $category) : ?>
                    <li>
                        <a href="?action=list_products&category_id=<?php echo $category['categoryID']; ?>">
                            <?php echo $category['categoryName']; ?>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </nav>
        </aside>

        <section>
            <h1><?php echo $name; ?></h1>
            
            <div class="product-detail">
                <p><b>List Price:</b> $<?php echo $list_price_f; ?></p>
                <p><b>Discount:</b> <?php echo $discount_percent; ?>%</p>
                <p><b>Your Price:</b> $<?php echo $unit_price_f; ?>
                    (You save $<?php echo $discount_amount_f; ?>)</p>
                
                <form action="../cart" method="post">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                    <b>Quantity:</b>
                    <input type="text" name="quantity" value="1" size="2">
                    <input type="submit" value="Add to Cart">
                </form>
            </div>
        </section>
    </div>
    <hr>
    <?php include '../View/footer.php'; ?>
</body>
</html>