<main class="bg-brand-cream min-h-screen py-20 flex items-center justify-center">
    <div class="max-w-lg w-full bg-white rounded-3xl p-8 border border-stone-200 shadow-luxury">
        <div class="text-center mb-8">
            <h1 class="font-serif text-3xl font-bold text-brand-dark">Wholesale Partner Application</h1>
            <p class="text-xs text-stone-500 mt-1">Join our B2B network for exclusive bulk rates</p>
        </div>
        <?php if (!empty($message)): ?>
            <div class="mb-4 p-3 bg-emerald-50 text-emerald-700 text-xs rounded-xl font-semibold"><?php echo $message; ?> <a href="/wholesale/login" class="underline font-bold">Login Now</a></div>
        <?php endif; ?>
        <?php if (!empty($error)): ?>
            <div class="mb-4 p-3 bg-rose-50 text-rose-700 text-xs rounded-xl font-semibold"><?php echo $error; ?></div>
        <?php endif; ?>
        <form action="/wholesale/register" method="POST" class="space-y-4">
            <div>
                <label class="block text-xs font-semibold uppercase text-stone-700 mb-1">Company / Business Name</label>
                <input type="text" name="company_name" required class="w-full bg-brand-softGray border border-stone-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-brand-gold">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-stone-700 mb-1">Contact Person Name</label>
                <input type="text" name="contact_name" required class="w-full bg-brand-softGray border border-stone-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-brand-gold">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-stone-700 mb-1">Business Email</label>
                <input type="email" name="email" required class="w-full bg-brand-softGray border border-stone-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-brand-gold">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-stone-700 mb-1">Phone Number</label>
                <input type="text" name="phone" required class="w-full bg-brand-softGray border border-stone-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-brand-gold">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-stone-700 mb-1">Password</label>
                <input type="password" name="password" required class="w-full bg-brand-softGray border border-stone-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-brand-gold">
            </div>
            <button type="submit" class="w-full py-3.5 bg-brand-gold text-brand-dark text-sm font-semibold rounded-xl hover:bg-amber-300 transition">Submit Wholesale Application</button>
        </form>
    </div>
</main>