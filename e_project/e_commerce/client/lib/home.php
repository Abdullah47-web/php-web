<?php
session_start();

if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    header("location: ../auth/client_login.php");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home page</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body <body class="bg-gray-200">


    <?php include '../../components/client_navbar.php' ?>


    <form class="max-w-md mx-auto mt-10" method="post">
        <label for="default-search" class="mb-2 text-sm font-medium text-gray-900 sr-only">Search</label>
        <div class="relative">
            <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z" />
                </svg>
            </div>
            <input type="search" id="default-search" name="search" class="block w-full p-4 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500" placeholder=" Search Products..." />
            <button type="submit" name="searchbtn" class="text-white absolute end-2.5 bottom-2.5 bg-green-800 hover:bg-green-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-4 py-2">Search</button>
        </div>
    </form>


    <div class="grid grid-cols-4 gap-5 w-[90%] mx-auto my-10">

        <?php

        include '../../connection/connect_to_db.php';

        $search_term = "";

        if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['searchbtn'])) {
            $search_term = $_POST['search'];
        }

        if (empty($search_term)) {
            $sql_product_fetch = "SELECT * FROM `products`";
        } else {
            $sql_product_fetch = "SELECT * FROM `products` WHERE p_title LIKE '%$search_term%'";
        }

        $result = mysqli_query($conn, $sql_product_fetch);

        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo ' <div class="bg-white border border-gray-200 rounded-lg shadow-lg ">
                            <a href="#">
                                <img class="p-8 h-[300px] obje rounded-t-lg" src="../../uploads/' . $row['p_image'] . '" alt="product image" />
                            </a>
                            <div class="px-5 pb-5">
                                <a href="#">
                                    <h5 class="text-xl font-semibold tracking-tight text-gray-900 line-clamp-2">' . $row['p_title'] . '</h5>
                                </a>
                                <div class="flex items-center mt-2.5 mb-5">
                                    <p class="font-semibold text-sm">Quantity:</p>
                                    <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded-sm ms-3">' . $row['quantity'] . '</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-2xl font-bold text-gray-900">' . $row['p_price'] . 'PKR</span>
                                    <a href="product_details.php?product_id=' . $row['p_id'] . '" class="text-white bg-green-800 hover:bg-green-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">View More</a>
                                </div>
                            </div>
                        </div>';
            }
        } else {
            echo "<p class='font-semibold text-2xl'>No item found</p>";
        }

        ?>


    </div>

</body>

</html>