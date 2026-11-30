<?php
// app/Views/front/shop.php

// Fetch all products from database
$allProducts = [];
try {
    $stmt =$pdo->query("SELECT * FROM products ORDER BY id DESC");
    $allProducts =$stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (\PDOException $e) {$allProducts = [];
}
?>
<main class="bg-brand-cream min-h-screen py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Shop Header Banner -->
        <div class="text-center max-w-3xl mx-auto mb-12">
            <span class="text-xs font-semibold tracking-widest text-brand-gold uppercase">Artisan Memorial Catalog</span>
            <h1 class="font-serif text-4xl sm:text-5xl font-bold text-brand-dark mt-2 mb-4">Handcrafted Cremation Urns & Keepsakes</h1>
            <p class="text-stone-600 text-sm sm:text-base font-light leading-relaxed">
                Explore our complete collection of solid brass, enamel-coated, and natural wooden memorials. Designed with secure threaded closures and backed by our lifetime craftsmanship guarantee.
            </p>
        </div>

        <!-- Advanced Filter & Control Bar -->
        <div class="bg-white rounded-2xl p-4 sm:p-6 shadow-subtle border border-stone-200/80 mb-10 flex flex-col lg:flex-row items-center justify-between gap-4">
            
            <!-- Category Filter Pills -->
            <div class="flex items-center gap-2 overflow-x-auto w-full lg:w-auto pb-2 lg:pb-0 no-scrollbar">
                <button onclick="filterCategory('all', event)" class="cat-btn active px-4 py-2 rounded-full text-xs font-semibold uppercase tracking-wider bg-brand-dark text-white transition-all whitespace-nowrap">All Urns (<?php echo count($allProducts); ?>)</button>
                <button onclick="filterCategory('adult', event)" class="cat-btn px-4 py-2 rounded-full text-xs font-semibold uppercase tracking-wider bg-brand-softGray text-brand-dark hover:bg-brand-gold hover:text-white transition-all whitespace-nowrap">Adult Urns</button>
                <button onclick="filterCategory('pet', event)" class="cat-btn px-4 py-2 rounded-full text-xs font-semibold uppercase tracking-wider bg-brand-softGray text-brand-dark hover:bg-brand-gold hover:text-white transition-all whitespace-nowrap">Dog & Cat Memorials</button>
                <button onclick="filterCategory('keepsake', event)" class="cat-btn px-4 py-2 rounded-full text-xs font-semibold uppercase tracking-wider bg-brand-softGray text-brand-dark hover:bg-brand-gold hover:text-white transition-all whitespace-nowrap">Keepsakes</button>
                <button onclick="filterCategory('candle', event)" class="cat-btn px-4 py-2 rounded-full text-xs font-semibold uppercase tracking-wider bg-brand-softGray text-brand-dark hover:bg-brand-gold hover:text-white transition-all whitespace-nowrap">Tealight</button>
            </div>

            <!-- Sorting & View Options -->
            <div class="flex items-center gap-3 w-full lg:w-auto justify-end">
                <span class="text-xs text-stone-500 font-medium whitespace-hidden sm:inline">Sort By:</span>
                <select id="sortSelect" onchange="sortProducts()" class="bg-brand-softGray border border-stone-200 text-brand-dark text-xs font-semibold rounded-xl px-4 py-2.5 focus:outline-none focus:border-brand-gold">
                    <option value="featured">Featured / Newest</option>
                    <option value="low-high">Price: Low to High</option>
                    <option value="high-low">Price: High to Low</option>
                </select>
            </div>
        </div>

        <!-- Products Grid Container -->
        <div id="productGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-8">
            <?php if (!empty($allProducts)): ?>
                <?php foreach ($allProducts as$p): 
                    // Use database category directly, fallback to adult if empty
                    $dbCat = strtolower(trim($p['category'] ?? 'adult'));
                    // Group dog/cat/pet together under 'pet' filter if needed, or keep separate
                    $catTag = in_array($dbCat, ['dog', 'cat', 'pet']) ? 'pet' :$dbCat;
                ?>
                    <div class="product-card bg-white rounded-2xl p-4 border border-stone-200/80 hover:shadow-luxury hover:border-brand-gold/40 transition-all group flex flex-col justify-between" data-category="<?php echo $catTag; ?>" data-price="<?php echo $p['price']; ?>" data-name="<?php echo htmlspecialchars($p['title']); ?>">
                        <div>
                            <div class="relative rounded-xl overflow-hidden bg-brand-softGray aspect-square mb-4">
                                <span class="absolute top-2.5 left-2.5 bg-brand-gold text-white text-[10px] font-bold px-2 py-0.5 rounded-md uppercase z-10 shadow-xs">
                                    <?php echo strtoupper($dbCat); ?>
                                </span>
                                <?php if (!empty($p['image1'])): ?>
                                    <img src="<?php echo htmlspecialchars($p['image1']); ?>" alt="<?php echo htmlspecialchars($p['title']); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                <?php else: ?>
                                    <div class="w-full h-full bg-stone-100 flex items-center justify-center text-xs text-stone-400">No Image</div>
                                <?php endif; ?>
                            </div>
                            
                            <span class="text-[11px] text-stone-400 font-medium">SKU: <?php echo htmlspecialchars($p['sku'] ?? 'N/A'); ?></span>
                            <h3 class="font-serif font-bold text-base text-brand-dark mt-1 line-clamp-2"><?php echo htmlspecialchars($p['title']); ?></h3>
                            
                            <div class="mt-3 flex items-baseline gap-2">
                                <span class="font-serif font-bold text-xl text-brand-dark">$<?php echo number_format($p['price'], 2); ?></span>
                            </div>
                        </div>

                        <div class="pt-4 mt-2 border-t border-stone-100 flex gap-2">
                            <a href="/product?id=<?php echo $p['id']; ?>" class="w-full text-center py-2.5 bg-brand-softGray text-brand-dark text-xs font-semibold rounded-xl hover:bg-brand-dark hover:text-white transition-colors">
                                View Details
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-span-full py-16 text-center">
                    <p class="text-stone-500 text-base">No products found in database. Please upload your CSV catalog from the admin panel.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<!-- Interactive Filter & Sorting JavaScript -->
<script>
    // Category Filtering Script
    function filterCategory(category, event) {
        // Update active button styles
        document.querySelectorAll('.cat-btn').forEach(btn => {
            btn.classList.remove('bg-brand-dark', 'text-white');
            btn.classList.add('bg-brand-softGray', 'text-brand-dark');
        });
        
        if (event && event.currentTarget) {
            event.currentTarget.classList.remove('bg-brand-softGray', 'text-brand-dark');
            event.currentTarget.classList.add('bg-brand-dark', 'text-white');
        }

        // Filter cards
        const cards = document.querySelectorAll('.product-card');
        cards.forEach(card => {
            if(category === 'all' || card.dataset.category === category) {
                card.style.display = 'flex';
            } else {
                card.style.display = 'none';
            }
        });
    }

    // Auto-select category if passed in URL query string (e.g. /shop?category=pet)
    window.addEventListener('DOMContentLoaded', () => {
        const urlParams = new URLSearchParams(window.location.search);
        const cat = urlParams.get('category');
        if (cat) {
            const buttons = document.querySelectorAll('.cat-btn');
            buttons.forEach(btn => {
                if (btn.getAttribute('onclick')?.includes(`'${cat}'`)) {
                    btn.click();
                }
            });
        }
    });

    // Price Sorting Script
    function sortProducts() {
        const sortValue = document.getElementById('sortSelect').value;
        const grid = document.getElementById('productGrid');
        const cardsArray = Array.from(grid.getElementsByClassName('product-card'));

        cardsArray.sort((a, b) => {
            const priceA = parseFloat(a.dataset.price);
            const priceB = parseFloat(b.dataset.price);

            if (sortValue === 'low-high') {
                return priceA - priceB;
            } else if (sortValue === 'high-low') {
                return priceB - priceA;
            } else {
                return 0; // Default featured
            }
        });

        // Re-append sorted cards to grid
        cardsArray.forEach(card => grid.appendChild(card));
    }
</script>