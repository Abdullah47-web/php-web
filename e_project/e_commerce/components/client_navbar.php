<?php

$user_name = $_SESSION['user_name'];

if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['logout'])) {
    session_reset();
    session_unset();
    session_destroy();

    header("location: ../auth/client_login.php");
}

?>



<nav class="bg-gray-500 border-gray-700 shadow-lg">
    <div class="max-w-screen-xl flex flex-wrap items-center justify-between mx-auto p-4">

        <!-- Logo and Brand -->
        <a href="home.php" class="flex items-center space-x-3 rtl:space-x-reverse">
            <img src="https://static.vecteezy.com/system/resources/thumbnails/055/613/131/small/swoosh-underline-hand-drawn-element-swish-swirl-brushstroke-calligraphic-elegant-divider-curve-paint-tail-flourish-and-swoop-design-png.png"
                class="w-[72px] h-auto" alt="Logo">
            <span class="self-center text-2xl font-semibold whitespace-nowrap text-white">SIGNATURE & CO.</span>
        </a>

        <!-- Right side: Greeting and Logout -->
        <div class="flex md:order-2 space-x-3 md:space-x-0 rtl:space-x-reverse gap-2 items-center">
            <p class="font-semibold capitalize text-white">👋 hi <?= $user_name ?></p>
            <form method="post">
                <button type="submit" name="logout"
                    class="text-white bg-green-700 hover:bg-green-600 focus:ring-4 focus:outline-none focus:ring-green-300 font-medium rounded-lg text-sm px-4 py-2">
                    Logout
                </button>
            </form>

            <!-- Mobile Toggle Button -->
            <button data-collapse-toggle="navbar-cta" type="button"
                class="inline-flex items-center p-2 w-10 h-10 justify-center text-sm text-gray-300 rounded-lg md:hidden hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-600"
                aria-controls="navbar-cta" aria-expanded="false">
                <span class="sr-only">Open main menu</span>
                <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 17 14">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M1 1h15M1 7h15M1 13h15" />
                </svg>
            </button>
        </div>

        <!-- Navbar Links -->
        <div class="items-center justify-between hidden w-full md:flex md:w-auto md:order-1" id="navbar-cta">
            <ul
                class="flex flex-col md:flex-row md:space-x-8 font-medium p-4 md:p-0 mt-4 md:mt-0 border border-gray-700 rounded-lg md:border-0">

                <li>
                    <a href="home.php"
                        class="block py-2 px-3 rounded-sm text-white bg-blue-700 md:bg-transparent md:text-blue-400 md:hover:text-white"
                        aria-current="page">Home</a>
                </li>
                <li>
                    <a href="addtocart.php"
                        class="block py-2 px-3 text-white rounded-sm hover:bg-gray-700 md:hover:bg-transparent md:hover:text-blue-400">Add
                        to cart</a>
                </li>
                <li>
                    <a href="order.php"
                        class="block py-2 px-3 text-white rounded-sm hover:bg-gray-700 md:hover:bg-transparent md:hover:text-blue-400">Orders</a>
                </li>
                <li>
                    <a href="feedback.php"
                        class="block py-2 px-3 text-white rounded-sm hover:bg-gray-700 md:hover:bg-transparent md:hover:text-blue-400">Feedback</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
