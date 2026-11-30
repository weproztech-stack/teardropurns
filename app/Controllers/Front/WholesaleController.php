<?php
// app/Controllers/Front/WholesaleController.php

class WholesaleController {
    
    public function index($pdo) {
        require_once __DIR__ . '/../../Views/front/layouts/header.php';
        require_once __DIR__ . '/../../Views/front/wholesale-index.php';
        require_once __DIR__ . '/../../Views/front/layouts/footer.php';
    }

    public function register($pdo) {
        $message = '';
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $company = trim($_POST['company_name'] ?? '');
            $name = trim($_POST['contact_name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $password = password_hash($_POST['password'] ?? '', PASSWORD_DEFAULT);

            if (!empty($company) && !empty($email) && !empty($_POST['password'])) {
                try {
                    $stmt = $pdo->prepare("INSERT INTO b2b_users (company_name, contact_name, email, phone, password, status) VALUES (?, ?, ?, ?, ?, 'approved')");
                    $stmt->execute([$company, $name, $email, $phone, $password]);
                    $userId = $pdo->lastInsertId();

                    // Generate unique referral code for the partner
                    $refCode = 'REF-' . strtoupper(substr(md5($email . time()), 0, 8));
                    $stmtRef = $pdo->prepare("INSERT INTO affiliate_referrals (b2b_user_id, referral_code) VALUES (?, ?)");
                    $stmtRef->execute([$userId, $refCode]);

                    $message = "Wholesale account created successfully! You can now log in.";
                } catch (\PDOException $e) {
                    $error = "Email already registered or database error.";
                }
            } else {
                $error = "Please fill in all required fields.";
            }
        }

        require_once __DIR__ . '/../../Views/front/layouts/header.php';
        require_once __DIR__ . '/../../Views/front/wholesale-register.php';
        require_once __DIR__ . '/../../Views/front/layouts/footer.php';
    }

    public function login($pdo) {
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            $stmt = $pdo->prepare("SELECT * FROM b2b_users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['b2b_user_id'] = $user['id'];
                $_SESSION['b2b_company'] = $user['company_name'];
                header('Location: /wholesale/dashboard');
                exit;
            } else {
                $error = "Invalid wholesale credentials.";
            }
        }

        require_once __DIR__ . '/../../Views/front/layouts/header.php';
        require_once __DIR__ . '/../../Views/front/wholesale-login.php';
        require_once __DIR__ . '/../../Views/front/layouts/footer.php';
    }

    // B2B Wholesale Dashboard with Tabs (Shop, Orders, Affiliate Referral)
    public function dashboard($pdo) {
        if (!isset($_SESSION['b2b_user_id'])) {
            header('Location: /wholesale/login');
            exit;
        }

        $userId = $_SESSION['b2b_user_id'];

        // Fetch products for wholesale shop tab
        $stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Fetch partner referral details
        $stmtRef = $pdo->prepare("SELECT * FROM affiliate_referrals WHERE b2b_user_id = ?");
        $stmtRef->execute([$userId]);
        $referral = $stmtRef->fetch(PDO::FETCH_ASSOC);

        // If referral code doesn't exist yet, create one
        if (!$referral) {
            $refCode = 'REF-' . strtoupper(substr(md5($userId . time()), 0, 8));
            $stmtIns = $pdo->prepare("INSERT INTO affiliate_referrals (b2b_user_id, referral_code) VALUES (?, ?)");
            $stmtIns->execute([$userId, $refCode]);
            
            $stmtRef = $pdo->prepare("SELECT * FROM affiliate_referrals WHERE b2b_user_id = ?");
            $stmtRef->execute([$userId]);
            $referral = $stmtRef->fetch(PDO::FETCH_ASSOC);
        }

        require_once __DIR__ . '/../../Views/front/layouts/header.php';
        require_once __DIR__ . '/../../Views/front/wholesale-dashboard.php';
        require_once __DIR__ . '/../../Views/front/layouts/footer.php';
    }
}
?>