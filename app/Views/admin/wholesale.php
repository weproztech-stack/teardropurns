<?php
// app/Views/admin/wholesale.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>B2B Wholesale Hub - Teardrop Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-[#f8fafc] text-slate-800 antialiased">
    <div class="flex h-screen overflow-hidden">
        
        <!-- Centralized Sidebar Include -->
        <?php include __DIR__ . '/layouts/sidebar.php'; ?>

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto p-8 lg:p-10">
            <header class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8 pb-6 border-b border-slate-200">
                <div>
                    <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight">B2B Wholesale Hub</h2>
                    <p class="text-xs text-slate-500 font-medium mt-1">Manage registered wholesale buyers, company credentials, and bulk purchase inquiries.</p>
                </div>
                <div class="flex items-center gap-3">
                    <span class="bg-blue-50 text-blue-700 border border-blue-200 px-4 py-2 rounded-xl text-xs font-bold shadow-2xs">
                        Registered B2B Users: <?php echo count($wholesaleUsers ?? []); ?>
                    </span>
                    <span class="bg-emerald-50 text-emerald-700 border border-emerald-200 px-4 py-2 rounded-xl text-xs font-bold shadow-2xs">
                        Total Inquiries: <?php echo count($wholesaleOrders ?? []); ?>
                    </span>
                </div>
            </header>

            <!-- Section 1: Registered B2B Wholesale Users -->
            <div class="mb-10">
                <h3 class="text-base font-extrabold text-slate-900 mb-4 flex items-center gap-2">👥 Registered B2B Wholesale Accounts</h3>
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-500 uppercase tracking-wider">
                                    <th class="py-3.5 px-5">Company Name</th>
                                    <th class="py-3.5 px-5">Contact Person</th>
                                    <th class="py-3.5 px-5">Email Address</th>
                                    <th class="py-3.5 px-5">Phone Number</th>
                                    <th class="py-3.5 px-5">Registered On</th>
                                    <th class="py-3.5 px-5 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-xs text-slate-700">
                                <?php if (!empty($wholesaleUsers)): ?>
                                    <?php foreach ($wholesaleUsers as $u): ?>
                                        <tr class="hover:bg-slate-50/80 transition">
                                            <td class="py-3.5 px-5 font-bold text-slate-900"><?php echo htmlspecialchars($u['company_name'] ?? 'N/A'); ?></td>
                                            <td class="py-3.5 px-5 font-medium text-slate-800"><?php echo htmlspecialchars($u['name'] ?? $u['buyer_name'] ?? 'N/A'); ?></td>
                                            <td class="py-3.5 px-5 text-blue-600 font-medium"><?php echo htmlspecialchars($u['email'] ?? ''); ?></td>
                                            <td class="py-3.5 px-5 text-slate-500"><?php echo htmlspecialchars($u['phone'] ?? 'N/A'); ?></td>
                                            <td class="py-3.5 px-5 text-slate-400"><?php echo htmlspecialchars($u['created_at'] ?? 'Recently'); ?></td>
                                            <td class="py-3.5 px-5 text-right space-x-2">
                                                <a href="mailto:<?php echo htmlspecialchars($u['email']); ?>" class="bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white px-3 py-1.5 rounded-lg font-semibold transition">Email User</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="py-12 text-center text-slate-400 text-sm">
                                            No registered wholesale users found in database yet.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Section 2: Wholesale Inquiries & Orders -->
            <div>
                <h3 class="text-base font-extrabold text-slate-900 mb-4 flex items-center gap-2">📦 Bulk Purchase Inquiries & Orders</h3>
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-500 uppercase tracking-wider">
                                    <th class="py-3.5 px-5">Company / Buyer</th>
                                    <th class="py-3.5 px-5">Contact Email / Phone</th>
                                    <th class="py-3.5 px-5">Requested Items & Requirements</th>
                                    <th class="py-3.5 px-5">Status</th>
                                    <th class="py-3.5 px-5 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-xs text-slate-700">
                                <?php if (!empty($wholesaleOrders)): ?>
                                    <?php foreach ($wholesaleOrders as $wo): ?>
                                        <tr class="hover:bg-slate-50/80 transition">
                                            <td class="py-3.5 px-5 font-bold text-slate-900">
                                                <?php echo htmlspecialchars($wo['company_name'] ?? 'N/A'); ?>
                                                <div class="text-[11px] text-slate-400 font-normal"><?php echo htmlspecialchars($wo['buyer_name'] ?? ''); ?></div>
                                            </td>
                                            <td class="py-3.5 px-5">
                                                <div class="font-medium text-slate-900"><?php echo htmlspecialchars($wo['email'] ?? ''); ?></div>
                                                <div class="text-slate-400 text-[11px]"><?php echo htmlspecialchars($wo['phone'] ?? ''); ?></div>
                                            </td>
                                            <td class="py-3.5 px-5 max-w-xs truncate">
                                                <?php echo htmlspecialchars($wo['requirements'] ?? 'Standard catalog bulk inquiry'); ?>
                                            </td>
                                            <td class="py-3.5 px-5">
                                                <span class="px-2.5 py-1 font-bold text-[11px] bg-amber-50 text-amber-700 rounded-full">
                                                    <?php echo htmlspecialchars($wo['status'] ?? 'Pending Review'); ?>
                                                </span>
                                            </td>
                                            <td class="py-3.5 px-5 text-right space-x-2">
                                                <a href="mailto:<?php echo htmlspecialchars($wo['email']); ?>" class="bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white px-3 py-1.5 rounded-lg font-semibold transition">Contact Buyer</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="py-12 text-center text-slate-400 text-sm">
                                            No wholesale inquiries or bulk orders submitted yet.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>