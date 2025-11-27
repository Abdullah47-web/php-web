<?php
session_start();

include '../../connection/connect_to_db.php';

if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    header('location: ../auth/admin_login.php');
}

// $product_id = "";
$success = "";
$error = "";

if (isset($_GET['product_id'])) {
    $product_id = $_GET['product_id'];

    $sql_fetch_edit_product = "SELECT * FROM `products` WHERE p_id = '$product_id'";
    $result = mysqli_query($conn, $sql_fetch_edit_product);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        $title = $row['p_title'];
        $description = $row['p_description'];
        $price = $row['p_price'];
        $quantity = $row['quantity'];
        $image = $row['p_image'];
    }

    if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['edit'])) {

        $updated_title = trim($_POST['title']);
        $updated_description = trim($_POST['description']);
        $updated_price = trim($_POST['price']);
        $updated_quantity = trim($_POST['quantity']);

        $updated_image_name = $_FILES['image']['name'];
        $updated_image_tmp_name = $_FILES['image']['tmp_name'];
        $Image_upload_path = "../../uploads/" . basename($updated_image_name);

        if (!empty($updated_title) && !empty($updated_description) && !empty($updated_price) && !empty($updated_quantity)) {
            try {
                if (!empty($updated_image_name)) {
                    move_uploaded_file($updated_image_tmp_name, $Image_upload_path);
                    $sql_updated_query = "UPDATE `products`
                                          SET p_title = '$updated_title',
                                              p_description = '$updated_description',
                                              p_price = '$updated_price',
                                              quantity = '$updated_quantity',
                                              p_image = '$updated_image_name'
                                          WHERE p_id = '$product_id'";
                } else {
                    $sql_updated_query = "UPDATE `products`
                                          SET p_title = '$updated_title',
                                              p_description = '$updated_description',
                                              p_price = '$updated_price',
                                              quantity = '$updated_quantity'
                                          WHERE p_id = '$product_id'";
                }

                if (mysqli_query($conn, $sql_updated_query)) {
                    $success = "Product updated successfully!";
                    header("Location: admin_products.php");
                    exit();
                } else {
                    $error = "Failed to update product: " . mysqli_error($conn);
                }
            } catch (mysqli_sql_exception $e) {
                $error = $e->getMessage();
            }
        } else {
            $error = "All fields except image are required.";
        }
    }
}





?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link
        href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css"
        rel="stylesheet" />
</head>

<body>
    <div class="h-screen w-screen grid grid-cols-[300px_1fr] ">

        <?php include '../../components/admin_aside.php' ?>

        <main class="bg-blue-100 min-h-screen grid place-items-center p-6 overflow-auto">
            <form method="post" enctype="multipart/form-data" class="bg-white p-8 rounded-lg shadow-lg w-full max-w-md space-y-5">
                <h2 class="text-2xl font-bold text-center text-blue-800">Edit Product</h2>

                <?= "<p class='font-semibold bg-red-100 text-red-600'>$error</p>" ?>
                <?= "<p class='font-semibold bg-green-100 text-green-600'>$success</p>" ?>

                <div class="space-y-1">
                    <label for="title" class="block text-sm font-medium text-gray-700">Title</label>
                    <input value="<?= $title ?>" type="text" name="title" id="title" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400">
                </div>

                <div class="space-y-1">
                    <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                    <input value="<?= $description ?>" type="text" name="description" id="description" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div class="space-y-1">
                        <label for="price" class="block text-sm font-medium text-gray-700">Price</label>
                        <input value="<?= $price ?>" type="number" name="price" id="price" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400">
                    </div>

                    <div class="space-y-1">
                        <label for="quantity" class="block text-sm font-medium text-gray-700">Quantity</label>
                        <input value="<?= $quantity ?>" type="number" name="quantity" id="quantity" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400">
                    </div>
                </div>

                <div class="space-y-1">
                    <label for="image" class="block text-sm font-medium text-gray-700">Image</label>

                    <?php if (!empty($image)) : ?>
                        <img src="../../uploads/<?= htmlspecialchars($image) ?>" alt="Current Image" class="w-40 h-40 object-cover mb-2 mx-auto">
                    <?php endif; ?>

                    <input type="file" name="image" id="image" class="w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:border-0 file:text-sm file:font-semibold file:bg-blue-500 file:text-white hover:file:bg-blue-600">
                </div>

                <div>
                    <input type="submit" value="Edit Product" name="edit" class="w-full bg-blue-600 text-white py-2 rounded-md hover:bg-blue-700 transition duration-200 cursor-pointer">
                </div>
            </form>
        </main>


    </div>
</body>

</html>