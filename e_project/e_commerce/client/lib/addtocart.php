<?php
session_start();

if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    header("location: ../auth/client_login.php");
}

include '../../connection/connect_to_db.php';

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['deletecart'])) {
    $deleted_cart_id =  $_POST['delete_cart_id'];

    $sql_delete_cart_item = "DELETE FROM `addtocart` WHERE cart_id = '$deleted_cart_id'";

    mysqli_query($conn, $sql_delete_cart_item);
}

$error = "";
if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['order'])) {
    // get details of addtocart 

    $sql_add_to_cart_details = "SELECT * FROM `addtocart` INNER JOIN `products` ON addtocart.product_id = products.p_id WHERE user_id = '$user_id'";

    $result = mysqli_query($conn, $sql_add_to_cart_details);

    $cart_items = [];
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $product_id = $row['product_id'];
            $product_price = $row['p_price'];
            $quantity = 1;

            $total_amount = $product_price * $quantity;

            $cart_items[] = [
                "product_id" => $product_id,
                "quantity" => $quantity,
                "price" => $product_price
            ];
        }

        // insert into order table 

        $sql_order = "INSERT INTO `orders` (user_id,total_amount) VALUES ('$user_id','$total_amount')";

        if (mysqli_query($conn, $sql_order)) {
            $order_id = mysqli_insert_id($conn);

            // insert order_items 

            foreach ($cart_items as $item) {
                $product_id_of_each_items = $item['product_id'];
                $product_quantity_of_each_items = $item['quantity'];
                $price_of_each_items = $item['price'];

                $sql_order_items = "INSERT INTO `order_items` (order_id,product_id,quantity,price_at_order)
                                    VALUES ('$order_id','$product_id_of_each_items','$product_quantity_of_each_items','$price_of_each_items')";

                mysqli_query($conn, $sql_order_items);
            }

            $sql_delete_addtocart = "DELETE FROM `addtocart` WHERE user_id = '$user_id'";
            mysqli_query($conn, $sql_delete_addtocart);

            // redirect to order page

            header("location: order.php");
        }
    } else {
        $error = "No item found in add to cart.";
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body  <body class="bg-gray-200">

    <?php include '../../components/client_navbar.php' ?>
    <div class="w-[85%] mx-auto my-6">

        <h1 class="p-2 text-4xl font-bold text-gray-800 mb-8 text-center bg-gradient-to-r from-blue-500 to-blue-700 text-transparent bg-clip-text">
            My Add To cart
        </h1>

        <!--===================================  add to cart card =================================== -->

        <?php

        $sql_add_to_cart_fetch = "SELECT * FROM `addtocart` INNER JOIN `products` ON addtocart.product_id = products.p_id WHERE user_id = '$user_id'";

        $result = mysqli_query($conn, $sql_add_to_cart_fetch);

        if (mysqli_num_rows($result) > 0) {

            while ($row = mysqli_fetch_assoc($result)) {
                echo '<div class="rounded-3xl border-2 border-gray-200 p-4 lg:p-8 grid grid-cols-12 mb-8 max-lg:max-w-lg max-lg:mx-auto gap-y-4 shadow-lg ">
                        <div class="col-span-12 lg:col-span-2 img box">
                            <img src="../../uploads/' . $row['p_image'] . '" alt="image" class="max-lg:w-full lg:w-[180px] rounded-lg object-cover">
                        </div>
                        <div class="col-span-12 lg:col-span-10 detail w-full lg:pl-3">
                            <div class="flex items-center justify-between w-full mb-4">
                                <h5 class="font-manrope font-bold text-2xl leading-9 text-gray-900">' . $row['p_title'] . '</h5>
                                <form method="post">
                                <input type="hidden" name="delete_cart_id" value="' . $row['cart_id'] . '" />
                                <button type="submit" name="deletecart" class="rounded-full group flex items-center justify-center focus-within:outline-red-500 cursor-pointer">
                                    <svg width="34" height="34" viewBox="0 0 34 34" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <circle class="fill-red-50 transition-all duration-500 group-hover:fill-red-400"
                                            cx="17" cy="17" r="17" fill="" />
                                        <path class="stroke-red-500 transition-all duration-500 group-hover:stroke-white"
                                            d="M14.1673 13.5997V12.5923C14.1673 11.8968 14.7311 11.333 15.4266 11.333H18.5747C19.2702 11.333 19.834 11.8968 19.834 12.5923V13.5997M19.834 13.5997C19.834 13.5997 14.6534 13.5997 11.334 13.5997C6.90804 13.5998 27.0933 13.5998 22.6673 13.5997C21.5608 13.5997 19.834 13.5997 19.834 13.5997ZM12.4673 13.5997H21.534V18.8886C21.534 20.6695 21.534 21.5599 20.9807 22.1131C20.4275 22.6664 19.5371 22.6664 17.7562 22.6664H16.2451C14.4642 22.6664 13.5738 22.6664 13.0206 22.1131C12.4673 21.5599 12.4673 20.6695 12.4673 18.8886V13.5997Z"
                                            stroke="#EF4444" stroke-width="1.6" stroke-linecap="round" />
                                    </svg>
                                </button>
                                </form>
                            </div>
                            <p class="font-normal text-base leading-7 text-gray-500 mb-6">
                                ' . $row['p_description'] . '    
                            <a href="javascript:;"
                                    class="text-blue-600">More....</a>
                            </p>
                            <div class="flex justify-between items-center">
                                <h6 class="text-blue-600 font-manrope font-bold text-2xl leading-9 text-right">' . $row['p_price'] . ' PKR</h6>
                            </div>
                        </div>
                    </div>';
            }
        } else {
            echo "<p class='font-semibold'>No item added.</p>";
        }


        ?>

        <!--===================================  checkout section =================================== -->

        <div class="flex flex-col md:flex-row items-center md:items-center justify-between lg:px-6 pb-6 border-b border-gray-200 max-lg:max-w-lg max-lg:mx-auto">
            <h5 class="text-gray-900 font-manrope font-semibold text-2xl leading-9 w-full max-md:text-center max-md:mb-4">Subtotal</h5>

            <div class="flex items-center justify-between gap-5 ">

                <h6 class="font-manrope font-bold text-2xl lead-10 text-blue-600">
                    <?php

                    $sql_total_add_to_cart = "SELECT SUM(products.p_price) AS total_price FROM `addtocart`
                                              INNER JOIN `products` ON addtocart.product_id = products.p_id
                                              WHERE addtocart.user_id = '$user_id'";

                    $result = mysqli_query($conn, $sql_total_add_to_cart);
                    if (mysqli_num_rows($result) > 0) {
                        $total = mysqli_fetch_assoc($result);
                        echo $total['total_price'] . "PKR";
                    }
                    ?>

                </h6>

            </div>
        </div>
        <div class="max-lg:max-w-lg max-lg:mx-auto">
            <p class="font-normal text-base leading-7 text-gray-500 text-center mb-5 mt-6">Shipping taxes, and discounts
                calculated
                at checkout</p>
            <form method="post">
                <button
                    title="No add to cart items..."
                    type="submit"
                    name="order"
                    <?php
                    $sql_add_to_cart_fetch_check = "SELECT * FROM `addtocart` 
                    INNER JOIN `products` 
                    ON addtocart.product_id = products.p_id 
                    WHERE user_id = '$user_id'";

                    $total_items = mysqli_query($conn, $sql_add_to_cart_fetch_check);

                    if (mysqli_num_rows($total_items) == 0) {
                        echo 'disabled';
                    }
                    ?>
                    class="disabled:opacity-50 disabled:cursor-not-allowed  rounded-full py-4 px-6 bg-blue-600 text-white font-semibold text-lg w-full text-center transition-all duration-500 hover:bg-blue-700">
                    Checkout
                </button>

            </form>

        </div>
        </section>

    </div>

</body>

</html>