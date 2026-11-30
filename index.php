<?php
// index.php (Permanent Front Controller & Router)

session_start();

// 1. Load Database & App Config
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/app.php';

// 2. Clean URL Path Parsing
$request_uri = $_SERVER['REQUEST_URI'];
$path = parse_url($request_uri, PHP_URL_PATH);
$path = rtrim($path, '/');
if ($path == '') {
    $path = '/';
}

// 3. Robust MVC Router Mapping
switch ($path) {
    case '/':
        require_once __DIR__ . '/app/Views/front/layouts/header.php';
        require_once __DIR__ . '/app/Views/front/home.php';
        require_once __DIR__ . '/app/Views/front/layouts/footer.php';
        break;

    case '/shop':
        require_once __DIR__ . '/app/Views/front/layouts/header.php';
        require_once __DIR__ . '/app/Views/front/shop.php';
        require_once __DIR__ . '/app/Views/front/layouts/footer.php';
        break;

    case '/product':
        require_once __DIR__ . '/app/Controllers/Front/ProductController.php';
        $controller = new ProductController();
        $controller->detail($pdo);
        break;

    case '/about':
        require_once __DIR__ . '/app/Views/front/layouts/header.php';
        require_once __DIR__ . '/app/Views/front/about.php';
        require_once __DIR__ . '/app/Views/front/layouts/footer.php';
        break;

    case '/contact':
        require_once __DIR__ . '/app/Views/front/layouts/header.php';
        require_once __DIR__ . '/app/Views/front/contact.php';
        require_once __DIR__ . '/app/Views/front/layouts/footer.php';
        break;

    case '/blog':
        require_once __DIR__ . '/app/Views/front/layouts/header.php';
        require_once __DIR__ . '/app/Views/front/blog.php';
        require_once __DIR__ . '/app/Views/front/layouts/footer.php';
        break;

    case '/blog/detail':
        require_once __DIR__ . '/app/Views/front/layouts/header.php';
        require_once __DIR__ . '/app/Views/front/blog-detail.php';
        require_once __DIR__ . '/app/Views/front/layouts/footer.php';
        break;

    case '/cart':
        require_once __DIR__ . '/app/Controllers/Front/CartController.php';
        $controller = new CartController();
        $controller->index();
        break;

    case '/checkout':
        require_once __DIR__ . '/app/Controllers/Front/CheckoutController.php';
        $controller = new CheckoutController();
        $controller->index();
        break;

    case '/order-success':
        require_once __DIR__ . '/app/Controllers/Front/CheckoutController.php';
        $controller = new CheckoutController();
        $controller->success($pdo);
        break;

    case '/order-tracking':
        require_once __DIR__ . '/app/Controllers/Front/CheckoutController.php';
        $controller = new CheckoutController();
        $controller->tracking($pdo);
        break;

    case '/privacy-policy':
        require_once __DIR__ . '/app/Views/front/layouts/header.php';
        require_once __DIR__ . '/app/Views/front/privacy-policy.php';
        require_once __DIR__ . '/app/Views/front/layouts/footer.php';
        break;

    case '/terms':
        require_once __DIR__ . '/app/Views/front/layouts/header.php';
        require_once __DIR__ . '/app/Views/front/terms.php';
        require_once __DIR__ . '/app/Views/front/layouts/footer.php';
        break;

    case '/shipping-policy':
        require_once __DIR__ . '/app/Views/front/layouts/header.php';
        require_once __DIR__ . '/app/Views/front/shipping-policy.php';
        require_once __DIR__ . '/app/Views/front/layouts/footer.php';
        break;

    case '/cookie-policy':
        require_once __DIR__ . '/app/Views/front/layouts/header.php';
        require_once __DIR__ . '/app/Views/front/cookie-policy.php';
        require_once __DIR__ . '/app/Views/front/layouts/footer.php';
        break;

    // --- B2B Wholesale / White-Label Portal Routes ---
    case '/wholesale':
        require_once __DIR__ . '/app/Controllers/Front/WholesaleController.php';
        $controller = new WholesaleController();
        $controller->index($pdo);
        break;

    case '/wholesale/register':
        require_once __DIR__ . '/app/Controllers/Front/WholesaleController.php';
        $controller = new WholesaleController();
        $controller->register($pdo);
        break;

    case '/wholesale/login':
        require_once __DIR__ . '/app/Controllers/Front/WholesaleController.php';
        $controller = new WholesaleController();
        $controller->login($pdo);
        break;

    case '/wholesale/dashboard':
        require_once __DIR__ . '/app/Controllers/Front/WholesaleController.php';
        $controller = new WholesaleController();
        $controller->dashboard($pdo);
        break;

    case '/wholesale/logout':
        if (isset($_SESSION['b2b_user_id'])) {
            unset($_SESSION['b2b_user_id'], $_SESSION['b2b_company']);
        }
        header('Location: /wholesale/login');
        exit;

    // --- Admin Authentication Routes ---
    case '/admin/login':
        require_once __DIR__ . '/app/Controllers/Admin/AdminController.php';
        $admin = new AdminController($pdo);
        $admin->login();
        break;

    case '/admin/logout':
        require_once __DIR__ . '/app/Controllers/Admin/AdminController.php';
        $admin = new AdminController($pdo);
        $admin->logout();
        break;

    // --- Admin Backend Routes ---
    case '/admin/dashboard':
        require_once __DIR__ . '/app/Controllers/Admin/AdminController.php';
        $admin = new AdminController($pdo);
        $admin->dashboard();
        break;

    case '/admin/products':
        require_once __DIR__ . '/app/Controllers/Admin/AdminController.php';
        $admin = new AdminController($pdo);
        $admin->products();
        break;

    case '/admin/orders':
        require_once __DIR__ . '/app/Controllers/Admin/AdminController.php';
        $admin = new AdminController($pdo);
        $admin->orders();
        break;

    case '/admin/wholesale':
        require_once __DIR__ . '/app/Controllers/Admin/AdminController.php';
        $admin = new AdminController($pdo);
        $admin->wholesale();
        break;

    case '/admin/blogs':
        require_once __DIR__ . '/app/Controllers/Admin/AdminController.php';
        $admin = new AdminController($pdo);
        $admin->blogs();
        break;

    case '/admin/subscriptions':
        require_once __DIR__ . '/app/Controllers/Admin/AdminController.php';
        $admin = new AdminController($pdo);
        $admin->subscriptions();
        break;

    case '/admin/storefront':
        require_once __DIR__ . '/app/Controllers/Admin/AdminController.php';
        $admin = new AdminController($pdo);
        $admin->storefront();
        break;

    // --- TinyMCE Editor Image Upload Endpoint ---
    case '/admin/upload-image':
        require_once __DIR__ . '/app/Controllers/Admin/AdminController.php';
        $admin = new AdminController($pdo);
        $admin->uploadEditorImage();
        break;

    default:
        // Clean path by removing trailing slashes and checking segments for dynamic routes (/blog/{slug} or /product/{id})
        $clean_path = trim($path, '/');
        $segments = explode('/', $clean_path);

        if (count($segments) === 2 && $segments[0] === 'blog') {
            $blog_slug = $segments[1];
            require_once __DIR__ . '/app/Views/front/layouts/header.php';
            require_once __DIR__ . '/app/Views/front/blog-detail.php';
            require_once __DIR__ . '/app/Views/front/layouts/footer.php';
            break;
        }

        http_response_code(404);
        require_once __DIR__ . '/app/Views/front/layouts/header.php';
        echo "<div class='max-w-7xl mx-auto px-4 py-24 text-center'><h1 class='text-4xl font-bold text-slate-900'>404</h1><p class='text-slate-600 mt-2'>The page you are looking for does not exist.</p><a href='/' class='mt-6 inline-block bg-slate-900 text-white px-6 py-2.5 rounded-lg font-medium'>Go Home</a></div>";
        require_once __DIR__ . '/app/Views/front/layouts/footer.php';
        break;
}