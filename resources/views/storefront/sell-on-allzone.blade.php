<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sell Online on {{ setting('name', 'ALLZONE') }} | {{ setting('tagline', 'Bharat Ka Apna Shopping App') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif; }
    </style>
</head>
<body class="bg-white text-slate-800 antialiased selection:bg-[#2874F0] selection:text-white" x-data="{ mobileMenuOpen: false }">

    <!-- Top Announcement Bar -->
    <div class="bg-[#0F172A] text-slate-200 text-[11px] py-1.5 px-3 text-center font-medium">
        <span class="text-white font-semibold">{{ setting('name', 'ALLZONE') }} Seller Hub</span> &bull; {{ setting('tagline', 'Bharat Ka Apna Shopping App') }}
    </div>

    <!-- Sticky Navbar -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200/80 shadow-2xs">
        <div class="max-w-6xl mx-auto px-3.5 sm:px-6 h-14 sm:h-16 flex items-center justify-between gap-2">
            <div class="flex items-center gap-3 sm:gap-8 min-w-0">
                <button type="button" @click="mobileMenuOpen = !mobileMenuOpen" class="lg:hidden p-1.5 rounded-lg text-slate-600 hover:bg-slate-100 cursor-pointer" aria-label="Menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>

                <a href="{{ route('home') }}" class="flex items-center gap-2 min-w-0">
                    <img src="{{ asset('images/allzone-official-logo.jpg') }}" alt="ALLZONE" class="w-8 h-8 sm:w-9 sm:h-9 rounded-lg object-contain border border-slate-200 p-0.5 bg-white shrink-0">
                    <div class="leading-tight min-w-0">
                        <span class="block text-sm sm:text-base font-extrabold text-[#2874F0] tracking-tight truncate">{{ setting('name', 'ALLZONE') }} <span class="text-slate-800 font-bold">Seller</span></span>
                        <span class="hidden sm:block text-[10px] font-semibold text-slate-500 truncate">{{ setting('tagline', 'Bharat Ka Apna Shopping App') }}</span>
                    </div>
                </a>

                <nav class="hidden lg:flex items-center gap-6 text-xs font-semibold text-slate-600">
                    <a href="#why-sell" class="hover:text-[#2874F0] transition">Why Sell</a>
                    <a href="#journey" class="hover:text-[#2874F0] transition">How It Works</a>
                    <a href="#growth-tools" class="hover:text-[#2874F0] transition">Seller Tools</a>
                    <a href="#platform" class="hover:text-[#2874F0] transition">Platform</a>
                    <a href="#help" class="hover:text-[#2874F0] transition">Support</a>
                </nav>
            </div>

            <div class="flex items-center gap-1.5 sm:gap-2.5 shrink-0">
                <a href="{{ route('seller.login') }}" class="px-2.5 sm:px-4 py-1.5 sm:py-2 rounded-lg text-[11px] sm:text-xs font-semibold text-slate-700 hover:text-[#2874F0] hover:bg-slate-100 transition">
                    Login
                </a>
                <a href="{{ route('seller.register') }}" class="px-3.5 sm:px-4 py-1.5 sm:py-2 rounded-lg bg-[#2874F0] hover:bg-[#1e60d5] text-white text-[11px] sm:text-xs font-bold shadow-xs transition">
                    Start Selling
                </a>
            </div>
        </div>

        <!-- Mobile/Tablet Dropdown Nav -->
        <div x-show="mobileMenuOpen" x-transition style="display: none;" class="lg:hidden border-t border-slate-200 bg-white px-4 py-3 space-y-2 text-xs font-semibold text-slate-700">
            <a href="#why-sell" @click="mobileMenuOpen = false" class="block py-1.5 hover:text-[#2874F0]">Why Sell on {{ setting('name', 'ALLZONE') }}</a>
            <a href="#journey" @click="mobileMenuOpen = false" class="block py-1.5 hover:text-[#2874F0]">How It Works (5 Steps)</a>
            <a href="#growth-tools" @click="mobileMenuOpen = false" class="block py-1.5 hover:text-[#2874F0]">Seller Tools</a>
            <a href="#platform" @click="mobileMenuOpen = false" class="block py-1.5 hover:text-[#2874F0]">Platform Preview</a>
            <a href="#help" @click="mobileMenuOpen = false" class="block py-1.5 hover:text-[#2874F0]">Seller Support</a>
        </div>
    </header>

    <!-- 1. Full-Width Hero Banner + Floating Action Strip -->
    <section class="bg-[#F8FAFC] pb-8">
        <div class="bg-[#161412]">
            <a href="{{ route('seller.register') }}" class="block w-full overflow-hidden">
                <img src="{{ asset('images/seller-landing/hero-seller.jpg') }}?v={{ @filemtime(public_path('images/seller-landing/hero-seller.jpg')) ?: time() }}" alt="ALLZONE Pe Becho - Bharat Ka Apna Shopping App" class="w-full h-[210px] sm:h-[300px] md:h-[380px] lg:h-[430px] object-cover object-center block">
            </a>
        </div>

        <!-- Floating CTA Card -->
        <div class="max-w-6xl mx-auto px-4 sm:px-6 -mt-5 sm:-mt-7 relative z-10">
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-lg px-5 py-4 sm:px-7 sm:py-5 flex flex-col md:flex-row items-center justify-between gap-4">
                <div class="text-center md:text-left">
                    <h1 class="text-base sm:text-xl font-black text-slate-900 tracking-tight">
                        Sell Online Across India with <span class="text-[#2874F0]">{{ setting('name', 'ALLZONE') }}</span>
                    </h1>
                    <div class="mt-1.5 flex flex-wrap items-center justify-center md:justify-start gap-x-4 gap-y-1 text-[11px] sm:text-xs font-medium text-slate-600">
                        <span class="inline-flex items-center gap-1">
                            <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            Zero Registration Fee
                        </span>
                        <span class="inline-flex items-center gap-1">
                            <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            Generic &amp; Branded Listing
                        </span>
                        <span class="inline-flex items-center gap-1">
                            <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            Automated Rider Pickup
                        </span>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 w-full md:w-auto shrink-0">
                    <a href="{{ route('seller.register') }}" class="px-6 py-2.5 rounded-xl bg-[#2874F0] hover:bg-[#1e60d5] text-white font-bold text-xs sm:text-sm shadow-sm shadow-blue-600/20 transition inline-flex items-center justify-center gap-2">
                        <span>Start Selling Free</span>
                        <span>&rarr;</span>
                    </a>
                    <a href="{{ route('seller.login') }}" class="px-5 py-2.5 rounded-xl bg-slate-50 hover:bg-slate-100 text-slate-700 font-bold text-xs sm:text-sm border border-slate-200 transition inline-flex items-center justify-center">
                        Login to Seller Hub
                    </a>
                </div>
            </div>

            <!-- 2. Clean 4-Column Highlights -->
            <div class="mt-5 grid grid-cols-2 md:grid-cols-4 gap-3">
                <div class="p-3.5 rounded-xl bg-white border border-slate-200/80 text-center shadow-2xs">
                    <div class="text-base sm:text-lg font-black text-[#2874F0]">Free Setup</div>
                    <div class="text-[11px] text-slate-500 font-medium mt-0.5">Quick KYC &amp; Onboarding</div>
                </div>
                <div class="p-3.5 rounded-xl bg-white border border-slate-200/80 text-center shadow-2xs">
                    <div class="text-base sm:text-lg font-black text-[#2874F0]">24&times;7</div>
                    <div class="text-[11px] text-slate-500 font-medium mt-0.5">Online Storefront &amp; Orders</div>
                </div>
                <div class="p-3.5 rounded-xl bg-white border border-slate-200/80 text-center shadow-2xs">
                    <div class="text-base sm:text-lg font-black text-[#2874F0]">{{ setting('return_window_days', 7) }}-Day Cycle</div>
                    <div class="text-[11px] text-slate-500 font-medium mt-0.5">Transparent Bank Payouts</div>
                </div>
                <div class="p-3.5 rounded-xl bg-white border border-slate-200/80 text-center shadow-2xs">
                    <div class="text-base sm:text-lg font-black text-[#2874F0]">Pan-India</div>
                    <div class="text-[11px] text-slate-500 font-medium mt-0.5">ALLZONE Cargo &amp; Shiprocket</div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. Why Sellers Choose ALLZONE -->
    <section id="why-sell" class="py-10 sm:py-12 bg-white">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="max-w-xl mb-6">
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#2874F0]">Merchant Benefits</span>
                <h2 class="text-xl sm:text-2xl font-black text-slate-900 mt-0.5">
                    Why sellers choose <span class="text-[#2874F0]">{{ setting('name', 'ALLZONE') }}</span>
                </h2>
                <p class="text-xs text-slate-500 mt-1">
                    Built for Indian retailers, wholesalers, and brand owners who want simple operations and reliable settlements.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-12 gap-5 md:gap-6 items-center">
                <div class="md:col-span-7 lg:col-span-8 grid grid-cols-2 gap-2.5 sm:gap-4">
                    <div class="p-3 sm:p-5 rounded-xl sm:rounded-2xl border border-slate-200/90 bg-white shadow-2xs hover:border-[#2874F0]/50 hover:shadow-md transition-all duration-200 space-y-1.5 sm:space-y-2">
                        <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-lg sm:rounded-xl bg-gradient-to-br from-[#2874F0] to-[#1D4ED8] text-white flex items-center justify-center shadow-xs">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        </div>
                        <h3 class="text-xs sm:text-sm font-bold text-slate-900">Pan-India Reach</h3>
                        <p class="text-[11px] sm:text-xs text-slate-500 leading-relaxed">Sell electronics, appliances &amp; essentials across India from one dashboard.</p>
                    </div>

                    <div class="p-3 sm:p-5 rounded-xl sm:rounded-2xl border border-slate-200/90 bg-white shadow-2xs hover:border-[#2874F0]/50 hover:shadow-md transition-all duration-200 space-y-1.5 sm:space-y-2">
                        <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-lg sm:rounded-xl bg-gradient-to-br from-[#2874F0] to-[#1D4ED8] text-white flex items-center justify-center shadow-xs">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <h3 class="text-xs sm:text-sm font-bold text-slate-900">Easy Listing</h3>
                        <p class="text-[11px] sm:text-xs text-slate-500 leading-relaxed">List items under default Generic brand or apply for Brand Registry.</p>
                    </div>

                    <div class="p-3 sm:p-5 rounded-xl sm:rounded-2xl border border-slate-200/90 bg-white shadow-2xs hover:border-[#2874F0]/50 hover:shadow-md transition-all duration-200 space-y-1.5 sm:space-y-2">
                        <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-lg sm:rounded-xl bg-gradient-to-br from-[#2874F0] to-[#1D4ED8] text-white flex items-center justify-center shadow-xs">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                        </div>
                        <h3 class="text-xs sm:text-sm font-bold text-slate-900">Clear Payouts</h3>
                        <p class="text-[11px] sm:text-xs text-slate-500 leading-relaxed">Track sales, commission, GST &amp; COD remittance in Earnings Ledger.</p>
                    </div>

                    <div class="p-3 sm:p-5 rounded-xl sm:rounded-2xl border border-slate-200/90 bg-white shadow-2xs hover:border-[#2874F0]/50 hover:shadow-md transition-all duration-200 space-y-1.5 sm:space-y-2">
                        <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-lg sm:rounded-xl bg-gradient-to-br from-[#2874F0] to-[#1D4ED8] text-white flex items-center justify-center shadow-xs">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        </div>
                        <h3 class="text-xs sm:text-sm font-bold text-slate-900">Seller Support</h3>
                        <p class="text-[11px] sm:text-xs text-slate-500 leading-relaxed">Built-in Support Desk tickets, return QC &amp; automated pickup tracking.</p>
                    </div>
                </div>

                <div class="md:col-span-5 lg:col-span-4 flex justify-center">
                    <div class="p-2.5 rounded-3xl bg-gradient-to-b from-[#EFF6FF] to-slate-50 border border-blue-100 shadow-sm w-full max-w-[290px]">
                        <img src="{{ asset('images/seller-landing/woman-seller.jpg') }}" alt="Indian Merchant Partner" class="w-full h-[260px] sm:h-[280px] rounded-2xl object-cover object-top">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. Built for Every Indian Seller -->
    <section class="py-10 sm:py-12 bg-[#F8FAFC] border-y border-slate-200/80">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 mb-6">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#2874F0]">Seller Categories</span>
                    <h2 class="text-xl sm:text-2xl font-black text-slate-900 mt-0.5">
                        Built for <span class="text-[#2874F0]">Every Indian Business</span>
                    </h2>
                </div>
                <a href="{{ route('seller.register') }}" class="text-xs font-bold text-[#2874F0] hover:underline shrink-0">Register Your Business &rarr;</a>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 gap-2.5 sm:gap-4">
                <div class="p-3.5 sm:p-5 rounded-xl sm:rounded-2xl bg-white border border-slate-200 border-t-4 border-t-[#2874F0] shadow-2xs space-y-1.5 sm:space-y-2">
                    <span class="inline-block px-2 py-0.5 rounded-full bg-blue-50 text-[#2874F0] text-[9px] sm:text-[10px] font-bold uppercase">Retailers</span>
                    <h3 class="text-xs sm:text-sm font-bold text-slate-900">Electronics &amp; Shops</h3>
                    <p class="text-[11px] sm:text-xs text-slate-500 leading-relaxed">Take your local shop online with GST invoicing &amp; doorstep parcel pickup.</p>
                </div>
                <div class="p-3.5 sm:p-5 rounded-xl sm:rounded-2xl bg-white border border-slate-200 border-t-4 border-t-emerald-500 shadow-2xs space-y-1.5 sm:space-y-2">
                    <span class="inline-block px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-[9px] sm:text-[10px] font-bold uppercase">Wholesalers</span>
                    <h3 class="text-xs sm:text-sm font-bold text-slate-900">Distributors &amp; Bulk</h3>
                    <p class="text-[11px] sm:text-xs text-slate-500 leading-relaxed">Process high-volume orders with Smart Groups, bulk labels &amp; Mark RTD.</p>
                </div>
                <div class="col-span-2 md:col-span-1 p-3.5 sm:p-5 rounded-xl sm:rounded-2xl bg-white border border-slate-200 border-t-4 border-t-amber-500 shadow-2xs space-y-1.5 sm:space-y-2">
                    <span class="inline-block px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 text-[9px] sm:text-[10px] font-bold uppercase">Brands &amp; D2C</span>
                    <h3 class="text-xs sm:text-sm font-bold text-slate-900">Registered &amp; Generic Brands</h3>
                    <p class="text-[11px] sm:text-xs text-slate-500 leading-relaxed">Verify your trademark in Brand Registry or list immediately under Generic.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. Your Journey on ALLZONE -->
    <section id="journey" class="py-10 sm:py-12 bg-white">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 text-left sm:text-center">
            <span class="text-[11px] font-bold uppercase tracking-wider text-[#2874F0]">Simple Onboarding</span>
            <h2 class="text-xl sm:text-2xl font-black text-slate-900 mt-0.5">
                <span class="text-[#2874F0]">Your Journey</span> on {{ setting('name', 'ALLZONE') }}
            </h2>
            <p class="text-xs text-slate-500 mt-1">Go from registration to your first bank settlement in 5 clear steps.</p>

            <div class="mt-6 grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-2.5 sm:gap-3.5 text-left">
                @php
                    $journeySteps = [
                        ['num' => '01', 'title' => 'Create Account', 'desc' => 'Sign up with business details, GSTIN, and bank account.'],
                        ['num' => '02', 'title' => 'List Products', 'desc' => 'Add SKUs, pricing, tax %, and images (Generic or Branded).'],
                        ['num' => '03', 'title' => 'Accept & Pack', 'desc' => 'Accept incoming orders and print 4x6 thermal labels.'],
                        ['num' => '04', 'title' => 'Rider Pickup', 'desc' => 'Mark RTD for automatic AWB & courier rider pickup.'],
                        ['num' => '05', 'title' => 'Bank Payout', 'desc' => 'Receive verified settlements directly to your bank account.'],
                    ];
                @endphp
                @foreach($journeySteps as $idx => $jStep)
                    <div class="p-3 sm:p-4 rounded-xl sm:rounded-2xl bg-[#F8FAFC] border border-slate-200/90 shadow-2xs hover:border-[#2874F0] hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 space-y-1.5 sm:space-y-2 {{ $idx === 4 ? 'col-span-2 md:col-span-1' : '' }}">
                        <div class="flex items-center justify-between">
                            <span class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-[#2874F0] text-white text-[11px] sm:text-xs font-black flex items-center justify-center shadow-xs">{{ $jStep['num'] }}</span>
                            @if($idx < 4)
                                <span class="hidden lg:inline text-slate-300 font-bold text-sm">&rarr;</span>
                            @endif
                        </div>
                        <h3 class="text-xs sm:text-sm font-bold text-slate-900">{{ $jStep['title'] }}</h3>
                        <p class="text-[11px] text-slate-500 leading-relaxed">{{ $jStep['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 6. Seller Tools -->
    <section id="growth-tools" class="py-10 sm:py-12 bg-[#F1F5FB] border-y border-slate-200/80">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="mb-6">
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#2874F0]">Seller Suite</span>
                <h2 class="text-xl sm:text-2xl font-black text-slate-900 mt-0.5">
                    <span class="text-[#2874F0]">Powerful Tools</span> Included in Seller Hub
                </h2>
                <p class="text-xs text-slate-600 mt-1">
                    Everything you need to run your online business efficiently from day one.
                </p>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-3 gap-2.5 sm:gap-4">
                @php
                    $tools = [
                        ['title' => 'Forward Orders', 'desc' => 'Upcoming, To Accept, To Pack & To Dispatch in one clean console.', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
                        ['title' => 'Cargo & Tracking', 'desc' => 'Instant AWB with ALLZONE Cargo & Shiprocket plus live rider tracking.', 'icon' => 'M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0'],
                        ['title' => 'Returns & QC', 'desc' => 'Review return claims, record QC pass/fail, and manage restocking.', 'icon' => 'M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6'],
                        ['title' => 'ALLZONE Ads', 'desc' => 'Promote products on storefront search and category banners.', 'icon' => 'M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z'],
                        ['title' => 'Earnings Ledger', 'desc' => 'Download GST invoices, settlement PDFs & CSV commission reports.', 'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
                        ['title' => 'Seller Mobile App', 'desc' => 'Manage orders, stock & payouts anytime from your Android phone.', 'icon' => 'M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z'],
                    ];
                @endphp
                @foreach($tools as $tool)
                    <div class="p-3 sm:p-5 rounded-xl sm:rounded-2xl bg-white border border-slate-200/90 shadow-2xs hover:border-[#2874F0] hover:ring-2 hover:ring-[#2874F0]/10 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 flex flex-col justify-between gap-2 sm:gap-3">
                        <div class="space-y-1.5 sm:space-y-2">
                            <div class="flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-3">
                                <span class="w-8 h-8 sm:w-9 sm:h-9 rounded-lg sm:rounded-xl bg-blue-50 text-[#2874F0] flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $tool['icon'] }}"/></svg>
                                </span>
                                <h3 class="text-xs sm:text-sm font-bold text-slate-900">{{ $tool['title'] }}</h3>
                            </div>
                            <p class="text-[11px] sm:text-xs text-slate-500 leading-relaxed">{{ $tool['desc'] }}</p>
                        </div>
                        <a href="{{ route('seller.register') }}" class="text-[11px] font-bold text-[#2874F0] hover:underline">Get Started &rarr;</a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 7. Dark Premium Platform Sneak Peek -->
    <section id="platform" class="py-10 sm:py-12 bg-white">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="rounded-3xl bg-gradient-to-br from-[#0F172A] via-[#1E293B] to-[#0F172A] text-white p-6 sm:p-9 grid grid-cols-1 md:grid-cols-12 gap-6 items-center shadow-xl">
                <div class="md:col-span-5 space-y-3 text-center md:text-left">
                    <span class="inline-block px-2.5 py-0.5 rounded-full bg-blue-500/20 text-blue-300 border border-blue-400/30 text-[10px] font-bold uppercase tracking-wider">Platform Preview</span>
                    <h2 class="text-xl sm:text-2xl font-black text-white">Unified Seller Hub on Web &amp; Mobile</h2>
                    <p class="text-xs text-slate-300 leading-relaxed">
                        Smart Groups bulk order processing, 4&times;6 thermal shipping labels, live rider pickup status, and settlement reports &mdash; designed for speed and clarity.
                    </p>
                    <div class="pt-1">
                        <a href="{{ route('seller.login') }}" class="w-full sm:w-auto inline-flex justify-center px-5 py-2.5 rounded-xl bg-[#FFE500] hover:bg-[#f5dc00] text-slate-900 text-xs font-extrabold shadow-md transition">
                            Open Seller Console &rarr;
                        </a>
                    </div>
                </div>
                <div class="md:col-span-7">
                    <img src="{{ asset('images/seller-landing/platform-mockup.jpg') }}" alt="ALLZONE Seller Hub Dashboard Preview" class="w-full h-auto rounded-2xl shadow-lg border border-white/10 object-contain bg-white">
                </div>
            </div>
        </div>
    </section>

    <!-- 8. Seller Help & Inquiry Card -->
    <section id="help" class="py-10 sm:py-12 bg-[#F8FAFC] border-t border-slate-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 grid grid-cols-1 md:grid-cols-12 gap-6 md:gap-8 items-center">
            <div class="md:col-span-7">
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 sm:p-7 space-y-4">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#2874F0]">Onboarding Support</span>
                        <h2 class="text-xl sm:text-2xl font-black text-slate-900 mt-0.5">
                            We are happy to <span class="text-[#2874F0]">help you</span>
                        </h2>
                        <p class="text-xs text-slate-500 mt-1">
                            Have questions about seller onboarding, KYC, or logistics? Send us a query and our team will contact you.
                        </p>
                    </div>

                    @if(session('inquiry_success'))
                        <div class="p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold">
                            ✓ {{ session('inquiry_success') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('sell.on.allzone.inquiry') }}" class="space-y-3">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <input type="text" name="name" required placeholder="Full Name *" class="w-full h-10 px-3.5 rounded-xl border border-slate-200 bg-slate-50/70 text-xs focus:bg-white focus:outline-none focus:border-[#2874F0]">
                            <input type="text" name="contact" required placeholder="Mobile / Email *" class="w-full h-10 px-3.5 rounded-xl border border-slate-200 bg-slate-50/70 text-xs focus:bg-white focus:outline-none focus:border-[#2874F0]">
                        </div>
                        <select name="topic" class="w-full h-10 px-3.5 rounded-xl border border-slate-200 bg-slate-50/70 text-xs text-slate-700 focus:bg-white focus:outline-none focus:border-[#2874F0]">
                            <option value="Registration & KYC">Registration &amp; KYC</option>
                            <option value="Commission & Payouts">Commission &amp; Payouts</option>
                            <option value="Logistics & Rider Pickup">Logistics &amp; Rider Pickup</option>
                            <option value="Brand Approval">Brand Approval</option>
                        </select>
                        <textarea name="message" required rows="3" placeholder="Type Your Message *" class="w-full p-3.5 rounded-xl border border-slate-200 bg-slate-50/70 text-xs focus:bg-white focus:outline-none focus:border-[#2874F0]"></textarea>
                        <button type="submit" class="w-full sm:w-auto px-6 py-2.5 rounded-xl bg-[#2874F0] hover:bg-[#1e60d5] text-white text-xs font-bold shadow-xs transition cursor-pointer">
                            Send Query
                        </button>
                    </form>
                </div>
            </div>

            <div class="md:col-span-5 flex justify-center">
                <img src="{{ asset('images/seller-landing/support-illustration.jpg') }}" alt="ALLZONE Seller Support" class="w-full max-w-[240px] sm:max-w-[280px] rounded-3xl bg-white p-4 border border-slate-200 shadow-sm">
            </div>
        </div>
    </section>

    <!-- 9. Dark Footer -->
    <footer class="bg-[#0F172A] text-slate-300 pt-9 pb-6">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 space-y-6">
            <div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-white text-center mb-4">Popular categories to sell on {{ setting('name', 'ALLZONE') }}</h3>
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-2 text-xs text-slate-400">
                    @forelse($categories as $cat)
                        <a href="{{ route('seller.register') }}" class="hover:text-white transition truncate">Sell {{ $cat->name }} Online</a>
                    @empty
                        <span>Sell Electronics Online</span>
                        <span>Sell Home Appliances Online</span>
                        <span>Sell Kitchen Gadgets Online</span>
                        <span>Sell Mobile Accessories Online</span>
                    @endforelse
                </div>
            </div>

            <div class="border-t border-slate-800 pt-6 grid grid-cols-2 sm:grid-cols-4 gap-5 text-xs">
                <div class="space-y-1.5">
                    <h4 class="font-bold text-white">Sell Online</h4>
                    <ul class="space-y-1 text-slate-400">
                        <li><a href="{{ route('seller.register') }}" class="hover:text-white">Create Seller Account</a></li>
                        <li><a href="{{ route('seller.login') }}" class="hover:text-white">Seller Login</a></li>
                        <li><a href="#journey" class="hover:text-white">How It Works</a></li>
                    </ul>
                </div>
                <div class="space-y-1.5">
                    <h4 class="font-bold text-white">Seller Tools</h4>
                    <ul class="space-y-1 text-slate-400">
                        <li><a href="#growth-tools" class="hover:text-white">Forward Orders Console</a></li>
                        <li><a href="#growth-tools" class="hover:text-white">Cargo &amp; Shiprocket</a></li>
                        <li><a href="#platform" class="hover:text-white">Platform Preview</a></li>
                    </ul>
                </div>
                <div class="space-y-1.5">
                    <h4 class="font-bold text-white">Support &amp; Legal</h4>
                    <ul class="space-y-1 text-slate-400">
                        <li><a href="#help" class="hover:text-white">Seller Helpdesk</a></li>
                        <li><a href="{{ route('pages.show', 'privacy-policy') }}" class="hover:text-white">Privacy Policy</a></li>
                        <li><a href="{{ route('pages.show', 'terms-of-service') }}" class="hover:text-white">Terms of Service</a></li>
                        <li><a href="{{ route('home') }}" class="hover:text-white">Shop on {{ setting('name', 'ALLZONE') }}</a></li>
                    </ul>
                </div>
                <div class="space-y-1.5">
                    <h4 class="font-bold text-white">{{ setting('name', 'ALLZONE') }}</h4>
                    <p class="text-[11px] text-slate-400">{{ setting('tagline', 'Bharat Ka Apna Shopping App') }}</p>
                    <p class="text-[11px] text-slate-400">Operated by {{ setting('company_name', 'SK Refrigeration') }}</p>
                </div>
            </div>

            <div class="border-t border-slate-800 pt-4 flex flex-col sm:flex-row items-center justify-between gap-2 text-[11px] text-slate-400 text-center sm:text-left">
                <div>&copy; {{ date('Y') }} {{ setting('name', 'ALLZONE') }}. All rights reserved.</div>
                <div>{{ setting('tagline', 'Bharat Ka Apna Shopping App') }}</div>
            </div>
        </div>
    </footer>
</body>
</html>
