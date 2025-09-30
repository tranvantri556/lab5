<?php
function get_products_by_category($category_id) {
    global $db;
    $sql = "SELECT * FROM products WHERE categoryID = ? ORDER BY productID";
    $stmt = mysqli_prepare($db, $sql);
    mysqli_stmt_bind_param($stmt, "i", $category_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    $products = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $products[] = $row;
    }
    mysqli_stmt_close($stmt);
    return $products;
}

function get_product($product_id) {
    global $db;
    $sql = "SELECT * FROM products WHERE productID = ?";
    $stmt = mysqli_prepare($db, $sql);
    mysqli_stmt_bind_param($stmt, "i", $product_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $product = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    return $product;
}

function delete_product($product_id) {
    global $db;
    $sql = "DELETE FROM products WHERE productID = ?";
    $stmt = mysqli_prepare($db, $sql);
    mysqli_stmt_bind_param($stmt, "i", $product_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

function add_product($category_id, $code, $name, $price) {
    global $db;
    $sql = "INSERT INTO products (categoryID, productCode, productName, listPrice)
            VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($db, $sql);
    mysqli_stmt_bind_param($stmt, "issd", $category_id, $code, $name, $price);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}
?>
