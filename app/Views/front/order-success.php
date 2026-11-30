<div class="max-w-3xl mx-auto px-4 py-20 text-center">
    <h1 class="text-3xl font-bold text-green-600 mb-4">Thank You for Your Order!</h1>
    <p class="text-gray-600 mb-6">Your order has been successfully placed.</p>
    <?php if($order): ?>
        <div class="bg-gray-50 border p-6 rounded text-left max-w-md mx-auto mb-6">
            <p><strong>Order ID:</strong> #<?php echo $order['id']; ?></p>
            <p><strong>Status:</strong> <?php echo $order['status']; ?></p>
            <p><strong>Total Amount:</strong> $<?php echo $order['total_amount']; ?></p>
            <p><strong>Payment Mode:</strong> <?php echo $order['payment_method']; ?></p>
        </div>
    <?php endif; ?>
    <a href="/" class="bg-gray-900 text-white px-6 py-2 rounded">Back to Homepage</a>
</div>