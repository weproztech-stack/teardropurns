<?php
// app/Controllers/Front/CartController.php
require_once __DIR__ . '/../../Models/Cart.php';

class CartController {
    public function index() {
        $cartItems = Cart::getCartItems();
        require_once __DIR__ . '/../../Views/front/layouts/header.php';
        require_once __DIR__ . '/../../Views/front/cart.php';
        require_once __DIR__ . '/../../Views/front/layouts/footer.php';
    }

    public function add() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $productId = $_POST['product_id'] ?? 1;
            $qty = intval($_POST['quantity'] ?? 1);
            Cart::add($productId, $qty);
            header('Location: /cart');
            exit;
        }
    }

    public function remove() {
        $productId = $_GET['id'] ?? null;
        if ($productId) {
            Cart::remove($productId);
        }
        header('Location: /cart');
        exit;
    }
}