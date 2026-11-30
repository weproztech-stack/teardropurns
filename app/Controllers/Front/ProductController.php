<?php
// app/Controllers/Front/ProductController.php

class ProductController {
    public function detail($pdo) {
        $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
        
        $product = null;
        if ($id > 0) {
            $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
            $stmt->execute([$id]);
            $product = $stmt->fetch(PDO::FETCH_ASSOC);
        }

        if (!$product) {
            http_response_code(404);
            require_once __DIR__ . '/../../Views/front/layouts/header.php';
            echo "<div class='max-w-7xl mx-auto px-4 py-24 text-center'><h1 class='text-4xl font-bold text-slate-900'>Product Not Found</h1><p class='text-slate-600 mt-2'>The product you are looking for does not exist or has been removed.</p><a href='/shop' class='mt-6 inline-block bg-slate-900 text-white px-6 py-2.5 rounded-lg font-medium'>Back to Shop</a></div>";
            require_once __DIR__ . '/../../Views/front/layouts/footer.php';
            return;
        }

        require_once __DIR__ . '/../../Views/front/layouts/header.php';
        require_once __DIR__ . '/../../Views/front/product-detail.php';
        require_once __DIR__ . '/../../Views/front/layouts/footer.php';
    }
}
?>