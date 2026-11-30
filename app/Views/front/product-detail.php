<?php
// app/Views/front/product-detail.php
// $product variable is passed from ProductController

$basePrice = floatval($product['price'] ?? 0);

// Dynamic Size Variants (Uses DB JSON 'size_options' if available, else smart pricing based on basePrice)
$sizeVariants = [];
if (!empty($product['size_options'])) {
    $decoded = json_decode($product['size_options'], true);
    if (is_array($decoded)) {
        $sizeVariants = $decoded;
    }
}

if (empty($sizeVariants)) {
    $sizeVariants = [
        [
            'id' => 'keepsake-3',
            'label' => 'Keepsake (3 Inch / 3 Cu. In.)',
            'price' => round($basePrice * 0.45, 2)
        ],
        [
            'id' => 'medium-6',
            'label' => 'Medium (6 Inch / 40 Cu. In.)',
            'price' => round($basePrice * 0.75, 2)
        ],
        [
            'id' => 'large-10',
            'label' => 'Adult Large (10 Inch / 200 Cu. In.)',
            'price' => $basePrice
        ],
        [
            'id' => 'xlarge-12',
            'label' => 'Extra Large (12 Inch / 250 Cu. In.)',
            'price' => round($basePrice * 1.25, 2)
        ]
    ];
}

// Sort size variants from lowest price to highest price so smallest/cheapest option shows first
usort($sizeVariants, function ($a, $b) {
    return floatval($a['price']) <=> floatval($b['price']);
});

// Default selected size = Lowest price option (Index 0)
$defaultIndex = 0;
$initialPrice = floatval($sizeVariants[$defaultIndex]['price']);
$initialSizeLabel = $sizeVariants[$defaultIndex]['label'];

$rawDescription = !empty($product['description'])
    ? trim($product['description'])
    : "Handcrafted with precision solid brass and finished with multilayer high-gloss enamel lacquer. Features a secure threaded bottom-opening lid to safely preserve sacred ashes.";
$isLongDescription = mb_strlen($rawDescription) > 210;

// Fetch Related / Similar Products from Database
$relatedProducts = [];
$currentId = intval($product['id'] ?? 0);
$currentCategory = trim($product['category'] ?? '');

try {
    if (isset($pdo)) {
        if (!empty($currentCategory)) {
            $relStmt = $pdo->prepare("SELECT * FROM products WHERE id != ? AND LOWER(category) = LOWER(?) ORDER BY id DESC LIMIT 8");
            $relStmt->execute([$currentId, $currentCategory]);
            $relatedProducts = $relStmt->fetchAll(PDO::FETCH_ASSOC);
        }

        // Fill remaining slots up to 8 with other catalog items if same-category items are fewer
        if (count($relatedProducts) < 8) {
            $existingIds = array_merge([$currentId], array_column($relatedProducts, 'id'));
            $placeholders = implode(',', array_fill(0, count($existingIds), '?'));
            $limit = 8 - count($relatedProducts);

            $moreStmt = $pdo->prepare("SELECT * FROM products WHERE id NOT IN ($placeholders) ORDER BY id DESC LIMIT $limit");
            $moreStmt->execute($existingIds);
            $moreProducts = $moreStmt->fetchAll(PDO::FETCH_ASSOC);
            $relatedProducts = array_merge($relatedProducts, $moreProducts);
        }
    }
} catch (\PDOException $e) {
    $relatedProducts = [];
}
?>
<main class="bg-brand-cream min-h-screen py-10 sm:py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumb -->
        <nav class="text-xs text-stone-500 mb-6 flex items-center gap-2">
            <a href="/" class="hover:text-brand-gold">Home</a>
            <span>/</span>
            <a href="/shop" class="hover:text-brand-gold">Shop</a>
            <span>/</span>
            <span class="text-brand-dark font-medium truncate max-w-xs"><?php echo htmlspecialchars($product['title']); ?></span>
        </nav>

        <!-- Product Details Grid -->
        <div class="grid lg:grid-cols-12 gap-8 lg:gap-12 bg-white rounded-3xl p-6 sm:p-10 border border-stone-200/80 shadow-luxury items-start">
            
            <!-- Left Image Gallery (Sticky on Desktop) -->
            <div class="lg:col-span-6 space-y-4 lg:sticky lg:top-24">
                <div class="aspect-square rounded-2xl overflow-hidden bg-brand-softGray border border-stone-200 shadow-xs relative">
                    <img id="mainImage" src="<?php echo htmlspecialchars($product['image1'] ?? 'https://images.unsplash.com/photo-1579783902614-a3fb3927b675'); ?>" alt="<?php echo htmlspecialchars($product['title']); ?>" class="w-full h-full object-cover">
                </div>

                <!-- Thumbnails if multiple images exist -->
                <div class="grid grid-cols-4 gap-3">
                    <?php if (!empty($product['image1'])): ?>
                        <div onclick="changeImage('<?php echo htmlspecialchars($product['image1']); ?>')" class="aspect-square rounded-xl overflow-hidden border-2 border-brand-gold cursor-pointer bg-brand-softGray">
                            <img src="<?php echo htmlspecialchars($product['image1']); ?>" class="w-full h-full object-cover">
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($product['image2'])): ?>
                        <div onclick="changeImage('<?php echo htmlspecialchars($product['image2']); ?>')" class="aspect-square rounded-xl overflow-hidden border border-stone-200 hover:border-brand-gold cursor-pointer bg-brand-softGray">
                            <img src="<?php echo htmlspecialchars($product['image2']); ?>" class="w-full h-full object-cover">
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($product['image3'])): ?>
                        <div onclick="changeImage('<?php echo htmlspecialchars($product['image3']); ?>')" class="aspect-square rounded-xl overflow-hidden border border-stone-200 hover:border-brand-gold cursor-pointer bg-brand-softGray">
                            <img src="<?php echo htmlspecialchars($product['image3']); ?>" class="w-full h-full object-cover">
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Right Product Information, Size, Customization & Add to Cart -->
            <div class="lg:col-span-6 flex flex-col space-y-5">
                
                <!-- Header: SKU, Stock, Title & Starting Price -->
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-semibold uppercase tracking-widest text-brand-gold bg-brand-gold/10 px-3 py-1 rounded-full">
                            SKU: <?php echo htmlspecialchars($product['sku'] ?? 'N/A'); ?>
                        </span>
                        <span class="text-xs font-semibold text-emerald-700 bg-emerald-50 px-3 py-1 rounded-full">
                            <?php echo ($product['quantity'] > 0) ? $product['quantity'] . ' in stock' : 'Made to Order'; ?>
                        </span>
                    </div>

                    <h1 class="font-serif text-3xl sm:text-4xl font-bold text-brand-dark leading-tight mt-2">
                        <?php echo htmlspecialchars($product['title']); ?>
                    </h1>

                    <!-- Dynamic Price Display (Starts from lowest price option) -->
                    <div class="mt-3 flex flex-wrap items-baseline gap-2.5">
                        <span id="displayPrice" class="font-serif text-3xl sm:text-4xl font-bold text-brand-dark">
                            $<?php echo number_format($initialPrice, 2); ?>
                        </span>
                        <span class="text-xs text-stone-400 font-medium uppercase tracking-wider">(Tax Included &bull; Free Insured Shipping)</span>
                    </div>
                </div>

                <!-- Add to Cart Form (Placed Immediately Above Description for Zero-Scroll Buying) -->
                <form action="/cart/add" method="POST" class="space-y-4 pt-4 border-t border-stone-200">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                    <input type="hidden" id="selectedSizeInput" name="selected_size" value="<?php echo htmlspecialchars($initialSizeLabel); ?>">
                    <input type="hidden" id="selectedPriceInput" name="selected_price" value="<?php echo number_format($initialPrice, 2, '.', ''); ?>">

                    <!-- 1. Select Size Options (Ordered Lowest Price First) -->
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label class="block text-xs font-bold text-brand-dark uppercase tracking-wider">Select Urn Size</label>
                            <span id="selectedSizeBadge" class="text-[11px] font-semibold text-brand-gold"><?php echo htmlspecialchars($initialSizeLabel); ?></span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            <?php foreach ($sizeVariants as $idx => $variant): ?>
                                <?php $isSelected = ($idx === $defaultIndex); ?>
                                <button type="button"
                                        onclick="selectSizeOption(this, '<?php echo htmlspecialchars($variant['label'], ENT_QUOTES); ?>', <?php echo number_format($variant['price'], 2, '.', ''); ?>)"
                                        class="size-option-btn text-left p-3 rounded-xl border transition-all flex items-center justify-between <?php echo $isSelected ? 'border-brand-gold bg-brand-gold/10 ring-1 ring-brand-gold' : 'border-stone-200 bg-brand-cream/40 hover:border-brand-gold/60'; ?>">
                                    <span class="text-xs font-semibold text-brand-dark pr-2"><?php echo htmlspecialchars($variant['label']); ?></span>
                                    <span class="text-xs font-bold text-brand-dark shrink-0">$<?php echo number_format($variant['price'], 2); ?></span>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- 2. Custom Engraving & Personalization Notes Box -->
                    <div class="bg-brand-sand/80 rounded-2xl p-4 border border-stone-200/90 space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <label for="enableCustomization" class="flex items-center gap-2.5 cursor-pointer select-none">
                                <input type="checkbox" id="enableCustomization" name="is_customized" value="1" onchange="toggleEngravingBox()" class="w-4 h-4 rounded border-stone-300 text-brand-dark focus:ring-brand-gold">
                                <span class="text-xs font-bold text-brand-dark uppercase tracking-wider">✍️ Add Custom Engraving / Personalization</span>
                            </label>
                            <span class="text-[10px] font-bold uppercase tracking-wider bg-emerald-100 text-emerald-800 px-2 py-0.5 rounded-full shrink-0">Complimentary</span>
                        </div>

                        <div id="engravingBoxWrapper" class="hidden space-y-2 pt-1">
                            <p class="text-[11px] text-stone-500">Enter the name, dates, epitaph, or special instructions you want engraved on this urn:</p>
                            <textarea name="engraving_notes" id="engravingNotes" rows="3" placeholder="Example:&#10;In Loving Memory of Robert Miller&#10;1948 – 2026&#10;Forever in our hearts" class="w-full bg-white border border-stone-200 rounded-xl px-3.5 py-2.5 text-xs text-brand-dark placeholder-stone-400 focus:outline-none focus:border-brand-gold focus:ring-1 focus:ring-brand-gold"></textarea>
                            <p class="text-[10px] text-stone-400">Tip: Please double-check spelling and dates before adding to cart.</p>
                        </div>
                    </div>
                    
                    <!-- 3. Quantity & Add to Cart CTA -->
                    <div class="flex items-center gap-3 pt-1">
                        <div class="w-24 sm:w-28">
                            <label class="block text-[11px] font-semibold text-stone-700 uppercase tracking-wider mb-1">Quantity</label>
                            <input type="number" name="quantity" value="1" min="1" max="<?php echo max(1, $product['quantity']); ?>" class="w-full bg-brand-softGray border border-stone-200 text-brand-dark font-semibold text-center rounded-xl py-3 focus:outline-none focus:border-brand-gold">
                        </div>
                        <div class="flex-1 pt-5">
                            <button type="submit" class="w-full py-3.5 bg-brand-dark text-white font-semibold text-sm rounded-xl hover:bg-stone-800 transition shadow-luxury flex items-center justify-center gap-2">
                                <span>🛒</span> Add to Memorial Cart
                            </button>
                        </div>
                    </div>
                </form>

                <!-- Compact Description with Show More / Show Less Toggle -->
                <div class="pt-4 border-t border-stone-100">
                    <h2 class="text-xs font-bold text-brand-dark uppercase tracking-wider mb-2">Product Details & Craftsmanship</h2>
                    <div id="productDescriptionText" class="text-stone-600 text-sm leading-relaxed font-light <?php echo $isLongDescription ? 'line-clamp-3' : ''; ?>">
                        <?php echo nl2br(htmlspecialchars($rawDescription)); ?>
                    </div>
                    <?php if ($isLongDescription): ?>
                        <button type="button" id="toggleDescriptionBtn" onclick="toggleDescription()" class="mt-2 text-xs font-bold text-brand-gold hover:text-brand-dark transition-colors inline-flex items-center gap-1 focus:outline-none">
                            <span>Show More</span> <span id="toggleDescriptionIcon">&darr;</span>
                        </button>
                    <?php endif; ?>
                </div>

                <!-- Trust Guarantees -->
                <div class="grid grid-cols-3 gap-3 pt-4 border-t border-stone-100 text-center">
                    <div class="p-3 bg-brand-cream/60 rounded-xl">
                        <p class="text-base font-bold text-brand-dark">🛡️</p>
                        <p class="text-[11px] text-stone-600 font-medium mt-1">Lifetime Guarantee</p>
                    </div>
                    <div class="p-3 bg-brand-cream/60 rounded-xl">
                        <p class="text-base font-bold text-brand-dark">🔒</p>
                        <p class="text-[11px] text-stone-600 font-medium mt-1">Threaded Secure Seal</p>
                    </div>
                    <div class="p-3 bg-brand-cream/60 rounded-xl">
                        <p class="text-base font-bold text-brand-dark">📦</p>
                        <p class="text-[11px] text-stone-600 font-medium mt-1">Discreet Priority Ship</p>
                    </div>
                </div>

            </div>

        </div>

        <!-- Amazon-Style Related & Similar Products Section -->
        <?php if (!empty($relatedProducts)): ?>
        <section class="mt-14 pt-10 border-t border-stone-200/80">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-7 gap-4">
                <div>
                    <span class="text-xs font-semibold tracking-widest text-brand-gold uppercase">Customers Also Viewed</span>
                    <h2 class="font-serif text-2xl sm:text-3xl font-bold text-brand-dark mt-1">Related & Similar Memorials</h2>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" onclick="slideRelated(-1)" aria-label="Scroll Related Left" class="w-9 h-9 rounded-full bg-white border border-stone-200 text-brand-dark hover:border-brand-gold hover:text-brand-gold flex items-center justify-center transition shadow-2xs">
                        &larr;
                    </button>
                    <button type="button" onclick="slideRelated(1)" aria-label="Scroll Related Right" class="w-9 h-9 rounded-full bg-white border border-stone-200 text-brand-dark hover:border-brand-gold hover:text-brand-gold flex items-center justify-center transition shadow-2xs">
                        &rarr;
                    </button>
                    <a href="/shop" class="ml-2 text-xs font-semibold uppercase tracking-wider text-brand-dark hover:text-brand-gold transition-colors">
                        View All &rarr;
                    </a>
                </div>
            </div>

            <div id="relatedProductsTrack" class="flex gap-5 overflow-x-auto scroll-smooth snap-x snap-mandatory pb-3 no-scrollbar">
                <?php foreach ($relatedProducts as $rel): ?>
                    <?php
                        $relBasePrice = floatval($rel['price'] ?? 0);
                        $relStartingPrice = round($relBasePrice * 0.45, 2);
                    ?>
                    <div class="snap-start shrink-0 w-[72%] sm:w-[44%] md:w-[31%] lg:w-[calc((100%-3.75rem)/4)] bg-white rounded-2xl p-4 border border-stone-200/80 hover:shadow-luxury hover:border-brand-gold/50 transition-all group flex flex-col justify-between">
                        <div>
                            <a href="/product?id=<?php echo $rel['id']; ?>" class="block relative rounded-xl overflow-hidden bg-brand-softGray aspect-square mb-3.5">
                                <?php if (!empty($rel['category'])): ?>
                                    <span class="absolute top-2.5 left-2.5 bg-white/95 backdrop-blur-xs text-brand-dark text-[10px] font-bold px-2.5 py-0.5 rounded-md uppercase z-10 shadow-2xs">
                                        <?php echo htmlspecialchars($rel['category']); ?>
                                    </span>
                                <?php endif; ?>
                                <?php if (!empty($rel['image1'])): ?>
                                    <img src="<?php echo htmlspecialchars($rel['image1']); ?>" alt="<?php echo htmlspecialchars($rel['title']); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                <?php else: ?>
                                    <div class="w-full h-full bg-stone-100 flex items-center justify-center text-xs text-stone-400">No Image</div>
                                <?php endif; ?>
                            </a>

                            <span class="text-[10px] text-stone-400 font-medium uppercase tracking-wider">SKU: <?php echo htmlspecialchars($rel['sku'] ?? 'N/A'); ?></span>
                            <h3 class="font-serif font-bold text-base text-brand-dark mt-1 line-clamp-2 group-hover:text-brand-gold transition-colors">
                                <a href="/product?id=<?php echo $rel['id']; ?>">
                                    <?php echo htmlspecialchars($rel['title']); ?>
                                </a>
                            </h3>

                            <div class="mt-2.5 flex items-baseline gap-1.5">
                                <span class="text-[11px] text-stone-400">From</span>
                                <span class="font-serif font-bold text-lg text-brand-dark">$<?php echo number_format($relStartingPrice, 2); ?></span>
                                <span class="text-[11px] text-stone-400">&ndash; $<?php echo number_format($relBasePrice, 2); ?></span>
                            </div>
                        </div>

                        <div class="pt-3.5 mt-3 border-t border-stone-100">
                            <a href="/product?id=<?php echo $rel['id']; ?>" class="block text-center w-full py-2.5 bg-brand-softGray text-brand-dark text-xs font-semibold rounded-xl hover:bg-brand-dark hover:text-white transition-colors">
                                View Options
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>

    </div>
</main>

<style>
    .no-scrollbar::-webkit-scrollbar {
        display: none;
    }
    .no-scrollbar {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
</style>

<script>
    function changeImage(src) {
        document.getElementById('mainImage').src = src;
    }

    function selectSizeOption(btn, label, price) {
        document.querySelectorAll('.size-option-btn').forEach(el => {
            el.classList.remove('border-brand-gold', 'bg-brand-gold/10', 'ring-1', 'ring-brand-gold');
            el.classList.add('border-stone-200', 'bg-brand-cream/40');
        });

        btn.classList.remove('border-stone-200', 'bg-brand-cream/40');
        btn.classList.add('border-brand-gold', 'bg-brand-gold/10', 'ring-1', 'ring-brand-gold');

        const formattedPrice = parseFloat(price).toFixed(2);
        document.getElementById('displayPrice').textContent = '$' + formattedPrice;
        document.getElementById('selectedSizeBadge').textContent = label;
        document.getElementById('selectedSizeInput').value = label;
        document.getElementById('selectedPriceInput').value = formattedPrice;
    }

    function toggleEngravingBox() {
        const checkbox = document.getElementById('enableCustomization');
        const wrapper = document.getElementById('engravingBoxWrapper');
        const textarea = document.getElementById('engravingNotes');

        if (checkbox.checked) {
            wrapper.classList.remove('hidden');
            textarea.focus();
        } else {
            wrapper.classList.add('hidden');
            textarea.value = '';
        }
    }

    function toggleDescription() {
        const descEl = document.getElementById('productDescriptionText');
        const btnEl = document.getElementById('toggleDescriptionBtn');
        if (!descEl || !btnEl) return;

        const isClamped = descEl.classList.contains('line-clamp-3');
        if (isClamped) {
            descEl.classList.remove('line-clamp-3');
            btnEl.innerHTML = '<span>Show Less</span> <span>&uarr;</span>';
        } else {
            descEl.classList.add('line-clamp-3');
            btnEl.innerHTML = '<span>Show More</span> <span>&darr;</span>';
        }
    }

    function slideRelated(direction) {
        const track = document.getElementById('relatedProductsTrack');
        if (!track) return;
        const firstCard = track.firstElementChild;
        const step = firstCard ? (firstCard.offsetWidth + 20) * 2 : 340;
        track.scrollBy({
            left: direction * step,
            behavior: 'smooth'
        });
    }
</script>