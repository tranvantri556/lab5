<?php
    
    function get_categories() {
        global $db;
        $sql = 'SELECT * FROM categories ORDER BY categoryID';
        $result = mysqli_query($db, $sql); // procedural style
        $categories = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $categories[] = $row;
        }
        return $categories;
    }

    function get_category_name($category_id) {
        global $db;
        $sql = 'SELECT categoryName FROM categories WHERE categoryID = ?';
        $stmt = mysqli_prepare($db, $sql);
        mysqli_stmt_bind_param($stmt, "i", $category_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $category = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
        return $category['categoryName'];
    }

    function add_category($category_name) {
        global $db;
        $sql = "INSERT INTO categories (categoryName) VALUES (?)";
        $statement = $db->prepare($sql);
        $statement->bind_param("s", $category_name);
        $statement->execute();
        $statement->close();
    }

    function delete_category($category_id) {
        global $db;
        $sql = "DELETE FROM categories WHERE categoryID = ?";
        $statement = $db->prepare($sql);
        $statement->bind_param("i", $category_id);
        $statement->execute();
        $statement->close();
    }
?>