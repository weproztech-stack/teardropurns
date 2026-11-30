<?php
// app/Views/admin/products.php

ini_set('display_errors', 1);
error_reporting(E_ALL);

$message = '';
$error = '';

// Handle CSV File Upload and Database Import
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['csv_file'])) {
    if ($_FILES['csv_file']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['csv_file']['tmp_name'];
        $fileName = $_FILES['csv_file']['name'];
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if ($fileExtension === 'csv') {
            if (($handle = fopen($fileTmpPath, "r")) !== FALSE) {
                $rawHeader = fgetcsv($handle, 0, ",");
                
                if ($rawHeader) {
                    $headerMap = [];
                    foreach ($rawHeader as $index => $colName) {
                        $cleanName = strtolower(trim(str_replace("\xEF\xBB\xBF", "", $colName)));
                        $headerMap[$cleanName] = $index;
                    }

                    $pdo->exec("TRUNCATE TABLE products");

                    $stmt = $pdo->prepare("INSERT INTO products (title, description, price, currency, quantity, tags, image1, image2, image3, sku, category) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                    
                    $importedCount = 0;
                    while (($data = fgetcsv($handle, 0, ",")) !== FALSE) {
                        $titleIdx = $headerMap['title'] ?? 0;
                        $descIdx = $headerMap['description'] ?? 1;
                        $priceIdx = $headerMap['price'] ?? 2;
                        $img1Idx = $headerMap['image1'] ?? 3;
                        $img2Idx = $headerMap['image2'] ?? 4;
                        $img3Idx = $headerMap['image3'] ?? 5;
                        $skuIdx = $headerMap['sku'] ?? 13;
                        $typeIdx = $headerMap['type'] ?? 14;

                        $title = trim($data[$titleIdx] ?? '');
                        if (empty($title)) {
                            continue;
                        }

                        $description = $data[$descIdx] ?? '';
                        $price = !empty($data[$priceIdx]) ? floatval($data[$priceIdx]) : 0.00;
                        $currency = 'USD';
                        $quantity = 50;
                        $tags = trim($data[$typeIdx] ?? '');
                        
                        $image1 = trim($data[$img1Idx] ?? '');
                        $image2 = trim($data[$img2Idx] ?? '');
                        $image3 = trim($data[$img3Idx] ?? '');
                        
                        $sku = !empty($data[$skuIdx]) ? trim($data[$skuIdx]) : 'SKU-' . rand(1000, 9999);
                        
                        $category = '';
                        if (isset($headerMap['category']) && isset($data[$headerMap['category']])) {
                            $category = trim($data[$headerMap['category']]);
                        }
                        if (empty($category) && isset($data[15])) {
                            $category = trim($data[15]);
                        }

                        try {
                            $stmt->execute([$title, $description, $price, $currency, $quantity, $tags, $image1, $image2, $image3, $sku, $category]);
                            $importedCount++;
                        } catch (\PDOException $e) {
                            continue;
                        }
                    }
                    fclose($handle);
                    $message = "Successfully imported " . $importedCount . " products with original CSV categories!";
                } else {
                    $error = "The CSV file header is empty.";
                }
            } else {
                $error = "Failed to read the uploaded CSV file.";
            }
        } else {
            $error = "Please upload a valid .csv file.";
        }
    } else {
        $error = "Error uploading file. Please try again.";
    }
}

// Fetch distinct categories for filter dropdown
$categories = [];
try {
    if (isset($pdo)) {
        $catStmt = $pdo->query("SELECT DISTINCT category FROM products WHERE category != '' AND category IS NULL = 0 ORDER BY category ASC");
        $categories = $catStmt->fetchAll(PDO::FETCH_COLUMN);
    }
} catch (\PDOException $e) {}

// Search, Filter and Sorting parameters
$search = trim($_GET['search'] ?? '');
$selectedCategory = trim($_GET['category'] ?? '');
$sort = trim($_GET['sort'] ?? 'default');

// Build SQL dynamically
$sql = "SELECT * FROM products WHERE 1=1";
$params = [];

if (!empty($search)) {
    $sql .= " AND (title LIKE ? OR sku LIKE ? OR category LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if (!empty($selectedCategory)) {
    $sql .= " AND category = ?";
    $params[] = $selectedCategory;
}

// Sorting logic: Blank categories always at bottom, filled at top
if ($sort === 'price_low') {
    $sql .= " ORDER BY (category = '' OR category IS NULL) ASC, price ASC";
} elseif ($sort === 'price_high') {
    $sql .= " ORDER BY (category = '' OR category IS NULL) ASC, price DESC";
} elseif ($sort === 'title_asc') {
    $sql .= " ORDER BY (category = '' OR category IS NULL) ASC, title ASC";
} else {
    $sql .= " ORDER BY (category = '' OR category IS NULL) ASC, id DESC";
}

$products = [];
try {
    if (isset($pdo)) {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
} catch (\PDOException $e) {
    $error = "Database Error: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products Inventory - Shopify Style Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-50 font-sans antialiased text-slate-800">
    <div class="flex h-screen overflow-hidden">
        
        <!-- Centralized Sidebar Include -->
        <?php include __DIR__ . '/layouts/sidebar.php'; ?>

        <!-- Main Content Area -->
        <main class="flex-1 overflow-y-auto bg-slate-50 p-8">
            <!-- Header -->
            <header class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
                <div>
                    <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Products Inventory</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Manage imported catalog items, pricing, and categories effortlessly.</p>
                </div>
                <div class="flex items-center gap-3">
                    <button onclick="openImportModal()" class="bg-emerald-600 text-white text-xs font-semibold px-4 py-2.5 rounded-lg hover:bg-emerald-700 transition shadow-sm flex items-center gap-2">
                        📥 Upload CSV Products
                    </button>
                    <a href="/admin/products/add" class="bg-blue-600 text-white text-xs font-semibold px-4 py-2.5 rounded-lg hover:bg-blue-700 transition shadow-sm flex items-center gap-2">
                        + Add New Product
                    </a>
                </div>
            </header>

            <?php if (!empty($message)): ?>
                <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs rounded-xl font-semibold shadow-xs">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($error)): ?>
                <div class="mb-6 p-4 bg-rose-50 border border-rose-200 text-rose-800 text-xs rounded-xl font-semibold shadow-xs">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <!-- Shopify-Style Search, Filter & Sort Toolbar Card -->
            <div class="bg-white p-4 rounded-xl shadow-xs border border-slate-200 mb-6">
                <form method="GET" action="/admin/products" class="flex flex-col md:flex-row items-center gap-3 justify-between">
                    <div class="flex flex-col sm:flex-row items-center gap-3 w-full md:w-auto flex-1">
                        <!-- Search Input -->
                        <div class="relative w-full sm:w-80">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">🔍</span>
                            <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search title, SKU, category..." class="w-full bg-slate-50 border border-slate-200 rounded-lg pl-9 pr-3 py-2 text-xs text-slate-800 focus:outline-none focus:border-blue-600 focus:bg-white transition">
                        </div>

                        <!-- Category Filter Dropdown -->
                        <select name="category" onchange="this.form.submit()" class="w-full sm:w-48 bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-xs text-slate-700 focus:outline-none focus:border-blue-600 focus:bg-white transition">
                            <option value="">All Categories</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo htmlspecialchars($cat); ?>" <?php echo ($selectedCategory === $cat) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="flex items-center gap-3 w-full md:w-auto justify-end">
                        <!-- Sort Dropdown -->
                        <select name="sort" onchange="this.form.submit()" class="w-full sm:w-44 bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-xs text-slate-700 focus:outline-none focus:border-blue-600 focus:bg-white transition">
                            <option value="default" <?php echo ($sort === 'default') ? 'selected' : ''; ?>>Sort: Default (Newest)</option>
                            <option value="price_low" <?php echo ($sort === 'price_low') ? 'selected' : ''; ?>>Price: Low to High</option>
                            <option value="price_high" <?php echo ($sort === 'price_high') ? 'selected' : ''; ?>>Price: High to Low</option>
                            <option value="title_asc" <?php echo ($sort === 'title_asc') ? 'selected' : ''; ?>>Title: A to Z</option>
                        </select>

                        <?php if (!empty($search) || !empty($selectedCategory) || $sort !== 'default'): ?>
                            <a href="/admin/products" class="px-3.5 py-2 bg-slate-100 text-slate-600 hover:bg-slate-200 rounded-lg text-xs font-semibold transition shrink-0">Reset</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- Products Table Card -->
            <div class="bg-white rounded-xl shadow-xs border border-slate-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                                <th class="py-3.5 px-4">Image</th>
                                <th class="py-3.5 px-4">Product Title</th>
                                <th class="py-3.5 px-4">Category</th>
                                <th class="py-3.5 px-4">SKU</th>
                                <th class="py-3.5 px-4">Price</th>
                                <th class="py-3.5 px-4">Quantity</th>
                                <th class="py-3.5 px-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                            <?php if (!empty($products)): ?>
                                <?php foreach ($products as $p): ?>
                                    <tr class="hover:bg-slate-50/80 transition">
                                        <td class="py-3 px-4">
                                            <?php if (!empty($p['image1'])): ?>
                                                <img src="<?php echo htmlspecialchars($p['image1']); ?>" alt="" class="w-10 h-10 object-cover rounded-lg border border-slate-200 shadow-2xs">
                                            <?php else: ?>
                                                <div class="w-10 h-10 bg-slate-100 rounded-lg flex items-center justify-center text-xs text-slate-400 font-medium">N/A</div>
                                            <?php endif; ?>
                                        </td>
                                        <td class="py-3 px-4 font-medium text-slate-900 max-w-xs truncate" title="<?php echo htmlspecialchars($p['title']); ?>">
                                            <?php echo htmlspecialchars($p['title']); ?>
                                        </td>
                                        <td class="py-3 px-4">
                                            <?php if (!empty($p['category'])): ?>
                                                <span class="px-2.5 py-1 text-[11px] font-semibold bg-blue-50 text-blue-700 rounded-full">
                                                    <?php echo htmlspecialchars($p['category']); ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="text-slate-400 text-xs italic">Unassigned</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="py-3 px-4 text-xs font-mono text-slate-500"><?php echo htmlspecialchars($p['sku'] ?? 'N/A'); ?></td>
                                        <td class="py-3 px-4 font-semibold text-slate-900">$<?php echo number_format($p['price'], 2); ?></td>
                                        <td class="py-3 px-4">
                                            <span class="px-2.5 py-1 text-xs font-semibold bg-emerald-50 text-emerald-700 rounded-full"><?php echo $p['quantity']; ?> in stock</span>
                                        </td>
                                        <td class="py-3 px-4 text-right space-x-2">
                                            <a href="#" class="text-blue-600 hover:text-blue-800 text-xs font-semibold">Edit</a>
                                            <a href="#" class="text-rose-600 hover:text-rose-800 text-xs font-semibold">Delete</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="py-12 text-center text-slate-400 text-sm">No products found matching your search or filter.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- CSV Upload Modal -->
    <div id="importModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-black/50 backdrop-blur-xs">
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 sm:p-8 shadow-2xl relative">
            <div class="flex items-center justify-between pb-4 border-b border-slate-200 mb-6">
                <h3 class="font-bold text-xl text-slate-900">Upload Products via CSV</h3>
                <button type="button" onclick="closeImportModal()" class="text-slate-400 hover:text-slate-700 text-2xl font-bold">&times;</button>
            </div>

            <form action="/admin/products" method="POST" enctype="multipart/form-data" class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1 uppercase tracking-wider">Select CSV File (.csv)</label>
                    <input type="file" name="csv_file" accept=".csv" required class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2.5 text-xs focus:outline-none focus:border-blue-600">
                    <p class="text-[11px] text-slate-500 mt-1">Upload your CSV catalog file here to automatically import all products with exact category mapping.</p>
                </div>

                <div class="pt-4 flex justify-end gap-3 border-t border-slate-200">
                    <button type="button" onclick="closeImportModal()" class="px-5 py-2.5 bg-slate-100 text-slate-700 text-xs font-semibold rounded-lg hover:bg-slate-200">Cancel</button>
                    <button type="submit" class="px-6 py-2.5 bg-emerald-600 text-white text-xs font-semibold rounded-lg hover:bg-emerald-700 shadow-sm">Import Products</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openImportModal() {
            const modal = document.getElementById('importModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeImportModal() {
            const modal = document.getElementById('importModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>
</body>
</html>