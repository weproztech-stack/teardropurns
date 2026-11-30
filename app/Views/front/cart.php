<div class="max-w-7xl mx-auto px-4 py-16">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Shopping Cart</h1>
    <?php if(empty($cartItems)): ?>
        <p class="text-gray-600">Your cart is empty. <a href="/shop" class="text-blue-600 underline">Explore shop</a></p>
    <?php else: ?>
        <div class="space-y-4">
            <?php foreach($cartItems as $id => $qty): ?>
                <div class="flex justify-between items-center border-b pb-4">
                    <div>
                        <h3 class="font-semibold text-lg">Product ID: #<?php echo $id; ?></h3>
                        <p class="text-sm text-gray-500">Quantity: <?php echo $qty; ?></p>
                    </div>
                    <a href="/cart/remove?id=<?php echo $id; ?>" class="text-red-600 text-sm hover:underline">Remove</a>
                </div>
            <?php endforeach; ?>
            <div class="mt-8 flex justify-between items-center">
                <a href="/shop" class="bg-gray-200 text-gray-800 px-4 py-2 rounded">Continue Shopping</a>
                <a href="/checkout" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">Proceed to Checkout</a>
            </div>
        </div>
    <?php endif; ?>
</div>