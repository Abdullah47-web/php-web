<?php
session_start();

// include '../../connection/connect_to_db.php';

if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    header('location: ../auth/admin_login.php');
}

function fetchAdminDetails($table)
{
    include '../../connection/connect_to_db.php';
    $sql_query = "SELECT * FROM $table";
    $result = mysqli_query($conn, $sql_query);
    $data = mysqli_num_rows($result);
    return $data;
}

function fetchAdminDetailsWithCOndition($table, $status)
{
    include '../../connection/connect_to_db.php';
    $sql_query = "SELECT * FROM $table WHERE status = '$status'";
    $result = mysqli_query($conn, $sql_query);
    $data = mysqli_num_rows($result);
    return $data;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

</head>

<body>
    <div class="h-screen w-screen grid grid-cols-[300px_1fr] ">

        <?php include '../../components/admin_aside.php' ?>

        <main class="bg-blue-100 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 p-6 grid-rows-[200px_200px]">

            <!-- Total Orders -->
            <div class="flex flex-col items-center justify-center bg-gradient-to-b from-white to-blue-100 p-6 text-center rounded-xl shadow-lg hover:shadow-2xl transition">
                <h3 class="text-2xl font-semibold text-blue-800">Total Orders</h3>
                <p class="text-5xl font-bold my-4 text-blue-900">
                    <?= fetchAdminDetailsWithCOndition('orders', 'pending') ?>
                </p>
                <a href="admin_orders.php" class="text-blue-700 font-medium underline hover:text-blue-900">See More</a>
            </div>

            <!-- Total Shipped -->
            <div class="flex flex-col items-center justify-center bg-gradient-to-b from-white to-blue-100 p-6 text-center rounded-xl shadow-lg hover:shadow-2xl transition">
                <h3 class="text-2xl font-semibold text-blue-800">Total Shipped</h3>
                <p class="text-5xl font-bold my-4 text-blue-900">
                    <?= fetchAdminDetailsWithCOndition('orders', 'shipped') ?>
                </p>
                <a href="admin_orders.php" class="text-blue-700 font-medium underline hover:text-blue-900">See More</a>
            </div>

            <!-- Total Dilvered -->
            <div class="flex flex-col items-center justify-center bg-gradient-to-b from-white to-blue-100 p-6 text-center rounded-xl shadow-lg hover:shadow-2xl transition">
                <h3 class="text-2xl font-semibold text-blue-800">Total Delivered </h3>
                <p class="text-5xl font-bold my-4 text-blue-900">
                    <?= fetchAdminDetailsWithCOndition('orders', 'delivered') ?>
                </p>
                <a href="admin_orders.php" class="text-blue-700 font-medium underline hover:text-blue-900">See More</a>
            </div>

            <!-- Total Products -->
            <div class="flex flex-col items-center justify-center bg-gradient-to-b from-white to-blue-100 p-6 text-center rounded-xl shadow-lg hover:shadow-2xl transition">
                <h3 class="text-2xl font-semibold text-blue-800">Total Products</h3>
                <p class="text-5xl font-bold my-4 text-blue-900">
                    <?= fetchAdminDetails('products') ?>
                </p>
                <a href="admin_products.php" class="text-blue-700 font-medium underline hover:text-blue-900">See More</a>
            </div>

            <!-- Total Feedbacks -->
            <div class="flex flex-col items-center justify-center bg-gradient-to-b from-white to-blue-100 p-6 text-center rounded-xl shadow-lg hover:shadow-2xl transition">
                <h3 class="text-2xl font-semibold text-blue-800">Total Feedbacks</h3>
                <p class="text-5xl font-bold my-4 text-blue-900">
                    <?= fetchAdminDetails('feedback') ?>
                </p>
                <a href="admin_feedback.php" class="text-blue-700 font-medium underline hover:text-blue-900">See More</a>
            </div>

        </main>


    </div>
</body>

</html>