<?php
// app/Controllers/Admin/AdminController.php

class AdminController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;

        // Secure Authentication Middleware Check
        $current_path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $current_path = rtrim($current_path, '/');
        if ($current_path == '') { $current_path = '/'; }

        // Allow unauthenticated access only to admin login route
        if ($current_path !== '/admin/login' && empty($_SESSION['admin_logged_in'])) {
            header('Location: /admin/login');
            exit;
        }
    }

    public function login() {
        $pdo = $this->pdo;
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = trim($_POST['password'] ?? '');

            // Secure admin credentials
            $admin_user = 'admin';
            $admin_pass = 'Teardrop@2026';

            if ($username === $admin_user && $password === $admin_pass) {
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_username'] = $username;
                header('Location: /admin/dashboard');
                exit;
            } else {
                $error = 'Invalid username or password credentials.';
            }
        }

        require_once __DIR__ . '/../../Views/admin/login.php';
    }

    public function logout() {
        unset($_SESSION['admin_logged_in'], $_SESSION['admin_username']);
        header('Location: /admin/login');
        exit;
    }

    public function dashboard() {
        $pdo = $this->pdo;
        $productCount = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
        $orderCount = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
        $blogCount = $pdo->query("SELECT COUNT(*) FROM blogs")->fetchColumn();
        $subscriberCount = $pdo->query("SELECT COUNT(*) FROM subscriptions")->fetchColumn();

        require_once __DIR__ . '/../../Views/admin/dashboard.php';
    }

    public function products() {
        $pdo = $this->pdo;
        $message = '';
        $error = '';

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

                            // Clear old products for fresh exact import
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
                                $catIdx = $headerMap['category'] ?? 15;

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
                            $message = "Successfully imported " . $importedCount . " products with exact original categories!";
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

        // Search & Sorting Logic: Filled categories first, blank ones last, with optional search query
        $search = trim($_GET['search'] ?? '');
        if (!empty($search)) {
            $stmt = $pdo->prepare("SELECT * FROM products WHERE title LIKE ? OR sku LIKE ? OR category LIKE ? ORDER BY (category = '' OR category IS NULL), id DESC");
            $stmt->execute(["%$search%", "%$search%", "%$search%"]);
        } else {
            $stmt = $pdo->query("SELECT * FROM products ORDER BY (category = '' OR category IS NULL), id DESC");
        }
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

        require_once __DIR__ . '/../../Views/admin/products.php';
    }

    public function orders() {
        $pdo = $this->pdo;
        $stmt = $pdo->query("SELECT * FROM orders ORDER BY id DESC");
        $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
        require_once __DIR__ . '/../../Views/admin/orders.php';
    }

    public function wholesale() {
        $pdo = $this->pdo;
        $wholesaleUsers = [];
        $wholesaleOrders = [];

        // Fetch registered wholesale accounts from database safely
        try {
            $userStmt = $pdo->query("SELECT * FROM wholesale_users ORDER BY id DESC");
            $wholesaleUsers = $userStmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            try {
                $userStmt = $pdo->query("SELECT * FROM b2b_users ORDER BY id DESC");
                $wholesaleUsers = $userStmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (\PDOException $ex) {
                $wholesaleUsers = [];
            }
        }

        // Fetch wholesale orders/inquiries from database safely
        try {
            $orderStmt = $pdo->query("SELECT * FROM wholesale_orders ORDER BY id DESC");
            $wholesaleOrders = $orderStmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            $wholesaleOrders = [];
        }

        require_once __DIR__ . '/../../Views/admin/wholesale.php';
    }

    public function blogs() {
        $pdo = $this->pdo;
        $stmt = $pdo->query("SELECT * FROM blogs ORDER BY id DESC");
        $blogs = $stmt->fetchAll(PDO::FETCH_ASSOC);
        require_once __DIR__ . '/../../Views/admin/blogs.php';
    }

    public function subscriptions() {
        $pdo = $this->pdo;
        $stmt = $pdo->query("SELECT * FROM subscriptions ORDER BY id DESC");
        $subscribers = $stmt->fetchAll(PDO::FETCH_ASSOC);
        require_once __DIR__ . '/../../Views/admin/subscriptions.php';
    }

    // TinyMCE Editor Image Upload Handler Endpoint
    public function uploadEditorImage() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
            $file = $_FILES['file'];
            if ($file['error'] === UPLOAD_ERR_OK) {
                $fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                $allowed = ['jpg', 'jpeg', 'png', 'webp', 'avif'];
                
                if (in_array($fileExtension, $allowed)) {
                    $newFileName = 'editor_' . time() . '_' . rand(100, 999) . '.' . $fileExtension;
                    $uploadDir = $_SERVER['DOCUMENT_ROOT'] . '/uploads/';
                    
                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0755, true);
                    }
                    
                    $destPath = $uploadDir . $newFileName;
                    if (move_uploaded_file($file['tmp_name'], $destPath)) {
                        header('Content-Type: application/json');
                        echo json_encode(['location' => '/uploads/' . $newFileName]);
                        exit;
                    }
                }
            }
        }
        header('HTTP/1.1 400 Bad Request');
        exit;
    }

    public function storefront() {
        $pdo = $this->pdo;
        $message = '';
        $error = '';

        // 1. Ensure home_sliders table exists
        $pdo->exec("CREATE TABLE IF NOT EXISTS home_sliders (
            id INT AUTO_INCREMENT PRIMARY KEY,
            image_url VARCHAR(255) NOT NULL,
            title VARCHAR(255) DEFAULT '',
            subtitle VARCHAR(255) DEFAULT '',
            link_url VARCHAR(255) DEFAULT '/shop',
            sort_order INT DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");

        // 2. Ensure categories table exists with image support
        $pdo->exec("CREATE TABLE IF NOT EXISTS categories (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            slug VARCHAR(255) NOT NULL,
            image_url VARCHAR(255) DEFAULT '',
            description TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");

        // 3. Ensure shop_by_memory table exists
        $pdo->exec("CREATE TABLE IF NOT EXISTS shop_by_memory (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            subtitle VARCHAR(255) DEFAULT 'Honor a life of love',
            image_url VARCHAR(255) NOT NULL,
            link_url VARCHAR(255) DEFAULT '/shop',
            sort_order INT DEFAULT 0
        )");

        // Seed default memory cards if empty
        $memCount = $pdo->query("SELECT COUNT(*) FROM shop_by_memory")->fetchColumn();
        if ($memCount == 0) {
            $defaults = [
                ['For Father', 'Honor a life of love', 'https://images.unsplash.com/photo-1579783902614-a3fb3927b675?auto=format&fit=crop&w=700&q=80', '/shop?category=adult'],
                ['For Mother', 'Honor a life of love', 'https://images.unsplash.com/photo-1544816155-12df9643f363?auto=format&fit=crop&w=700&q=80', '/shop?category=adult'],
                ['For Spouse', 'Honor a life of love', 'https://images.unsplash.com/photo-1579783900882-c0d3dad7b119?auto=format&fit=crop&w=700&q=80', '/shop?category=adult'],
                ['For Son', 'Honor a life of love', 'https://images.unsplash.com/photo-1544816155-12df9643f363?auto=format&fit=crop&w=700&q=80', '/shop?category=adult'],
                ['For Daughter', 'Honor a life of love', 'https://images.unsplash.com/photo-1579783902614-a3fb3927b675?auto=format&fit=crop&w=700&q=80', '/shop?category=adult'],
                ['For Pets', 'Honor a life of love', 'https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=700&q=80', '/shop?category=pet'],
                ['Cremation Urns', 'Honor a life of love', 'https://images.unsplash.com/photo-1579783900882-c0d3dad7b119?auto=format&fit=crop&w=700&q=80', '/shop'],
                ['Teardrop Urns', 'Honor a life of love', 'https://images.unsplash.com/photo-1544816155-12df9643f363?auto=format&fit=crop&w=700&q=80', '/shop'],
                ['Urns for Ashes', 'Honor a life of love', 'https://images.unsplash.com/photo-1579783902614-a3fb3927b675?auto=format&fit=crop&w=700&q=80', '/shop'],
                ['Unique Urns', 'Honor a life of love', 'https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=700&q=80', '/shop']
            ];
            $stmt = $pdo->prepare("INSERT INTO shop_by_memory (title, subtitle, image_url, link_url) VALUES (?, ?, ?, ?)");
            foreach ($defaults as $d) {
                $stmt->execute($d);
            }
        }

        // Auto-sync categories from products table if categories table is empty
        $catCount = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
        if ($catCount == 0) {
            $pdo->exec("INSERT INTO categories (name, slug) 
                        SELECT DISTINCT category, LOWER(REPLACE(category, ' ', '-')) 
                        FROM products WHERE category != '' AND category IS NOT NULL");
        }

        // Handle Homepage Hero Slider Upload
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'upload_slider') {
            if (isset($_FILES['banner_image']) && $_FILES['banner_image']['error'] === UPLOAD_ERR_OK) {
                $fileTmpPath = $_FILES['banner_image']['tmp_name'];
                $fileName = $_FILES['banner_image']['name'];
                $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                
                $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'avif'];
                if (in_array($fileExtension, $allowedExtensions)) {
                    $newFileName = 'hero_banner_' . time() . '_' . rand(100, 999) . '.' . $fileExtension;
                    $uploadFileDir = $_SERVER['DOCUMENT_ROOT'] . '/uploads/';
                    
                    if (!is_dir($uploadFileDir)) {
                        mkdir($uploadFileDir, 0755, true);
                    }
                    
                    $dest_path = $uploadFileDir . $newFileName;
                    if (move_uploaded_file($fileTmpPath, $dest_path)) {
                        $imageUrl = '/uploads/' . $newFileName;
                        $title = trim($_POST['title'] ?? '');
                        $subtitle = trim($_POST['subtitle'] ?? '');
                        $linkUrl = trim($_POST['link_url'] ?? '/shop');

                        $stmt = $pdo->prepare("INSERT INTO home_sliders (image_url, title, subtitle, link_url) VALUES (?, ?, ?, ?)");
                        $stmt->execute([$imageUrl, $title, $subtitle, $linkUrl]);
                        
                        header('Location: /admin/storefront');
                        exit;
                    }
                }
            }
        }

        // Handle Slider Deletion
        if (isset($_GET['delete_slide'])) {
            $slideId = intval($_GET['delete_slide']);
            $delStmt = $pdo->prepare("DELETE FROM home_sliders WHERE id = ?");
            $delStmt->execute([$slideId]);
            header('Location: /admin/storefront');
            exit;
        }

        // Handle Shop by Memory Card Update / Image Upload
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_memory_card') {
            $memId = intval($_POST['memory_id']);
            $title = trim($_POST['title'] ?? '');
            $subtitle = trim($_POST['subtitle'] ?? '');
            $linkUrl = trim($_POST['link_url'] ?? '/shop');
            $imageUrl = $_POST['existing_image'] ?? '';

            if (isset($_FILES['memory_image']) && $_FILES['memory_image']['error'] === UPLOAD_ERR_OK) {
                $fileTmpPath = $_FILES['memory_image']['tmp_name'];
                $fileName = $_FILES['memory_image']['name'];
                $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                
                $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'avif'];
                if (in_array($fileExtension, $allowedExtensions)) {
                    $newFileName = 'mem_' . time() . '_' . rand(100, 999) . '.' . $fileExtension;
                    $uploadFileDir = $_SERVER['DOCUMENT_ROOT'] . '/uploads/';
                    
                    if (!is_dir($uploadFileDir)) {
                        mkdir($uploadFileDir, 0755, true);
                    }
                    
                    $dest_path = $uploadFileDir . $newFileName;
                    if (move_uploaded_file($fileTmpPath, $dest_path)) {
                        $imageUrl = '/uploads/' . $newFileName;
                    }
                }
            }

            $updateStmt = $pdo->prepare("UPDATE shop_by_memory SET title = ?, subtitle = ?, link_url = ?, image_url = ? WHERE id = ?");
            $updateStmt->execute([$title, $subtitle, $linkUrl, $imageUrl, $memId]);
            
            header('Location: /admin/storefront');
            exit;
        }

        // Handle Category Image Upload & Update
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_category') {
            $catId = intval($_POST['category_id']);
            $catName = trim($_POST['name'] ?? '');
            $imageUrl = $_POST['existing_image'] ?? '';

            if (isset($_FILES['category_image']) && $_FILES['category_image']['error'] === UPLOAD_ERR_OK) {
                $fileTmpPath = $_FILES['category_image']['tmp_name'];
                $fileName = $_FILES['category_image']['name'];
                $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                
                $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'avif'];
                if (in_array($fileExtension, $allowedExtensions)) {
                    $newFileName = 'cat_' . time() . '_' . rand(100, 999) . '.' . $fileExtension;
                    $uploadFileDir = $_SERVER['DOCUMENT_ROOT'] . '/uploads/';
                    
                    if (!is_dir($uploadFileDir)) {
                        mkdir($uploadFileDir, 0755, true);
                    }
                    
                    $dest_path = $uploadFileDir . $newFileName;
                    if (move_uploaded_file($fileTmpPath, $dest_path)) {
                        $imageUrl = '/uploads/' . $newFileName;
                    }
                }
            }

            $updateStmt = $pdo->prepare("UPDATE categories SET name = ?, image_url = ? WHERE id = ?");
            $updateStmt->execute([$catName, $imageUrl, $catId]);
            
            header('Location: /admin/storefront');
            exit;
        }

        $sliders = $pdo->query("SELECT * FROM home_sliders ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
        $memoryCards = $pdo->query("SELECT * FROM shop_by_memory ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);
        $categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);

        require_once __DIR__ . '/../../Views/admin/storefront.php';
    }
}
?>