<template>
    <div class="min-h-screen bg-[#fafafa] font-sans text-gray-900 flex flex-col overflow-x-hidden antialiased selection:bg-blue-600 selection:text-white scroll-smooth">
        
        <nav class="bg-white/70 backdrop-blur-xl border-b border-gray-200/50 sticky top-0 z-50 transition-all duration-500">
            <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-14 lg:h-16">
                    
                    <div class="flex items-center gap-4 lg:gap-6 animate-fade-in">
                        <button @click="isMobileMenuOpen = true" class="lg:hidden p-2 -ml-2 text-gray-400 hover:text-gray-900 transition-colors focus:outline-none rounded-lg hover:bg-gray-100">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                        </button>

                        <div class="shrink-0 flex justify-center font-black">
                            <Link href="/" class="relative flex items-center group outline-none">
                                <div class="bg-gray-900 rounded-lg text-white h-7 md:h-8 px-2 md:px-3 flex items-center justify-center transition-all duration-500 group-hover:md:px-5 relative overflow-hidden font-black shadow-lg shadow-gray-900/20 group-hover:shadow-blue-500/30">
                                    <span class="font-black text-lg tracking-tighter z-10 transition-transform duration-500 group-hover:scale-110 italic">H</span>
                                    <span class="max-w-0 overflow-hidden whitespace-nowrap text-[8px] tracking-[0.4em] font-black transition-all duration-500 group-hover:max-w-[100px] group-hover:ml-2 uppercase italic hidden md:block">AUCTION</span>
                                </div>
                                <div class="flex flex-col ml-2.5 leading-none text-left font-black">
                                    <span class="text-lg font-black tracking-[-0.04em] uppercase transition-all group-hover:tracking-[0.05em] duration-500 text-gray-900">HYPEBID</span>
                                    <span class="text-[7px] tracking-[0.45em] text-blue-600 uppercase mt-0.5 font-bold">Auction Marketplace</span>
                                </div>
                            </Link>
                        </div>
                    </div>

                    <div class="flex items-center gap-4 animate-fade-in delay-100">
                        <div class="hidden lg:flex items-center relative group">
                            <svg class="absolute left-3 w-4 h-4 text-gray-400 group-focus-within:text-blue-600 transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            <input type="text" v-model="searchQuery" placeholder="Search auctions or LOT#" class="w-64 bg-gray-100/80 hover:bg-gray-100 border border-gray-200/50 focus:border-blue-500/50 focus:bg-white text-[12px] rounded-lg pl-9 pr-9 py-2 outline-none transition-all duration-300 font-medium text-gray-900 placeholder-gray-500 shadow-inner focus:shadow-[0_0_0_3px_rgba(37,99,235,0.06)]">
                            <div class="absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none flex items-center gap-0.5">
                                <kbd class="text-[9px] font-mono font-bold text-gray-400 border border-gray-200 rounded px-1 py-0.5 bg-white shadow-sm">/</kbd>
                            </div>
                        </div>

                        <div class="hidden sm:block w-px h-4 bg-gray-200"></div>

                        <div v-if="!currentUser" class="hidden sm:flex items-center gap-3">
                            <a href="/login" class="text-[12px] font-semibold text-gray-500 hover:text-gray-900 transition-colors px-1">Sign in</a>
                            <a href="/register" class="text-[12px] font-semibold text-white bg-gray-900 px-3.5 py-1.5 rounded-md hover:bg-black border border-gray-800 shadow-[0_2px_4px_rgba(0,0,0,0.1)] transition-all duration-200">Get Started</a>
                        </div>
                        
                        <div v-else class="relative group">
                            <button class="flex items-center gap-2.5 focus:outline-none p-1 rounded-lg hover:bg-gray-100/80 transition-colors duration-300">
                                <div class="text-right hidden md:block leading-none">
                                    <p class="text-[12px] font-bold text-gray-900 tracking-tight">{{ currentUser.name }}</p>
                                    <p class="text-[9px] font-bold text-blue-600 uppercase tracking-widest mt-0.5">Status: Active</p>
                                </div>
                                <div class="h-8 w-8 rounded-lg bg-gradient-to-br from-blue-500 to-blue-600 border border-white text-white flex items-center justify-center font-black text-sm transition-transform duration-300 group-hover:scale-105 shadow-sm">
                                    {{ currentUser.name.charAt(0) }}
                                </div>
                            </button>
                            
                            <div class="absolute right-0 mt-2 w-44 bg-white border border-gray-100 rounded-xl shadow-[0_10px_40px_rgba(0,0,0,0.08)] opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 py-1 z-50 transform origin-top-right group-hover:scale-100 scale-95 overflow-hidden">
                                <div class="px-3 py-2 border-b border-gray-100 mb-1 md:hidden">
                                    <p class="text-[12px] font-bold text-gray-900 truncate tracking-tight">{{ currentUser.name }}</p>
                                    <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest mt-0.5">{{ currentUser.role }}</p>
                                </div>
                                <a :href="route('profile.edit')" class="flex items-center gap-2 px-3 py-1.5 text-[12px] font-medium text-gray-600 hover:text-blue-600 hover:bg-blue-50/50 transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    Account Settings
                                </a>
                                <Link :href="route('logout')" method="post" as="button" class="w-full flex items-center gap-2 px-3 py-1.5 text-[12px] font-medium text-red-500 hover:bg-red-50/50 transition-colors text-left">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                    Sign out
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="lg:hidden border-t border-gray-100/50 px-4 py-2.5 bg-white animate-fade-in delay-200 overflow-hidden">
                <div class="flex items-center relative">
                    <svg class="absolute left-3 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <input type="text" v-model="searchQuery" placeholder="Search LOT# or items..." class="w-full bg-gray-100 border border-gray-200/50 text-[12px] rounded-lg pl-9 pr-3 py-2 outline-none font-medium focus:bg-white focus:border-blue-500 focus:ring-[3px] focus:ring-blue-500/10 transition-all shadow-inner placeholder:text-gray-500">
                </div>
            </div>
        </nav>

        <div v-if="isMobileMenuOpen" class="fixed inset-0 z-[60] lg:hidden">
            <div class="fixed inset-0 bg-gray-900/40 backdrop-blur-sm transition-opacity" @click="isMobileMenuOpen = false"></div>
            <div class="fixed inset-y-0 left-0 w-3/4 max-w-xs bg-white shadow-2xl flex flex-col transition-transform transform">
                <div class="px-5 py-4 flex items-center justify-between border-b border-gray-100">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 bg-gray-900 rounded-lg flex items-center justify-center shadow-md">
                            <span class="text-white font-black italic text-lg">H</span>
                        </div>
                        <span class="text-lg font-black tracking-tighter text-gray-900 leading-none">HYPE<span class="text-blue-600">BID</span><br><span class="text-[8px] text-gray-400 uppercase tracking-widest font-bold">Auction</span></span>
                    </div>
                    <button @click="isMobileMenuOpen = false" class="p-1.5 text-gray-400 hover:text-gray-900 bg-gray-100 rounded-md transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                <div class="flex-1 overflow-y-auto py-4 px-5 space-y-6">
                    <nav class="space-y-3">
                        <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest">Menu</p>
                        <a href="/auctions" class="block text-[14px] font-semibold text-gray-900 hover:text-blue-600 transition-colors py-1">Live Auctions</a>
                        <template v-if="currentUser?.role === 'seller'">
                            <a href="/dashboard" class="block text-[14px] font-medium text-gray-600 hover:text-gray-900 transition-colors">My Inventory</a>
                        </template>
                        <template v-if="currentUser?.role === 'bidder'">
                            <a href="#" class="block text-[14px] font-medium text-gray-600 hover:text-gray-900 transition-colors">Watchlist</a>
                        </template>
                    </nav>
                </div>
                <div v-if="!currentUser" class="p-5 border-t border-gray-100 bg-gray-50/50 space-y-2.5">
                    <a href="/register" class="block w-full text-center text-[13px] font-semibold text-white bg-gray-900 hover:bg-black py-2.5 rounded-lg shadow-sm transition-colors">Create Account</a>
                    <a href="/login" class="block w-full text-center text-[13px] font-semibold text-gray-700 bg-white border border-gray-200 hover:bg-gray-50 py-2.5 rounded-lg shadow-sm transition-colors">Sign In</a>
                </div>
            </div>
        </div>

        <main class="flex-grow max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-10 w-full flex flex-col lg:flex-row gap-6 lg:gap-8 animate-fade-in delay-200">
            
            <div class="w-full lg:w-56 flex-shrink-0">
                <div class="hidden lg:block">
                    <div class="mb-6">
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Sort By</label>
                        <div class="relative group">
                            <select v-model="sortBy" class="w-full bg-white border border-gray-200/80 text-gray-900 text-[12px] rounded-lg focus:ring-[2px] focus:ring-blue-500/10 focus:border-blue-500 block p-2.5 font-semibold shadow-sm outline-none cursor-pointer appearance-none transition-all hover:border-gray-300">
                                <option>Featured Items</option>
                                <option>Ending Soonest</option>
                                <option>Newly Added</option>
                                <option>Price: Low to High</option>
                            </select>
                            <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-gray-400 pointer-events-none group-hover:text-gray-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                    </div>

                    <div class="bg-white border border-gray-100 rounded-xl overflow-hidden shadow-[0_4px_20px_rgba(0,0,0,0.02)] mb-5">
                        <div class="px-4 py-3 border-b border-gray-100">
                            <h3 class="text-[11px] font-bold text-gray-900 uppercase tracking-widest flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                Locations
                            </h3>
                        </div>
                        <ul class="py-1.5 text-[12px] font-medium text-gray-600">
                            <li>
                                <button @click="activeLocation = 'All Locations'" class="w-full px-4 py-2 flex justify-between items-center transition-colors border-l-2 focus:outline-none"
                                        :class="activeLocation === 'All Locations' ? 'border-blue-600 bg-blue-50/50 text-blue-700' : 'border-transparent hover:bg-gray-50 hover:text-gray-900 group'">
                                    <span>All Locations</span>
                                </button>
                            </li>
                            <li v-for="loc in dynamicLocations" :key="loc">
                                <button @click="activeLocation = loc" class="w-full px-4 py-2 flex justify-between items-center transition-colors border-l-2 focus:outline-none"
                                        :class="activeLocation === loc ? 'border-blue-600 bg-blue-50/50 text-blue-700' : 'border-transparent hover:bg-gray-50 hover:text-gray-900 group'">
                                    <span>{{ loc }}</span>
                                </button>
                            </li>
                        </ul>
                    </div>

                    <div class="bg-white border border-gray-100 rounded-xl overflow-hidden shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
                        <div class="px-4 py-3 border-b border-gray-100">
                            <h3 class="text-[11px] font-bold text-gray-900 uppercase tracking-widest flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path></svg>
                                Categories
                            </h3>
                        </div>
                        <ul class="py-1.5 text-[12px] font-medium text-gray-600">
                            <li>
                                <button @click="activeCategory = 'All'" class="w-full px-4 py-2 flex justify-between items-center transition-colors border-l-2 focus:outline-none"
                                        :class="activeCategory === 'All' ? 'border-blue-600 bg-blue-50/50 text-blue-700' : 'border-transparent hover:bg-gray-50 hover:text-gray-900 group'">
                                    <span>All Auctions</span>
                                    <span class="text-[10px] font-bold px-1.5 py-0.5 rounded-full transition-colors"
                                          :class="activeCategory === 'All' ? 'bg-blue-100 text-blue-700' : 'text-gray-400 group-hover:text-gray-600'">
                                        {{ localAuctions.length }}
                                    </span>
                                </button>
                            </li>
                            <li v-for="category in dynamicCategories" :key="category.name">
                                <button @click="activeCategory = category.name" class="w-full px-4 py-2 flex justify-between items-center transition-colors border-l-2 focus:outline-none"
                                        :class="activeCategory === category.name ? 'border-blue-600 bg-blue-50/50 text-blue-700' : 'border-transparent hover:bg-gray-50 hover:text-gray-900 group'">
                                    <span>{{ category.name }}</span>
                                    <span class="text-[10px] font-bold px-1.5 py-0.5 rounded-full transition-colors"
                                          :class="activeCategory === category.name ? 'bg-blue-100 text-blue-700' : 'text-gray-400 group-hover:text-gray-600'">
                                        {{ category.count }}
                                    </span>
                                </button>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="lg:hidden flex overflow-x-auto pb-2 -mx-4 px-4 hide-scrollbar gap-2 mb-2">
                    <button @click="activeLocation = 'All Locations'" class="flex-shrink-0 text-[11px] font-bold px-3 py-1.5 rounded flex items-center gap-1.5 shadow-sm transition-colors border"
                            :class="activeLocation === 'All Locations' ? 'bg-blue-50 border-blue-200 text-blue-700' : 'bg-white border-gray-200 text-gray-500 hover:bg-gray-50'">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                        All Locations
                    </button>
                    <button v-for="loc in dynamicLocations" :key="loc" @click="activeLocation = loc" 
                            class="flex-shrink-0 text-[11px] font-bold px-3 py-1.5 rounded flex items-center gap-1.5 shadow-sm transition-colors border"
                            :class="activeLocation === loc ? 'bg-blue-50 border-blue-200 text-blue-700' : 'bg-white border-gray-200 text-gray-500 hover:bg-gray-50'">
                        {{ loc }}
                    </button>
                </div>

                <div class="lg:hidden flex overflow-x-auto pb-3 -mx-4 px-4 hide-scrollbar gap-2">
                    <button @click="activeCategory = 'All'" class="flex-shrink-0 text-[12px] font-semibold px-4 py-2 rounded-full shadow-sm transition-colors"
                            :class="activeCategory === 'All' ? 'bg-gray-900 text-white' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50'">
                        All Auctions ({{ localAuctions.length }})
                    </button>
                    <button v-for="category in dynamicCategories" :key="category.name" @click="activeCategory = category.name" 
                            class="flex-shrink-0 text-[12px] font-semibold px-4 py-2 rounded-full shadow-sm transition-colors"
                            :class="activeCategory === category.name ? 'bg-gray-900 text-white' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50'">
                        {{ category.name }}
                    </button>
                </div>
            </div>

            <div class="flex-grow">
                
                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-end mb-6 gap-3">
                    <div>
                        <h1 class="text-2xl lg:text-3xl font-black text-gray-950 tracking-tight leading-none mb-1.5">Live Auctions</h1>
                        <p class="text-[12px] lg:text-[13px] font-medium text-gray-500 flex items-center gap-1.5">
                            Showing items for: <span class="font-bold text-gray-900">{{ activeLocation }}</span>
                        </p>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <select v-model="sortBy" class="lg:hidden bg-white border border-gray-200 text-gray-900 text-[12px] rounded-full focus:ring-[2px] focus:ring-blue-500/10 focus:border-blue-500 block py-1.5 px-3 font-semibold appearance-none outline-none">
                            <option>Featured Items</option>
                            <option>Ending Soonest</option>
                            <option>Newly Added</option>
                            <option>Price: Low to High</option>
                        </select>
                        <div class="bg-gray-100 border border-gray-200 text-gray-600 text-[11px] font-bold px-2.5 py-1 rounded-md shadow-inner">
                            {{ filteredAuctions.length }} Items
                        </div>
                    </div>
                </div>

                <div v-if="filteredAuctions.length === 0" class="text-center py-20 bg-white border border-gray-100 rounded-2xl shadow-[0_4px_20px_rgba(0,0,0,0.02)]">
                    <svg class="w-10 h-10 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                    <h3 class="text-[16px] lg:text-[18px] font-black text-gray-900 tracking-tight">No items available</h3>
                    <p class="text-[13px] text-gray-500 mt-1.5 font-medium">No auctions found matching your criteria.</p>
                </div>

                <div v-else class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5 lg:gap-6 staggered-animation-container">
                    
                    <div v-for="(auction, index) in filteredAuctions" :key="auction.id" 
                         class="bg-white rounded-[1.25rem] border shadow-[0_4px_20px_rgba(0,0,0,0.03)] hover:-translate-y-1 transition-all duration-300 overflow-hidden flex flex-col group relative animate-staggered-fade-up"
                         :class="getTimerDisplay(auction.end_time) === 'ENDED' ? 'border-gray-200 opacity-90 grayscale-[20%]' : 'border-gray-100/80 hover:shadow-[0_12px_30px_rgba(0,0,0,0.08)]'"
                         :style="`animation-delay: ${100 + (index % 10) * 50}ms`">
                        
                        <div class="relative block aspect-[4/3] bg-[#f8fafc] flex items-center justify-center overflow-hidden">
                            <div class="absolute top-3 left-3 right-3 flex justify-between items-start z-10">
                                <div class="bg-white/80 backdrop-blur-md border border-white/20 text-gray-900 text-[9px] font-black tracking-widest px-2 py-1 rounded-md shadow-sm">
                                    LOT #{{ String(auction.id).padStart(4, '0') }}
                                </div>
                                <button class="w-7 h-7 bg-white/80 backdrop-blur-md rounded-full flex items-center justify-center text-gray-400 hover:text-red-500 transition-colors shadow-sm hover:scale-110 active:scale-95">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                                </button>
                            </div>

                            <img v-if="getFirstImage(auction.images)" :src="getFirstImage(auction.images)" :alt="auction.title" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                            <svg v-else class="w-12 h-12 text-gray-200 group-hover:scale-110 transition-transform duration-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            
                            <div v-if="currentUser && currentUser.role === 'bidder' && (!currentUser.email_verified_at || (currentUser.verification_status !== 'verified' && currentUser.verification_status !== 'approved'))" 
                                 class="absolute inset-0 bg-gray-900/80 backdrop-blur-md z-30 flex flex-col items-center justify-center p-3 text-center">
                                <div class="w-8 h-8 bg-red-500/20 rounded-full flex items-center justify-center mb-2">
                                    <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                </div>
                                <p class="text-[10px] font-bold text-white uppercase tracking-widest mb-2">Account Unverified</p>
                                <a href="/verify-identity" class="bg-red-500 hover:bg-red-600 text-white text-[10px] font-semibold px-4 py-2 rounded-full shadow-[0_2px_10px_rgba(239,68,68,0.3)] transition-colors">Verify to Bid</a>
                            </div>

                            <a v-else :href="`/auctions/${auction.id}`" class="absolute inset-0 bg-gray-900/40 backdrop-blur-[2px] opacity-0 lg:group-hover:opacity-100 transition-all duration-300 hidden lg:flex items-center justify-center z-20 cursor-pointer">
                                <span class="bg-white text-gray-900 font-semibold text-[12px] px-5 py-2.5 rounded-full shadow-lg transform translate-y-2 lg:group-hover:translate-y-0 transition-all duration-300 hover:bg-gray-50 flex items-center gap-1.5">
                                    View Details
                                </span>
                            </a>
                        </div>

                        <div class="p-4 lg:p-5 flex flex-col flex-grow bg-white">
                            <div class="text-[9px] font-bold uppercase tracking-widest mb-2 flex items-center justify-between"
                                 :class="getTimerDisplay(auction.end_time) === 'ENDED' ? 'text-gray-400' : 'text-green-600'">
                                <span class="flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full" :class="getTimerDisplay(auction.end_time) === 'ENDED' ? 'bg-gray-300' : 'bg-green-500'"></span>
                                    {{ getTimerDisplay(auction.end_time) === 'ENDED' ? 'Closed' : 'Open Box' }}
                                </span>
                                <span class="text-gray-400 font-medium truncate max-w-[100px] flex items-center gap-0.5">
                                    <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                                    {{ auction.location || 'Quezon City' }}
                                </span>
                            </div>
                            
                            <h3 class="text-[14px] font-bold text-gray-900 leading-snug line-clamp-2 h-10 mb-4 group-hover:text-blue-600 transition-colors">
                                <a :href="`/auctions/${auction.id}`" class="outline-none">{{ auction.title }}</a>
                            </h3>

                            <div class="mt-auto">
                                <div class="flex items-end justify-between mb-4">
                                    <div v-if="getTimerDisplay(auction.end_time) === 'ENDED'">
                                        <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest mb-1">Winning Bid</p>
                                        <p class="text-xl font-black text-green-600 leading-none tracking-tight">₱{{ formatMoney(auction.current_bid) }}</p>
                                    </div>
                                    <div v-else>
                                        <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest mb-1">Current Bid</p>
                                        <p class="text-xl font-black text-blue-600 leading-none tracking-tight transition-all duration-300">₱{{ formatMoney(auction.current_bid) }}</p>
                                    </div>

                                    <div class="text-right">
                                        <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest mb-1">Time Left</p>
                                        <p class="text-[13px] font-bold font-mono tracking-tight" 
                                           :class="getTimerDisplay(auction.end_time) === 'ENDED' ? 'text-gray-400' : (isEndingSoon(auction.end_time) ? 'text-red-600 animate-pulse' : 'text-gray-900')">
                                            {{ getTimerDisplay(auction.end_time) }}
                                        </p>
                                    </div>
                                </div>

                                <div class="h-px w-full bg-gray-100 mb-3"></div>

                                <div class="flex items-center justify-between text-[10px] font-medium text-gray-500">
                                    <span>Retail: <span class="font-bold text-gray-900">₱{{ formatMoney(auction.estimated_price) }}</span></span>
                                    <span class="bg-gray-50 px-1.5 py-0.5 rounded border border-gray-100">Bids: <span class="font-black text-blue-600 transition-all">{{ auction.bids_count || 0 }}</span></span>
                                    <span>Prem: <span class="font-bold text-gray-900">10%</span></span>
                                </div>
                            </div>
                        </div>

                        <div class="px-4 pb-4 pt-0 bg-white lg:hidden">
                            <a :href="`/auctions/${auction.id}`" 
                               class="block w-full py-2.5 rounded-full text-center text-[12px] font-semibold transition-all shadow-sm active:scale-95"
                               :class="getTimerDisplay(auction.end_time) === 'ENDED' ? 'bg-gray-100 text-gray-600' : (currentUser ? 'bg-blue-50 text-blue-700 hover:bg-blue-100 border border-blue-100' : 'bg-gray-900 text-white hover:bg-gray-800')">
                                {{ getTimerDisplay(auction.end_time) === 'ENDED' ? 'View Final Results' : (currentUser ? 'View Item' : 'Login to Bid') }}
                            </a>
                        </div>
                    </div>

                </div>

            </div>
        </main>

        <footer class="bg-[#050505] text-white pt-20 pb-8 relative overflow-hidden">
            <div class="absolute top-0 left-0 w-full h-[1px] bg-gradient-to-r from-transparent via-gray-800 to-transparent"></div>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-12 lg:gap-8 mb-20">
                    <div class="md:col-span-12 lg:col-span-4 pr-0 lg:pr-12">
                        <Link href="/" class="flex items-center gap-2.5 mb-6 outline-none group inline-flex">
                            <div class="bg-white rounded-lg text-black h-8 px-2.5 flex items-center justify-center font-black shadow-sm group-hover:bg-gray-200 transition-colors">
                                <span class="italic text-lg">H</span>
                            </div>
                            <span class="text-xl font-black tracking-tight text-white">HYPE<span class="text-blue-500">BID</span></span>
                        </Link>
                        <p class="text-gray-400 text-[13px] leading-relaxed mb-8 font-medium">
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
                            <h4 class="text-white font-semibold text-[13px] mb-5">Marketplace</h4>
                            <ul class="space-y-3.5">
                                <li><a href="/auctions" class="text-gray-400 hover:text-white text-[13px] transition-colors">Live Auctions</a></li>
                                <li><a href="#" class="text-gray-400 hover:text-white text-[13px] transition-colors">Past Results</a></li>
                                <li><a href="#" class="text-gray-400 hover:text-white text-[13px] transition-colors">Categories</a></li>
                                <li><a href="#" class="text-gray-400 hover:text-white text-[13px] transition-colors">Locations & Pickup</a></li>
                            </ul>
                        </div>
                        <div>
                            <h4 class="text-white font-semibold text-[13px] mb-5">Company</h4>
                            <ul class="space-y-3.5">
                                <li><a href="#" class="text-gray-400 hover:text-white text-[13px] transition-colors">About Us</a></li>
                                <li><a href="#" class="text-gray-400 hover:text-white text-[13px] transition-colors">Careers</a></li>
                                <li><a href="/register" class="text-gray-400 hover:text-white text-[13px] transition-colors">Become a Seller</a></li>
                            </ul>
                        </div>
                        <div>
                            <h4 class="text-white font-semibold text-[13px] mb-5">Support</h4>
                            <ul class="space-y-3.5">
                                <li><a href="#" class="text-gray-400 hover:text-white text-[13px] transition-colors">Help Center</a></li>
                                <li><a href="#" class="text-gray-400 hover:text-white text-[13px] transition-colors">Bidding Guide</a></li>
                                <li><a href="#" class="text-gray-400 hover:text-white text-[13px] transition-colors">Contact Us</a></li>
                            </ul>
                        </div>
                        <div>
                            <h4 class="text-white font-semibold text-[13px] mb-5">Legal</h4>
                            <ul class="space-y-3.5">
                                <li><a href="#" class="text-gray-400 hover:text-white text-[13px] transition-colors">Terms of Service</a></li>
                                <li><a href="#" class="text-gray-400 hover:text-white text-[13px] transition-colors">Privacy Policy</a></li>
                                <li><a href="#" class="text-gray-400 hover:text-white text-[13px] transition-colors">Auction Rules</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="border-t border-white/10 pt-8 flex flex-col md:flex-row items-center justify-between gap-6">
                    <div class="flex flex-col sm:flex-row items-center gap-2 sm:gap-4 text-gray-500 text-[13px]">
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
.hide-scrollbar::-webkit-scrollbar { display: none; }
.hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
@keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
@keyframes fadeUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
.animate-fade-in { animation: fadeIn 0.6s ease-out forwards; opacity: 0; }
.animate-staggered-fade-up { animation: fadeUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; opacity: 0; }
.delay-100 { animation-delay: 100ms; }
.delay-200 { animation-delay: 200ms; }
.delay-300 { animation-delay: 300ms; }
</style>

<script setup>
import { ref, onMounted, onUnmounted, computed, watch } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    auctions: { type: Array, default: () => [] },
    currentUser: Object
});

const isMobileMenuOpen = ref(false);
const now = ref(new Date().getTime());
let timerInterval = null;

const searchQuery = ref('');
const sortBy = ref('Featured Items');

const localAuctions = ref([...props.auctions]);
const activeLocation = ref('All Locations');

const dynamicLocations = computed(() => {
    const locs = localAuctions.value.map(a => a.location || 'Quezon City');
    return [...new Set(locs)].sort();
});

const slugify = (text) => {
    if (text === 'All') return '';
    return text.toString().toLowerCase()
        .replace(/\s+/g, '-')
        .replace(/&/g, 'and')
        .replace(/[^\w\-]+/g, '')
        .replace(/\-\-+/g, '-')
        .replace(/^-+/, '')
        .replace(/-+$/, '');
};

const getInitialCategory = () => {
    if (typeof window !== 'undefined') {
        const params = new URLSearchParams(window.location.search);
        const cat = params.get('category');
        
        if (cat) {
            const categoryMap = {
                'electronics': 'Electronics',
                'home-and-garden': 'Home & Garden',
                'appliances': 'Appliances',
                'computers': 'Computers',
                'tools-and-hardware': 'Tools & Hardware',
                'furniture': 'Furniture'
            };
            return categoryMap[cat] || cat.split('-').map(word => word.charAt(0).toUpperCase() + word.slice(1)).join(' ');
        }
    }
    return 'All';
};

const activeCategory = ref(getInitialCategory());

watch(activeCategory, (newCategory) => {
    const url = new URL(window.location.href);
    if (newCategory === 'All') {
        url.searchParams.delete('category'); 
    } else {
        url.searchParams.set('category', slugify(newCategory)); 
    }
    window.history.pushState({}, '', url);
});

const dynamicCategories = computed(() => {
    if (!localAuctions.value || localAuctions.value.length === 0) return [];
    
    const catCounts = {};
    localAuctions.value.forEach(auction => {
        const cat = auction.category || 'Uncategorized';
        catCounts[cat] = (catCounts[cat] || 0) + 1;
    });

    return Object.keys(catCounts).map(key => ({
        name: key,
        count: catCounts[key]
    }));
});

const filteredAuctions = computed(() => {
    let result = localAuctions.value;

    if (activeCategory.value !== 'All') {
        result = result.filter(a => (a.category || 'Uncategorized') === activeCategory.value);
    }

    if (activeLocation.value !== 'All Locations') {
        result = result.filter(a => (a.location || 'Quezon City') === activeLocation.value);
    }

    if (searchQuery.value.trim() !== '') {
        const query = searchQuery.value.toLowerCase();
        result = result.filter(a => {
            const lotStr = String(a.id).padStart(4, '0');
            return (a.title && a.title.toLowerCase().includes(query)) || lotStr.includes(query);
        });
    }

    result = [...result]; 
    if (sortBy.value === 'Ending Soonest') {
        result.sort((a, b) => new Date(a.end_time).getTime() - new Date(b.end_time).getTime());
    } else if (sortBy.value === 'Newly Added') {
        result.sort((a, b) => b.id - a.id); 
    } else if (sortBy.value === 'Price: Low to High') {
        result.sort((a, b) => parseFloat(a.current_bid || 0) - parseFloat(b.current_bid || 0));
    }

    return result;
});

onMounted(() => {
    timerInterval = setInterval(() => { now.value = new Date().getTime(); }, 1000);

    if (window.Echo) {
        localAuctions.value.forEach(auction => {
            window.Echo.channel(`auction.${auction.id}`)
                .listen('.AuctionUpdated', (event) => {
                    const idx = localAuctions.value.findIndex(a => a.id === auction.id);
                    if (idx !== -1) {
                        localAuctions.value[idx].current_bid = event.current_bid;
                        localAuctions.value[idx].status = event.status || localAuctions.value[idx].status;
                        localAuctions.value[idx].bids_count = (localAuctions.value[idx].bids_count || 0) + 1;
                    }
                });
        });
    }
});

onUnmounted(() => { 
    clearInterval(timerInterval); 
    if (window.Echo) {
        localAuctions.value.forEach(auction => {
            window.Echo.leave(`auction.${auction.id}`);
        });
    }
});

const getFirstImage = (images) => {
    if (!images) return '';
    let parsed = [];
    
    if (Array.isArray(images)) parsed = images;
    else if (typeof images === 'string') {
        try {
            parsed = JSON.parse(images);
            if (!Array.isArray(parsed)) parsed = [images];
        } catch (e) { parsed = [images]; }
    }
    
    const firstImg = parsed[0];
    if (!firstImg) return '';
    if (firstImg.startsWith('http') || firstImg.startsWith('/storage/')) return firstImg;
    return `/storage/${firstImg}`;
};

const formatMoney = (amount) => {
    return Number(amount).toLocaleString('en-PH', { minimumFractionDigits: 2 });
};

const isEndingSoon = (endTime) => {
    if (!endTime) return false;
    const end = new Date(endTime).getTime();
    return (end - now.value) < 60000 && (end - now.value) > 0;
};

const getTimerDisplay = (endTime) => {
    if (!endTime) return "--:--:--";
    const end = new Date(endTime).getTime();
    const distance = end - now.value;

    if (distance <= 0) return "ENDED";

    const days = Math.floor(distance / (1000 * 60 * 60 * 24));
    const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
    const seconds = Math.floor((distance % (1000 * 60)) / 1000);

    if (days > 0) return `${days}d ${hours}h`;
    return `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
};
</script>