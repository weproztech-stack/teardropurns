<?php
// app/Models/Order.php

class Order {
    public static function create($pdo, $data, $items) {
        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare("INSERT INTO orders (name, email, phone, address, total_amount, payment_method, status, created_at) VALUES (?, ?, ?, ?, ?, ?, 'Pending', NOW())");
            $stmt->execute([
                $data['name'], 
                $data['email'], 
                $data['phone'], 
                $data['address'], 
                $data['total'], 
                $data['payment_method']
            ]);
            $orderId = $pdo->lastInsertId();

            foreach ($items as $productId => $qty) {
                $itemStmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity) VALUES (?, ?, ?)");
                $itemStmt->execute([$orderId, $productId, $qty]);
            }

            $pdo->commit();
            return $orderId;
        } catch (\Exception $e) {
            $pdo->rollBack();
            return false;
        }
    }

    public static function findById($pdo, $orderId) {
        $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
        $stmt->execute([$orderId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}