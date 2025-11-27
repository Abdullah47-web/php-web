<?php
session_start();

include '../../connection/connect_to_db.php';

if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    header('location: ../auth/admin_login.php');
}

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['addproduct'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $image = $_FILES['image'];

    $image_name = $_FILES['image']['name'];
    $tmp_image = $_FILES['image']['tmp_name'];

    $upload_path = "../../uploads/" . basename($image_name);

    if (!empty($title) && !empty($description) && !empty($price) && !empty($quantity) && !empty($image)) {

        $sql_add_product = "INSERT INTO `products` (p_title,p_description,p_price,quantity,p_image)
                            VALUES ('$title','$description','$price','$quantity','$image_name')";

        move_uploaded_file($tmp_image, $upload_path);
        mysqli_query($conn, $sql_add_product);

        $success = "Product added successfully";
    } else {
        $error = "All fields are required";
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add product</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body>
    <div class="h-screen w-screen grid grid-cols-[300px_1fr] ">

        <?php include '../../components/admin_aside.php' ?>

        <main class="bg-blue-100 min-h-screen grid place-items-center p-6">
            <form method="post" enctype="multipart/form-data" class="bg-white p-8 rounded-lg shadow-lg w-full max-w-md space-y-5">
                <h2 class="text-2xl font-bold text-center text-blue-800">Add Product</h2>

                <?= "<p class='font-semibold bg-red-100 text-red-600'>$error</p>" ?>
                <?= "<p class='font-semibold bg-green-100 text-green-600'>$success</p>" ?>

                <div class="space-y-1">
                    <label for="title" class="block text-sm font-medium text-gray-700">Title</label>
                    <input type="text" name="title" id="title" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400">
                </div>

                <div class="space-y-1">
                    <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                    <input type="text" name="description" id="description" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400">
                </div>

                <div class="space-y-1">
                    <label for="price" class="block text-sm font-medium text-gray-700">Price</label>
                    <input type="number" name="price" id="price" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400">
                </div>

                <div class="space-y-1">
                    <label for="quantity" class="block text-sm font-medium text-gray-700">Quantity</label>
                    <input type="number" name="quantity" id="quantity" class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400">
                </div>

                <div class="space-y-1">
                    <label for="image" class="block text-sm font-medium text-gray-700">Image</label>
                    <input type="file" name="image" id="image" class="w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:border-0 file:text-sm file:font-semibold file:bg-blue-500 file:text-white hover:file:bg-blue-600">
                </div>

                <div>
                    <input type="submit" value="Add Product" name="addproduct" class="w-full bg-blue-600 text-white py-2 rounded-md hover:bg-blue-700 transition duration-200 cursor-pointer">
                </div>
            </form>
        </main>


    </div>
</body>

</html>