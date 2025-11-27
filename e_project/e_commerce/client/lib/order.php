<?php
session_start();

if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    header("location: ../auth/client_login.php");
    exit();
}

include '../../connection/connect_to_db.php';

$user_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pending Orders</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-blue-50 to-white min-h-screen"  <body class="bg-gray-200">

    <?php include '../../components/client_navbar.php'; ?>

    <div class="w-[90%] max-w-6xl mx-auto my-6">
        <h1 class="p-2 text-4xl font-bold text-gray-800 mb-8 text-center bg-gradient-to-r from-blue-500 to-blue-700 text-transparent bg-clip-text">
            Your Pending Orders
        </h1>

        <?php
        $sql = "SELECT * FROM orders WHERE user_id = '$user_id'";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {
            while ($order = mysqli_fetch_assoc($result)) {
                $order_id = $order['order_id'];
                $order_date = $order['order_date'];
                $total_amount = $order['total_amount'];
                $status = $order['status'];

                $preview_sql = "SELECT p.p_image FROM order_items oi 
                                JOIN products p ON oi.product_id = p.p_id 
                                WHERE oi.order_id = $order_id LIMIT 1";
                $preview_result = mysqli_query($conn, $preview_sql);
                $preview_image = mysqli_fetch_assoc($preview_result);

                $items_sql = "SELECT oi.quantity, oi.price_at_order, p.p_title 
                              FROM order_items oi 
                              JOIN products p ON oi.product_id = p.p_id 
                              WHERE oi.order_id = $order_id";
                $items_result = mysqli_query($conn, $items_sql);

                echo '
                <div class="bg-white rounded-xl shadow-lg mb-6 overflow-hidden flex flex-col md:flex-row items-center gap-6 p-6 border border-blue-100 hover:shadow-2xl transition-shadow duration-300">
                    <div class="flex-shrink-0">
                        <img class="w-[120px] h-[120px] object-cover rounded-lg border border-gray-200 shadow-sm" 
                             src="../../uploads/' . htmlspecialchars($preview_image['p_image']) . '" 
                             alt="Product Image">
                    </div>

                    <div class="flex-grow w-full">
                        <div class="flex justify-between items-center mb-2">
                            <h2 class="text-xl font-bold text-gray-800">Order #' . $order_id . '</h2>
                                <span class="text-sm text-white
                                    ' . (
                    $status == "pending"
                    ? "bg-gradient-to-r from-yellow-400 to-yellow-500"
                    : ($status == "shipped"
                        ? "bg-gradient-to-r from-blue-400 to-blue-500"
                        : "bg-gradient-to-r from-green-400 to-green-500")
                ) . ' 
                             px-3 py-1 rounded-full shadow-sm capitalize">' . $status . '</span>
                        </div>

                        <p class="text-gray-500 text-sm mb-1"><strong>Date:</strong> ' . $order_date . '</p>
                        <p class="text-gray-500 text-sm mb-3"><strong>Total:</strong> <span class="text-blue-600 font-semibold">$' . $total_amount . '</span></p>

                        <div class="border-t border-gray-200 pt-3">
                            <h3 class="text-gray-700 font-semibold mb-2">Items:</h3>
                            <ul class="space-y-1 text-sm text-gray-600 list-disc list-inside">';

                while ($item = mysqli_fetch_assoc($items_result)) {
                    echo '<li>
                            <span class="font-medium text-gray-800">' . htmlspecialchars($item['p_title']) . '</span> 
                            <span class="text-gray-500"> - Qty: ' . $item['quantity'] . '</span> 
                            <span class="text-blue-600 font-medium">- $' . $item['price_at_order'] . '</span>
                          </li>';
                }

                echo '
                            </ul>
                        </div>
                    </div>
                </div>';
            }
        } else {
            echo '<p class="text-gray-500 text-lg text-center bg-white rounded-lg p-6 shadow-md">You don\'t have any pending orders.</p>';
        }

        mysqli_close($conn);
        ?>
    </div>

</body>

</html>