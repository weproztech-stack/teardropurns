<?php
// app/Views/front/layouts/header.php
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teardrop Urns - Premium Memorial Urns & Keepsakes</title>
    <meta name="description" content="Handcrafted memorial brass, marble, and wooden urns for human and pet ashes.">
    
    <!-- Google Fonts: Cormorant Garamond & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        serif: ['"Cormorant Garamond"', 'serif'],
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            cream: '#FDFBF7',
                            dark: '#1C1917',
                            gold: '#C5A059',
                            goldLight: '#E8D5B5',
                            softGray: '#F5F2EB',
                            muted: '#78716C',
                            sand: '#FAF7F2'
                        }
                    },
                    boxShadow: {
                        'luxury': '0 20px 40px -15px rgba(28, 25, 23, 0.07)',
                        'subtle': '0 4px 20px -2px rgba(197, 160, 89, 0.12)'
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="/assets/css/style.css">
    
    <!-- Marquee & Mega Menu Animations -->
    <style>
        @keyframes marquee {
            0% { transform: translateX(0%); }
            100% { transform: translateX(-50%); }
        }
        .animate-marquee {
            display: flex;
            width: max-content;
            animation: marquee 25s linear infinite;
        }
        .animate-marquee:hover {
            animation-play-state: paused;
        }
        .group:hover .mega-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }
    </style>
</head>
<body class="bg-brand-cream text-brand-dark font-sans antialiased selection:bg-brand-gold selection:text-white flex flex-col min-h-screen">

    <!-- Top Sliding Marquee Announcement Bar -->
    <div class="bg-[#181634] text-white text-[11px] font-semibold py-2.5 overflow-hidden whitespace-nowrap shadow-inner relative z-50">
        <div class="animate-marquee flex items-center space-x-12 tracking-widest uppercase">
            <span class="flex items-center gap-3"><span class="text-brand-gold">✦</span> LASTING TRIBUTES</span>
            <span class="flex items-center gap-3"><span class="text-brand-gold">✦</span> DESIGNED WITH CARE & MEANING</span>
            <span class="flex items-center gap-3"><span class="text-brand-gold">✦</span> LUXURY HANDMADE MEMORIAL ART</span>
            <span class="flex items-center gap-3"><span class="text-brand-gold">✦</span> CREATED TO KEEP THEIR MEMORY CLOSE</span>
            <span class="flex items-center gap-3"><span class="text-brand-gold">✦</span> CRAFTED TO HONOR BEAUTIFUL LIVES</span>
            <!-- Duplicate for seamless infinite loop -->
            <span class="flex items-center gap-3"><span class="text-brand-gold">✦</span> LASTING TRIBUTES</span>
            <span class="flex items-center gap-3"><span class="text-brand-gold">✦</span> DESIGNED WITH CARE & MEANING</span>
            <span class="flex items-center gap-3"><span class="text-brand-gold">✦</span> LUXURY HANDMADE MEMORIAL ART</span>
            <span class="flex items-center gap-3"><span class="text-brand-gold">✦</span> CREATED TO KEEP THEIR MEMORY CLOSE</span>
            <span class="flex items-center gap-3"><span class="text-brand-gold">✦</span> CRAFTED TO HONOR BEAUTIFUL LIVES</span>
        </div>
    </div>

    <!-- Main Navigation Bar -->
    <header class="sticky top-0 z-40 bg-brand-cream/95 backdrop-blur-md border-b border-stone-200/80 transition-all shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            
            <!-- Mobile Drawer Trigger Button -->
            <button onclick="toggleMobileNav()" aria-label="Open Navigation Menu" class="md:hidden p-2 rounded-xl text-brand-dark hover:bg-brand-softGray focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 12h16m-7 6h7"/></svg>
            </button>

            <!-- Brand Identity / Logo Image Setup -->
            <div class="flex-shrink-0 flex items-center">
                <a href="/" class="flex items-center select-none">
                    <img src="/assets/images/logo.jpeg" alt="Teardrop Urns Logo" class="h-10 sm:h-12 w-auto object-contain">
                </a>
            </div>

            <!-- Desktop Navigation Links with Perfect Aligned Mega Menus -->
            <nav class="hidden md:flex items-center space-x-6 text-[13px] font-medium tracking-wide text-brand-dark/85 uppercase">
                <a href="/" class="hover:text-brand-gold transition-colors py-2">Home</a>

                <!-- Mega Menu: By Category -->
                <div class="relative group py-2">
                    <button class="flex items-center gap-1 hover:text-brand-gold transition-colors focus:outline-none">
                        By Category <svg class="w-3.5 h-3.5 transition-transform group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div class="mega-menu absolute left-0 top-full w-[860px] bg-white rounded-2xl shadow-2xl border border-stone-200 p-8 opacity-0 invisible transform translate-y-2 transition-all duration-300 z-50 grid grid-cols-4 gap-6 text-left normal-case">
                        <div>
                            <h4 class="text-xs font-bold uppercase tracking-wider text-brand-gold mb-3 font-sans">Shop By Size</h4>
                            <ul class="space-y-2 text-xs text-stone-600 font-normal">
                                <li><a href="/shop?size=extra-small" class="hover:text-brand-gold hover:underline underline-offset-4 transition block">Extra Small ( 3 Cubic Inches / 3 Teaspoon )</a></li>
                                <li><a href="/shop?size=small" class="hover:text-brand-gold hover:underline underline-offset-4 transition block">Small (6 Inch tall / 10 Cubic Inches)</a></li>
                                <li><a href="/shop?size=medium-40" class="hover:text-brand-gold hover:underline underline-offset-4 transition block">Medium ( 40 Cubic Inches )</a></li>
                                <li><a href="/shop?size=medium-60" class="hover:text-brand-gold hover:underline underline-offset-4 transition block">Medium ( 60 Cubic Inches )</a></li>
                                <li><a href="/shop?size=large-10" class="hover:text-brand-gold hover:underline underline-offset-4 transition block">Large 10 Inches tall ( 156 Cubic Inches )</a></li>
                                <li><a href="/shop?size=large-12" class="hover:text-brand-gold hover:underline underline-offset-4 transition block">Large 12 Inches tall ( 220 Cubic Inches )</a></li>
                                <li><a href="/shop?size=extra-large" class="hover:text-brand-gold hover:underline underline-offset-4 transition block">Extra Large ( 13 Inches tall ( 300 Cubic Inches )</a></li>
                                <li><a href="/shop?size=double-companion" class="hover:text-brand-gold hover:underline underline-offset-4 transition block">Double Adult / Companion Urn ( 440 Cubic Inches )</a></li>
                            </ul>
                        </div>
                        <div>
                            <h4 class="text-xs font-bold uppercase tracking-wider text-brand-gold mb-3 font-sans">Trending Categories</h4>
                            <ul class="space-y-2.5 text-xs text-stone-600 font-normal">
                                <li><a href="/shop" class="hover:text-brand-gold transition">Popular Urns</a></li>
                                <li><a href="/shop" class="hover:text-brand-gold transition">Cremation Urns</a></li>
                                <li><a href="/shop" class="hover:text-brand-gold transition">Unique Urns</a></li>
                                <li><a href="/shop" class="hover:text-brand-gold transition">Custom Urns</a></li>
                            </ul>
                        </div>
                        <div>
                            <h4 class="text-xs font-bold uppercase tracking-wider text-brand-gold mb-3 font-sans">Recommendations</h4>
                            <ul class="space-y-2.5 text-xs text-stone-600 font-normal">
                                <li><a href="/shop" class="hover:text-brand-gold transition">Urns For Mom</a></li>
                                <li><a href="/shop" class="hover:text-brand-gold transition">Urns For Dad</a></li>
                                <li><a href="/shop" class="hover:text-brand-gold transition">Urns On Sale</a></li>
                                <li><a href="/shop?category=adult" class="hover:text-brand-gold transition">Adult Urns</a></li>
                            </ul>
                        </div>
                        <div>
                            <h4 class="text-xs font-bold uppercase tracking-wider text-brand-gold mb-3 font-sans">Shop By Design</h4>
                            <ul class="space-y-2.5 text-xs text-stone-600 font-normal">
                                <li><a href="/shop" class="hover:text-brand-gold transition">Teardrop Urns</a></li>
                                <li><a href="/shop" class="hover:text-brand-gold transition">Heart Urns</a></li>
                                <li><a href="/shop" class="hover:text-brand-gold transition">Marble Urns</a></li>
                                <li><a href="/shop" class="hover:text-brand-gold transition">Wooden Urns</a></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Mega Menu: Pet Urns -->
                <div class="relative group py-2">
                    <button class="flex items-center gap-1 hover:text-brand-gold transition-colors focus:outline-none">
                        Pet Urns <svg class="w-3.5 h-3.5 transition-transform group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div class="mega-menu absolute left-0 top-full w-[260px] bg-white rounded-2xl shadow-2xl border border-stone-200 p-6 opacity-0 invisible transform translate-y-2 transition-all duration-300 z-50 text-left normal-case">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-brand-gold mb-3 font-sans">Pet Memorials</h4>
                        <ul class="space-y-2.5 text-xs text-stone-600 font-normal">
                            <li><a href="/shop?category=pet" class="hover:text-brand-gold transition">Dog Cremation Urns</a></li>
                            <li><a href="/shop?category=pet" class="hover:text-brand-gold transition">Cat Cremation Urns</a></li>
                            <li><a href="/shop?category=pet" class="hover:text-brand-gold transition">Pet Keepsake Hearts</a></li>
                            <li><a href="/shop?category=pet" class="hover:text-brand-gold transition">Engraved Portrait Urns</a></li>
                        </ul>
                    </div>
                </div>

                <a href="/shop" class="hover:text-brand-gold transition-colors py-2">Shop Urns</a>
                <a href="/about" class="hover:text-brand-gold transition-colors py-2">About Us</a>
                <a href="/blog" class="hover:text-brand-gold transition-colors py-2">Blog</a>
                <a href="/contact" class="hover:text-brand-gold transition-colors py-2">Contact</a>
            </nav>

            <!-- Right Action Buttons (Cart, Track Order & Sign In) -->
            <div class="flex items-center space-x-3 sm:space-x-4">
                
                <!-- Cart Button with Dynamic Count -->
                <?php 
                    $cartCount = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0; 
                ?>
                <a href="/cart" class="group relative text-brand-dark hover:text-brand-gold flex items-center gap-2 font-medium text-xs sm:text-sm transition-all bg-brand-softGrays hover:bg-brand-gold/10 px-3.5 py-2 rounded-full border border-stone-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-stone-700 group-hover:text-brand-gold transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                    <span class="hidden sm:inline">Cart</span>
                    <span class="bg-brand-gold text-white text-[10px] font-bold rounded-full h-4 w-4 flex items-center justify-center shadow-xs"><?php echo $cartCount; ?></span>
                </a>

                <!-- Desktop Account / Order Tracking Buttons -->
                <div class="hidden lg:flex items-center space-x-2">
                    <a href="/order-tracking" class="text-xs font-semibold text-stone-700 hover:text-brand-gold border border-stone-300 px-3.5 py-2 rounded-xl transition-all">
                        Track Order
                    </a>
                    <a href="/account/login" class="bg-brand-dark text-white text-xs font-semibold px-4 py-2 rounded-xl hover:bg-stone-800 transition-all shadow-sm">
                        Sign In
                    </a>
                </div>

            </div>
        </div>
    </header>

    <!-- Mobile Slide Navigation Drawer -->
    <div id="mobileDrawer" class="fixed inset-0 z-50 transform -translate-x-full transition-transform duration-300 ease-in-out md:hidden flex">
        <div class="w-4/5 max-w-sm bg-brand-cream h-full shadow-2xl p-6 flex flex-col justify-between overflow-y-auto">
            <div>
                <div class="flex items-center justify-between pb-6 border-b border-stone-200">
                    <div>
                        <img src="/assets/images/logo.png" alt="Logo" class="h-8 w-auto object-contain">
                    </div>
                    <button onclick="toggleMobileNav()" class="p-2 text-stone-500 hover:text-brand-dark">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <nav class="mt-6 flex flex-col space-y-4 text-sm font-medium uppercase tracking-wide text-brand-dark">
                    <a href="/" onclick="toggleMobileNav()" class="py-2 border-b border-stone-100 hover:text-brand-gold">Home</a>
                    <a href="/shop" onclick="toggleMobileNav()" class="py-2 border-b border-stone-100 hover:text-brand-gold">Shop Urns</a>
                    <a href="/shop?category=adult" onclick="toggleMobileNav()" class="py-2 border-b border-stone-100 hover:text-brand-gold pl-4 text-xs font-normal">↳ Adult Urns</a>
                    <a href="/shop?category=pet" onclick="toggleMobileNav()" class="py-2 border-b border-stone-100 hover:text-brand-gold pl-4 text-xs font-normal">↳ Pet Urns</a>
                    <a href="/shop?category=keepsake" onclick="toggleMobileNav()" class="py-2 border-b border-stone-100 hover:text-brand-gold pl-4 text-xs font-normal">↳ Keepsakes</a>
                    <a href="/about" onclick="toggleMobileNav()" class="py-2 border-b border-stone-100 hover:text-brand-gold">About Us</a>
                    <a href="/blog" onclick="toggleMobileNav()" class="py-2 border-b border-stone-100 hover:text-brand-gold">Blog</a>
                    <a href="/contact" onclick="toggleMobileNav()" class="py-2 hover:text-brand-gold">Contact</a>
                </nav>
            </div>
            <div class="pt-6 border-t border-stone-200 space-y-3">
                <a href="/order-tracking" class="block text-center w-full border border-stone-300 py-2.5 rounded-xl text-xs font-semibold text-brand-dark">Track Order</a>
                <a href="/account/login" class="block text-center w-full bg-brand-dark text-white py-2.5 rounded-xl text-xs font-semibold">Sign In</a>
            </div>
        </div>
        <div onclick="toggleMobileNav()" class="flex-1 bg-black/40 backdrop-blur-xs"></div>
    </div>

    <!-- Mobile Drawer Toggle Script -->
    <script>
        function toggleMobileNav() {
            const drawer = document.getElementById('mobileDrawer');
            drawer.classList.toggle('-translate-x-full');
        }
    </script>