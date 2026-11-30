<?php
// app/Views/admin/subscriptions.php
try {
    $stmt = $pdo->query("SELECT * FROM subscriptions ORDER BY id DESC");
    $subscribers = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (\PDOException $e) {
    $subscribers = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subscribers - Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-50 font-sans antialiased text-slate-800">
    <div class="flex h-screen overflow-hidden">
        
        <!-- Centralized Sidebar Include -->
        <?php include __DIR__ . '/layouts/sidebar.php'; ?>

        <main class="flex-1 overflow-y-auto p-8">
            <header class="flex justify-between items-center mb-8">
                <div>
                    <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Newsletter Subscribers</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Manage email subscriber list for marketing campaigns</p>
                </div>
            </header>

            <div class="bg-white rounded-xl shadow-xs border border-slate-200 overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                            <th class="py-3 px-4">ID</th>
                            <th class="py-3 px-4">Email Address</th>
                            <th class="py-3 px-4">Subscribed Date</th>
                            <th class="py-3 px-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                        <?php if (!empty($subscribers)): ?>
                            <?php foreach ($subscribers as $s): ?>
                                <tr class="hover:bg-slate-50/60 transition">
                                    <td class="py-3 px-4 font-mono text-xs text-slate-500">#<?php echo $s['id']; ?></td>
                                    <td class="py-3 px-4 font-medium text-slate-900"><?php echo htmlspecialchars($s['email']); ?></td>
                                    <td class="py-3 px-4 text-xs text-slate-500"><?php echo htmlspecialchars($s['subscribed_at']); ?></td>
                                    <td class="py-3 px-4 text-right">
                                        <a href="#" class="text-rose-600 hover:underline text-xs font-semibold">Remove</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="py-8 text-center text-slate-400">No subscribers registered yet.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>