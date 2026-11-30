<?php
// app/Views/front/contact.php
?>
<div class="max-w-4xl mx-auto px-4 py-16">
    <h1 class="text-3xl font-bold text-gray-900 mb-6">Contact Us</h1>
    <p class="text-gray-600 mb-8">Have questions about our memorial urns or need custom assistance? Reach out to our 24/7 compassionate support team.</p>
    
    <form action="/contact-submit" method="POST" class="space-y-4 max-w-lg">
        <div>
            <label class="block text-sm font-medium text-gray-700">Your Name</label>
            <input type="text" name="name" required class="mt-1 block w-full border border-gray-300 rounded-md p-2 shadow-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Email Address</label>
            <input type="email" name="email" required class="mt-1 block w-full border border-gray-300 rounded-md p-2 shadow-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Message</label>
            <textarea name="message" rows="4" required class="mt-1 block w-full border border-gray-300 rounded-md p-2 shadow-sm"></textarea>
        </div>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">Send Message</button>
    </form>
</div>