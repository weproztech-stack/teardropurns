<?php
// app/Views/admin/layouts/sidebar.php
// Centralized Admin Sidebar Component
$current_path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$current_path = rtrim($current_path, '/');
if ($current_path == '') { $current_path = '/'; }
?>
<aside class="w-68 bg-[#0b0f19] text-slate-300 flex flex-col justify-between shrink-0 border-r border-slate-800/80 shadow-2xl">
    <div class="p-6">
        <!-- Brand Header -->
        <div class="flex items-center gap-3.5 mb-10 pb-6 border-b border-slate-800/80">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-blue-600 via-indigo-600 to-violet-600 flex items-center justify-center font-extrabold text-white text-lg shadow-lg shadow-blue-500/20">T</div>
            <div>
                <h1 class="text-sm font-bold text-white tracking-wide">Teardrop Admin</h1>
                <p class="text-[11px] text-slate-400 font-medium">Enterprise Edition</p>
            </div>
        </div>

        <!-- Navigation Links with Active State Detection -->
        <nav class="space-y-1.5">
            <a href="/admin/dashboard" class="flex items-center gap-3 py-3 px-4 rounded-xl text-xs font-bold transition <?php echo ($current_path === '/admin/dashboard') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/60'; ?>">
                <span class="text-base">📊</span> Dashboard Overview
            </a>
            <a href="/admin/products" class="flex items-center gap-3 py-3 px-4 rounded-xl text-xs font-semibold transition <?php echo ($current_path === '/admin/products') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/60'; ?>">
                <span class="text-base">📦</span> Products & Inventory
            </a>
            <a href="/admin/orders" class="flex items-center gap-3 py-3 px-4 rounded-xl text-xs font-semibold transition <?php echo ($current_path === '/admin/orders') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/60'; ?>">
                <span class="text-base">🛒</span> Orders & Fulfillment
            </a>
            <a href="/admin/wholesale" class="flex items-center gap-3 py-3 px-4 rounded-xl text-xs font-semibold transition <?php echo ($current_path === '/admin/wholesale') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/60'; ?>">
                <span class="text-base">🤝</span> B2B Wholesale Hub
            </a>
            <a href="/admin/blogs" class="flex items-center gap-3 py-3 px-4 rounded-xl text-xs font-semibold transition <?php echo ($current_path === '/admin/blogs') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/60'; ?>">
                <span class="text-base">📝</span> Blogs & CMS
            </a>
            <a href="/admin/subscriptions" class="flex items-center gap-3 py-3 px-4 rounded-xl text-xs font-semibold transition <?php echo ($current_path === '/admin/subscriptions') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/60'; ?>">
                <span class="text-base">👥</span> Subscribers
            </a>
            
            <!-- Store Settings Menu -->
            <a href="/admin/settings" class="flex items-center gap-3 py-3 px-4 rounded-xl text-xs font-semibold transition <?php echo ($current_path === '/admin/settings') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/60'; ?>">
                <span class="text-base">⚙️</span> Store Settings
            </a>
            <!-- Storefront CMS Menu -->
            <a href="/admin/storefront" class="flex items-center gap-3 py-3 px-4 rounded-xl text-xs font-semibold transition <?php echo ($current_path === '/admin/storefront') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/30' : 'text-slate-400 hover:text-white hover:bg-slate-800/60'; ?>">
                <span class="text-base">🎨</span> Storefront & Categories
            </a>
        </nav>
    </div>

    <!-- Footer Storefront & Secure Logout Links -->
    <div class="p-6 border-t border-slate-800/80 bg-slate-950/40 space-y-2.5">
        <a href="/" class="text-xs text-slate-400 hover:text-white flex items-center gap-2 font-semibold transition group">
            <span class="group-hover:-translate-x-1 transition">&larr;</span> Back to Live Storefront
        </a>
        <a href="/admin/logout" class="text-xs text-rose-400 hover:text-rose-300 flex items-center gap-2 font-semibold transition">
            <span>🚪</span> Secure Logout
        </a>
    </div>
</aside>