<?php
// app/Views/front/blog-detail.php

// $blog_slug is passed from index.php router matching /blog/{slug}
$slug = $blog_slug ?? '';

$blog = null;
if (!empty($slug)) {
    $stmt = $pdo->prepare("SELECT * FROM blogs WHERE slug = ? LIMIT 1");
    $stmt->execute([$slug]);
    $blog = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Fallback if blog not found
if (!$blog) {
    echo "<main class='bg-brand-cream min-h-screen py-24 text-center'><div class='max-w-3xl mx-auto px-4'><h1 class='font-serif text-4xl font-bold text-brand-dark mb-4'>Article Not Found</h1><p class='text-stone-600 mb-8'>The blog post you are looking for does not exist or has been removed.</p><a href='/blog' class='inline-block px-8 py-3.5 bg-brand-dark text-white text-xs font-semibold uppercase tracking-wider rounded-full hover:bg-stone-800'>Back to Blog Articles</a></div></main>";
    return;
}
?>
<!-- Dynamic SEO Meta Tags Integration -->
<?php 
    $pageTitle = !empty($blog['meta_title']) ? $blog['meta_title'] : $blog['title'];
    $pageDesc = !empty($blog['meta_description']) ? $blog['meta_description'] : substr(strip_tags($blog['content']), 0, 160);
?>

<main class="bg-brand-cream min-h-screen py-16">
    <article class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Blog Header -->
        <div class="text-center max-w-3xl mx-auto mb-10 space-y-4">
            <div class="flex items-center justify-center gap-2 mb-2">
                <span class="bg-brand-gold/15 text-brand-dark text-xs font-bold uppercase tracking-wider px-3.5 py-1 rounded-full border border-brand-gold/30">Guidance & Memorials</span>
                <span class="text-stone-400 text-xs">&bull; <?php echo date('M d, Y', strtotime($blog['created_at'])); ?></span>
            </div>
            
            <h1 class="font-serif text-3xl sm:text-5xl font-bold text-brand-dark leading-tight">
                <?php echo htmlspecialchars($blog['title']); ?>
            </h1>
            
            <div class="text-xs text-stone-500 font-medium">
                Written by <strong class="text-brand-dark"><?php echo htmlspecialchars($blog['author']); ?></strong>
            </div>
        </div>

        <!-- Featured Image (Dynamic from Admin Upload) -->
        <?php if (!empty($blog['featured_image'])): ?>
            <div class="rounded-3xl overflow-hidden aspect-video shadow-luxury mb-12 bg-white border border-stone-200">
                <img src="<?php echo htmlspecialchars($blog['featured_image']); ?>" alt="<?php echo htmlspecialchars($blog['title']); ?>" class="w-full h-full object-cover">
            </div>
        <?php endif; ?>

        <!-- Blog Content Body with Custom CSS Styling for Bold, Links, Images & Lists -->
        <div class="bg-white rounded-3xl p-6 sm:p-12 shadow-subtle border border-stone-200/80 prose prose-stone max-w-none text-stone-700 leading-relaxed text-base sm:text-lg font-light space-y-6 blog-content-body">
            <?php echo $blog['content']; ?>
        </div>

        <!-- Back to Blog & Shop Links -->
        <div class="mt-12 pt-8 border-t border-stone-200 flex flex-col sm:flex-row justify-between items-center gap-4">
            <a href="/blog" class="text-xs font-bold uppercase tracking-wider text-brand-dark hover:text-brand-gold transition-colors inline-flex items-center gap-2">
                &larr; Back to All Articles
            </a>
            <a href="/shop" class="px-6 py-3 bg-brand-dark text-white text-xs font-semibold uppercase tracking-wider rounded-full hover:bg-stone-800 transition shadow-sm">
                Explore Urns Collection
            </a>
        </div>

    </article>
</main>

<!-- Custom Styling Injection to Forcefully Show Bold, Links, and Images properly -->
<style>
    .blog-content-body strong, .blog-content-body b {
        font-weight: 700 !important;
        color: #1c1917 !important; /* stone-900 */
    }
    .blog-content-body a {
        color: #b45309 !important; /* brand gold / amber-700 */
        text-decoration: underline !important;
        font-weight: 600;
    }
    .blog-content-body a:hover {
        color: #78350f !important;
    }
    .blog-content-body img {
        max-width: 100% !important;
        height: auto !important;
        border-radius: 1rem !important;
        margin: 2rem auto !important;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.08);
    }
    .blog-content-body h2, .blog-content-body h3, .blog-content-body h4 {
        font-family: serif;
        font-weight: bold;
        color: #1c1917;
        margin-top: 2rem;
        margin-bottom: 1rem;
    }
    .blog-content-body h2 { font-size: 1.875rem; }
    .blog-content-body h3 { font-size: 1.5rem; }
    .blog-content-body ul {
        list-style-type: disc !important;
        padding-left: 1.5rem !important;
        margin: 1rem 0 !important;
    }
    .blog-content-body ol {
        list-style-type: decimal !important;
        padding-left: 1.5rem !important;
        margin: 1rem 0 !important;
    }
    .blog-content-body blockquote {
        border-left: 4px solid #d97706;
        padding-left: 1rem;
        font-style: italic;
        color: #57534e;
        margin: 1.5rem 0;
    }
</style>