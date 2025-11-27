<?php
session_start();

include '../../connection/connect_to_db.php';

if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    header('location: ../auth/admin_login.php');
}


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link
        href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css"
        rel="stylesheet" />
</head>

<body>
    <div class="h-screen w-screen grid grid-cols-[300px_1fr] ">

        <?php include '../../components/admin_aside.php' ?>

        <main class="bg-blue-100 min-h-screen p-6">
            <h1 class="text-3xl font-bold mb-6 text-center text-blue-900">Feedbacks</h1>

            <div class="overflow-x-auto">
                <table class="min-w-full bg-white shadow-md rounded-lg overflow-hidden">
                    <thead class="bg-blue-200 text-blue-900">
                        <tr>
                            <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Name</th>
                            <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Email</th>
                            <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Order Number</th>
                            <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Message</th>
                            <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Complaint At</th>
                            <th class="text-left py-3 px-4 uppercase font-semibold text-sm">Action</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-700">

                        <?php
                        $sql_fetch_feedbacks = "SELECT * FROM `feedback`";
                        $result = mysqli_query($conn, $sql_fetch_feedbacks);

                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo '<tr class="border-b hover:bg-blue-50 transition duration-200">
                                <td class="py-3 px-4">' . htmlspecialchars($row['name']) . '</td>
                                <td class="py-3 px-4">' . htmlspecialchars($row['email']) . '</td>
                                <td class="py-3 px-4">' . htmlspecialchars($row['order_number']) . '</td>
                                <td class="py-3 px-4">' . htmlspecialchars($row['message']) . '</td>
                                <td class="py-3 px-4">' . htmlspecialchars($row['sent_at']) . '</td>
                                <td class="py-3 px-4">
                                    <button class="bg-green-500 text-white px-3 py-1 rounded hover:bg-green-600 transition duration-200">
                                        Resolved
                                    </button>
                                </td>
                            </tr>';
                            }
                        } else {
                            echo '<tr><td colspan="6" class="py-4 px-4 text-center text-gray-500">No feedbacks found.</td></tr>';
                        }
                        ?>

                    </tbody>
                </table>
            </div>
        </main>


    </div>
</body>

</html>