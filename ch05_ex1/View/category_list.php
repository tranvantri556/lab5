<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Category List</title>
    <link rel="stylesheet" type="text/css" href="../View/category_list.css">
</head>
<body>
    <?php include 'header.php'; ?>
    <hr>
    <div><h1>Category List</h1></div>
    <table>
        <tr>
            <th>Name</th>
            <th></th>
        </tr>
        <?php foreach ($categories as $category) : ?>
        <tr>
            <td><?php echo htmlspecialchars($category['categoryName']); ?></td>
            <td>
                <form action="." method="post">
                    <input type="hidden" name="action" value="delete_category">
                    <input type="hidden" name="category_id" value="<?php echo $category['categoryID']; ?>">
                    <input type="submit" value="Delete">
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
    
    <h2>Add Category</h2>
    <form action="." method="post">
        <label for="">Name: </label>
        <input type="hidden" name="action" value="add_category">
        <input type="text" name="category_name" required>
        <input type="submit" value="Add">
    </form>

    <p><a href=".?action=list_products">List Products</a></p>

    <hr>
    <?php include 'footer.php'; ?>
</body>
</html>
