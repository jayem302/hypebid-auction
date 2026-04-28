<template>
    <div class="min-h-screen bg-[#fafafa] font-sans text-gray-900 flex flex-col overflow-x-hidden antialiased selection:bg-blue-600 selection:text-white scroll-smooth">
        
        <nav class="bg-white/80 backdrop-blur-xl border-b border-gray-200/60 sticky top-0 z-50 transition-all duration-500">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16 lg:h-20">
                    
                    <div class="flex items-center gap-4 lg:gap-8 animate-fade-in">
                        <button @click="isMobileMenuOpen = true" class="lg:hidden p-2 -ml-2 text-gray-400 hover:text-gray-900 transition-colors focus:outline-none rounded-xl hover:bg-gray-100">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                        </button>

                        <div class="shrink-0 flex justify-center font-black">
                            <Link href="/" class="relative flex items-center group outline-none">
                                <div class="bg-gray-900 rounded-xl text-white h-8 md:h-10 px-2.5 md:px-3.5 flex items-center justify-center transition-all duration-500 group-hover:md:px-6 relative overflow-hidden font-black shadow-lg shadow-gray-900/20 group-hover:shadow-blue-500/30">
                                    <span class="font-black text-xl tracking-tighter z-10 transition-transform duration-500 group-hover:scale-110 italic">H</span>
                                    <span class="max-w-0 overflow-hidden whitespace-nowrap text-[9px] tracking-[0.4em] font-black transition-all duration-500 group-hover:max-w-[120px] group-hover:ml-3 uppercase italic hidden md:block">AUCTION</span>
                                </div>
                                <div class="flex flex-col ml-3 md:ml-4 leading-none text-left font-black">
                                    <span class="text-xl font-black tracking-[-0.04em] uppercase transition-all group-hover:tracking-[0.05em] duration-500 text-gray-900">HYPEBID</span>
                                    <span class="text-[7.5px] tracking-[0.45em] text-blue-600 uppercase mt-0.5 font-bold">Auction Marketplace</span>
                                </div>
                            </Link>
                        </div>
                    </div>

                    <div class="flex items-center gap-5 animate-fade-in delay-100">
                        <div class="hidden lg:flex items-center relative group">
                            <svg class="absolute left-4 w-4 h-4 text-gray-400 group-focus-within:text-blue-600 transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            <input type="text" placeholder="Search auctions or LOT#" class="w-72 bg-gray-100/80 hover:bg-gray-100 border border-transparent focus:border-blue-500/50 focus:bg-white text-[13px] rounded-full pl-10 pr-10 py-2.5 outline-none transition-all duration-300 font-medium text-gray-900 placeholder-gray-500 shadow-inner focus:shadow-[0_0_0_4px_rgba(37,99,235,0.06)]">
                        </div>

                        <div class="hidden sm:block w-px h-5 bg-gray-200"></div>

                        <div v-if="!currentUser" class="hidden sm:flex items-center gap-4">
                            <a href="/login" class="text-[13px] font-semibold text-gray-500 hover:text-gray-900 transition-colors px-1">Sign in</a>
                            <a href="/register" class="text-[13px] font-semibold text-white bg-blue-600 px-5 py-2.5 rounded-full hover:bg-blue-700 shadow-[0_4px_14px_rgba(37,99,235,0.3)] transition-all duration-200">Start Bidding</a>
                        </div>
                        
                        <div v-else class="relative group">
                            <button class="flex items-center gap-3.5 focus:outline-none p-1.5 rounded-xl hover:bg-gray-100/80 transition-colors duration-300">
                                <div class="text-right hidden md:block leading-none">
                                    <p class="text-[13px] font-bold text-gray-900 tracking-tight">{{ currentUser.name }}</p>
                                    <p class="text-[10px] font-bold text-blue-600 uppercase tracking-widest mt-1">Status: Verified</p>
                                </div>
                                <div class="h-10 w-10 rounded-full bg-gradient-to-br from-gray-800 to-gray-900 text-white flex items-center justify-center font-black text-lg transition-transform duration-300 group-hover:scale-105 shadow-md">
                                    {{ currentUser.name.charAt(0) }}
                                </div>
                            </button>
                            <div class="absolute right-0 mt-2 w-48 bg-white border border-gray-100 rounded-xl shadow-[0_10px_40px_rgba(0,0,0,0.08)] opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 py-1.5 z-50 transform origin-top-right group-hover:scale-100 scale-95 overflow-hidden">
                                <a :href="route('profile.edit')" class="flex items-center gap-2.5 px-4 py-2 text-[13px] font-medium text-gray-600 hover:text-blue-600 hover:bg-blue-50/50 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    Account Settings
                                </a>
                                <Link :href="route('logout')" method="post" as="button" class="w-full flex items-center gap-2.5 px-4 py-2 text-[13px] font-medium text-red-500 hover:bg-red-50/50 transition-colors text-left">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                    Sign out
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="lg:hidden border-t border-gray-100/50 px-4 py-3 bg-white animate-fade-in delay-200 overflow-hidden">
                <div class="flex items-center relative">
                    <svg class="absolute left-3.5 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <input type="text" placeholder="Search LOT# or items..." class="w-full bg-gray-100 border border-transparent text-[13px] rounded-full pl-10 pr-4 py-2.5 outline-none font-medium focus:bg-white focus:border-blue-500 focus:ring-[3px] focus:ring-blue-500/10 transition-all shadow-inner placeholder:text-gray-500">
                </div>
            </div>
        </nav>

        <div v-if="isMobileMenuOpen" class="fixed inset-0 z-[60] lg:hidden">
            <div class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm transition-opacity" @click="isMobileMenuOpen = false"></div>
            <div class="fixed inset-y-0 left-0 w-4/5 max-w-sm bg-white shadow-2xl flex flex-col transition-transform transform">
                <div class="px-6 py-5 flex items-center justify-between border-b border-gray-100">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-gray-900 rounded-xl flex items-center justify-center shadow-md">
                            <span class="text-white font-black italic text-xl">H</span>
                        </div>
                        <span class="text-xl font-black tracking-tighter text-gray-900 leading-none">HYPE<span class="text-blue-600">BID</span><br><span class="text-[9px] text-gray-400 uppercase tracking-widest font-bold">Auction</span></span>
                    </div>
                    <button @click="isMobileMenuOpen = false" class="p-2 text-gray-400 hover:text-gray-900 bg-gray-100 rounded-lg transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                <div class="flex-1 overflow-y-auto py-6 px-6 space-y-8">
                    <nav class="space-y-4">
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Menu</p>
                        <a href="/auctions" class="block text-[15px] font-semibold text-gray-900 hover:text-blue-600 transition-colors rounded-lg py-1">Live Auctions</a>
                        <template v-if="currentUser?.role === 'seller'">
                            <a href="/dashboard" class="block text-[15px] font-medium text-gray-600 hover:text-gray-900 transition-colors">My Inventory</a>
                        </template>
                        <template v-if="currentUser?.role === 'admin'">
                            <a href="/admin/dashboard" class="block text-[15px] font-medium text-gray-600 hover:text-gray-900 transition-colors">Admin Panel</a>
                        </template>
                        <template v-if="currentUser?.role === 'bidder'">
                            <a href="#" class="block text-[15px] font-medium text-gray-600 hover:text-gray-900 transition-colors">Watchlist</a>
                        </template>
                    </nav>
                </div>
                <div v-if="!currentUser" class="p-6 border-t border-gray-100 bg-gray-50/50 space-y-3">
                    <a href="/register" class="block w-full text-center text-[14px] font-semibold text-white bg-gray-900 hover:bg-black py-3 rounded-lg shadow-sm transition-colors">Create Account</a>
                    <a href="/login" class="block w-full text-center text-[14px] font-semibold text-gray-700 bg-white border border-gray-200 hover:bg-gray-50 py-3 rounded-lg shadow-sm transition-colors">Sign In</a>
                </div>
            </div>
        </div>

        <main class="flex-grow">
            
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-12">
                <div class="bg-[#09090b] rounded-[1.5rem] sm:rounded-[2rem] overflow-hidden relative flex flex-col justify-center min-h-[440px] sm:min-h-[560px] group shadow-[0_30px_60px_rgba(0,0,0,0.2)]">
                    <div class="absolute inset-0 bg-gradient-to-r from-gray-900 via-[#09090b] to-transparent z-10"></div>
                    <div class="absolute inset-0 opacity-[0.05] transition-transform duration-1000 group-hover:scale-105" style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 32px 32px;"></div>
                    <div class="absolute top-[-30%] right-[-10%] w-[100%] sm:w-[70%] h-[120%] rounded-full bg-blue-600/20 blur-[100px] sm:blur-[140px] z-0 pointer-events-none transition-all duration-1000 group-hover:bg-blue-500/30"></div>
                    
                    <div class="relative z-20 p-6 sm:p-14 md:p-20 max-w-3xl">
                        <div class="inline-flex items-center gap-2.5 px-4 py-2 bg-white/10 backdrop-blur-lg border border-white/10 text-white font-bold text-[9px] sm:text-[10px] tracking-widest uppercase rounded-full mb-6 sm:mb-8 shadow-2xl animate-fade-in delay-100">
                            <span class="relative flex h-2 w-2">
                              <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                              <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                            </span>
                            Live Auctions Open
                        </div>
                        <h1 class="text-4xl sm:text-5xl md:text-7xl font-black text-white leading-[1.1] tracking-tight mb-5 sm:mb-6">
                            <span class="block animate-fade-up delay-200">Name your price.</span>
                            <span class="block text-transparent bg-clip-text bg-gradient-to-r from-blue-400 via-indigo-300 to-white animate-fade-up delay-300">Win the deal.</span>
                        </h1>
                        <p class="text-[15px] sm:text-lg text-gray-400/90 mb-8 sm:mb-10 font-medium max-w-xl leading-relaxed animate-fade-up delay-400">
                            Score massive discounts on premium electronics, home goods, and overstock items. Everything starts at just ₱10. Join the thrill of the auction today.
                        </p>
                        
                        <div class="flex flex-col sm:flex-row gap-4 animate-fade-up delay-500">
                            <a href="/auctions" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold text-[15px] py-3.5 sm:py-4 px-8 rounded-full shadow-[0_4px_20px_0_rgba(37,99,235,0.4)] hover:shadow-[0_6px_25px_rgba(37,99,235,0.6)] transition-all duration-200 inline-flex items-center justify-center gap-2 group/btn">
                                Browse Auctions
                                <svg class="w-4 h-4 text-blue-200 transform group-hover/btn:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                            </a>
                            <a v-if="!currentUser" href="/register" class="bg-white/10 hover:bg-white/20 border border-white/10 backdrop-blur text-white font-semibold text-[15px] py-3.5 sm:py-4 px-8 rounded-full transition-all duration-200 inline-flex items-center justify-center">
                                Create Free Account
                            </a>
                            <a v-else-if="currentUser.role === 'admin' || currentUser.role === 'seller'" :href="currentUser.role === 'admin' ? '/admin/dashboard' : '/dashboard'" class="bg-white/10 hover:bg-white/20 border border-white/10 backdrop-blur text-white font-semibold text-[15px] py-3.5 sm:py-4 px-8 rounded-full transition-all duration-200 inline-flex items-center justify-center">
                                Go to Dashboard
                            </a>
                        </div>
                    </div>
                </div>

                <div class="mt-6 bg-white border border-gray-200 rounded-2xl py-4 sm:py-5 px-6 shadow-sm flex flex-col sm:flex-row justify-center sm:justify-between items-start sm:items-center gap-4 sm:gap-6 animate-fade-up delay-600">
                    <div class="flex items-center gap-3 text-gray-700 font-semibold text-[13px]">
                        <div class="w-8 h-8 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg></div>
                        Guaranteed Inspected
                    </div>
                    <div class="hidden sm:block w-px h-8 bg-gray-200"></div>
                    <div class="flex items-center gap-3 text-gray-700 font-semibold text-[13px]">
                        <div class="w-8 h-8 rounded-full bg-purple-50 text-purple-600 flex items-center justify-center"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg></div>
                        Local Warehouse Pickup
                    </div>
                    <div class="hidden md:block w-px h-8 bg-gray-200"></div>
                    <div class="flex items-center gap-3 text-gray-700 font-semibold text-[13px]">
                        <div class="w-8 h-8 rounded-full bg-green-50 text-green-600 flex items-center justify-center"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg></div>
                        Premium Open-Box Deals
                    </div>
                </div>
            </div>

            <div class="bg-white border-t border-gray-100/80 pb-20 pt-12 sm:pt-16 shadow-[0_-1px_3px_rgba(0,0,0,0.02)]">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 animate-fade-up delay-200">
                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-end mb-8 sm:mb-10 gap-4">
                        <div class="max-w-xl">
                            <h2 class="text-3xl sm:text-4xl font-black tracking-tight text-gray-950 mb-2 sm:mb-3">Shop by Category</h2>
                            <p class="text-[14px] sm:text-[15px] text-gray-500 font-medium leading-relaxed">Find massive discounts on thousands of items. From latest tech gadgets to living room sofas.</p>
                        </div>
                        <a href="/auctions" class="hidden sm:inline-flex items-center gap-1.5 text-[14px] font-bold text-blue-600 bg-blue-50 hover:bg-blue-100 px-5 py-2.5 rounded-full transition-colors group">
                            View All Items
                            <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </a>
                    </div>

                    <div class="grid grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-6 staggered-animation-container">
                        <a v-for="(cat, index) in categories" :key="cat.name" :href="cat.link" class="relative group overflow-hidden rounded-[1.25rem] sm:rounded-[2rem] aspect-[4/5] sm:aspect-[4/3] animate-staggered-fade-up block shadow-sm border border-gray-200/50 bg-gray-100" :style="`animation-delay: ${100 + index * 50}ms`">
                            <img :src="cat.image" :alt="cat.name" class="absolute inset-0 w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700 ease-in-out" />
                            
                            <div class="absolute inset-0 bg-gradient-to-t from-gray-950/90 via-gray-900/30 to-transparent opacity-80 group-hover:opacity-95 transition-opacity duration-500"></div>
                            
                            <div class="absolute inset-0 p-4 sm:p-8 flex flex-col justify-end">
                                <h3 class="text-[16px] sm:text-2xl font-black text-white tracking-tight mb-0.5 sm:mb-1 transform translate-y-1 group-hover:translate-y-0 transition-transform duration-300">{{ cat.name }}</h3>
                                <span class="text-[10px] sm:text-[12px] font-bold text-blue-400 opacity-0 group-hover:opacity-100 transform translate-y-3 group-hover:translate-y-0 transition-all duration-300 uppercase tracking-widest flex items-center gap-1">
                                    Explore <span class="hidden sm:inline">Items</span> <svg class="w-3 h-3 sm:w-3.5 sm:h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path></svg>
                                </span>
                            </div>
                        </a>
                    </div>

                    <a href="/auctions" class="sm:hidden flex items-center justify-center mt-6 text-[14px] font-bold text-gray-700 border border-gray-200 bg-white py-3.5 rounded-xl shadow-sm hover:bg-gray-50 transition-colors">
                        View All Categories
                    </a>
                </div>
            </div>

            <div class="relative bg-[#fafafa] border-t border-gray-100/50 py-16 lg:py-20 overflow-hidden">
                <div class="absolute inset-0 opacity-[0.4]" style="background-image: radial-gradient(#d4d4d8 1px, transparent 1px); background-size: 40px 40px;"></div>
                
                <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 z-10">
                    <div class="text-center max-w-2xl mx-auto mb-10 sm:mb-14 animate-fade-up delay-200">
                        <div class="inline-flex items-center gap-2 px-3 py-1 bg-white border border-gray-200 text-gray-600 font-bold text-[10px] tracking-widest uppercase rounded-full mb-4 sm:mb-5 shadow-sm">Simple Process</div>
                        <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black tracking-tight text-gray-950 mb-4 sm:mb-5">How Hypebid Works</h2>
                        <p class="text-[15px] sm:text-[16px] text-gray-500 font-medium leading-relaxed max-w-xl mx-auto">Your path to scoring massive discounts on premium goods is simple, secure, and transparent.</p>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 sm:gap-8 relative">
                        <div class="hidden lg:block absolute top-[5rem] left-[15%] w-[70%] z-0 pointer-events-none">
                            <svg class="w-full h-8 overflow-visible" viewBox="0 0 100 10" preserveAspectRatio="none">
                                <path d="M0,5 Q50,15 100,5" fill="none" stroke="url(#lineGradient)" stroke-width="0.5" stroke-dasharray="2,2" class="opacity-50"></path>
                                <defs>
                                    <linearGradient id="lineGradient" x1="0%" y1="0%" x2="100%" y2="0%">
                                        <stop offset="0%" stop-color="#3b82f6" stop-opacity="0" />
                                        <stop offset="50%" stop-color="#3b82f6" stop-opacity="1" />
                                        <stop offset="100%" stop-color="#3b82f6" stop-opacity="0" />
                                    </linearGradient>
                                </defs>
                            </svg>
                        </div>

                        <div class="relative z-10 bg-white rounded-[1.5rem] sm:rounded-[2rem] p-8 sm:p-10 overflow-hidden group shadow-[0_10px_40px_-10px_rgba(0,0,0,0.05)] hover:shadow-[0_20px_50px_-10px_rgba(37,99,235,0.15)] hover:-translate-y-2 transition-all duration-500 border border-gray-100 animate-staggered-fade-up delay-300">
                            <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-gray-200 to-gray-300 group-hover:from-blue-400 group-hover:to-blue-600 transition-colors duration-500"></div>
                            <span class="absolute -bottom-8 -right-4 text-[100px] sm:text-[130px] font-black text-gray-50 group-hover:text-blue-50 transition-colors duration-500 pointer-events-none select-none tracking-tighter">01</span>
                            <div class="relative z-10">
                                <div class="w-14 h-14 sm:w-16 sm:h-16 bg-gray-50 border border-gray-100 group-hover:bg-blue-50 group-hover:border-blue-100 rounded-2xl flex items-center justify-center mb-6 sm:mb-8 text-gray-400 group-hover:text-blue-600 transition-all duration-500 group-hover:scale-110 shadow-sm">
                                    <svg class="w-6 h-6 sm:w-7 sm:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 21h7a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v11m0 5l4.879-4.879m0 0a3 3 0 104.243-4.242 3 3 0 00-4.243 4.242z"></path></svg>
                                </div>
                                <h3 class="text-[20px] sm:text-[22px] font-black text-gray-950 mb-2 sm:mb-3 tracking-tight">Browse & Discover</h3>
                                <p class="text-[14px] sm:text-[15px] text-gray-500 font-medium leading-relaxed">Search through thousands of inspected, high-quality open-box and returned items.</p>
                            </div>
                        </div>

                        <div class="relative z-10 bg-white rounded-[1.5rem] sm:rounded-[2rem] p-8 sm:p-10 overflow-hidden group shadow-[0_10px_40px_-10px_rgba(0,0,0,0.05)] hover:shadow-[0_20px_50px_-10px_rgba(37,99,235,0.15)] hover:-translate-y-2 transition-all duration-500 border border-gray-100 animate-staggered-fade-up delay-400">
                            <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-gray-200 to-gray-300 group-hover:from-indigo-400 group-hover:to-indigo-600 transition-colors duration-500"></div>
                            <span class="absolute -bottom-8 -right-4 text-[100px] sm:text-[130px] font-black text-gray-50 group-hover:text-indigo-50 transition-colors duration-500 pointer-events-none select-none tracking-tighter">02</span>
                            <div class="relative z-10">
                                <div class="w-14 h-14 sm:w-16 sm:h-16 bg-gray-50 border border-gray-100 group-hover:bg-indigo-50 group-hover:border-indigo-100 rounded-2xl flex items-center justify-center mb-6 sm:mb-8 text-gray-400 group-hover:text-indigo-600 transition-all duration-500 group-hover:scale-110 shadow-sm">
                                    <svg class="w-6 h-6 sm:w-7 sm:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                                </div>
                                <h3 class="text-[20px] sm:text-[22px] font-black text-gray-950 mb-2 sm:mb-3 tracking-tight">Place Your Bid</h3>
                                <p class="text-[14px] sm:text-[15px] text-gray-500 font-medium leading-relaxed">Join the live auction action. Place your maximum bid or bid in real-time to secure your win.</p>
                            </div>
                        </div>

                        <div class="relative z-10 bg-white rounded-[1.5rem] sm:rounded-[2rem] p-8 sm:p-10 overflow-hidden group shadow-[0_10px_40px_-10px_rgba(0,0,0,0.05)] hover:shadow-[0_20px_50px_-10px_rgba(37,99,235,0.15)] hover:-translate-y-2 transition-all duration-500 border border-gray-100 animate-staggered-fade-up delay-500">
                            <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-gray-200 to-gray-300 group-hover:from-blue-400 group-hover:to-blue-600 transition-colors duration-500"></div>
                            <span class="absolute -bottom-8 -right-4 text-[100px] sm:text-[130px] font-black text-gray-50 group-hover:text-blue-50 transition-colors duration-500 pointer-events-none select-none tracking-tighter">03</span>
                            <div class="relative z-10">
                                <div class="w-14 h-14 sm:w-16 sm:h-16 bg-gray-50 border border-gray-100 group-hover:bg-blue-50 group-hover:border-blue-100 rounded-2xl flex items-center justify-center mb-6 sm:mb-8 text-gray-400 group-hover:text-blue-600 transition-all duration-500 group-hover:scale-110 shadow-sm">
                                    <svg class="w-6 h-6 sm:w-7 sm:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10m-3 10a1 1 0 11-2 0 1 1 0 012 0zM10 17a1 1 0 11-2 0 1 1 0 012 0z"></path></svg>
                                </div>
                                <h3 class="text-[20px] sm:text-[22px] font-black text-gray-950 mb-2 sm:mb-3 tracking-tight">Pick Up or Deliver</h3>
                                <p class="text-[14px] sm:text-[15px] text-gray-500 font-medium leading-relaxed">Pay securely online. Collect it at our warehouse location or have it delivered directly.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-20 lg:mb-32 animate-fade-in delay-600 relative z-20 -mt-8 lg:-mt-10">
                <div class="bg-[#050505] rounded-[2rem] sm:rounded-[2.5rem] p-8 sm:p-12 lg:p-20 text-center text-white relative overflow-hidden shadow-[0_30px_60px_-15px_rgba(0,0,0,0.5)] group/cta border border-gray-800">
                    <div class="absolute top-[-50%] right-[-10%] w-[80%] h-[150%] bg-blue-600/20 blur-[120px] rounded-full pointer-events-none transition-all duration-1000 group-hover/cta:bg-blue-500/30"></div>
                    <div class="absolute bottom-[-50%] left-[-10%] w-[60%] h-[120%] bg-indigo-600/15 blur-[100px] rounded-full pointer-events-none transition-all duration-1000 group-hover/cta:bg-indigo-500/25"></div>
                    <div class="absolute inset-0 opacity-[0.15] mix-blend-overlay" style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 32px 32px;"></div>

                    <div class="relative z-10 max-w-3xl mx-auto">
                        <h2 class="text-3xl sm:text-4xl md:text-6xl font-black mb-4 sm:mb-6 tracking-tight leading-tight">Never Miss a Great Deal</h2>
                        <p class="text-[14px] sm:text-[16px] lg:text-[18px] font-medium text-gray-400 mb-8 sm:mb-10 leading-relaxed max-w-2xl mx-auto">Join thousands of smart shoppers. Create an account today and get notified about our latest warehouse events, overstock deals, and trending auctions.</p>
                        
                        <div class="flex flex-col sm:flex-row gap-3 sm:gap-4 justify-center items-center">
                            <a v-if="!currentUser" href="/register" class="bg-white text-black font-bold text-[14px] px-6 sm:px-8 py-3.5 sm:py-4 rounded-full shadow-[inset_0_-2px_4px_rgba(0,0,0,0.1)] hover:bg-gray-100 transition-colors w-full sm:w-auto text-center">
                                Create Free Account
                            </a>
                            <a v-else-if="currentUser.role === 'admin' || currentUser.role === 'seller'" :href="currentUser.role === 'admin' ? '/admin/dashboard' : '/dashboard'" class="bg-white text-black font-bold text-[14px] px-6 sm:px-8 py-3.5 sm:py-4 rounded-full shadow-[inset_0_-2px_4px_rgba(0,0,0,0.1)] hover:bg-gray-100 transition-colors w-full sm:w-auto text-center">
                                Go to Dashboard
                            </a>
                            <a href="/auctions" class="bg-white/5 border border-white/10 backdrop-blur-md text-white font-bold text-[14px] px-6 sm:px-8 py-3.5 sm:py-4 rounded-full hover:bg-white/10 shadow-[inset_0_1px_0_rgba(255,255,255,0.1)] transition-colors w-full sm:w-auto text-center">
                                Browse Live Auctions
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <footer class="bg-[#050505] text-white pt-16 lg:pt-20 pb-8 relative overflow-hidden">
            <div class="absolute top-0 left-0 w-full h-[1px] bg-gradient-to-r from-transparent via-gray-800 to-transparent"></div>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-10 md:gap-12 lg:gap-8 mb-16 lg:mb-20">
                    <div class="md:col-span-12 lg:col-span-4 pr-0 lg:pr-12">
                        <Link href="/" class="flex items-center gap-2.5 mb-5 sm:mb-6 outline-none group inline-flex">
                            <div class="bg-white rounded-lg text-black h-8 px-2.5 flex items-center justify-center font-black shadow-sm group-hover:bg-gray-200 transition-colors">
                                <span class="italic text-lg">H</span>
                            </div>
                            <span class="text-xl font-black tracking-tight text-white">HYPE<span class="text-blue-500">BID</span></span>
                        </Link>
                        <p class="text-gray-400 text-[13px] leading-relaxed mb-6 sm:mb-8 font-medium">
                            The premier online auction marketplace for open-box, overstock, and premium returned goods. Bid smart, win big, and get it delivered fast.
                        </p>
                        <div class="inline-flex items-center gap-2.5 px-3.5 py-2 bg-white/5 border border-white/10 rounded-full">
                            <span class="relative flex h-2.5 w-2.5">
                              <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                              <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-green-500"></span>
                            </span>
                            <span class="text-[12px] font-medium text-gray-300">All systems operational</span>
                        </div>
                    </div>

                    <div class="md:col-span-12 lg:col-span-8 grid grid-cols-2 md:grid-cols-4 gap-8">
                        <div>
                            <h4 class="text-white font-semibold text-[13px] mb-4 sm:mb-5">Marketplace</h4>
                            <ul class="space-y-3 sm:space-y-3.5">
                                <li><a href="/auctions" class="text-gray-400 hover:text-white text-[13px] transition-colors">Live Auctions</a></li>
                                <li><a href="#" class="text-gray-400 hover:text-white text-[13px] transition-colors">Past Results</a></li>
                                <li><a href="#" class="text-gray-400 hover:text-white text-[13px] transition-colors">Categories</a></li>
                                <li><a href="#" class="text-gray-400 hover:text-white text-[13px] transition-colors">Locations & Pickup</a></li>
                            </ul>
                        </div>
                        <div>
                            <h4 class="text-white font-semibold text-[13px] mb-4 sm:mb-5">Company</h4>
                            <ul class="space-y-3 sm:space-y-3.5">
                                <li><a href="#" class="text-gray-400 hover:text-white text-[13px] transition-colors">About Us</a></li>
                                <li><a href="#" class="text-gray-400 hover:text-white text-[13px] transition-colors">Careers</a></li>
                                <li><a href="/register" class="text-gray-400 hover:text-white text-[13px] transition-colors">Become a Seller</a></li>
                            </ul>
                        </div>
                        <div>
                            <h4 class="text-white font-semibold text-[13px] mb-4 sm:mb-5">Support</h4>
                            <ul class="space-y-3 sm:space-y-3.5">
                                <li><a href="#" class="text-gray-400 hover:text-white text-[13px] transition-colors">Help Center</a></li>
                                <li><a href="#" class="text-gray-400 hover:text-white text-[13px] transition-colors">Bidding Guide</a></li>
                                <li><a href="#" class="text-gray-400 hover:text-white text-[13px] transition-colors">Contact Us</a></li>
                            </ul>
                        </div>
                        <div>
                            <h4 class="text-white font-semibold text-[13px] mb-4 sm:mb-5">Legal</h4>
                            <ul class="space-y-3 sm:space-y-3.5">
                                <li><a href="#" class="text-gray-400 hover:text-white text-[13px] transition-colors">Terms of Service</a></li>
                                <li><a href="#" class="text-gray-400 hover:text-white text-[13px] transition-colors">Privacy Policy</a></li>
                                <li><a href="#" class="text-gray-400 hover:text-white text-[13px] transition-colors">Auction Rules</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="border-t border-white/10 pt-6 sm:pt-8 flex flex-col md:flex-row items-center justify-between gap-4 sm:gap-6 text-center md:text-left">
                    <div class="flex flex-col sm:flex-row items-center gap-2 sm:gap-4 text-gray-500 text-[12px] sm:text-[13px]">
                        <p>&copy; 2026 Hypebid Inc. All rights reserved.</p>
                        <span class="hidden sm:inline text-gray-700">|</span>
                        <p>Powered by: <span class="font-bold text-gray-300">Deexus Global Solutions</span></p>
                    </div>
                </div>
            </div>
        </footer>
    </div>
</template>

<style scoped>
@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes fadeUp {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}

.animate-fade-in { animation: fadeIn 0.8s ease-out forwards; opacity: 0; }
.animate-fade-up { animation: fadeUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards; opacity: 0; }
.animate-staggered-fade-up { animation: fadeUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards; opacity: 0; }

.delay-100 { animation-delay: 100ms; }
.delay-200 { animation-delay: 200ms; }
.delay-300 { animation-delay: 300ms; }
.delay-400 { animation-delay: 400ms; }
.delay-500 { animation-delay: 500ms; }
.delay-600 { animation-delay: 600ms; }
</style>

<script setup>
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';

defineProps({
    currentUser: Object,
});

const isMobileMenuOpen = ref(false);

const categories = [
    { 
        name: 'Electronics', 
        link: '/auctions?category=electronics', 
        image: 'https://images.unsplash.com/photo-1498049794561-7780e7231661?q=80&w=600&auto=format&fit=crop' 
    },
    { 
        name: 'Home & Garden', 
        link: '/auctions?category=home-and-garden', 
        image: 'https://images.unsplash.com/photo-1484154218962-a197022b5858?q=80&w=600&auto=format&fit=crop' 
    },
    { 
        name: 'Appliances', 
        link: '/auctions?category=appliances', 
        image: 'https://images.unsplash.com/photo-1584622650111-993a426fbf0a?q=80&w=600&auto=format&fit=crop' 
    },
    { 
        name: 'Computers', 
        link: '/auctions?category=computers', 
        image: 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?q=80&w=600&auto=format&fit=crop' 
    },
    { 
        name: 'Tools & Hardware', 
        link: '/auctions?category=tools-and-hardware', 
        image: 'https://images.unsplash.com/photo-1541604193435-22287d32c2c2?q=80&w=600&auto=format&fit=crop' 
    },
    { 
        name: 'Furniture', 
        link: '/auctions?category=furniture', 
        image: 'https://images.unsplash.com/photo-1505693314120-0d443867891c?q=80&w=600&auto=format&fit=crop' 
    },
];
</script>