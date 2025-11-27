<?php

include '../../connection/connect_to_db.php';

$error = "";
$success = "";
if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['register'])) {
    $name = $_POST['username'];
    $email = $_POST['useremail'];
    $city = $_POST['usercity'] ?? '';
    $address = $_POST['useraddress'] ?? '';
    $phone = $_POST['userphone'] ?? '';
    $paymentMethod = $_POST['usermethod'] ?? '';
    $password = $_POST['userpassword'];
    $cpassword = $_POST['usercpassword'];

    if (!empty($name) && !empty($email) && !empty($city) && !empty($address) && !empty($phone) && !empty($paymentMethod) && !empty($password) && !empty($cpassword)) {

        if ($password == $cpassword) {

            $hash_password = password_hash($password, PASSWORD_DEFAULT);

            $sql_register_query = "INSERT INTO `client` 
                (c_name, c_email, c_city, c_address, c_phone, c_payment_method, c_password) 
                VALUES 
                ('$name','$email','$city','$address','$phone','$paymentMethod','$hash_password')";

            try {
                mysqli_query($conn, $sql_register_query);
                $success = "Account registered successfully";
            } catch (mysqli_sql_exception $e) {
                $error = "Database error: " . $e->getMessage();
            }
        } else {
            $error = "Password does not match";
        }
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
    <title>Register</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

</head>

<body class="bg-gray-200 h-screen w-screen grid place-items-center">
    <form action="<?php $_SERVER['PHP_SELF'] ?>" method="post" class="w-[600px] bg-white p-4 grid gap-3 rounded">
        <h1 class="font-bold text-3xl text-center">Register</h1>
        <?= "<p class='font-semibold bg-red-100 text-red-600 text-center'>$error</p>" ?>
        <?= "<p class='font-semibold bg-green-100 text-blue-600 text-center'>$success</p>" ?>
        <div class="grid lg:grid-cols-2  md:grid-cols-1 gap-4">
            <div class="grid ">
                <label for="name" class="font-semibold">Name:</label>
                <input type="text" name="username" class="border border-gray-400 rounded p-2">
            </div>
            <div class="grid">
                <label for="email" class="font-semibold">Email:</label>
                <input type="email" name="useremail" class="border border-gray-400 rounded p-2">
            </div>
        </div>
        <div class="grid lg:grid-cols-2  md:grid-cols-1 gap-4">
            <div class="grid">
                <label for="phone" class="font-semibold">Phone:</label>
                <input type="phone" name="userphone" class="border border-gray-400 rounded p-2">
            </div>
            <div class="grid">
                <label for="city" class="font-semibold">City:</label>
                <select name="usercity" class="border border-gray-400 rounded p-2">
                    <option selected disabled>Select city</option>
                    <option value="karachi">karachi</option>
                    <option value="lahore">lahore</option>
                    <option value="islamabad">islamabad</option>
                    <option value="multan">multan</option>
                    <option value="quetta">quetta</option>
                </select>
            </div>
        </div>

        <div class="grid">
            <label for="address" class="font-semibold">Address:</label>
            <textarea name="useraddress" class="border border-gray-400 rounded p-2"></textarea>
        </div>

        <div class="grid">
            <label for="usermethod" class="font-semibold">Payment Method:</label>
            <select name="usermethod" class="border border-gray-400 rounded p-2">
                <option selected disabled>Select Payment Method</option>
                <option value="COD">Cash On Delivery</option>
                <option value="card">Card/Payment </option>
            </select>
        </div>
        <div class="grid">
            <label for="password" class="font-semibold">Password:</label>
            <input type="password" name="userpassword" class="border border-gray-400 rounded p-2">
        </div>

        <div class="grid">
            <label for="cpassword" class="font-semibold">Confirm Password:</label>
            <input type="password" name="usercpassword" class="border border-gray-400 rounded p-2">
        </div>
        <div class="grid">
            <input type="submit" name="register" value="Register" class="bg-blue-600 p-2 mt-4 text-white font-semibold rounded cursor-pointer hover:bg-blue-400">
        </div>
        <p class="text-gray-700 text-center font-semibold">Already have an account ? <a class="font-semibold text-blue-700" href="client_login.php">Login</a></p>
    </form>
</body>

</html>