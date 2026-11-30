<?php
// app/Controllers/Front/CheckoutController.php
require_once __DIR__ . '/../../Models/Cart.php';
require_once __DIR__ . '/../../Models/Order.php';

class CheckoutController {
    public function index() {
        $cartItems = Cart::getCartItems();
        if (empty($cartItems)) {
            header('Location: /cart');
            exit;
        }
        require_once __DIR__ . '/../../Views/front/layouts/header.php';
        require_once __DIR__ . '/../../Views/front/checkout.php';
        require_once __DIR__ . '/../../Views/front/layouts/footer.php';
    }

    public function process($pdo) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => $_POST['name'] ?? '',
                'email' => $_POST['email'] ?? '',
                'phone' => $_POST['phone'] ?? '',
                'address' => $_POST['address'] ?? '',
                'total' => $_POST['total'] ?? 149.00,
                'payment_method' => $_POST['payment_method'] ?? 'COD'
            ];
            
            $items = Cart::getCartItems();
            $orderId = Order::create($pdo, $data, $items);

            if ($orderId) {
                unset($_SESSION['cart']); // Clear cart after order
                header("Location: /order-success?id=" . $orderId);
                exit;
            } else {
                echo "Order placement failed. Please try again.";
            }
        }
    }

    public function success($pdo) {
        $orderId = $_GET['id'] ?? null;
        $order = $orderId ? Order::findById($pdo, $orderId) : null;

        require_once __DIR__ . '/../../Views/front/layouts/header.php';
        require_once __DIR__ . '/../../Views/front/order-success.php';
        require_once __DIR__ . '/../../Views/front/layouts/footer.php';
    }

    public function tracking($pdo) {
        $order = null;
        if (isset($_GET['order_id'])) {
            $order = Order::findById($pdo, $_GET['order_id']);
        }
        require_once __DIR__ . '/../../Views/front/layouts/header.php';
        require_once __DIR__ . '/../../Views/front/order-tracking.php';
        require_once __DIR__ . '/../../Views/front/layouts/footer.php';
    }
}