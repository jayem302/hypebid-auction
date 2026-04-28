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
                            <input type="text" placeholder="Search auctions or LOT#" class="w-64 bg-gray-100/80 hover:bg-gray-100 border border-gray-200/50 focus:border-blue-500/50 focus:bg-white text-[12px] rounded-lg pl-9 pr-9 py-2 outline-none transition-all duration-300 font-medium text-gray-900 placeholder-gray-500 shadow-inner focus:shadow-[0_0_0_3px_rgba(37,99,235,0.06)]">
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
                    <input type="text" placeholder="Search LOT# or items..." class="w-full bg-gray-100 border border-gray-200/50 text-[12px] rounded-lg pl-9 pr-3 py-2 outline-none font-medium focus:bg-white focus:border-blue-500 focus:ring-[3px] focus:ring-blue-500/10 transition-all shadow-inner placeholder:text-gray-500">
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
                    </nav>
                </div>
            </div>
        </div>

        <main class="flex-grow max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-10 w-full animate-fade-in delay-200">
            
            <nav class="flex items-center mb-5 text-[12px] font-medium text-gray-400">
                <a href="/" class="hover:text-blue-600 transition-colors">Home</a>
                <span class="mx-2 text-gray-300">/</span>
                <a href="/auctions" class="hover:text-blue-600 transition-colors">Auctions</a>
                <span class="mx-2 text-gray-300">/</span>
                <span class="text-gray-900 truncate max-w-[200px] sm:max-w-md font-semibold">{{ auction.title }}</span>
            </nav>

            <div class="flex flex-col lg:grid lg:grid-cols-12 gap-5 lg:gap-8">
                
                <div class="lg:col-span-7 flex flex-col gap-5">
                    
                    <div class="relative w-full aspect-[4/3] bg-[#f8fafc] rounded-2xl flex items-center justify-center overflow-hidden border border-gray-100 shadow-[0_4px_20px_rgba(0,0,0,0.03)] group">
                        <div class="absolute top-3 left-3 right-3 flex justify-between items-start z-10">
                            <div class="bg-white/90 backdrop-blur-md border border-white/20 text-gray-900 text-[9px] font-black tracking-widest px-2.5 py-1 rounded-md shadow-sm">
                                LOT #{{ String(auction.id).padStart(4, '0') }}
                            </div>
                            <span v-if="!isAuctionEnded" class="bg-green-100/90 backdrop-blur-md text-green-700 text-[9px] font-black px-2.5 py-1 rounded-md uppercase tracking-wider border border-green-200/50 shadow-sm">
                                Live
                            </span>
                            <span v-else class="bg-gray-200/90 backdrop-blur-md text-gray-600 text-[9px] font-black px-2.5 py-1 rounded-md uppercase tracking-wider border border-gray-300/50 shadow-sm">
                                Closed
                            </span>
                        </div>

                        <img v-if="activeImage" :src="getImageUrl(activeImage)" :alt="auction.title" class="w-full h-full object-contain p-4 transition-transform duration-700" :class="!isAuctionEnded ? 'group-hover:scale-105' : 'grayscale-[15%]' ">
                        <svg v-else class="w-16 h-16 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>

                    <div v-if="parsedImages.length > 1" class="flex gap-2.5 overflow-x-auto pb-2 hide-scrollbar">
                        <button 
                            v-for="(img, index) in parsedImages" 
                            :key="index"
                            @click="activeImage = img"
                            class="relative flex-shrink-0 w-16 h-16 rounded-xl overflow-hidden border-2 transition-all duration-300 focus:outline-none"
                            :class="activeImage === img ? 'border-blue-500 shadow-md scale-105' : 'border-gray-200 hover:border-gray-300 opacity-70 hover:opacity-100'"
                        >
                            <img :src="getImageUrl(img)" class="w-full h-full object-cover">
                        </button>
                    </div>

                    <div class="bg-white rounded-2xl p-5 sm:p-6 shadow-[0_4px_20px_rgba(0,0,0,0.02)] border border-gray-100 mt-1">
                        <h2 class="text-base sm:text-lg font-black text-gray-950 mb-3 tracking-tight">Item Details</h2>
                        
                        <div class="prose max-w-none text-gray-500 text-[13px] leading-relaxed font-medium whitespace-pre-line">
                            {{ auction.description || 'No detailed description provided for this item.' }}
                        </div>
                        
                        <div class="mt-6 border-t border-gray-100 pt-5 grid grid-cols-2 gap-3">
                            <div class="bg-[#fafafa] p-3.5 rounded-xl border border-gray-100/80 hover:border-blue-100 transition-colors">
                                <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest mb-1.5 flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    Est. Retail
                                </p>
                                <p class="font-black text-gray-900 text-sm">₱{{ formatMoney(auction.estimated_price) }}</p>
                            </div>
                            <div class="bg-[#fafafa] p-3.5 rounded-xl border border-gray-100/80 hover:border-blue-100 transition-colors">
                                <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest mb-1.5 flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    Location
                                </p>
                                <p class="font-black text-gray-900 text-sm tracking-tight">{{ auction.location || 'Quezon City' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-5 relative">
                    <div class="bg-white rounded-2xl shadow-[0_8px_30px_rgba(0,0,0,0.06)] border border-gray-100/80 overflow-hidden sticky top-24 flex flex-col">
                        
                        <div class="px-5 py-3 flex items-center justify-between transition-colors duration-500" 
                             :class="isAuctionEnded ? 'bg-gray-100 border-b border-gray-200' : (isEndingSoon ? 'bg-red-50/50 border-b border-red-100' : 'bg-[#09090b] border-b border-gray-900')">
                            <div class="flex items-center gap-2">
                                <span class="relative flex h-2 w-2" v-if="!isAuctionEnded">
                                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full opacity-75" :class="isEndingSoon ? 'bg-red-400' : 'bg-blue-400'"></span>
                                  <span class="relative inline-flex rounded-full h-2 w-2" :class="isEndingSoon ? 'bg-red-500' : 'bg-blue-500'"></span>
                                </span>
                                <span class="w-2 h-2 rounded-full bg-gray-400" v-else></span>
                                <h2 class="font-bold tracking-widest uppercase text-[10px]" 
                                    :class="isAuctionEnded ? 'text-gray-500' : (isEndingSoon ? 'text-red-700' : 'text-white')">
                                    {{ !isAuctionEnded ? 'Live Auction' : 'Auction Ended' }}
                                </h2>
                            </div>
                            <div class="text-right">
                                <p class="text-[8px] uppercase tracking-widest font-bold opacity-80 mb-0.5" 
                                   :class="isAuctionEnded ? 'text-gray-400' : (isEndingSoon ? 'text-red-600' : 'text-gray-400')">Time Left</p>
                                <p class="text-base font-mono font-bold tracking-tight leading-none" 
                                   :class="isAuctionEnded ? 'text-gray-500' : (isEndingSoon ? 'text-red-700 animate-pulse' : 'text-white')">
                                    {{ timerDisplay }}
                                </p>
                            </div>
                        </div>

                        <div class="p-5 lg:p-6 flex-grow">
                            
                            <div v-if="notificationMessage" 
                                 class="px-4 py-2.5 rounded-xl font-bold text-[12px] flex items-center gap-2 mb-4 animate-fade-up border"
                                 :class="{
                                    'bg-green-50 border-green-200 text-green-700': notificationType === 'success',
                                    'bg-red-50 border-red-300 text-red-700 shadow-[0_0_15px_rgba(239,68,68,0.2)]': notificationType === 'error',
                                    'bg-blue-50 border-blue-200 text-blue-700': notificationType === 'info'
                                 }">
                                
                                <svg v-if="notificationType === 'success'" class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <svg v-if="notificationType === 'error'" class="w-4 h-4 flex-shrink-0 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                <svg v-if="notificationType === 'info'" class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                
                                <span>{{ notificationMessage }}</span>
                            </div>

                            <h1 class="text-lg sm:text-xl font-black text-gray-950 leading-tight mb-5 tracking-tight">{{ auction.title }}</h1>
                            
                            <div class="mb-5" v-if="!isAuctionEnded">
                                <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Current Highest Bid</p>
                                <div class="text-3xl sm:text-4xl font-black text-blue-600 tracking-tighter leading-none transition-all duration-300">
                                    ₱{{ formatMoney(auction.current_bid) }}
                                </div>
                            </div>

                            <template v-if="isAuctionEnded">
                                <div v-if="currentUser && auction.highest_bidder_id && Number(auction.highest_bidder_id) === Number(currentUser.id)" class="bg-white border-2 border-yellow-400/60 p-6 sm:p-8 rounded-2xl text-center mb-2 shadow-sm animate-fade-up">
                                    <div class="w-12 h-12 bg-yellow-50 border border-yellow-200 rounded-full flex items-center justify-center mx-auto mb-4 text-yellow-600">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
                                    </div>
                                    <h3 class="font-black text-gray-900 text-xl tracking-tight mb-1">Congratulations!</h3>
                                    <p class="text-[11px] font-bold text-yellow-600 uppercase tracking-widest mb-6">You won this auction</p>
                                    
                                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Your Winning Bid</p>
                                    <div class="text-3xl font-black text-gray-900 tracking-tighter leading-none mb-6">
                                        ₱{{ formatMoney(auction.current_bid) }}
                                    </div>

                                    <button @click="openClaimModal" class="w-full bg-gray-900 hover:bg-black text-white font-bold text-[13px] py-3.5 rounded-xl shadow-[0_4px_14px_rgba(0,0,0,0.1)] transition-all duration-300 transform active:scale-[0.98] outline-none">
                                        Claim Your Item
                                    </button>
                                </div>

                                <div v-else class="bg-white border border-gray-200 p-6 sm:p-8 rounded-2xl text-center mb-2 shadow-sm animate-fade-up">
                                    <h3 class="font-black text-gray-900 text-[16px] tracking-tight mb-5">Auction Concluded</h3>
                                    
                                    <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest mb-1">Winning Bid Amount</p>
                                    <div class="text-3xl font-black text-gray-800 tracking-tighter leading-none mb-4">
                                        ₱{{ formatMoney(auction.current_bid) }}
                                    </div>
                                    <p class="text-gray-500 text-[11px] font-medium leading-relaxed px-2">
                                        This auction is officially closed. No further bids can be accepted.
                                    </p>
                                </div>
                            </template>

                            <template v-else>
                                <template v-if="currentUser && currentUser.id === auction.seller_id">
                                    <div class="bg-blue-50/50 border border-blue-100 p-5 rounded-2xl text-center mb-5 shadow-sm">
                                        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3 shadow-inner">
                                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                        </div>
                                        <h3 class="font-black text-blue-900 text-[14px] mb-1 tracking-tight">This is your listing</h3>
                                        <p class="text-blue-700 text-[11px] font-medium leading-relaxed px-2">
                                            As the seller, you can monitor the live price above, but platform policies prevent you from placing bids on your own items.
                                        </p>
                                    </div>
                                </template>
                                
                                <template v-else-if="currentUser && currentUser.role === 'bidder' && (!currentUser.email_verified_at || (currentUser.verification_status !== 'verified' && currentUser.verification_status !== 'approved'))">
                                    <div class="bg-red-50/50 border border-red-100 p-5 rounded-2xl text-center mb-5 shadow-sm">
                                        <h3 class="font-black text-red-900 text-[14px] mb-1 tracking-tight">Account Unverified</h3>
                                        <p class="text-red-700 text-[11px] font-medium leading-relaxed px-2 mb-4">
                                            You must have a verified email and an approved identity verification to participate in live auctions.
                                        </p>
                                        <a href="/verify-identity" class="inline-block bg-red-600 hover:bg-red-700 text-white font-bold text-[12px] py-2 px-5 rounded-full transition-colors shadow-md">
                                            Verify Account Now
                                        </a>
                                    </div>
                                </template>

                                <template v-else-if="currentUser && !isUserPaid">
                                    <div class="bg-yellow-50 border border-yellow-200 p-5 rounded-2xl text-center mb-5 shadow-sm">
                                        <h3 class="font-black text-yellow-900 text-[14px] mb-1 tracking-tight">Entrance Fee Required</h3>
                                        <p class="text-yellow-700 text-[11px] font-medium leading-relaxed px-2 mb-4">
                                            To maintain a secure bidding environment, a non-refundable ₱10 fee is required to join this specific auction.
                                        </p>
                                        <button 
                                            @click="processDummyPayment" 
                                            :disabled="isProcessingPayment"
                                            class="w-full bg-yellow-400 hover:bg-yellow-500 text-yellow-900 font-black text-[12px] py-3 px-5 rounded-full shadow-sm transition-all duration-300 flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed transform active:scale-[0.98]"
                                        >
                                            <span v-if="isProcessingPayment" class="flex items-center gap-2">
                                                <svg class="animate-spin h-3.5 w-3.5 text-yellow-900" fill="none" viewBox="0 0 24 24">
                                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                </svg>
                                                PROCESSING...
                                            </span>
                                            <span v-else>PAY ₱10.00 (TEST MODE)</span>
                                        </button>
                                    </div>
                                </template>

                                <template v-else>

                                    <div v-if="userBidStatus === 'winning'" class="bg-blue-50 border border-blue-200 px-4 py-3.5 rounded-xl mb-5 flex items-center gap-3 shadow-sm animate-fade-in">
                                        <svg class="w-5 h-5 text-blue-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        <span class="font-black text-[12.5px] text-blue-800 uppercase tracking-tight">You are currently the highest bidder.</span>
                                    </div>

                                    <div v-else-if="userBidStatus === 'outbid'" class="bg-red-50 border border-red-200 px-4 py-3.5 rounded-xl mb-5 flex items-center gap-3 shadow-[0_0_15px_rgba(239,68,68,0.15)] animate-fade-in">
                                        <svg class="w-5 h-5 text-red-600 flex-shrink-0 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                        <span class="font-black text-[12.5px] text-red-800 uppercase tracking-tight">Someone outbid you! Bid again quickly!</span>
                                    </div>

                                    <div class="bg-[#fafafa] rounded-2xl p-4 mb-5 border border-gray-100 transition-all" :class="{'opacity-50 pointer-events-none': userBidStatus === 'winning'}">
                                        <div class="flex justify-between items-center mb-2.5 text-gray-500">
                                            <span class="font-medium text-[11px]">Next Required Bid</span>
                                            <span class="font-bold text-gray-900 transition-all">₱{{ formatMoney(calculateNextBid()) }}</span>
                                        </div>
                                        <div class="flex justify-between items-center mb-3 text-gray-500">
                                            <span class="font-medium text-[11px]">Buyer's Premium (10%)</span>
                                            <span class="font-bold text-gray-900 transition-all">+ ₱{{ formatMoney(calculateNextBid() * 0.10) }}</span>
                                        </div>
                                        <div class="border-t border-gray-200/80 pt-2.5 flex justify-between items-center">
                                            <span class="font-black text-gray-950 text-[11px] uppercase tracking-wide">Total if you win</span>
                                            <span class="font-black text-gray-950 text-base tracking-tight transition-all">₱{{ formatMoney(calculateNextBid() * 1.10) }}</span>
                                        </div>
                                    </div>

                                    <div>
                                        <button 
                                            @click="placeBid" 
                                            :disabled="isProcessing || userBidStatus === 'winning'"
                                            class="w-full bg-gray-900 hover:bg-black text-white font-semibold text-[12px] sm:text-[13px] py-3.5 px-6 rounded-full shadow-[0_4px_14px_0_rgb(0,0,0,0.1)] hover:shadow-[0_6px_20px_rgba(0,0,0,0.15)] transition-all duration-300 flex items-center justify-center gap-2 disabled:bg-gray-300 disabled:text-gray-500 disabled:shadow-none disabled:cursor-not-allowed group/btn transform active:scale-[0.98]"
                                        >
                                            <span v-if="userBidStatus === 'winning'" class="tracking-wide font-black">YOU HAVE THE HIGHEST BID</span>
                                            <span v-else-if="isProcessing" class="flex items-center gap-2 tracking-wide font-black">
                                                <svg class="animate-spin h-3.5 w-3.5 text-white" fill="none" viewBox="0 0 24 24">
                                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                </svg>
                                                PROCESSING...
                                            </span>
                                            <span v-else class="tracking-wide font-black">PLACE BID ₱{{ formatMoney(calculateNextBid()) }}</span>
                                        </button>
                                        
                                        <p class="text-center text-[9px] text-gray-400 mt-3.5 font-bold uppercase tracking-widest flex items-center justify-center gap-1.5">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                            By placing a bid, you commit to buy.
                                        </p>
                                    </div>
                                </template>
                            </template>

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

        <Transition name="fade">
            <div v-if="showClaimModal" class="fixed inset-0 z-[100] flex items-center justify-center p-4">
                <div class="absolute inset-0 bg-gray-900/40 backdrop-blur-sm" @click="closeClaimModal"></div>
                <div class="relative bg-white rounded-2xl p-6 sm:p-8 w-full max-w-md shadow-2xl animate-fade-up">
                    
                    <template v-if="!claimSuccessData">
                        <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </div>
                        <h3 class="font-black text-gray-900 text-xl tracking-tight mb-2">Claim Your Item</h3>
                        <p class="text-[13px] text-gray-500 leading-relaxed font-medium mb-6">
                            By clicking proceed, we will auto-generate your Reference ID and notify the Admin. An automated email will also be sent to <span class="font-bold text-gray-900">{{ currentUser.email }}</span> for the next steps.
                        </p>
                        <div class="flex flex-col sm:flex-row gap-3">
                            <button @click="closeClaimModal" :disabled="isClaiming" class="flex-1 bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 font-bold py-2.5 rounded-xl text-[13px] transition-colors outline-none disabled:opacity-50">Cancel</button>
                            
                            <button @click="processClaim" :disabled="isClaiming" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 rounded-xl text-[13px] transition-colors text-center shadow-sm outline-none disabled:opacity-50 flex items-center justify-center gap-2">
                                <span v-if="isClaiming">
                                    <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </span>
                                <span v-else>Proceed</span>
                            </button>
                        </div>
                    </template>

                    <template v-else>
                        <div class="w-12 h-12 bg-green-50 text-green-600 rounded-full flex items-center justify-center mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <h3 class="font-black text-gray-900 text-xl tracking-tight mb-2">Claim Initiated!</h3>
                        
                        <div class="bg-gray-50 border border-gray-200 rounded-xl p-4 mb-4 text-center">
                            <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest mb-1">Your Reference ID</p>
                            <p class="font-mono font-black text-gray-900 text-lg tracking-tight">{{ claimSuccessData.reference_id }}</p>
                        </div>

                        <p class="text-[13px] text-gray-500 leading-relaxed font-medium mb-6">
                            Admin has been notified. Please check your email (<span class="font-bold text-gray-900">{{ currentUser.email }}</span>) for further instructions on payment and claiming.
                        </p>
                        <button @click="closeClaimModal" class="w-full bg-gray-900 hover:bg-black text-white font-bold py-3 rounded-xl text-[13px] transition-colors outline-none">
                            Got it, thanks!
                        </button>
                    </template>
                </div>
            </div>
        </Transition>

    </div>
</template>

<style scoped>
.hide-scrollbar::-webkit-scrollbar { display: none; }
.hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

/* Mas mabilis na ang fade at mas maliit ang tatalunin ng fadeUp (from 15px to 8px) */
@keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
@keyframes fadeUp { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }

/* Binaba natin sa 0.2s at 0.25s ang duration para snappy! */
.animate-fade-in { animation: fadeIn 0.2s ease-out forwards; opacity: 0; }
.animate-fade-up { animation: fadeUp 0.25s cubic-bezier(0.16, 1, 0.3, 1) forwards; opacity: 0; }

/* Ang modal backdrop transition, ginawa nating 0.15s lang */
.fade-enter-active, .fade-leave-active { transition: opacity 0.15s ease-out; }
.fade-enter-from, .fade-leave-to { opacity: 0; }
</style>

<script setup>
import { ref, onMounted, onUnmounted, computed, watch } from 'vue';
import { Link } from '@inertiajs/vue3';
import axios from 'axios';

const props = defineProps({
    initialAuction: Object,
    currentUser: Object,
    hasPaid: { type: Boolean, default: false },
    hasBidded: { type: Boolean, default: false } 
});

const isMobileMenuOpen = ref(false);
const showClaimModal = ref(false);
const isClaiming = ref(false);
const claimSuccessData = ref(null); // ✅ Stores the reference ID when successful

const auction = ref(props.initialAuction);
const isProcessing = ref(false);
const isProcessingPayment = ref(false); 
const isUserPaid = ref(props.hasPaid);  

const localHasBidded = ref(props.hasBidded);

const userBidStatus = computed(() => {
    if (!props.currentUser || isAuctionEnded.value) return null;
    
    if (Number(auction.value.highest_bidder_id) === Number(props.currentUser.id)) {
        return 'winning';
    }
    
    if (localHasBidded.value) {
        return 'outbid';
    }
    
    return null;
});

const notificationMessage = ref('');
const notificationType = ref('success');
let notificationTimeout = null;

const showNotification = (message, type = 'success', autoClose = true) => {
    notificationMessage.value = message;
    notificationType.value = type;
    if (notificationTimeout) clearTimeout(notificationTimeout);
    if (autoClose) notificationTimeout = setTimeout(() => { notificationMessage.value = ''; }, 5000);
};

const now = ref(new Date().getTime());
const isAuctionEnded = computed(() => {
    if (!auction.value) return false;
    if (auction.value.status?.toUpperCase() === 'ENDED') return true;
    if (!auction.value.end_time) return false;
    return new Date(auction.value.end_time).getTime() - now.value <= 0;
});

const parsedImages = computed(() => {
    let imgs = [];
    if (Array.isArray(auction.value.images)) imgs = auction.value.images;
    else if (typeof auction.value.images === 'string') {
        try { 
            const arr = JSON.parse(auction.value.images);
            imgs = Array.isArray(arr) ? arr : [auction.value.images];
        } catch(e) { imgs = []; }
    } else if (auction.value.image_url) imgs = [auction.value.image_url];
    return imgs.filter(Boolean);
});

const activeImage = ref('');

watch(parsedImages, (newVal) => {
    if (newVal.length > 0 && !activeImage.value) activeImage.value = newVal[0];
}, { immediate: true });

const getImageUrl = (path) => {
    if (!path) return '';
    if (path.startsWith('http') || path.startsWith('/storage/')) return path;
    return `/storage/${path}`;
};

const timerDisplay = ref('--:--:--');
let timerInterval = null;

const calculateNextBid = () => {
    const current = Number(auction.value.current_bid) || 0;
    const starting = Number(auction.value.starting_bid) || 0;
    const next = Number(auction.value.next_bid);
    return next ? next : (current + (starting * 0.1));
};

const formatMoney = (amount) => {
    return Number(amount).toLocaleString('en-PH', { minimumFractionDigits: 2 });
};

const isEndingSoon = computed(() => {
    if(isAuctionEnded.value) return false;
    if(!auction.value || !auction.value.end_time) return false;
    const end = new Date(auction.value.end_time).getTime();
    return (end - now.value) < 60000 && (end - now.value) > 0;
});

const updateTimer = () => {
    now.value = new Date().getTime();
    if(!auction.value || !auction.value.end_time) return;
    
    const end = new Date(auction.value.end_time).getTime();
    const distance = end - now.value;

    if (distance <= 0) {
        timerDisplay.value = "ENDED";
        auction.value.status = 'ENDED'; 
        return;
    }

    const days = Math.floor(distance / (1000 * 60 * 60 * 24));
    const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
    const seconds = Math.floor((distance % (1000 * 60)) / 1000);

    if (days > 0) {
        timerDisplay.value = `${days}d ${hours}h ${minutes}m`;
    } else {
        timerDisplay.value = `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
    }
};

const processDummyPayment = async () => {
    isProcessingPayment.value = true;
    showNotification('', 'success', false); 

    try {
        const response = await axios.post(`/auctions/${auction.value.id}/pay-fee`);
        if (response.data.success) {
            isUserPaid.value = true; 
            showNotification(response.data.message, 'success', true);
        }
    } catch (error) {
        showNotification(error.response?.data?.message || 'Payment failed.', 'error', true);
    } finally {
        isProcessingPayment.value = false;
    }
};

const placeBid = async () => {
    if(isAuctionEnded.value) return; 
    
    isProcessing.value = true;
    showNotification('', 'success', false); 
    
    const bidAmount = parseFloat(calculateNextBid()).toFixed(2);

    try {
        const response = await axios.post(`/auctions/${auction.value.id}/bid`, { amount: bidAmount });
        isProcessing.value = false;

        if (response.data.success) {
            auction.value = { 
                ...response.data.auction, 
                highest_bidder_id: props.currentUser.id 
            };
            
            localHasBidded.value = true;
            
            showNotification('Bid placed successfully!', 'success', true);
        }

    } catch (error) {
        isProcessing.value = false;
        const errorMsg = error.response?.data?.message || 'Something went wrong processing your bid.';
        
        if (!errorMsg.toLowerCase().includes('already the highest bidder')) {
            showNotification(errorMsg, 'error', true);
        }
    }
};

// ✅ ADDED: Methods for the Claim Modal
const openClaimModal = () => {
    claimSuccessData.value = null; // Reset success state
    showClaimModal.value = true;
};

const closeClaimModal = () => {
    if(isClaiming.value) return; // Prevent closing while processing
    showClaimModal.value = false;
};

const processClaim = async () => {
    isClaiming.value = true;
    
    try {
        const response = await axios.post(`/auctions/${auction.value.id}/claim`);
        if (response.data.success) {
            claimSuccessData.value = {
                reference_id: response.data.reference_id
            };
        }
    } catch (error) {
        const errorMsg = error.response?.data?.message || 'An error occurred while claiming.';
        showNotification(errorMsg, 'error', true);
        closeClaimModal();
    } finally {
        isClaiming.value = false;
    }
};

onMounted(() => {
    updateTimer();
    timerInterval = setInterval(updateTimer, 1000);

    if (window.Echo && auction.value) {
        window.Echo.channel(`auction.${auction.value.id}`)
            .listen('.AuctionUpdated', (event) => {
                auction.value.current_bid = event.current_bid;
                if(event.next_bid) auction.value.next_bid = event.next_bid;
                if(event.end_time) auction.value.end_time = event.end_time;
                if(event.status) auction.value.status = event.status;
                
                if(event.highest_bidder_id) {
                    auction.value.highest_bidder_id = event.highest_bidder_id;
                }
            })
    } 
});

onUnmounted(() => {
    clearInterval(timerInterval);
    if (window.Echo && auction.value) {
        window.Echo.leave(`auction.${auction.value.id}`);
    }
});
</script>