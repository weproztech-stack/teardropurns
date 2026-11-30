<?php
// app/Views/front/wholesale-dashboard.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wholesale Partner Portal - Teardrop Urns</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] },
                    colors: {
                        brand: { cream: '#FDFBF7', dark: '#1C1917', gold: '#C5A059', softGray: '#F5F2EB' }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-stone-100 text-stone-900 font-sans antialiased min-h-screen flex flex-col justify-between">

    <!-- Dedicated White-Label Partner Top Navigation Bar -->
    <header class="bg-brand-dark text-white border-b border-stone-800 shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-9 h-9 rounded-xl bg-brand-gold flex items-center justify-center font-bold text-brand-dark text-sm shadow-inner">WL</div>
                <div>
                    <span class="font-bold text-sm tracking-wide block uppercase text-white">White-Label Partner Portal</span>
                    <span class="text-[10px] text-stone-400 tracking-wider">B2B Wholesale & Commission Hub</span>
                </div>
            </div>
            
            <div class="flex items-center space-x-4">
                <div class="text-right hidden sm:block">
                    <p class="text-xs font-semibold text-stone-200"><?php echo htmlspecialchars($_SESSION['b2b_company'] ?? 'Partner Account'); ?></p>
                    <p class="text-[10px] text-emerald-400 font-medium">● Verified Wholesaler</p>
                </div>
                <a href="/wholesale/logout" class="px-4 py-2 bg-stone-800 hover:bg-rose-600 text-stone-200 hover:text-white text-xs font-semibold rounded-xl transition">Sign Out</a>
            </div>
        </div>
    </header>

    <!-- Main Dashboard Container -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        <!-- Dashboard Navigation Tabs -->
        <div class="flex items-center gap-3 mb-8 border-b border-stone-300 pb-4 overflow-x-auto">
            <button onclick="switchTab('shop')" id="tab-shop-btn" class="tab-btn px-6 py-3 rounded-xl text-xs font-bold uppercase tracking-wider bg-brand-dark text-white transition shadow-sm whitespace-nowrap">Wholesale Catalog & Shop</button>
            <button onclick="switchTab('orders')" id="tab-orders-btn" class="tab-btn px-6 py-3 rounded-xl text-xs font-bold uppercase tracking-wider bg-white text-stone-700 border border-stone-300 hover:bg-stone-50 transition whitespace-nowrap">My Wholesale Orders</button>
            <button onclick="switchTab('affiliate')" id="tab-affiliate-btn" class="tab-btn px-6 py-3 rounded-xl text-xs font-bold uppercase tracking-wider bg-white text-stone-700 border border-stone-300 hover:bg-stone-50 transition whitespace-nowrap">Affiliate & Referral Hub</button>
        </div>

        <!-- TAB 1: WHOLESALE SHOP CATALOG -->
        <div id="tab-shop" class="tab-content">
            <div class="mb-6 flex justify-between items-center">
                <h2 class="font-serif text-xl font-bold text-brand-dark">Bulk Inventory Catalog (40% B2B Discount)</h2>
                <span class="text-xs text-stone-500 font-medium">MOQ: 5 Units per bulk order</span>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <?php if (!empty($products)): ?>
                    <?php foreach ($products as $p): 
                        $wholesalePrice = $p['price'] * 0.60;
                    ?>
                        <div class="bg-white rounded-2xl p-4 border border-stone-200 shadow-sm flex flex-col justify-between">
                            <div>
                                <div class="aspect-square bg-stone-100 rounded-xl overflow-hidden mb-3">
                                    <img src="<?php echo htmlspecialchars($p['image1'] ?? ''); ?>" class="w-full h-full object-cover">
                                </div>
                                <span class="text-[10px] text-stone-400 font-mono">SKU: <?php echo htmlspecialchars($p['sku'] ?? ''); ?></span>
                                <h3 class="font-serif font-bold text-base text-brand-dark line-clamp-2 mt-1"><?php echo htmlspecialchars($p['title'] ?? ''); ?></h3>
                                <div class="mt-3 flex items-center gap-3">
                                    <span class="font-serif font-bold text-xl text-emerald-700">$<?php echo number_format($wholesalePrice, 2); ?></span>
                                    <span class="text-xs text-stone-400 line-through">$<?php echo number_format($p['price'] ?? 0, 2); ?></span>
                                </div>
                            </div>
                            <div class="mt-4 pt-3 border-t border-stone-100 flex items-center gap-2">
                                <input type="number" min="5" value="5" class="w-16 bg-stone-100 text-center text-xs py-2 rounded-lg font-bold">
                                <button onclick="alert('Bulk order request submitted for SKU: <?php echo htmlspecialchars($p['sku'] ?? ''); ?>')" class="flex-1 py-2 bg-brand-dark text-white text-xs font-semibold rounded-lg hover:bg-stone-800 transition">Bulk Order</button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="col-span-full text-center text-stone-500 py-12">No products available in database.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- TAB 2: WHOLESALE ORDERS -->
        <div id="tab-orders" class="tab-content hidden">
            <div class="bg-white rounded-2xl p-8 border border-stone-200 text-center">
                <div class="w-12 h-12 bg-stone-100 rounded-full flex items-center justify-center mx-auto text-xl mb-3">📦</div>
                <h3 class="font-serif font-bold text-lg text-brand-dark">No Wholesale Orders Yet</h3>
                <p class="text-xs text-stone-500 mt-1 max-w-sm mx-auto">When you place bulk purchase orders from the catalog tab, they will appear here with live fulfillment tracking.</p>
            </div>
        </div>

        <!-- TAB 3: AFFILIATE & REFERRAL HUB -->
        <div id="tab-affiliate" class="tab-content hidden space-y-6">
            <div class="bg-white rounded-2xl p-8 border border-stone-200 shadow-sm">
                <span class="text-xs font-semibold tracking-widest text-amber-600 uppercase">Referral & Commission Program</span>
                <h2 class="font-serif text-2xl font-bold text-brand-dark mt-1">Your Unique Affiliate Link</h2>
                <p class="text-xs text-stone-500 mt-1">Share this referral link with customers or partners. Every purchase made through your link earns you a direct commission!</p>
                
                <div class="mt-6 flex flex-col sm:flex-row items-center gap-3">
                    <input type="text" id="refLinkInput" readonly value="https://teardropurns.com/shop?ref=<?php echo htmlspecialchars($referral['referral_code'] ?? 'DEMO'); ?>" class="w-full bg-stone-100 border border-stone-300 rounded-xl px-4 py-3 text-sm font-mono text-stone-700 focus:outline-none">
                    <button onclick="copyRefLink()" class="w-full sm:w-auto px-6 py-3 bg-brand-dark text-white font-semibold text-xs rounded-xl hover:bg-stone-800 transition whitespace-nowrap">Copy Link</button>
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <div class="bg-white rounded-2xl p-6 border border-stone-200 shadow-sm">
                    <p class="text-xs uppercase text-stone-400 font-bold">Total Link Clicks</p>
                    <h3 class="font-serif text-3xl font-bold text-brand-dark mt-2"><?php echo $referral['total_clicks'] ?? 0; ?></h3>
                </div>
                <div class="bg-white rounded-2xl p-6 border border-stone-200 shadow-sm">
                    <p class="text-xs uppercase text-stone-400 font-bold">Referred Sales</p>
                    <h3 class="font-serif text-3xl font-bold text-brand-dark mt-2">$<?php echo number_format($referral['total_sales'] ?? 0, 2); ?></h3>
                </div>
                <div class="bg-white rounded-2xl p-6 border border-stone-200 shadow-sm">
                    <p class="text-xs uppercase text-stone-400 font-bold">Commission Earned (10%)</p>
                    <h3 class="font-serif text-3xl font-bold text-emerald-700 mt-2">$<?php echo number_format($referral['commission_earned'] ?? 0, 2); ?></h3>
                </div>
            </div>
        </div>

    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-stone-200 py-6 text-center text-xs text-stone-500">
        <p>&copy; 2026 TeardropUrns White-Label Portal. All rights reserved.</p>
    </footer>

    <script>
        function switchTab(tabName) {
            document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('bg-brand-dark', 'text-white');
                btn.classList.add('bg-white', 'text-stone-700', 'border', 'border-stone-300');
            });

            document.getElementById('tab-' + tabName).classList.remove('hidden');
            const activeBtn = document.getElementById('tab-' + tabName + '-btn');
            activeBtn.classList.remove('bg-white', 'text-stone-700', 'border', 'border-stone-300');
            activeBtn.classList.add('bg-brand-dark', 'text-white');
        }

        function copyRefLink() {
            const copyText = document.getElementById('refLinkInput');
            copyText.select();
            copyText.setSelectionRange(0, 99999);
            navigator.clipboard.writeText(copyText.value);
            alert('Affiliate referral link copied to clipboard!');
        }
    </script>
</body>
</html>