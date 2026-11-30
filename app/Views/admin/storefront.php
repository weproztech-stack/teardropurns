<?php
// app/Views/admin/storefront.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Storefront & Sliders Manager - Teardrop Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-50 font-sans antialiased text-slate-800">
    <div class="flex h-screen overflow-hidden">
        
        <!-- Centralized Sidebar Include -->
        <?php include __DIR__ . '/layouts/sidebar.php'; ?>

        <main class="flex-1 overflow-y-auto p-8 lg:p-10">
            <header class="flex justify-between items-center mb-8 pb-6 border-b border-slate-200">
                <div>
                    <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Storefront & Homepage CMS Manager</h2>
                    <p class="text-xs text-slate-500 mt-1">Upload homepage hero slider images, manage Shop by Memory cards, and category visual assets.</p>
                </div>
            </header>

            <?php if (!empty($message)): ?>
                <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs rounded-xl font-semibold">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($error)): ?>
                <div class="mb-6 p-4 bg-rose-50 border border-rose-200 text-rose-800 text-xs rounded-xl font-semibold">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <!-- SECTION 1: Homepage Hero Slider Image Upload & Management -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-12">
                
                <!-- Upload Box (1 Column) -->
                <div class="bg-white rounded-2xl shadow-xs border border-slate-200 p-6">
                    <h3 class="font-extrabold text-sm text-slate-900 mb-4 flex items-center gap-2">🖼️ Upload New Slide</h3>
                    <form action="/admin/storefront" method="POST" enctype="multipart/form-data" class="space-y-4">
                        <input type="hidden" name="action" value="upload_slider">
                        
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1 uppercase tracking-wider">Banner Image</label>
                            <input type="file" name="banner_image" accept="image/*" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-xs focus:outline-none focus:border-blue-600">
                            <p class="text-[10px] text-slate-400 mt-1">Rec: 1920x700px (JPG, PNG, WEBP)</p>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Slide Title</label>
                            <input type="text" name="title" placeholder="e.g. A Dignified Tribute" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2 text-xs focus:outline-none focus:border-blue-600">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Button Link URL</label>
                            <input type="text" name="link_url" value="/shop" placeholder="/shop" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2 text-xs focus:outline-none focus:border-blue-600">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Subtitle Description</label>
                            <textarea name="subtitle" rows="2" placeholder="Brief text..." class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2 text-xs focus:outline-none focus:border-blue-600"></textarea>
                        </div>

                        <button type="submit" class="w-full py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl shadow-md transition">
                            Publish Slide &rarr;
                        </button>
                    </form>
                </div>

                <!-- Active Sliders Management Table / List (2 Columns) -->
                <div class="lg:col-span-2 bg-white rounded-2xl shadow-xs border border-slate-200 p-6 flex flex-col justify-between">
                    <div>
                        <h3 class="font-extrabold text-sm text-slate-900 mb-4 flex items-center gap-2">📊 Active Homepage Slides (Live Rotation)</h3>
                        
                        <?php
                        $existingSlides = [];
                        try {
                            $slideStmt = $pdo->query("SELECT * FROM home_sliders ORDER BY id DESC");
                            $existingSlides = $slideStmt->fetchAll(PDO::FETCH_ASSOC);
                        } catch (\PDOException $e) {}
                        ?>

                        <?php if (!empty($existingSlides)): ?>
                            <div class="space-y-3 max-h-[380px] overflow-y-auto pr-1">
                                <?php foreach ($existingSlides as $slide): ?>
                                    <div class="flex items-center justify-between p-3.5 bg-slate-50 rounded-xl border border-slate-200/80 hover:border-slate-300 transition">
                                        <div class="flex items-center gap-4">
                                            <img src="<?php echo htmlspecialchars($slide['image_url']); ?>" alt="" class="w-20 h-12 object-cover rounded-lg border border-slate-200 shadow-2xs">
                                            <div>
                                                <div class="font-bold text-xs text-slate-900"><?php echo htmlspecialchars($slide['title'] ?: 'Untitled Slide #' . $slide['id']); ?></div>
                                                <div class="text-[11px] text-slate-500 truncate max-w-xs"><?php echo htmlspecialchars($slide['subtitle'] ?: 'No subtitle provided'); ?></div>
                                                <div class="text-[10px] font-mono text-blue-600 mt-0.5">Link: <?php echo htmlspecialchars($slide['link_url']); ?></div>
                                            </div>
                                        </div>
                                        <div>
                                            <a href="/admin/storefront?delete_slide=<?php echo $slide['id']; ?>" onclick="return confirm('Are you sure you want to delete this slide?');" class="text-rose-600 hover:text-white hover:bg-rose-600 text-xs font-semibold px-3 py-1.5 bg-rose-50 rounded-lg transition">Delete</a>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="py-16 text-center text-slate-400 text-xs bg-slate-50 rounded-xl border border-dashed border-slate-200">
                                No custom slider banners uploaded yet. Default professional slides are currently active on homepage.
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="mt-4 pt-4 border-t border-slate-100 text-[11px] text-slate-400">
                        💡 Tip: Uploading 3 to 4 slides creates a smooth, engaging sliding hero banner on your storefront.
                    </div>
                </div>

            </div>

            <!-- SECTION 2: Shop by Memory Cards Manager -->
            <div class="mb-6 pb-2 border-b border-slate-200 flex justify-between items-center">
                <h3 class="font-extrabold text-base text-slate-900">🤍 "Shop by Memory" Cards Manager</h3>
                <span class="text-xs text-slate-400">Update images, titles, and links for memorial relationship cards.</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
                <?php if (!empty($memoryCards)): ?>
                    <?php foreach ($memoryCards as $mem): ?>
                        <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-xs flex flex-col justify-between">
                            <form action="/admin/storefront" method="POST" enctype="multipart/form-data" class="space-y-4">
                                <input type="hidden" name="action" value="update_memory_card">
                                <input type="hidden" name="memory_id" value="<?php echo $mem['id']; ?>">
                                <input type="hidden" name="existing_image" value="<?php echo htmlspecialchars($mem['image_url']); ?>">

                                <div>
                                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Card Title</label>
                                    <input type="text" name="title" value="<?php echo htmlspecialchars($mem['title']); ?>" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2 text-xs font-bold text-slate-900 focus:outline-none focus:border-blue-600">
                                </div>

                                <div class="grid grid-cols-2 gap-2">
                                    <div>
                                        <label class="block text-[10px] font-semibold text-slate-400 uppercase tracking-wider mb-1">Subtitle</label>
                                        <input type="text" name="subtitle" value="<?php echo htmlspecialchars($mem['subtitle']); ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-800">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-semibold text-slate-400 uppercase tracking-wider mb-1">Link URL</label>
                                        <input type="text" name="link_url" value="<?php echo htmlspecialchars($mem['link_url']); ?>" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs font-mono text-blue-600">
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Card Featured Image</label>
                                    <div class="flex items-center gap-3">
                                        <?php if (!empty($mem['image_url'])): ?>
                                            <img src="<?php echo htmlspecialchars($mem['image_url']); ?>" alt="" class="w-14 h-14 object-cover rounded-xl border border-slate-200 shadow-2xs">
                                        <?php else: ?>
                                            <div class="w-14 h-14 bg-slate-100 rounded-xl flex items-center justify-center text-xs text-slate-400">No Img</div>
                                        <?php endif; ?>
                                        <input type="file" name="memory_image" accept="image/*" class="w-full text-xs text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700">
                                    </div>
                                </div>

                                <button type="submit" class="w-full py-2.5 bg-slate-900 hover:bg-blue-600 text-white font-bold text-xs rounded-xl transition shadow-sm">
                                    Save Memory Card Changes
                                </button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- SECTION 3: Categories Featured Images Management -->
            <div class="mb-6 pb-2 border-b border-slate-200">
                <h3 class="font-extrabold text-base text-slate-900">🏷️ Categories Featured Images Management</h3>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php if (!empty($categories)): ?>
                    <?php foreach ($categories as $cat): ?>
                        <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-xs flex flex-col justify-between">
                            <form action="/admin/storefront" method="POST" enctype="multipart/form-data" class="space-y-4">
                                <input type="hidden" name="action" value="update_category">
                                <input type="hidden" name="category_id" value="<?php echo $cat['id']; ?>">
                                <input type="hidden" name="existing_image" value="<?php echo htmlspecialchars($cat['image_url']); ?>">

                                <div>
                                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Category Name</label>
                                    <input type="text" name="name" value="<?php echo htmlspecialchars($cat['name']); ?>" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-bold text-slate-900 focus:outline-none focus:border-blue-600">
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Featured Image</label>
                                    <div class="flex items-center gap-3">
                                        <?php if (!empty($cat['image_url'])): ?>
                                            <img src="<?php echo htmlspecialchars($cat['image_url']); ?>" alt="" class="w-14 h-14 object-cover rounded-xl border border-slate-200 shadow-2xs">
                                        <?php else: ?>
                                            <div class="w-14 h-14 bg-slate-100 rounded-xl flex items-center justify-center text-xs text-slate-400 font-medium">No Img</div>
                                        <?php endif; ?>
                                        <input type="file" name="category_image" accept="image/*" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                                    </div>
                                </div>

                                <button type="submit" class="w-full py-2.5 bg-slate-900 hover:bg-blue-600 text-white font-bold text-xs rounded-xl transition shadow-sm">
                                    Save Category Changes
                                </button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-span-3 py-12 text-center text-slate-400 text-sm bg-white rounded-2xl border border-slate-200">
                        No categories found. Import products with categories first.
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>