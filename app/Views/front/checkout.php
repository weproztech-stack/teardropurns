<div class="max-w-3xl mx-auto px-4 py-16">
    <h1 class="text-3xl font-bold text-gray-900 mb-8">Checkout & Payment</h1>
    <form action="/checkout/process" method="POST" class="space-y-4 bg-white p-6 border rounded shadow-sm">
        <input type="hidden" name="total" value="149.00">
        <div>
            <label class="block text-sm font-medium text-gray-700">Full Name</label>
            <input type="text" name="name" required class="mt-1 block w-full border border-gray-300 rounded p-2">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Email Address</label>
            <input type="email" name="email" required class="mt-1 block w-full border border-gray-300 rounded p-2">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Phone Number</label>
            <input type="text" name="phone" required class="mt-1 block w-full border border-gray-300 rounded p-2">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Shipping Address</label>
            <textarea name="address" rows="3" required class="mt-1 block w-full border border-gray-300 rounded p-2"></textarea>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Payment Method</label>
            <select name="payment_method" class="mt-1 block w-full border border-gray-300 rounded p-2">
                <option value="COD">Cash on Delivery (COD)</option>
                <option value="Online">Online Payment (Razorpay / Stripe)</option>
            </select>
        </div>
        <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded font-semibold hover:bg-blue-700">Place Order</button>
    </form>
</div>