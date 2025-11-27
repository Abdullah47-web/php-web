<?php
session_start();

include '../../connection/connect_to_db.php';

if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    header('location: ../auth/admin_login.php');
}


if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['delete'])) {
    $product_id = $_POST['id'];

    $sql_delete_query = "DELETE FROM `products` WHERE p_id = '$product_id'";
    mysqli_query($conn, $sql_delete_query);
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link
        href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css"
        rel="stylesheet" />
</head>

<body>
    <div class="h-screen w-screen grid grid-cols-[300px_1fr] ">

        <?php include '../../components/admin_aside.php' ?>

        <main class="bg-blue-100 min-h-screen p-6 overflow-auto">
            <h1 class="p-2 text-4xl font-bold mb-6 bg-gradient-to-r from-blue-500 to-blue-700 text-transparent bg-clip-text">
                Manage Orders
            </h1>

            <div class="overflow-x-auto bg-white rounded-xl shadow-lg">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gradient-to-r from-blue-400 to-blue-600 text-white">
                        <tr>
                            <th class="p-4">Image</th>
                            <th class="p-4">Title</th>
                            <th class="p-4">Description</th>
                            <th class="p-4">Price</th>
                            <th class="p-4">Quantity</th>
                            <th class="p-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php
                        $products_fetch_sql = "SELECT * FROM `products`";
                        $result = mysqli_query($conn, $products_fetch_sql);
                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo '
                        <tr class="hover:bg-blue-50 transition">
                            <td class="p-4">
                                <img class="w-20 h-20 object-cover rounded" src="../../uploads/' . $row['p_image'] . '" alt="Product">
                            </td>
                            <td class="p-4 font-medium text-gray-800">' . $row['p_title'] . '</td>
                            <td class="p-4 text-gray-600">' . $row['p_description'] . '</td>
                            <td class="p-4 text-center font-semibold text-blue-700">' . $row['p_price'] . ' PKR</td>
                            <td class="p-4 text-center">' . $row['quantity'] . '</td>
                            <td class="p-4 grid justify-center content-center gap-2">
                                <a href="admin_edit_product.php?product_id=' . $row['p_id'] . '" class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded text-center text-sm transition">Edit</a>
                                <form method="post">
                                    <input type="hidden" name="id" value="' . $row['p_id'] . '">
                                    <button type="submit" name="delete" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm transition">Delete</button>
                                </form>
                            </td>
                        </tr>';
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </main>



    </div>
</body>

</html>