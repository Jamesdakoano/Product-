<?php
require_once "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["add_product"])) {
    $p_name = $_POST["product_name"];
    $p_price = $_POST["product_price"];
    
    // 1. Setup the folder path
    $target_dir = "uploads/";
    
    // 2. Create a unique name for the image to prevent overwriting
    $file_extension = pathinfo($_FILES["product_image"]["name"], PATHINFO_EXTENSION);
    $new_filename = time() . "_" . uniqid() . "." . $file_extension;
    $target_file = $target_dir . $new_filename;

    // 3. Move the file from temporary storage to your 'uploads' folder
    if (move_uploaded_file($_FILES["product_image"]["tmp_name"], $target_file)) {
        
        // 4. Save the PATH to the database
        $sql = "INSERT INTO products (product_name, price, image) VALUES (?, ?, ?)";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("sds", $p_name, $p_price, $target_file);
            $stmt->execute();
            $stmt->close();
            echo "Product added successfully!";
        }
    } else {
        echo "Error: Failed to upload the image.";
    }
}
?>
<?php
session_start();
require_once "config.php";

// Redirect if not logged in
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit;
}

// --- HANDLE PRODUCT ADDITION ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["add_product"])) {
    $p_name = $_POST["product_name"];
    $p_price = $_POST["product_price"];
    
    // File upload logic
    $target_dir = "uploads/";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $file_extension = pathinfo($_FILES["product_image"]["name"], PATHINFO_EXTENSION);
    $new_filename = time() . "_" . uniqid() . "." . $file_extension;
    $target_file = $target_dir . $new_filename;

    if (move_uploaded_file($_FILES["product_image"]["tmp_name"], $target_file)) {
        $sql = "INSERT INTO products (product_name, price, image) VALUES (?, ?, ?)";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("sds", $p_name, $p_price, $target_file);
            $stmt->execute();
            $stmt->close();
            header("location: welcome.php?status=success");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Product Dashboard</title>
    <style>
        :root {
            --primary: #4f46e5;
            --success: #10b981;
            --danger: #ef4444;
            --bg: #f3f4f6;
            --card: #ffffff;
            --text-dark: #1f2937;
            --text-light: #6b7280;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background-color: var(--bg);
            margin: 0;
            padding: 0;
            color: var(--text-dark);
        }

        .dashboard-wrapper {
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 20px;
        }

        /* Top Header */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .user-greeting h1 { margin: 0; font-size: 24px; }
        .user-greeting p { margin: 5px 0 0; color: var(--text-light); }

        .btn-logout {
            padding: 10px 20px;
            background: var(--danger);
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
        }

        /* Dashboard Cards */
        .card {
            background: var(--card);
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            padding: 24px;
            margin-bottom: 24px;
        }

        .card-title {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 20px;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 10px;
        }

        /* Form Grid */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .input-group { display: flex; flex-direction: column; gap: 8px; }
        .input-group label { font-size: 14px; font-weight: 600; color: var(--text-light); }
        .input-group input {
            padding: 12px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 14px;
        }

        .full-width { grid-column: span 2; }

        .btn-add {
            background: var(--success);
            color: white;
            border: none;
            padding: 14px;
            border-radius: 6px;
            font-weight: 700;
            cursor: pointer;
            transition: opacity 0.2s;
        }

        .btn-add:hover { opacity: 0.9; }

        /* Modern Table */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            font-size: 12px;
            text-transform: uppercase;
            color: var(--text-light);
            padding: 12px 15px;
            border-bottom: 2px solid #f3f4f6;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #f3f4f6;
            font-size: 14px;
        }

        .product-preview {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .action-links a {
            text-decoration: none;
            font-weight: 600;
            margin-right: 10px;
        }

        .edit-link { color: var(--primary); }
        .delete-link { color: var(--danger); }

    </style>
</head>
<body>

<div class="dashboard-wrapper">
    <div class="header">
        <div class="user-greeting">
            <h1>Welcome, <?php echo htmlspecialchars($_SESSION["username"]); ?>!</h1>
            <p>Product Management Hub</p>
        </div>
        <a href="logout.php" class="btn-logout">Sign Out</a>
    </div>

    <div class="card">
        <div class="card-title">Add New Inventory Item</div>
        <form action="welcome.php" method="post" enctype="multipart/form-data" class="form-grid">
            <div class="input-group">
                <label>Product Name</label>
                <input type="text" name="product_name" placeholder="e.g. Vintage Watch" required>
            </div>
            <div class="input-group">
                <label>Price ($)</label>
                <input type="number" step="0.01" name="product_price" placeholder="0.00" required>
            </div>
            <div class="input-group full-width">
                <label>Product Image</label>
                <input type="file" name="product_image" accept="image/*" required>
            </div>
            <button type="submit" name="add_product" class="btn-add full-width">Update Inventory</button>
        </form>
    </div>

    <div class="card">
        <div class="card-title">Current Inventory</div>
        <table>
            <thead>
                <tr>
                    <th>Preview</th>
                    <th>Product Name</th>
                    <th>Price</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM products ORDER BY id DESC";
                $result = $conn->query($sql);

                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td><img src='" . $row["image"] . "' class='product-preview'></td>";
                        echo "<td><strong>" . htmlspecialchars($row["product_name"]) . "</strong></td>";
                        echo "<td>$" . number_format($row["price"], 2) . "</td>";
                        echo "<td class='action-links'>
                                <a href='update_product.php?id=" . $row["id"] . "' class='edit-link'>Edit</a>
                                <a href='delete_product.php?id=" . $row["id"] . "' class='delete-link' onclick='return confirm(\"Remove this item?\")'>Delete</a>
                              </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='4' style='text-align:center; color:#9ca3af;'>No products in inventory yet.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>