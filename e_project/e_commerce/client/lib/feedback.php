<?php
session_start();

if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    header("location: ../auth/client_login.php");
}

include '../../connection/connect_to_db.php';

$user_id = $_SESSION['user_id'];

$error = "";
$success = "";
if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['feedback'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $order = $_POST['order'];
    $message = $_POST['message'];

    if (!empty($name) && !empty($email) && !empty($order) && !empty($message)) {
        $sql_feedback = "INSERT INTO `feedback` (name,email,order_number,message,client_id)
                        VALUES ('$name' , '$email' , '$order' , '$message' , '$user_id')";

        mysqli_query($conn, $sql_feedback);
        $success = "Your feedback has been submitted";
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
    <title>Document</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body  <body class="bg-gray-200">

    <?php include '../../components/client_navbar.php' ?>

    <div class="w-[85%] mx-auto">

        <form method="post" class="max-w-xl mx-auto flex w-full flex-col  rounded-lg bg-white p-4">
            <?= "<p class='font-semibold text-center bg-red-100 text-red-600'>$error</p>" ?>
            <?= "<p class='font-semibold text-center bg-green-100 text-green-600'>$success</p>" ?>
            <h1 class="p-2 text-4xl font-bold mb-6 bg-gradient-to-r from-blue-500 to-blue-700 text-transparent bg-clip-text">
                Feedback
            </h1>
            <p class="mb-5 leading-relaxed text-gray-600">If you had any issues or you liked our product, please share
                with us!
            </p>
            <div class="mb-4">
                <label for="name" class="text-sm leading-7 text-gray-600">Name</label>
                <input type="text" id="name" name="name" class="w-full rounded border border-gray-300 bg-white py-1 px-3 text-base leading-8 text-gray-700 outline-none transition-colors duration-200 ease-in-out focus:border-blue-500 focus:ring-2 focus:ring-blue-200" />
            </div>
            <div class="mb-4">
                <label for="email" class="text-sm leading-7 text-gray-600">Email</label>
                <input type="email" id="email" name="email" class="w-full rounded border border-gray-300 bg-white py-1 px-3 text-base leading-8 text-gray-700 outline-none transition-colors duration-200 ease-in-out focus:border-blue-500 focus:ring-2 focus:ring-blue-200" />
            </div>
            <div class="mb-4">
                <label for="order" class="text-sm leading-7 text-gray-600">Order Number</label>
                <input type="number" id="order" name="order" class="w-full rounded border border-gray-300 bg-white py-1 px-3 text-base leading-8 text-gray-700 outline-none transition-colors duration-200 ease-in-out focus:border-blue-500 focus:ring-2 focus:ring-blue-200" />
            </div>
            <div class="mb-4">
                <label for="message" class="text-sm leading-7 text-gray-600">Message</label>
                <textarea id="message" name="message" class="h-32 w-full resize-none rounded border border-gray-300 bg-white py-1 px-3 text-base leading-6 text-gray-700 outline-none transition-colors duration-200 ease-in-out focus:border-blue-500 focus:ring-2 focus:ring-blue-200"></textarea>
            </div>
            <button type="submit" name="feedback" class="rounded border-0 bg-blue-500 py-2 px-6 text-lg text-white hover:bg-blue-600 focus:outline-none">Send</button>
            <p class="mt-3 text-xs text-gray-500">Feel free to connect with us on social media platforms.</p>
        </form>
    </div>

    

</body>

</html>