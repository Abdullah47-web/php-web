<?php

if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['logout'])) {
    session_reset();
    session_unset();
    session_destroy();

    header("location: ../auth/admin_login.php");
}

?>

<head>
    <link
        href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css"
        rel="stylesheet" />
</head>

<aside class="bg-gradient-to-b from-blue-400 to-blue-600 text-white min-h-screen p-6 shadow-lg">
    <div class="flex items-center gap-3 border-b border-blue-200 pb-4">
        <h1 class="text-2xl font-bold">Hello Admin 👋</h1>
    </div>

    <nav class="mt-8">
        <ul class="space-y-1">
            <li>
                <a href="dashboard.php" class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-white hover:text-blue-600 transition">
                    <i class="ri-home-line"></i> <span class="font-medium text-lg">Dashboard</span>
                </a>
            </li>
            <li>
                <a href="addproduct.php" class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-white hover:text-blue-600 transition">
                    <i class="ri-add-large-line"></i> <span class="font-medium text-lg">Add Product</span>
                </a>
            </li>
            <li>
                <a href="admin_products.php" class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-white hover:text-blue-600 transition">
                    <i class="ri-box-3-line"></i> <span class="font-medium text-lg">Products</span>
                </a>
            </li>
            <li>
                <a href="admin_orders.php" class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-white hover:text-blue-600 transition">
                    <i class="ri-shopping-cart-line"></i> <span class="font-medium text-lg">Orders</span>
                </a>
            </li>
            <li>
                <a href="admin_feedback.php" class="flex items-center gap-3 px-4 py-2 rounded-lg hover:bg-white hover:text-blue-600 transition">
                    <i class="ri-feedback-line"></i> <span class="font-medium text-lg">Feedbacks</span>
                </a>
            </li>
            <li>
                <form method="post" class="mt-4">
                    <button type="submit" name="logout" class="flex items-center gap-3 px-4 py-2 w-full rounded-lg hover:bg-white hover:text-red-600 bg-red-400 text-white transition">
                        <i class="ri-alarm-warning-line"></i> <span class="font-medium text-lg">Logout</span>
                    </button>
                </form>
            </li>
        </ul>
    </nav>
</aside>