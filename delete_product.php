<?php
require_once "config.php";

if (isset($_GET["id"])) {
    $id = $_GET["id"];

    $sql = "DELETE FROM products WHERE id = ?";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("i", $id);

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
    echo "Error: Invalid request.";
}
?>