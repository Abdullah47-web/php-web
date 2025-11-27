<?php
session_start();
include '../../connection/connect_to_db.php';

if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    header('location: ../auth/admin_login.php');
    exit;
}

$success = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'], $_POST['status'])) {
    $order_id   = (int) $_POST['order_id'];
    $new_status = trim($_POST['status']);
    $allowed    = ['pending', 'shipped', 'delivered'];

    if (!in_array($new_status, $allowed, true)) {
        $error = 'Invalid status.';
    } else {
        $stmt = mysqli_prepare($conn, "UPDATE orders SET status = ? WHERE order_id = ?");
        mysqli_stmt_bind_param($stmt, "si", $new_status, $order_id);
        if (mysqli_stmt_execute($stmt)) {
            if (mysqli_stmt_affected_rows($stmt) >= 0) {
                $success = "Order #{$order_id} updated to '{$new_status}'.";
            }
        } else {
            $error = "Update failed: " . mysqli_error($conn);
        }
        mysqli_stmt_close($stmt);
    }
}

$orders_sql = "
    SELECT o.order_id, o.user_id, o.total_amount, o.status, o.order_date,
           c.c_name, c.c_email
    FROM orders o
    JOIN client c ON o.user_id = c.c_id
    ORDER BY o.order_date DESC, o.order_id DESC
";
$orders_rs = mysqli_query($conn, $orders_sql);

$item_stmt = mysqli_prepare(
    $conn,
    "SELECT oi.quantity, oi.price_at_order, p.p_title, p.p_image
     FROM order_items oi
     JOIN products p ON oi.product_id = p.p_id
     WHERE oi.order_id = ?"
);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Manage Orders</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-gradient-to-br from-blue-50 to-white min-h-screen">
    <div class="h-screen w-screen grid grid-cols-[300px_1fr]">
        <?php include '../../components/admin_aside.php'; ?>

        <main class="bg-blue-100 min-h-screen p-6 overflow-y-auto">
            <div class="w-[95%] max-w-6xl mx-auto">
                <h1 class="p-2 text-4xl font-bold mb-6 bg-gradient-to-r from-blue-500 to-blue-700 text-transparent bg-clip-text">
                    Manage Orders
                </h1>

                <?php if ($success): ?>
                    <div class="mb-4 p-3 rounded-lg bg-green-100 text-green-700 shadow"><?= htmlspecialchars($success) ?></div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="mb-4 p-3 rounded-lg bg-red-100 text-red-700 shadow"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <?php if ($orders_rs && mysqli_num_rows($orders_rs) > 0): ?>
                    <?php while ($o = mysqli_fetch_assoc($orders_rs)): ?>
                        <?php
                        $oid   = (int)$o['order_id'];
                        $date  = $o['order_date'];
                        $total = (int)$o['total_amount'];
                        $stat  = $o['status'];
                        $cname = $o['c_name'];
                        $cemail = $o['c_email'];

                        mysqli_stmt_bind_param($item_stmt, "i", $oid);
                        mysqli_stmt_execute($item_stmt);
                        $items_rs = mysqli_stmt_get_result($item_stmt);

                        $preview_image = null;
                        $items = [];
                        if ($items_rs) {
                            while ($it = mysqli_fetch_assoc($items_rs)) {
                                $items[] = $it;
                                if ($preview_image === null && !empty($it['p_image'])) {
                                    $preview_image = $it['p_image'];
                                }
                            }
                        }
                        ?>
                        <div class="bg-white rounded-xl shadow-lg mb-6 overflow-hidden p-6 border border-blue-100 hover:shadow-2xl transition-shadow duration-300">
                            <div class="flex flex-col md:flex-row gap-6">
                                <div class="flex-shrink-0">
                                    <?php if ($preview_image): ?>
                                        <img class="w-[120px] h-[120px] object-cover rounded-lg border border-gray-200 shadow-sm"
                                            src="../../uploads/<?= htmlspecialchars($preview_image) ?>"
                                            alt="Preview">
                                    <?php else: ?>
                                        <div class="w-[120px] h-[120px] rounded-lg border border-dashed border-blue-300 bg-blue-50 grid place-items-center text-blue-600">
                                            <span class="text-sm">No image</span>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="flex-grow">
                                    <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-2 mb-3">
                                        <div>
                                            <h2 class="text-xl font-bold text-gray-800">Order #<?= $oid ?></h2>
                                            <p class="text-sm text-gray-500">
                                                <strong>Date:</strong>
                                                <?= htmlspecialchars($date) ?>
                                            </p>
                                            <p class="text-sm text-gray-500">
                                                <strong>Total:</strong>
                                                <span class="text-blue-600 font-semibold"><?= number_format($total) ?> PKR</span>
                                            </p>
                                        </div>
                                        <div class="text-sm">
                                            <p class="text-gray-600"><strong>Customer:</strong> <?= htmlspecialchars($cname) ?></p>
                                            <p class="text-gray-600"><strong>Email:</strong> <?= htmlspecialchars($cemail) ?></p>
                                            <span class="inline-block mt-2 px-3 py-1 rounded-full text-white text-xs
                                                <?= $stat === 'pending' ? 'bg-yellow-500' : ($stat === 'shipped' ? 'bg-blue-500' : 'bg-green-600') ?>">
                                                <?= htmlspecialchars($stat) ?>
                                            </span>
                                        </div>
                                    </div>

                                    <div class="border-t border-gray-200 pt-3 mb-4">
                                        <h3 class="text-gray-700 font-semibold mb-2">Items:</h3>
                                        <?php if (!empty($items)): ?>
                                            <ul class="space-y-1 text-sm text-gray-700 list-disc list-inside">
                                                <?php foreach ($items as $it): ?>
                                                    <li>
                                                        <span class="font-medium text-gray-800"><?= htmlspecialchars($it['p_title']) ?></span>
                                                        <span class="text-gray-500">— Qty: <?= (int)$it['quantity'] ?></span>
                                                        <span class="text-blue-600 font-medium">— <?= number_format((int)$it['price_at_order']) ?> PKR</span>
                                                    </li>
                                                <?php endforeach; ?>
                                            </ul>
                                        <?php else: ?>
                                            <p class="text-sm text-gray-500">No items found.</p>
                                        <?php endif; ?>
                                    </div>

                                    <form method="POST" class="flex flex-col sm:flex-row items-center gap-3">
                                        <input type="hidden" name="order_id" value="<?= $oid ?>">
                                        <select name="status"
                                            class="border border-gray-300 rounded-lg p-2 w-full sm:w-auto focus:ring-2 focus:ring-blue-400 focus:border-blue-400">
                                            <option value="pending" <?= $stat === 'pending'   ? 'selected' : '' ?>>Pending</option>
                                            <option value="shipped" <?= $stat === 'shipped'   ? 'selected' : '' ?>>Shipped</option>
                                            <option value="delivered" <?= $stat === 'delivered' ? 'selected' : '' ?>>Delivered</option>
                                        </select>
                                        <button type="submit"
                                            class="bg-gradient-to-r from-blue-500 to-blue-700 text-white px-4 py-2 rounded-lg shadow-md hover:shadow-lg hover:scale-105 transition">
                                            Update Status
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p class="text-gray-500 text-lg text-center bg-white rounded-lg p-6 shadow-md">
                        No orders found.
                    </p>
                <?php endif; ?>

                <?php
                if ($item_stmt) {
                    mysqli_stmt_close($item_stmt);
                }
                mysqli_close($conn);
                ?>
            </div>
        </main>
    </div>
</body>

</html>