<?php
require_once "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST["id"];
    $product_name = $_POST["product_name"];
    $product_price = $_POST["product_price"];

    $sql = "UPDATE products SET name = ?, price = ? WHERE id = ?";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("sdi", $product_name, $product_price, $id);

        if ($stmt->execute()) {
            header("location: welcome.php");
            exit;
        } else {
            echo "Error: Could not execute the query.";
        }

        $stmt->close();
    } else {
        echo "Error: Could not prepare the query.";
    }

    $conn->close();
} else {
    $id = $_GET["id"];
    $sql = "SELECT * FROM products WHERE id = ?";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $product = $result->fetch_assoc();
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Product</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Update Product</h2>
        <form action="update_product.php" method="post">
            <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
            <input type="text" name="product_name" value="<?php echo htmlspecialchars($product['name']); ?>" required>
            <input type="number" name="product_price" value="<?php echo $product['price']; ?>" required>
            <button type="submit">Update Product</button>
        </form>
    </div>
</body>
</html>