<?php
// app/Views/admin/orders.php
try {
    $stmt = $pdo->query("SELECT * FROM orders ORDER BY id DESC");
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (\PDOException $e) {
    $orders = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders - Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-50 font-sans antialiased text-slate-800">
    <div class="flex h-screen overflow-hidden">
        
        <!-- Centralized Sidebar Include -->
        <?php include __DIR__ . '/layouts/sidebar.php'; ?>

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto p-8">
            <header class="flex justify-between items-center mb-8">
                <div>
                    <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Orders & Fulfillment</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Monitor customer transactions and shipping statuses</p>
                </div>
            </header>

            <div class="bg-white rounded-xl shadow-xs border border-slate-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                                <th class="py-3 px-4">Order ID</th>
                                <th class="py-3 px-4">Customer Name</th>
                                <th class="py-3 px-4">Email</th>
                                <th class="py-3 px-4">Total Amount</th>
                                <th class="py-3 px-4">Payment</th>
                                <th class="py-3 px-4">Fulfillment</th>
                                <th class="py-3 px-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                            <?php if (!empty($orders)): ?>
                                <?php foreach ($orders as $o): ?>
                                    <tr class="hover:bg-slate-50/60 transition">
                                        <td class="py-3 px-4 font-mono font-bold text-slate-900">#<?php echo htmlspecialchars($o['order_number']); ?></td>
                                        <td class="py-3 px-4 font-medium text-slate-900"><?php echo htmlspecialchars($o['customer_name']); ?></td>
                                        <td class="py-3 px-4 text-slate-500"><?php echo htmlspecialchars($o['customer_email']); ?></td>
                                        <td class="py-3 px-4 font-semibold text-slate-900">$<?php echo number_format($o['total_amount'], 2); ?></td>
                                        <td class="py-3 px-4">
                                            <span class="px-2.5 py-1 text-xs font-semibold bg-amber-50 text-amber-700 rounded-full"><?php echo htmlspecialchars($o['payment_status']); ?></span>
                                        </td>
                                        <td class="py-3 px-4">
                                            <span class="px-2.5 py-1 text-xs font-semibold bg-blue-50 text-blue-700 rounded-full"><?php echo htmlspecialchars($o['fulfillment_status']); ?></span>
                                        </td>
                                        <td class="py-3 px-4 text-right">
                                            <a href="#" class="text-blue-600 hover:underline text-xs font-semibold">View</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="py-8 text-center text-slate-400">No orders placed yet.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>