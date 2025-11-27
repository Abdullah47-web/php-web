<?php
session_start();

if (isset($_SESSION['user_id']) || !empty($_SESSION['user_id'])) {
    header("location: ../lib/home.php");
}

include '../../connection/connect_to_db.php';

$error = "";
if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['login'])) {
    $email = $_POST['useremail'];
    $password = $_POST['userpassword'];

    if (!empty($email) && !empty($password)) {
        $sql_fetch_user = "SELECT * FROM `client` WHERE c_email = '$email'";

        $result = mysqli_query($conn, $sql_fetch_user);

        if (mysqli_num_rows($result) == 1) {
            $row = mysqli_fetch_assoc($result);

            if (password_verify($password, $row['c_password'])) {

                // token
                $_SESSION['user_id'] = $row['c_id'];
                $_SESSION['user_name'] = $row['c_name'];

                header("location: ../lib/home.php");
            } else {
                $error = "Invalid credentials";
            }
        } else {
            $error = "User does not found";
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
    <title>Login</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

</head>

<body class="bg-gray-200 h-screen w-screen grid place-items-center">
    <form action="<?php $_SERVER['PHP_SELF'] ?>" method="post" class="bg-white p-4 w-[350px] grid gap-3 rounded">
        <h1 class="font-bold text-3xl text-center">Login</h1>
        <?= "<p class='font-semibold bg-red-100 text-red-600 text-center'>$error</p>" ?>
        <div class="grid">
            <label for="email" class="font-semibold">Email:</label>
            <input type="email" name="useremail" class="border border-gray-400 rounded p-2">
        </div>
        <div class="grid">
            <label for="password" class="font-semibold">Password:</label>
            <input type="password" name="userpassword" class="border border-gray-400 rounded p-2">
        </div>
        <div class="grid">
            <input type="submit" name="login" value="Login" class="bg-blue-600 p-2 mt-4 text-white font-semibold rounded cursor-pointer hover:bg-blue-400">
        </div>
        <p class="text-gray-700 text-center font-semibold">Don't have an account ? <a class="font-semibold text-blue-700" href="client_register.php">Register</a></p>
    </form>
</body>

</html>