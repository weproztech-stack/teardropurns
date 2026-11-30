<?php
// app/Models/Cart.php

class Cart {
    public static function getCartItems() {
        return $_SESSION['cart'] ?? [];
    }

    public static function add($productId, $qty = 1) {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        if (isset($_SESSION['cart'][$productId])) {
            $_SESSION['cart'][$productId] += $qty;
        } else {
            $_SESSION['cart'][$productId] = $qty;
        }
    }

    public static function update($productId, $qty) {
        if ($qty <= 0) {
            unset($_SESSION['cart'][$productId]);
        } else {
            $_SESSION['cart'][$productId] = $qty;
        }
    }

    public static function remove($productId) {
        unset($_SESSION['cart'][$productId]);
    }
}