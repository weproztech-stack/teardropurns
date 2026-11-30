<?php
// app/Views/front/home.php

// 1. Fetch Dynamic Hero Sliders from Database
$heroSliders = [];
try {
    if (isset($pdo)) {
        $sliderStmt = $pdo->query("SELECT * FROM home_sliders ORDER BY id DESC");
        $heroSliders = $sliderStmt->fetchAll(PDO::FETCH_ASSOC);
    }
} catch (\PDOException $e) {}

if (empty($heroSliders)) {
    $heroSliders = [
        ['image_url' => 'https://images.unsplash.com/photo-1579783902614-a3fb3927b675?auto=format&fit=crop&w=1920&q=80'],
        ['image_url' => 'https://images.unsplash.com/photo-1544816155-12df9643f363?auto=format&fit=crop&w=1920&q=80'],
        ['image_url' => 'https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=1920&q=80']
    ];
}

// 2. Fetch Shop by Memory Cards from Database
$shopByMemory = [];
try {
    if (isset($pdo)) {
        $memStmt = $pdo->query("SELECT * FROM shop_by_memory ORDER BY id ASC");
        $shopByMemory = $memStmt->fetchAll(PDO::FETCH_ASSOC);
    }
} catch (\PDOException $e) {}

if (empty($shopByMemory)) {
    $shopByMemory = [
        ['title' => 'For Father', 'subtitle' => 'Honor a life of love', 'image_url' => 'https://images.unsplash.com/photo-1579783902614-a3fb3927b675?auto=format&fit=crop&w=700&q=80', 'link_url' => '/shop?category=adult'],
        ['title' => 'For Mother', 'subtitle' => 'Honor a life of love', 'image_url' => 'https://images.unsplash.com/photo-1544816155-12df9643f363?auto=format&fit=crop&w=700&q=80', 'link_url' => '/shop?category=adult'],
        ['title' => 'For Spouse', 'subtitle' => 'Honor a life of love', 'image_url' => 'https://images.unsplash.com/photo-1579783900882-c0d3dad7b119?auto=format&fit=crop&w=700&q=80', 'link_url' => '/shop?category=adult'],
        ['title' => 'For Son', 'subtitle' => 'Honor a life of love', 'image_url' => 'https://images.unsplash.com/photo-1544816155-12df9643f363?auto=format&fit=crop&w=700&q=80', 'link_url' => '/shop?category=adult'],
        ['title' => 'For Daughter', 'subtitle' => 'Honor a life of love', 'image_url' => 'https://images.unsplash.com/photo-1579783902614-a3fb3927b675?auto=format&fit=crop&w=700&q=80', 'link_url' => '/shop?category=adult'],
        ['title' => 'For Pets', 'subtitle' => 'Honor a life of love', 'image_url' => 'https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=700&q=80', 'link_url' => '/shop?category=pet'],
        ['title' => 'Cremation Urns', 'subtitle' => 'Honor a life of love', 'image_url' => 'https://images.unsplash.com/photo-1579783900882-c0d3dad7b119?auto=format&fit=crop&w=700&q=80', 'link_url' => '/shop'],
        ['title' => 'Teardrop Urns', 'subtitle' => 'Honor a life of love', 'image_url' => 'https://images.unsplash.com/photo-1544816155-12df9643f363?auto=format&fit=crop&w=700&q=80', 'link_url' => '/shop'],
        ['title' => 'Urns for Ashes', 'subtitle' => 'Honor a life of love', 'image_url' => 'https://images.unsplash.com/photo-1579783902614-a3fb3927b675?auto=format&fit=crop&w=700&q=80', 'link_url' => '/shop'],
        ['title' => 'Unique Urns', 'subtitle' => 'Honor a life of love', 'image_url' => 'https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=700&q=80', 'link_url' => '/shop']
    ];
}

$fallbackMemoryImg = 'https://images.unsplash.com/photo-1579783902614-a3fb3927b675?auto=format&fit=crop&w=700&q=80';

// 3. Fetch Adult Urns directly from DB
$adultUrns = [];
try {
    $stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC LIMIT 4");
    $adultUrns = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (\PDOException $e) {
    $adultUrns = [];
}

// 4. Fetch Dog & Cat Pet Urns directly from DB
$petUrns = [];
try {
    $stmt = $pdo->query("SELECT * FROM products ORDER BY id ASC LIMIT 3");
    $petUrns = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (\PDOException $e) {
    $petUrns = [];
}

// 5. Fetch Keepsake Urns directly from DB
$keepsakes = [];
try {
    $stmt = $pdo->query("SELECT * FROM products ORDER BY price ASC LIMIT 4");
    $keepsakes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (\PDOException $e) {
    $keepsakes = [];
}

// 6. Fetch Latest 3 Blogs from Database
$homeBlogs = [];
try {
    if (isset($pdo)) {
        $blogStmt = $pdo->query("SELECT * FROM blogs ORDER BY id DESC LIMIT 3");
        $homeBlogs = $blogStmt->fetchAll(PDO::FETCH_ASSOC);
    }
} catch (\PDOException $e) {
    $homeBlogs = [];
}
?>

<!-- Clean Full-Width Pure Image Slider Section -->
<section class="relative overflow-hidden w-full bg-white py-4 sm:py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div id="heroSlider" class="relative rounded-2xl overflow-hidden shadow-md bg-white border border-stone-200">
            <div id="heroSliderTrack" class="relative w-full h-[380px] sm:h-[480px] lg:h-[560px]">
                <?php foreach ($heroSliders as $index => $slide): ?>
                <div class="hero-slide absolute inset-0 transition-opacity duration-1000 <?php echo $index === 0 ? 'opacity-100 z-10' : 'opacity-0 z-0'; ?> w-full h-full">
                    <img src="<?php echo htmlspecialchars($slide['image_url']); ?>" alt="Hero Banner" class="w-full h-full object-cover">
                </div>
                <?php endforeach; ?>
            </div>
            <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 z-30 flex items-center gap-2 bg-black/30 backdrop-blur-xs px-3 py-1.5 rounded-full">
                <?php foreach ($heroSliders as $index => $slide): ?>
                <button onclick="currentSlide(<?php echo $index; ?>)" class="dot w-2.5 h-2.5 rounded-full <?php echo $index === 0 ? 'bg-white !w-6' : 'bg-white/50'; ?> transition-all"></button>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- SECTION: Shop by Memory (Horizontal Sliding Row) -->
<section class="py-16 bg-brand-cream border-b border-stone-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-10 gap-4">
            <div class="text-center sm:text-left max-w-2xl">
                <span class="text-xs font-semibold tracking-widest text-brand-gold uppercase">Meaningful Memorials</span>
                <h2 class="font-serif text-3xl sm:text-4xl lg:text-5xl font-bold text-brand-dark mt-1">Shop by Memory</h2>
                <p class="text-stone-600 text-sm mt-2 font-light">Find a meaningful tribute created to honor the relationship, memories and love you shared.</p>
            </div>
            <div class="flex items-center justify-center sm:justify-end gap-2 shrink-0">
                <button type="button" onclick="slideMemory(-1)" aria-label="Previous Memory Cards" class="w-10 h-10 rounded-full bg-white border border-stone-200 text-brand-dark hover:border-brand-gold hover:text-brand-gold flex items-center justify-center transition shadow-2xs">
                    &larr;
                </button>
                <button type="button" onclick="slideMemory(1)" aria-label="Next Memory Cards" class="w-10 h-10 rounded-full bg-white border border-stone-200 text-brand-dark hover:border-brand-gold hover:text-brand-gold flex items-center justify-center transition shadow-2xs">
                    &rarr;
                </button>
            </div>
        </div>

        <div class="relative">
            <div id="shopByMemoryTrack" class="flex gap-5 overflow-x-auto scroll-smooth snap-x snap-mandatory pb-2 no-scrollbar">
                <?php foreach($shopByMemory as $mem): ?>
                <?php $memImg = !empty($mem['image_url']) ? $mem['image_url'] : $fallbackMemoryImg; ?>
                <a href="<?php echo htmlspecialchars($mem['link_url'] ?? '/shop'); ?>" class="snap-start shrink-0 w-[68%] sm:w-[34%] lg:w-[calc((100%-5rem)/5)] bg-white rounded-2xl p-4 sm:p-5 border border-stone-200/80 hover:shadow-luxury hover:border-brand-gold transition-all group flex flex-col justify-between text-left">
                    <div>
                        <div class="w-full aspect-square bg-stone-100 rounded-xl overflow-hidden mb-4 flex items-center justify-center shadow-inner">
                            <img src="<?php echo htmlspecialchars($memImg); ?>"
                                 onerror="this.onerror=null;this.src='<?php echo htmlspecialchars($fallbackMemoryImg); ?>';"
                                 alt="<?php echo htmlspecialchars($mem['title']); ?>"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        </div>
                        <h3 class="font-serif font-bold text-base text-brand-dark line-clamp-1"><?php echo htmlspecialchars($mem['title']); ?></h3>
                        <p class="text-[11px] text-stone-500 mt-0.5 line-clamp-1"><?php echo htmlspecialchars($mem['subtitle']); ?></p>
                    </div>
                    <div class="pt-3 mt-3 border-t border-stone-100 flex justify-end">
                        <span class="w-7 h-7 rounded-full bg-stone-100 text-brand-dark flex items-center justify-center group-hover:bg-brand-dark group-hover:text-white transition text-xs">&rarr;</span>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- Trust Badges Bar -->
<section class="bg-[#181634] text-white py-12 border-y border-stone-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 text-center sm:text-left">
            <div class="flex items-center gap-4 justify-center sm:justify-start">
                <div class="w-12 h-12 rounded-full bg-white/10 flex items-center justify-center text-brand-gold shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                </div>
                <div>
                    <h4 class="font-bold text-sm tracking-wide">Free Hand Engraving</h4>
                    <p class="text-xs text-stone-300 mt-0.5">Name, date or personal message</p>
                </div>
            </div>
            <div class="flex items-center gap-4 justify-center sm:justify-start">
                <div class="w-12 h-12 rounded-full bg-white/10 flex items-center justify-center text-brand-gold shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
                </div>
                <div>
                    <h4 class="font-bold text-sm tracking-wide">DHL Express Shipping</h4>
                    <p class="text-xs text-stone-300 mt-0.5">Delivered worldwide in 6-8 days</p>
                </div>
            </div>
            <div class="flex items-center gap-4 justify-center sm:justify-start">
                <div class="w-12 h-12 rounded-full bg-white/10 flex items-center justify-center text-brand-gold shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
                <div>
                    <h4 class="font-bold text-sm tracking-wide">Damage-Free Promise</h4>
                    <p class="text-xs text-stone-300 mt-0.5">Arrives safely or is replaced</p>
                </div>
            </div>
            <div class="flex items-center gap-4 justify-center sm:justify-start">
                <div class="w-12 h-12 rounded-full bg-white/10 flex items-center justify-center text-brand-gold shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                </div>
                <div>
                    <h4 class="font-bold text-sm tracking-wide">Handcrafted Quality</h4>
                    <p class="text-xs text-stone-300 mt-0.5">Made with care by skilled artisans</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CUSTOMIZE YOUR OWN URN BANNER SECTION -->
<section class="py-16 bg-gradient-to-r from-stone-900 via-brand-dark to-stone-900 text-white relative overflow-hidden my-12">
    <div class="absolute inset-0 opacity-20 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1579783902614-a3fb3927b675?auto=format&fit=crop&w=1920&q=80');"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center sm:text-left flex flex-col sm:flex-row items-center justify-between gap-8">
        <div class="max-w-2xl space-y-3">
            <span class="inline-block px-3 py-1 bg-brand-gold/20 text-brand-gold text-xs font-bold uppercase tracking-widest rounded-full border border-brand-gold/30">Custom Engraving & Photo Etching</span>
            <h2 class="font-serif text-3xl sm:text-4xl font-bold tracking-tight">Personalize Your Own Urn, Forever Remembered</h2>
            <p class="text-stone-300 text-sm font-light leading-relaxed">Customize any urn with names, meaningful dates, cherished photographs, and heartfelt epitaphs crafted with absolute precision.</p>
        </div>
        <div>
            <a href="/shop" class="inline-block px-8 py-4 bg-brand-gold text-brand-dark font-bold text-sm rounded-full hover:bg-amber-300 transition shadow-xl whitespace-nowrap">
                Start Customizing &rarr;
            </a>
        </div>
    </div>
</section>

<!-- Categories Showcase Bar -->
<section id="categories" class="py-16 bg-white border-b border-stone-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-10">
        <div>
          <span class="text-xs font-semibold tracking-widest text-brand-gold uppercase">Curated Collections</span>
          <h2 class="font-serif text-3xl sm:text-4xl font-bold text-brand-dark mt-1">Explore by Remembrance Type</h2>
        </div>
        <a href="/shop" class="text-xs sm:text-sm text-brand-dark font-semibold hover:text-brand-gold transition-colors mt-2 sm:mt-0">View All Catalog &rarr;</a>
      </div>

      <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4 sm:gap-6">
        <a href="/shop?category=adult" class="group p-5 rounded-2xl bg-brand-cream border border-stone-200/80 hover:border-brand-gold hover:shadow-subtle transition-all text-center flex flex-col items-center">
          <div class="w-16 h-16 rounded-full bg-white shadow-xs flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">💧</div>
          <h3 class="mt-4 font-serif font-bold text-base sm:text-lg text-brand-dark group-hover:text-brand-gold transition-colors">Adult Urns</h3>
          <p class="text-[11px] text-stone-500 mt-1">10" Full Capacity (200 lbs)</p>
        </a>

        <a href="/shop?category=pet" class="group p-5 rounded-2xl bg-brand-cream border border-stone-200/80 hover:border-brand-gold hover:shadow-subtle transition-all text-center flex flex-col items-center">
          <div class="w-16 h-16 rounded-full bg-white shadow-xs flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">🐾</div>
          <h3 class="mt-4 font-serif font-bold text-base sm:text-lg text-brand-dark group-hover:text-brand-gold transition-colors">Dog & Cat Urns</h3>
          <p class="text-[11px] text-stone-500 mt-1">Paw Engravings & Portraits</p>
        </a>

        <a href="/shop?category=keepsake" class="group p-5 rounded-2xl bg-brand-cream border border-stone-200/80 hover:border-brand-gold hover:shadow-subtle transition-all text-center flex flex-col items-center">
          <div class="w-16 h-16 rounded-full bg-white shadow-xs flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">🤍</div>
          <h3 class="mt-4 font-serif font-bold text-base sm:text-lg text-brand-dark group-hover:text-brand-gold transition-colors">Keepsakes</h3>
          <p class="text-[11px] text-stone-500 mt-1">3" Token Sharing Memorials</p>
        </a>

        <a href="/shop?category=candle" class="group p-5 rounded-2xl bg-brand-cream border border-stone-200/80 hover:border-brand-gold hover:shadow-subtle transition-all text-center flex flex-col items-center">
          <div class="w-16 h-16 rounded-full bg-white shadow-xs flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">🕯️</div>
          <h3 class="mt-4 font-serif font-bold text-base sm:text-lg text-brand-dark group-hover:text-brand-gold transition-colors">Tealight Urns</h3>
          <p class="text-[11px] text-stone-500 mt-1">Memorial Candle Holders</p>
        </a>

        <a href="/shop?category=adult" class="group p-5 rounded-2xl bg-brand-cream border border-stone-200/80 hover:border-brand-gold hover:shadow-subtle transition-all text-center flex flex-col items-center col-span-2 md:col-span-1">
          <div class="w-16 h-16 rounded-full bg-white shadow-xs flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">🌿</div>
          <h3 class="mt-4 font-serif font-bold text-base sm:text-lg text-brand-dark group-hover:text-brand-gold transition-colors">Eco Memorials</h3>
          <p class="text-[11px] text-stone-500 mt-1">Biodegradable & Natural</p>
        </a>
      </div>
    </div>
</section>

<!-- SECTION 1: Adult Urns Collection -->
<section id="adult-urns" class="py-20 bg-brand-sand/50 border-b border-stone-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-12">
        <div>
          <span class="text-xs font-semibold tracking-widest text-brand-gold uppercase">Adult Memorials</span>
          <h2 class="font-serif text-3xl sm:text-4xl font-bold text-brand-dark mt-1">Adult Cremation Urns</h2>
          <p class="text-stone-500 text-sm mt-2">Full capacity (200 cu. in.) handcrafted solid brass and enamel vessels designed for eternal tribute.</p>
        </div>
        <div class="mt-4 sm:mt-0">
          <a href="/shop?category=adult" class="text-xs font-semibold uppercase tracking-wider text-brand-dark hover:text-brand-gold flex items-center gap-1">Browse All Adult Urns &rarr;</a>
        </div>
      </div>

      <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5 sm:gap-7">
        <?php if (!empty($adultUrns)): ?>
            <?php foreach ($adultUrns as $p): ?>
                <div class="bg-white rounded-2xl p-4 border border-stone-200/80 hover:shadow-luxury hover:border-brand-gold/40 transition-all group flex flex-col justify-between">
                  <div>
                    <div class="relative rounded-xl overflow-hidden bg-brand-softGray aspect-square mb-4">
                      <span class="absolute top-2.5 left-2.5 bg-brand-gold text-white text-[10px] font-bold px-2 py-0.5 rounded-md uppercase z-10 shadow-xs">Adult Urn</span>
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
                  <div class="pt-4 mt-2 border-t border-stone-100">
                    <a href="/product?id=<?php echo $p['id']; ?>" class="block text-center w-full py-2.5 bg-brand-softGray text-brand-dark text-xs font-semibold rounded-xl hover:bg-brand-dark hover:text-white transition-colors">
                      View Details
                    </a>
                  </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="col-span-full text-center text-stone-500">No adult urns available.</p>
        <?php endif; ?>
      </div>
    </div>
</section>

<!-- SECTION 2: Dog & Cat Pet Urns Collection -->
<section id="pet-urns" class="py-20 bg-white border-b border-stone-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-12">
        <div>
          <span class="text-xs font-semibold tracking-widest text-brand-gold uppercase">Faithful Companions</span>
          <h2 class="font-serif text-3xl sm:text-4xl font-bold text-brand-dark mt-1">Dog & Cat Cremation Memorials</h2>
          <p class="text-stone-500 text-sm mt-2">Honoring the unconditional loyalty of pets with hand-carved paw prints and secure threaded bases.</p>
        </div>
        <div class="mt-4 sm:mt-0">
          <a href="/shop?category=pet" class="text-xs font-semibold uppercase tracking-wider text-brand-dark hover:text-brand-gold flex items-center gap-1">Browse All Pet Urns &rarr;</a>
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php if (!empty($petUrns)): ?>
            <?php foreach ($petUrns as $pet): ?>
                <div class="bg-brand-sand/50 rounded-2xl p-5 border border-stone-200 hover:border-brand-gold hover:shadow-subtle transition-all group flex flex-col justify-between">
                  <div>
                    <div class="relative rounded-xl overflow-hidden aspect-4/3 mb-4 bg-white">
                      <span class="absolute top-3 left-3 bg-white/90 backdrop-blur-xs text-brand-dark text-[10px] font-bold px-2.5 py-1 rounded-md uppercase">Pet Memorial</span>
                      <?php if (!empty($pet['image1'])): ?>
                          <img src="<?php echo htmlspecialchars($pet['image1']); ?>" alt="<?php echo htmlspecialchars($pet['title']); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                      <?php else: ?>
                          <div class="w-full h-full bg-stone-100 flex items-center justify-center text-xs text-stone-400">No Image</div>
                      <?php endif; ?>
                    </div>
                    <span class="text-[11px] text-brand-gold font-bold uppercase tracking-wider">SKU: <?php echo htmlspecialchars($pet['sku'] ?? 'N/A'); ?></span>
                    <h3 class="font-serif font-bold text-lg text-brand-dark mt-1 line-clamp-2"><?php echo htmlspecialchars($pet['title']); ?></h3>
                    <div class="mt-4 flex items-baseline justify-between">
                      <span class="font-serif font-bold text-2xl text-brand-dark">$<?php echo number_format($pet['price'], 2); ?></span>
                      <span class="text-xs text-emerald-700 font-semibold bg-emerald-50 px-2 py-0.5 rounded">In Stock</span>
                    </div>
                  </div>
                  <a href="/product?id=<?php echo $pet['id']; ?>" class="mt-5 block text-center w-full py-2.5 bg-brand-dark text-white text-xs font-semibold rounded-xl hover:bg-stone-800 transition-colors">
                    View Pet Urn Details
                  </a>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="col-span-full text-center text-stone-500">No pet urns found.</p>
        <?php endif; ?>
      </div>
    </div>
</section>

<!-- SECTION 3: Keepsakes Collection -->
<section id="keepsakes" class="py-20 bg-brand-sand/50 border-b border-stone-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-12">
        <div>
          <span class="text-xs font-semibold tracking-widest text-brand-gold uppercase">Sharing Memorials</span>
          <h2 class="font-serif text-3xl sm:text-4xl font-bold text-brand-dark mt-1">Miniature Keepsake Urns</h2>
          <p class="text-stone-500 text-sm mt-2">Compact 3" token urns designed for family members to share a portion of sacred ashes.</p>
        </div>
        <div class="mt-4 sm:mt-0">
          <a href="/shop?category=keepsake" class="text-xs font-semibold uppercase tracking-wider text-brand-dark hover:text-brand-gold flex items-center gap-1">Browse All Keepsakes &rarr;</a>
        </div>
      </div>

      <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5 sm:gap-7">
        <?php if (!empty($keepsakes)): ?>
            <?php foreach ($keepsakes as $k): ?>
                <div class="bg-white rounded-2xl p-4 border border-stone-200/80 hover:shadow-luxury hover:border-brand-gold/40 transition-all group flex flex-col justify-between">
                  <div>
                    <div class="relative rounded-xl overflow-hidden bg-brand-softGray aspect-square mb-4">
                      <span class="absolute top-2.5 left-2.5 bg-stone-900 text-white text-[10px] font-bold px-2 py-0.5 rounded-md uppercase z-10 shadow-xs">Keepsake</span>
                      <?php if (!empty($k['image1'])): ?>
                          <img src="<?php echo htmlspecialchars($k['image1']); ?>" alt="<?php echo htmlspecialchars($k['title']); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                      <?php else: ?>
                          <div class="w-full h-full bg-stone-100 flex items-center justify-center text-xs text-stone-400">No Image</div>
                      <?php endif; ?>
                    </div>
                    <span class="text-[11px] text-stone-400 font-medium">SKU: <?php echo htmlspecialchars($k['sku'] ?? 'N/A'); ?></span>
                    <h3 class="font-serif font-bold text-base text-brand-dark mt-1 line-clamp-2"><?php echo htmlspecialchars($k['title']); ?></h3>
                    <div class="mt-3 flex items-baseline gap-2">
                      <span class="font-serif font-bold text-xl text-brand-dark">$<?php echo number_format($k['price'], 2); ?></span>
                    </div>
                  </div>
                  <div class="pt-4 mt-2 border-t border-stone-100">
                    <a href="/product?id=<?php echo $k['id']; ?>" class="block text-center w-full py-2.5 bg-brand-softGray text-brand-dark text-xs font-semibold rounded-xl hover:bg-brand-dark hover:text-white transition-colors">
                      View Details
                    </a>
                  </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="col-span-full text-center text-stone-500">No keepsake urns available.</p>
        <?php endif; ?>
      </div>
    </div>
</section>

<!-- Blog & Memorial Guidance Section (Dynamic from Database, Without Date) -->
<section id="guides" class="py-20 bg-brand-cream border-b border-stone-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-12">
        <div>
          <span class="text-xs font-semibold tracking-widest text-brand-gold uppercase">Grief & Memorial Insights</span>
          <h2 class="font-serif text-3xl sm:text-4xl font-bold text-brand-dark mt-1">Helpful Guides & Family Articles</h2>
        </div>
        <a href="/blog" class="text-xs sm:text-sm text-brand-dark font-semibold hover:text-brand-gold transition-colors mt-2 sm:mt-0 flex items-center gap-1">
          Explore All Articles <span>&rarr;</span>
        </a>
      </div>

      <div class="grid md:grid-cols-3 gap-8">
        <?php if (!empty($homeBlogs)): ?>
            <?php foreach ($homeBlogs as $b): ?>
                <?php
                    $blogUrl = '/blog/' . urlencode($b['slug'] ?? $b['id']);
                    $blogImg = !empty($b['featured_image']) ? $b['featured_image'] : 'https://images.unsplash.com/photo-1518495973542-4542c06a5843?auto=format&fit=crop&w=700&q=80';
                    $excerptText = !empty($b['meta_description']) ? $b['meta_description'] : mb_strimwidth(strip_tags($b['content'] ?? ''), 0, 140, '...');
                ?>
                <article class="bg-white rounded-2xl overflow-hidden border border-stone-200 hover:shadow-luxury transition-all flex flex-col justify-between">
                  <div>
                    <a href="<?php echo htmlspecialchars($blogUrl); ?>" class="block aspect-16/10 overflow-hidden bg-stone-100">
                      <img src="<?php echo htmlspecialchars($blogImg); ?>" alt="<?php echo htmlspecialchars($b['title']); ?>" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500">
                    </a>
                    <div class="p-6">
                      <?php if (!empty($b['author'])): ?>
                        <div class="text-[11px] text-stone-400">
                          <span>By <?php echo htmlspecialchars($b['author']); ?></span>
                        </div>
                      <?php endif; ?>
                      <h3 class="font-serif font-bold text-xl text-brand-dark mt-2 hover:text-brand-gold transition-colors line-clamp-2">
                        <a href="<?php echo htmlspecialchars($blogUrl); ?>">
                          <?php echo htmlspecialchars($b['title']); ?>
                        </a>
                      </h3>
                      <p class="text-xs text-stone-500 mt-2 leading-relaxed line-clamp-3">
                        <?php echo htmlspecialchars($excerptText); ?>
                      </p>
                    </div>
                  </div>
                  <div class="p-6 pt-0">
                    <a href="<?php echo htmlspecialchars($blogUrl); ?>" class="text-xs font-semibold text-brand-gold hover:underline inline-flex items-center gap-1">Read Article &rarr;</a>
                  </div>
                </article>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="col-span-full text-center text-stone-500 text-sm">No articles published yet.</p>
        <?php endif; ?>
      </div>
    </div>
</section>

<!-- Newsletter Subscription Section -->
<section id="newsletter" class="py-20 bg-stone-900 text-white relative overflow-hidden">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
      <div class="w-12 h-12 rounded-full bg-brand-gold/20 text-brand-gold flex items-center justify-center mx-auto text-xl mb-4">✉️</div>
      <span class="text-xs font-semibold tracking-widest text-brand-gold uppercase">Stay Connected</span>
      <h2 class="font-serif text-3xl sm:text-4xl lg:text-5xl font-bold mt-2">Subscribe to Memorial Guidance & Special Offers</h2>
      <p class="text-stone-300 text-sm max-w-xl mx-auto mt-3 font-light leading-relaxed">
        Receive compassionate guidance, memorial tribute ideas, and priority notifications for limited handcrafted teardrop releases.
      </p>

      <form action="/subscribe" method="POST" class="mt-8 max-w-lg mx-auto flex flex-col sm:flex-row gap-3">
        <input type="email" name="email" required placeholder="Enter your email address..." class="flex-1 px-5 py-3.5 rounded-full bg-stone-800 text-white placeholder-stone-400 border border-stone-700 text-sm focus:outline-none focus:border-brand-gold focus:ring-1 focus:ring-brand-gold">
        <button type="submit" class="px-8 py-3.5 bg-brand-gold text-brand-dark font-semibold text-sm rounded-full hover:bg-amber-300 transition-colors shadow-lg">Subscribe</button>
      </form>
      <p class="text-[11px] text-stone-500 mt-4">We respect your sacred privacy. Unsubscribe at any time with one click.</p>
    </div>
</section>

<style>
    .no-scrollbar::-webkit-scrollbar {
        display: none;
    }
    .no-scrollbar {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
</style>

<!-- Dynamic Hero Slider & Shop by Memory Carousel JavaScript -->
<script>
    let currentSlideIndex = 0;
    const slides = document.querySelectorAll('.hero-slide');
    const dots = document.querySelectorAll('.dot');
    let sliderInterval;

    let showSlide = (index) => {
        if (slides.length === 0) return;
        slides.forEach((slide, i) => {
            slide.style.opacity = i === index ? '1' : '0';
            slide.style.zIndex = i === index ? '10' : '0';
        });
        dots.forEach((dot, i) => {
            if (i === index) {
                dot.classList.add('bg-white', '!w-6');
                dot.classList.remove('bg-white/50', 'w-2.5');
            } else {
                dot.classList.remove('bg-white', '!w-6');
                dot.classList.add('bg-white/50', 'w-2.5');
            }
        });
        currentSlideIndex = index;
    }

    let nextSlide = () => {
        if (slides.length === 0) return;
        let nextIndex = (currentSlideIndex + 1) % slides.length;
        showSlide(nextIndex);
    }

    let currentSlide = (index) => {
        showSlide(index);
        resetTimer();
    }

    let resetTimer = () => {
        clearInterval(sliderInterval);
        sliderInterval = setInterval(nextSlide, 5000);
    }

    if (slides.length > 1) {
        sliderInterval = setInterval(nextSlide, 5000);
    }

    // Shop by Memory Horizontal Slide Controls
    function slideMemory(direction) {
        const track = document.getElementById('shopByMemoryTrack');
        if (!track) return;
        const firstCard = track.firstElementChild;
        const step = firstCard ? (firstCard.offsetWidth + 20) * 2 : 320;
        track.scrollBy({
            left: direction * step,
            behavior: 'smooth'
        });
    }
</script>