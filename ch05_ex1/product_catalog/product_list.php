<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>My Guitar Shop</title>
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
    <hr>
    <?php include '../View/footer.php'; ?>
</body>
</html>