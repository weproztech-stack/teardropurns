<?php
// app/Views/front/blog.php

$allBlogs = [];
try {
    if (isset($pdo)) {
        $stmt = $pdo->query("SELECT * FROM blogs ORDER BY id DESC");
        $allBlogs = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
} catch (\PDOException $e) {
    $allBlogs = [];
}
?>

<main class="bg-brand-cream min-h-screen py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header Section -->
        <div class="text-center max-w-2xl mx-auto mb-14">
            <span class="text-xs font-semibold tracking-widest text-brand-gold uppercase">Grief & Memorial Insights</span>
            <h1 class="font-serif text-3xl sm:text-5xl font-bold text-brand-dark mt-2 mb-4">Memorial & Grief Support Blog</h1>
            <p class="text-stone-600 text-sm sm:text-base font-light leading-relaxed">
                Compassionate articles, guidance, and tips to help you through difficult times and honor your loved ones properly.
            </p>
        </div>

        <!-- Dynamic Blog Grid -->
        <?php if (!empty($allBlogs)): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($allBlogs as $b): ?>
                    <?php
                        $blogUrl = '/blog/' . urlencode($b['slug'] ?? $b['id']);
                        $blogImg = !empty($b['featured_image']) ? $b['featured_image'] : 'https://images.unsplash.com/photo-1518495973542-4542c06a5843?auto=format&fit=crop&w=700&q=80';
                        $excerptText = !empty($b['meta_description']) ? $b['meta_description'] : mb_strimwidth(strip_tags($b['content'] ?? ''), 0, 150, '...');
                    ?>
                    <article class="bg-white border border-stone-200 rounded-2xl overflow-hidden shadow-xs hover:shadow-luxury transition-all flex flex-col justify-between group">
                        <div>
                            <a href="<?php echo htmlspecialchars($blogUrl); ?>" class="block aspect-16/10 overflow-hidden bg-stone-100">
                                <img src="<?php echo htmlspecialchars($blogImg); ?>" alt="<?php echo htmlspecialchars($b['title']); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            </a>
                            <div class="p-6">
                                <?php if (!empty($b['author'])): ?>
                                    <span class="text-[11px] text-brand-gold font-bold uppercase tracking-wider">By <?php echo htmlspecialchars($b['author']); ?></span>
                                <?php endif; ?>
                                <h2 class="font-serif font-bold text-xl text-brand-dark mt-2 mb-3 group-hover:text-brand-gold transition-colors line-clamp-2">
                                    <a href="<?php echo htmlspecialchars($blogUrl); ?>">
                                        <?php echo htmlspecialchars($b['title']); ?>
                                    </a>
                                </h2>
                                <p class="text-stone-500 text-xs sm:text-sm mb-4 leading-relaxed line-clamp-3">
                                    <?php echo htmlspecialchars($excerptText); ?>
                                </p>
                            </div>
                        </div>
                        <div class="px-6 pb-6 pt-0">
                            <a href="<?php echo htmlspecialchars($blogUrl); ?>" class="text-xs font-semibold text-brand-gold hover:underline inline-flex items-center gap-1">
                                Read Full Article &rarr;
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="bg-white rounded-3xl p-16 text-center border border-stone-200 max-w-2xl mx-auto">
                <h3 class="font-serif text-2xl font-bold text-brand-dark mb-2">No Articles Published Yet</h3>
                <p class="text-stone-500 text-sm mb-6">We are currently preparing helpful guides and memorial insights. Please check back soon.</p>
                <a href="/shop" class="inline-block px-7 py-3 bg-brand-dark text-white text-xs font-semibold uppercase tracking-wider rounded-full hover:bg-stone-800 transition">
                    Explore Urns Collection
                </a>
            </div>
        <?php endif; ?>

    </div>
</main>