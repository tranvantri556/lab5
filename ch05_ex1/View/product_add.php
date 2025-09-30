<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" type="text/css" href="../View/product_add.css">
</head>
<body>
    <?php include 'header.php'; ?>
    <hr>
    <aside><h1>Add Product</h1></aside>
    <form action="." method="post" id="add_product_form">
        <input type="hidden" name="action" value="add_product">

        <div>
            <label>Category:</label>
            <select name="category_id">
                <?php foreach ($categories as $category) : ?>
                <option value="<?php echo $category['categoryID']; ?>">
                    <?php echo $category['categoryName']; ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label>Code:</label>
            <input type="text" name="code">
        </div>

        <div>
            <label>Name:</label>
            <input type="text" name="name">
        </div>

        <div>
            <label>List Price:</label>
            <input type="text" name="price">
        </div>

        <section>
            <label>&nbsp;</label>
            <input type="submit" value="Add Product">
        </section>
        
        <a href="?action=list_products">View Product List</a>
    </form>
    <hr>
    <?php include 'footer.php'; ?>
</body>
</html>