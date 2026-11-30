<main class="bg-brand-cream min-h-screen py-20 flex items-center justify-center">
    <div class="max-w-md w-full bg-white rounded-3xl p-8 border border-stone-200 shadow-luxury">
        <div class="text-center mb-8">
            <h1 class="font-serif text-3xl font-bold text-brand-dark">Wholesale Portal Login</h1>
            <p class="text-xs text-stone-500 mt-1">Access bulk catalog & wholesale pricing</p>
        </div>
        <?php if (!empty($error)): ?>
            <div class="mb-4 p-3 bg-rose-50 text-rose-700 text-xs rounded-xl font-semibold"><?php echo $error; ?></div>
        <?php endif; ?>
        <form action="/wholesale/login" method="POST" class="space-y-4">
            <div>
                <label class="block text-xs font-semibold uppercase text-stone-700 mb-1">Business Email</label>
                <input type="email" name="email" required class="w-full bg-brand-softGray border border-stone-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-brand-gold">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-stone-700 mb-1">Password</label>
                <input type="password" name="password" required class="w-full bg-brand-softGray border border-stone-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-brand-gold">
            </div>
            <button type="submit" class="w-full py-3.5 bg-brand-dark text-white text-sm font-semibold rounded-xl hover:bg-stone-800 transition">Sign In to Portal</button>
        </form>
        <p class="text-center text-xs text-stone-500 mt-6">Don't have a wholesale account? <a href="/wholesale/register" class="text-brand-gold font-semibold underline">Register Here</a></p>
    </div>
</main>