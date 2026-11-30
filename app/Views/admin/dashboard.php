<?php
// app/Views/admin/dashboard.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Executive Command Center - Teardrop Urns</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#f8fafc] text-slate-800 antialiased selection:bg-blue-600 selection:text-white">
    <div class="flex h-screen overflow-hidden">
        
        <!-- Centralized Sidebar Include -->
        <?php include __DIR__ . '/layouts/sidebar.php'; ?>

        <!-- Main Content Area -->
        <main class="flex-1 overflow-y-auto bg-[#f8fafc] p-8 lg:p-10">
            <!-- Top Header -->
            <header class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8 pb-6 border-b border-slate-200">
                <div>
                    <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight">Dashboard Overview</h2>
                    <p class="text-xs text-slate-500 font-medium mt-1">Here is what's happening in your e-commerce store today.</p>
                </div>
                <div class="flex items-center gap-3">
                    <div class="bg-white px-4 py-2 rounded-xl border border-slate-200/80 shadow-2xs flex items-center gap-2.5">
                        <span class="relative flex h-2.5 w-2.5">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500"></span>
                        </span>
                        <span class="text-xs font-bold text-slate-700">System Online</span>
                    </div>
                    <a href="/admin/products" class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold px-4.5 py-2.5 rounded-xl transition shadow-md shadow-blue-600/20 flex items-center gap-2">
                        + Manage Inventory
                    </a>
                </div>
            </header>

            <!-- Stats Grid - Next Level Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
                <!-- Card 1 -->
                <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs hover:shadow-xl hover:-translate-y-1 transition duration-300 group">
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Products</span>
                        <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-xl group-hover:scale-110 transition">📦</div>
                    </div>
                    <div class="flex items-baseline justify-between">
                        <h3 class="text-3xl font-black text-slate-900"><?php echo number_format($productCount ?? 0); ?></h3>
                        <span class="text-[11px] font-bold text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded-full">Active Catalog</span>
                    </div>
                    <p class="text-xs text-slate-400 font-medium mt-3 flex items-center gap-1">✨ Fully synced with database</p>
                </div>

                <!-- Card 2 -->
                <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs hover:shadow-xl hover:-translate-y-1 transition duration-300 group">
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Orders</span>
                        <div class="w-11 h-11 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold text-xl group-hover:scale-110 transition">🛒</div>
                    </div>
                    <div class="flex items-baseline justify-between">
                        <h3 class="text-3xl font-black text-slate-900"><?php echo number_format($orderCount ?? 0); ?></h3>
                        <span class="text-[11px] font-bold text-indigo-600 bg-indigo-50 px-2.5 py-1 rounded-full">Fulfillment</span>
                    </div>
                    <p class="text-xs text-slate-400 font-medium mt-3 flex items-center gap-1">⚡ Ready for processing</p>
                </div>

                <!-- Card 3 -->
                <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs hover:shadow-xl hover:-translate-y-1 transition duration-300 group">
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Blog Articles</span>
                        <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center font-bold text-xl group-hover:scale-110 transition">📝</div>
                    </div>
                    <div class="flex items-baseline justify-between">
                        <h3 class="text-3xl font-black text-slate-900"><?php echo number_format($blogCount ?? 0); ?></h3>
                        <span class="text-[11px] font-bold text-amber-600 bg-amber-50 px-2.5 py-1 rounded-full">CMS Published</span>
                    </div>
                    <p class="text-xs text-slate-400 font-medium mt-3 flex items-center gap-1">📖 SEO optimized content</p>
                </div>

                <!-- Card 4 -->
                <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs hover:shadow-xl hover:-translate-y-1 transition duration-300 group">
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Subscribers</span>
                        <div class="w-11 h-11 rounded-xl bg-violet-50 text-violet-600 flex items-center justify-center font-bold text-xl group-hover:scale-110 transition">👥</div>
                    </div>
                    <div class="flex items-baseline justify-between">
                        <h3 class="text-3xl font-black text-slate-900"><?php echo number_format($subscriberCount ?? 0); ?></h3>
                        <span class="text-[11px] font-bold text-violet-600 bg-violet-50 px-2.5 py-1 rounded-full">Audience</span>
                    </div>
                    <p class="text-xs text-slate-400 font-medium mt-3 flex items-center gap-1">🎯 Newsletter active</p>
                </div>
            </div>

            <!-- Quick Action Hub & Banner Section -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Welcome Banner Card -->
                <div class="lg:col-span-2 bg-gradient-to-r from-blue-600 via-indigo-600 to-violet-700 rounded-3xl p-8 text-white shadow-xl relative overflow-hidden flex flex-col justify-between">
                    <div class="absolute -right-10 -bottom-10 w-60 h-60 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>
                    <div>
                        <span class="bg-white/20 text-white text-[11px] font-bold px-3 py-1 rounded-full uppercase tracking-wider mb-4 inline-block">Shopify Pro Engine</span>
                        <h3 class="text-2xl sm:text-3xl font-black tracking-tight mb-3">Welcome to Teardrop Urns Command Hub</h3>
                        <p class="text-blue-100 text-xs sm:text-sm font-medium leading-relaxed max-w-xl">
                            Your CSV catalog with exact original category mapping and multi-line descriptions is fully active. Use the inventory manager to search, filter, and control stock seamlessly.
                        </p>
                    </div>
                    <div class="mt-8 flex flex-wrap items-center gap-4">
                        <a href="/admin/products" class="bg-white text-blue-900 font-extrabold text-xs px-5 py-3 rounded-xl hover:bg-blue-50 transition shadow-lg">
                            📦 Open Products Inventory &rarr;
                        </a>
                        <a href="/admin/wholesale" class="bg-blue-900/60 border border-white/20 text-white font-semibold text-xs px-5 py-3 rounded-xl hover:bg-blue-900/80 transition">
                            🤝 Open B2B Wholesale Hub
                        </a>
                    </div>
                </div>

                <!-- Quick Navigation Box -->
                <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-xs flex flex-col justify-between">
                    <div>
                        <h3 class="font-bold text-sm text-slate-900 mb-4">🚀 Quick Access Shortcuts</h3>
                        <div class="space-y-2.5">
                            <a href="/admin/products" class="flex items-center justify-between p-3 rounded-xl bg-slate-50 hover:bg-blue-50/50 border border-slate-200/60 transition group">
                                <span class="text-xs font-bold text-slate-700 group-hover:text-blue-600 flex items-center gap-2">📦 Manage Products & Categories</span>
                                <span class="text-slate-400 group-hover:text-blue-600">&rarr;</span>
                            </a>
                            <a href="/admin/wholesale" class="flex items-center justify-between p-3 rounded-xl bg-slate-50 hover:bg-blue-50/50 border border-slate-200/60 transition group">
                                <span class="text-xs font-bold text-slate-700 group-hover:text-blue-600 flex items-center gap-2">🤝 B2B Wholesale Orders</span>
                                <span class="text-slate-400 group-hover:text-blue-600">&rarr;</span>
                            </a>
                            <a href="/admin/orders" class="flex items-center justify-between p-3 rounded-xl bg-slate-50 hover:bg-blue-50/50 border border-slate-200/60 transition group">
                                <span class="text-xs font-bold text-slate-700 group-hover:text-blue-600 flex items-center gap-2">🛒 View Customer Orders</span>
                                <span class="text-slate-400 group-hover:text-blue-600">&rarr;</span>
                            </a>
                        </div>
                    </div>
                    <div class="mt-4 pt-4 border-t border-slate-100 text-center">
                        <p class="text-[11px] text-slate-400 font-medium">Teardrop Urns E-Commerce Suite v3.2</p>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>