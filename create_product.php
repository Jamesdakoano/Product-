<?php
require_once "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product_name = $_POST["product_name"];
    $product_price = $_POST["product_price"];
    
    // Image Upload Logic
    $target_dir = "uploads/";
    $image_name = basename($_FILES["product_image"]["name"]);
    $target_file = $target_dir . time() . "_" . $image_name; // Use time() to avoid duplicate names
    
    if (move_uploaded_file($_FILES["product_image"]["tmp_name"], $target_file)) {
        // Use 'product_name' to match your database column
        $sql = "INSERT INTO products (product_name, price, image) VALUES (?, ?, ?)";
        
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("sds", $product_name, $product_price, $target_file);

            if ($stmt->execute()) {
                header("location: welcome.php");
                exit;
            } else {
                echo "Error: Could not execute query.";
            }
            $stmt->close();
        }
    } else {
        echo "Error: There was an issue uploading your file.";
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Add Product</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Add Product with Image</h2>
        <form action="create_product.php" method="post" enctype="multipart/form-data">
            <input type="text" name="product_name" placeholder="Product Name" required>
            <input type="number" step="0.01" name="product_price" placeholder="Price" required>
            <input type="file" name="product_image" accept="image/*" required>
            <button type="submit">Save Product</button>
        </form>
    </div>
</body>
</html>