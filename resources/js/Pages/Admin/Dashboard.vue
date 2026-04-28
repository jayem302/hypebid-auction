<template>
    <div class="min-h-screen bg-[#f8fafc] flex font-sans text-gray-900 selection:bg-blue-600 selection:text-white antialiased">
        
        <aside class="w-[280px] bg-[#09090b] text-gray-300 hidden md:flex flex-col flex-shrink-0 sticky top-0 h-screen overflow-y-auto border-r border-gray-800/60 z-20 shadow-[4px_0_24px_rgba(0,0,0,0.2)]">
            
            <div class="h-20 flex items-center px-7 flex-shrink-0">
                <a href="/" class="flex items-center gap-3 outline-none group w-full">
                    <div class="bg-gradient-to-br from-white to-gray-300 rounded-[8px] text-black h-8 w-8 flex items-center justify-center font-black shadow-[0_2px_10px_rgba(255,255,255,0.1)] group-hover:shadow-[0_2px_15px_rgba(255,255,255,0.2)] transition-all duration-300">
                        <span class="italic text-[15px]">H</span>
                    </div>
                    <span class="text-[16px] font-black tracking-tight text-white group-hover:text-blue-400 transition-colors">HYPE<span class="text-blue-500">ADMIN</span></span>
                </a>
            </div>
            
            <div class="px-4 py-6 flex-grow flex flex-col gap-8">
                <div>
                    <p class="text-[10px] font-black text-gray-500 uppercase tracking-[0.15em] mb-3 px-3">Overview</p>
                    <nav class="space-y-1">
                        <button @click="currentTab = 'overview'" 
                                :class="currentTab === 'overview' 
                                    ? 'bg-blue-500/10 text-blue-400 font-bold border border-blue-500/20 shadow-[inset_0_1px_0_rgba(255,255,255,0.05)]' 
                                    : 'text-gray-400 hover:text-gray-100 hover:bg-white/5 border border-transparent font-medium'" 
                                class="w-full flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl text-[13px] transition-all outline-none text-left">
                            <svg class="w-4 h-4" :class="currentTab === 'overview' ? 'text-blue-400' : 'text-gray-500'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                            Dashboard
                        </button>
                    </nav>
                </div>

                <div>
                    <p class="text-[10px] font-black text-gray-500 uppercase tracking-[0.15em] mb-3 px-3">Management</p>
                    <nav class="space-y-1">
                        <button @click="currentTab = 'approvals'" 
                                :class="currentTab === 'approvals' 
                                    ? 'bg-blue-500/10 text-blue-400 font-bold border border-blue-500/20 shadow-[inset_0_1px_0_rgba(255,255,255,0.05)]' 
                                    : 'text-gray-400 hover:text-gray-100 hover:bg-white/5 border border-transparent font-medium'" 
                                class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-[13px] transition-all outline-none text-left">
                            <div class="flex items-center gap-3.5">
                                <svg class="w-4 h-4" :class="currentTab === 'approvals' ? 'text-blue-400' : 'text-gray-500'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                Approvals
                            </div>
                            <span v-if="(stats.pending_items + stats.pending_verifications) > 0" class="bg-blue-500 text-white text-[10px] font-black px-2 py-0.5 rounded-md leading-none shadow-[0_0_10px_rgba(59,130,246,0.5)]">
                                {{ stats.pending_items + stats.pending_verifications }}
                            </span>
                        </button>

                        <button @click="currentTab = 'claims'" 
                                :class="currentTab === 'claims' 
                                    ? 'bg-blue-500/10 text-blue-400 font-bold border border-blue-500/20 shadow-[inset_0_1px_0_rgba(255,255,255,0.05)]' 
                                    : 'text-gray-400 hover:text-gray-100 hover:bg-white/5 border border-transparent font-medium'" 
                                class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-[13px] transition-all outline-none text-left">
                            <div class="flex items-center gap-3.5">
                                <svg class="w-4 h-4" :class="currentTab === 'claims' ? 'text-blue-400' : 'text-gray-500'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                                Claims Manager
                            </div>
                            <span v-if="pendingClaimsCount > 0" class="bg-orange-500 text-white text-[10px] font-black px-2 py-0.5 rounded-md leading-none shadow-[0_0_10px_rgba(249,115,22,0.4)]">
                                {{ pendingClaimsCount }}
                            </span>
                        </button>

                        <button @click="currentTab = 'users'" 
                                :class="currentTab === 'users' 
                                    ? 'bg-blue-500/10 text-blue-400 font-bold border border-blue-500/20 shadow-[inset_0_1px_0_rgba(255,255,255,0.05)]' 
                                    : 'text-gray-400 hover:text-gray-100 hover:bg-white/5 border border-transparent font-medium'" 
                                class="w-full flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl text-[13px] transition-all outline-none text-left">
                            <svg class="w-4 h-4" :class="currentTab === 'users' ? 'text-blue-400' : 'text-gray-500'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                            User Directory
                        </button>
                        <button @click="currentTab = 'auctions'" 
                                :class="currentTab === 'auctions' 
                                    ? 'bg-blue-500/10 text-blue-400 font-bold border border-blue-500/20 shadow-[inset_0_1px_0_rgba(255,255,255,0.05)]' 
                                    : 'text-gray-400 hover:text-gray-100 hover:bg-white/5 border border-transparent font-medium'" 
                                class="w-full flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl text-[13px] transition-all outline-none text-left">
                            <svg class="w-4 h-4" :class="currentTab === 'auctions' ? 'text-blue-400' : 'text-gray-500'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                            Auction Catalog
                        </button>
                    </nav>
                </div>
            </div>

            <div class="p-4 mt-auto">
                <div class="bg-white/5 border border-white/10 rounded-2xl p-3 flex items-center justify-between hover:bg-white/10 transition-colors">
                    <div class="flex items-center gap-3 overflow-hidden">
                        <div class="h-9 w-9 rounded-xl bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center font-black text-[14px] text-white flex-shrink-0 shadow-sm">
                            {{ auth.user.name.charAt(0) }}
                        </div>
                        <div class="overflow-hidden">
                            <p class="text-[13px] font-bold text-white truncate leading-tight">{{ auth.user.name }}</p>
                            <p class="text-[10px] text-gray-400 font-medium uppercase tracking-widest mt-0.5">System Admin</p>
                        </div>
                    </div>
                    <Link :href="route('logout')" method="post" as="button" class="text-gray-400 hover:text-white p-2 rounded-lg hover:bg-white/10 transition-colors outline-none shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    </Link>
                </div>
            </div>
        </aside>

        <main class="flex-grow flex flex-col min-h-screen overflow-hidden w-full relative">
            
            <header class="h-16 lg:h-20 bg-white/80 backdrop-blur-xl border-b border-gray-200/60 flex items-center justify-between px-6 md:px-10 flex-shrink-0 sticky top-0 z-10 transition-all duration-300">
                <div class="flex items-center gap-3 text-[14px]">
                    <span class="font-medium text-gray-500 hidden sm:inline">Workspace</span>
                    <span class="text-gray-300 hidden sm:inline">/</span>
                    <span class="font-black text-gray-900 capitalize">{{ currentTab.replace('-', ' ') }}</span>
                </div>
                <div class="flex items-center gap-4">
                    <a href="/auctions" class="text-[12px] font-bold text-gray-500 hover:text-gray-900 transition-colors flex items-center gap-1.5 bg-gray-50 hover:bg-gray-100 border border-gray-200 px-3 py-1.5 rounded-lg shadow-sm">
                        Marketplace Preview
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                    </a>
                </div>
            </header>

            <div class="p-6 md:p-10 overflow-y-auto flex-grow custom-scrollbar">
                
                <div v-if="currentTab === 'overview'" class="animate-fade-in w-full">
                    <div class="mb-8">
                        <h1 class="text-2xl sm:text-3xl font-black text-gray-950 tracking-tight">System Overview</h1>
                        <p class="text-[13px] sm:text-[14px] text-gray-500 mt-1">Real-time metrics and platform health.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 sm:gap-6 mb-8 sm:mb-10">
                        <div class="bg-white rounded-2xl border border-gray-200/80 p-6 shadow-[0_2px_10px_-3px_rgba(6,81,237,0.05)] relative overflow-hidden group">
                            <div class="absolute top-0 right-0 w-24 h-24 bg-gradient-to-br from-blue-50 to-transparent rounded-bl-[100px] opacity-50 group-hover:scale-110 transition-transform"></div>
                            <div class="flex justify-between items-start mb-4 relative z-10">
                                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center border border-blue-100/50">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                </div>
                            </div>
                            <h3 class="text-3xl font-black text-gray-900 tracking-tight relative z-10">{{ stats.total_users }}</h3>
                            <p class="text-[12px] font-bold text-gray-400 uppercase tracking-widest mt-1 relative z-10">Total Users</p>
                        </div>

                        <div class="bg-white rounded-2xl border border-gray-200/80 p-6 shadow-[0_2px_10px_-3px_rgba(6,81,237,0.05)] relative overflow-hidden group">
                            <div class="absolute top-0 right-0 w-24 h-24 bg-gradient-to-br from-green-50 to-transparent rounded-bl-[100px] opacity-50 group-hover:scale-110 transition-transform"></div>
                            <div class="flex justify-between items-start mb-4 relative z-10">
                                <div class="w-10 h-10 rounded-xl bg-green-50 text-green-600 flex items-center justify-center border border-green-100/50">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                </div>
                            </div>
                            <h3 class="text-3xl font-black text-gray-900 tracking-tight relative z-10">{{ stats.active_auctions }}</h3>
                            <p class="text-[12px] font-bold text-gray-400 uppercase tracking-widest mt-1 relative z-10">Live Auctions</p>
                        </div>

                        <div class="bg-white rounded-2xl border border-gray-200/80 p-6 shadow-[0_2px_10px_-3px_rgba(6,81,237,0.05)] relative overflow-hidden group">
                            <div class="absolute top-0 right-0 w-24 h-24 bg-gradient-to-br from-orange-50 to-transparent rounded-bl-[100px] opacity-50 group-hover:scale-110 transition-transform"></div>
                            <div class="flex justify-between items-start mb-4 relative z-10">
                                <div class="w-10 h-10 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center border border-orange-100/50">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                                <button @click="currentTab = 'approvals'" class="text-[10px] font-bold text-orange-600 bg-orange-50 hover:bg-orange-100 px-2.5 py-1 rounded-md border border-orange-100 transition-colors outline-none">Review</button>
                            </div>
                            <h3 class="text-3xl font-black text-orange-600 tracking-tight relative z-10">{{ stats.pending_verifications + stats.pending_items }}</h3>
                            <p class="text-[12px] font-bold text-gray-400 uppercase tracking-widest mt-1 relative z-10">Pending Actions</p>
                        </div>

                        <div class="bg-gray-900 rounded-2xl border border-gray-800 p-6 shadow-[0_8px_30px_rgba(0,0,0,0.12)] relative overflow-hidden group">
                            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-gray-800 to-transparent rounded-bl-[120px] opacity-50 group-hover:scale-110 transition-transform"></div>
                            <div class="flex justify-between items-start mb-4 relative z-10">
                                <div class="w-10 h-10 rounded-xl bg-gray-800 text-gray-300 flex items-center justify-center border border-gray-700">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                                <span class="text-[10px] font-bold text-gray-400 border border-gray-700 px-2 py-1 rounded-md">YTD</span>
                            </div>
                            <h3 class="text-3xl font-black text-white tracking-tight relative z-10">₱0<span class="text-gray-500">.00</span></h3>
                            <p class="text-[12px] font-bold text-gray-500 uppercase tracking-widest mt-1 relative z-10">Platform Revenue</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        <div class="bg-white border border-gray-200/80 rounded-2xl shadow-sm overflow-hidden flex flex-col self-start">
                            <div class="px-6 py-5 border-b border-gray-100 flex items-center gap-3">
                                <div class="w-2 h-2 rounded-full bg-blue-500"></div>
                                <h2 class="text-[14px] font-bold text-gray-900">Quick Actions</h2>
                            </div>
                            <div class="p-5 flex-grow flex flex-col justify-center gap-3">
                                <button @click="currentTab = 'approvals'" class="w-full flex items-center justify-between p-4 rounded-xl border border-gray-100 hover:border-blue-200 hover:bg-blue-50/50 transition-all group outline-none">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-lg bg-orange-50 text-orange-600 flex items-center justify-center">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        </div>
                                        <div class="text-left">
                                            <p class="text-[13px] font-bold text-gray-900">Review Pending Items</p>
                                            <p class="text-[11px] text-gray-500">{{ pendingAuctions?.length || 0 }} auctions waiting</p>
                                        </div>
                                    </div>
                                    <svg class="w-4 h-4 text-gray-300 group-hover:text-blue-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                </button>
                                
                                <button @click="currentTab = 'claims'" class="w-full flex items-center justify-between p-4 rounded-xl border border-gray-100 hover:border-blue-200 hover:bg-blue-50/50 transition-all group outline-none">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                                        </div>
                                        <div class="text-left">
                                            <p class="text-[13px] font-bold text-gray-900">Manage Claims</p>
                                            <p class="text-[11px] text-gray-500">{{ pendingClaimsCount }} action needed</p>
                                        </div>
                                    </div>
                                    <svg class="w-4 h-4 text-gray-300 group-hover:text-blue-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                </button>

                                <button @click="currentTab = 'users'" class="w-full flex items-center justify-between p-4 rounded-xl border border-gray-100 hover:border-blue-200 hover:bg-blue-50/50 transition-all group outline-none">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                        </div>
                                        <div class="text-left">
                                            <p class="text-[13px] font-bold text-gray-900">Manage Users</p>
                                            <p class="text-[11px] text-gray-500">{{ allUsers?.length || 0 }} total registered</p>
                                        </div>
                                    </div>
                                    <svg class="w-4 h-4 text-gray-300 group-hover:text-blue-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                </button>
                            </div>
                        </div>

                        <div class="lg:col-span-2 bg-white border border-gray-200/80 rounded-2xl shadow-sm overflow-hidden flex flex-col">
                            <div class="px-6 py-5 border-b border-gray-100 flex justify-between items-center bg-gray-50/30">
                                <h2 class="text-[14px] font-bold text-gray-900">Recent Platform Activity</h2>
                                <button @click="currentTab = 'auctions'" class="text-[11px] font-bold text-blue-600 hover:underline outline-none">View All</button>
                            </div>
                            <div class="divide-y divide-gray-50 flex-grow">
                                <div v-for="item in allAuctions.slice(0, 4)" :key="item.id" class="px-6 py-4 hover:bg-gray-50/80 transition-colors flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-xl bg-gray-100 border border-gray-200 overflow-hidden flex-shrink-0">
                                        <img v-if="hasImages(item)" :src="getFirstImage(item)" class="w-full h-full object-cover" />
                                        <div v-else class="w-full h-full flex items-center justify-center text-gray-400">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        </div>
                                    </div>
                                    <div class="flex-grow">
                                        <p class="text-[13px] text-gray-900 font-medium">
                                            <span class="font-bold">{{ item.seller?.name || 'Unknown' }}</span> listed <span class="font-bold">"{{ item.title }}"</span>
                                        </p>
                                        <p class="text-[12px] text-gray-500 mt-0.5 font-mono">Starting at ₱{{ formatMoney(item.starting_bid) }}</p>
                                    </div>
                                    <div class="text-right flex flex-col items-end">
                                        <span class="px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest mb-1 shadow-sm" 
                                              :class="item.status === 'active' ? 'bg-green-500 text-white' : (item.status === 'pending' ? 'bg-orange-500 text-white' : 'bg-gray-500 text-white')">
                                            {{ item.status }}
                                        </span>
                                        <span class="text-[10px] text-gray-400 font-bold uppercase">{{ formatDate(item.created_at) }}</span>
                                    </div>
                                </div>
                                <div v-if="allAuctions.length === 0" class="p-12 text-center flex flex-col items-center justify-center text-gray-500">
                                    <svg class="w-8 h-8 text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    <span class="text-[13px] font-medium">No recent activity found.</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div v-if="currentTab === 'approvals'" class="animate-fade-in w-full">
                    <div class="mb-8 sm:mb-10 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                        <div>
                            <h1 class="text-2xl sm:text-3xl font-black text-gray-950 tracking-tight">Action Center</h1>
                            <p class="text-[13px] sm:text-[14px] text-gray-500 mt-1">Review pending items and user verifications.</p>
                        </div>
                        
                        <div class="relative w-full sm:w-72">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </div>
                            <input v-model="searchQueryApprovals" type="text" class="bg-white border border-gray-200 text-gray-900 text-[13px] rounded-xl focus:ring-[3px] focus:ring-blue-500/10 focus:border-blue-500 block w-full pl-10 p-2.5 font-medium outline-none transition-all shadow-sm" placeholder="Search pending titles, names...">
                        </div>
                    </div>

                    <div class="mb-12">
                        <div class="flex justify-between items-end mb-5">
                            <h2 class="text-[16px] sm:text-[18px] font-bold text-gray-900">Pending Auctions</h2>
                            <span class="bg-orange-100 text-orange-700 text-[10px] sm:text-[11px] font-bold px-3 py-1.5 rounded-md border border-orange-200 shadow-sm">{{ filteredPendingAuctions.length }} Awaiting Review</span>
                        </div>

                        <div v-if="filteredPendingAuctions.length === 0" class="p-16 text-center bg-white border border-gray-200 rounded-[1.5rem] border-dashed">
                            <p class="text-[14px] text-gray-500 font-medium">No pending items matched your search.</p>
                        </div>
                        
                        <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 2xl:grid-cols-5 gap-5 sm:gap-6">
                            <div v-for="item in filteredPendingAuctions" :key="item.id" class="bg-white border border-gray-200 rounded-[1.25rem] overflow-hidden shadow-sm hover:shadow-[0_8px_30px_rgba(0,0,0,0.06)] transition-all duration-300 flex flex-col group relative">
                                
                                <div class="aspect-[4/3] bg-transparent relative overflow-hidden p-3 group/img">
                                    <img v-if="hasImages(item)" :src="getFirstImage(item)" class="w-full h-full object-cover rounded-xl shadow-[0_2px_8px_rgba(0,0,0,0.08)] transition-all duration-500 group-hover/img:blur-sm group-hover/img:scale-105" />
                                    <div v-else class="w-full h-full flex items-center justify-center text-gray-400 bg-gray-50 rounded-xl border border-gray-200 transition-all duration-500 group-hover/img:blur-sm">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    </div>
                                    
                                    <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover/img:opacity-100 transition-opacity duration-300 z-20">
                                        <button @click="openItemReviewModal(item)" class="px-5 py-2.5 bg-gray-900 text-white font-bold rounded-xl shadow-lg hover:bg-black hover:scale-105 transition-transform text-[12px] outline-none">Review Item</button>
                                    </div>

                                    <div class="absolute top-5 right-5 z-10 px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest shadow-sm border border-white/20" 
                                         :class="item.status === 'active' ? 'bg-green-500 text-white' : (item.status === 'pending' ? 'bg-orange-500 text-white' : 'bg-gray-500 text-white')">
                                        {{ item.status }}
                                    </div>
                                    <div class="absolute bottom-5 left-5 bg-black/70 backdrop-blur text-white text-[10px] font-mono font-bold px-2.5 py-1 rounded-md shadow-sm border border-white/10">
                                        LOT #{{ String(item.id).padStart(4, '0') }}
                                    </div>
                                </div>

                                <div class="px-5 pb-5 pt-2 flex-grow flex flex-col">
                                    <h3 class="font-black text-gray-900 text-[15px] leading-snug line-clamp-2 mb-1.5">{{ item.title }}</h3>
                                    <div class="flex items-center gap-2 mb-3">
                                        <span v-if="item.category" class="bg-blue-50 text-blue-600 border border-blue-100 text-[9px] font-bold px-2 py-0.5 rounded-full">{{ item.category }}</span>
                                        <span v-if="item.seller?.name" class="text-[10px] text-gray-500 font-medium flex items-center gap-1">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                            {{ item.seller?.name }}
                                        </span>
                                    </div>
                                    
                                    <div class="mt-auto pt-4 border-t border-gray-100 flex items-center justify-between">
                                        <div>
                                            <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest mb-0.5">Start Bid</p>
                                            <p class="text-[16px] font-black text-blue-600">₱{{ formatMoney(item.starting_bid) }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <div class="flex justify-between items-end mb-5">
                            <h2 class="text-[16px] sm:text-[18px] font-bold text-gray-900">Pending User Verifications</h2>
                            <span class="bg-orange-100 text-orange-700 text-[10px] sm:text-[11px] font-bold px-3 py-1.5 rounded-md border border-orange-200 shadow-sm">{{ filteredPendingUsers.length }} Awaiting Review</span>
                        </div>

                        <div v-if="filteredPendingUsers.length === 0" class="p-16 text-center bg-white border border-gray-200 rounded-[1.5rem] border-dashed">
                            <p class="text-[14px] text-gray-500 font-medium">No users waiting for ID verification.</p>
                        </div>

                        <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 2xl:grid-cols-5 gap-5 sm:gap-6">
                            <div v-for="user in filteredPendingUsers" :key="user.id" class="group bg-white border border-gray-200/80 rounded-[1.25rem] overflow-hidden shadow-sm hover:shadow-[0_8px_30px_rgba(0,0,0,0.06)] transition-all duration-300 flex flex-col relative">
                                <div class="h-16 bg-gradient-to-r from-orange-100 to-orange-50 relative overflow-hidden">
                                    <div class="absolute inset-0 opacity-20 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAiIGhlaWdodD0iMjAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGNpcmNsZSBjeD0iMiIgY3k9IjIiIHI9IjIiIGZpbGw9IiMwMDAiIGZpbGwtb3BhY2l0eT0iMSIvPjwvc3ZnPg==')] [background-size:12px_12px]"></div>
                                </div>
                                <div class="px-5 pb-5 pt-0 flex-grow flex flex-col relative">
                                    <div class="-mt-8 mb-3 flex justify-center">
                                        <div class="w-16 h-16 rounded-2xl bg-orange-500 text-white flex items-center justify-center font-black text-2xl border-4 border-white shadow-sm">
                                            {{ user.name.charAt(0) }}
                                        </div>
                                    </div>
                                    <div class="text-center mb-4 flex-grow">
                                        <h3 class="font-black text-gray-900 text-[16px] truncate">{{ user.name }}</h3>
                                        <p class="text-[12px] text-gray-500 mt-0.5 truncate">{{ user.email }}</p>
                                        <div class="mt-2.5 flex justify-center gap-1.5">
                                            <span class="bg-gray-100 text-gray-600 text-[9px] font-bold px-2 py-0.5 rounded-md capitalize border border-gray-200">{{ user.role }}</span>
                                            <span class="bg-orange-50 text-orange-600 text-[9px] font-bold px-2 py-0.5 rounded-md uppercase border border-orange-100">Pending Review</span>
                                        </div>
                                    </div>
                                    <button @click="openUserReviewModal(user)" class="w-full text-[12px] font-bold text-gray-900 bg-gray-50 border border-gray-200 hover:bg-gray-100 py-2.5 rounded-xl transition-colors outline-none mt-auto flex justify-center items-center gap-2 group-hover:border-gray-300">
                                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                        Review Documents
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div v-if="currentTab === 'users'" class="animate-fade-in w-full">
                    <div class="mb-8 sm:mb-10 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                        <div>
                            <h1 class="text-2xl sm:text-3xl font-black text-gray-950 tracking-tight">User Directory</h1>
                            <p class="text-[13px] sm:text-[14px] text-gray-500 mt-1">Manage all registered accounts across the platform.</p>
                        </div>
                        
                        <div class="flex flex-col sm:flex-row items-end gap-3 w-full sm:w-auto">
                            <div class="relative w-full sm:w-72">
                                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                </div>
                                <input v-model="searchQueryUsers" type="text" class="bg-white border border-gray-200 text-gray-900 text-[13px] rounded-xl focus:ring-[3px] focus:ring-blue-500/10 focus:border-blue-500 block w-full pl-10 p-2.5 font-medium outline-none transition-all shadow-sm" placeholder="Search users by name, email...">
                            </div>
                            <div class="bg-white border border-gray-200 rounded-xl px-4 py-2.5 flex items-center justify-center gap-2 shadow-sm text-[13px] font-bold text-gray-600 h-[42px]">
                                Total: <span class="text-blue-600">{{ filteredUsers.length }}</span>
                            </div>
                        </div>
                    </div>

                    <div v-if="filteredUsers.length === 0" class="p-16 text-center bg-white border border-gray-200 rounded-[1.5rem] border-dashed">
                        <p class="text-[14px] text-gray-500 font-medium">No users found matching your search.</p>
                    </div>

                    <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 2xl:grid-cols-5 gap-5 sm:gap-6">
                        <div v-for="user in filteredUsers" :key="user.id" class="bg-white border border-gray-200/80 rounded-[1.25rem] shadow-sm hover:shadow-[0_8px_30px_rgba(0,0,0,0.06)] transition-all duration-300 relative overflow-hidden group flex flex-col">
                            
                            <div class="h-[72px] rounded-t-[1.25rem] w-full relative overflow-hidden" 
                                 :class="user.role === 'admin' ? 'bg-gradient-to-r from-purple-100 to-purple-50' : (user.role === 'seller' ? 'bg-gradient-to-r from-blue-100 to-blue-50' : 'bg-gradient-to-r from-gray-100 to-gray-50')">
                                <div class="absolute inset-0 opacity-20 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAiIGhlaWdodD0iMjAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGNpcmNsZSBjeD0iMiIgY3k9IjIiIHI9IjIiIGZpbGw9IiMwMDAiIGZpbGwtb3BhY2l0eT0iMSIvPjwvc3ZnPg==')] [background-size:12px_12px]"></div>
                            </div>

                            <div class="absolute top-3 right-3 flex items-center gap-1.5 bg-white/90 backdrop-blur px-2.5 py-1 rounded-md shadow-sm border border-gray-100">
                                <span class="w-1.5 h-1.5 rounded-full" 
                                      :class="user.verification_status === 'verified' ? 'bg-green-500' : 
                                              (user.verification_status === 'pending' ? 'bg-orange-500' : 
                                              (user.verification_status === 'unverified' ? 'bg-red-500' : 'bg-gray-300'))"></span>
                                <span class="capitalize text-[9px] font-black uppercase tracking-widest text-gray-700">{{ user.verification_status }}</span>
                            </div>

                            <div class="px-5 pb-5 flex-grow flex flex-col relative">
                                <div class="-mt-8 mb-4">
                                    <div class="w-[72px] h-[72px] rounded-2xl flex items-center justify-center font-black text-2xl border-4 border-white shadow-sm relative z-10"
                                         :class="user.role === 'admin' ? 'bg-purple-600 text-white' : (user.role === 'seller' ? 'bg-blue-600 text-white' : 'bg-gray-800 text-white')">
                                        {{ user.name.charAt(0) }}
                                    </div>
                                </div>
                                
                                <div class="flex-grow">
                                    <div class="flex items-center gap-2 mb-1">
                                        <h3 class="font-black text-gray-900 text-[16px] truncate">{{ user.name }}</h3>
                                        <svg v-if="user.verification_status === 'verified'" class="w-4 h-4 text-blue-500 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                    </div>
                                    
                                    <div class="flex items-center gap-1.5 text-gray-500 mb-4">
                                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                        <p class="text-[13px] truncate font-medium">{{ user.email }}</p>
                                    </div>
                                    
                                    <span class="inline-block px-3 py-1 rounded-md text-[9px] font-black uppercase tracking-widest"
                                          :class="user.role === 'admin' ? 'bg-purple-50 text-purple-700 border border-purple-100' : (user.role === 'seller' ? 'bg-blue-50 text-blue-700 border border-blue-100' : 'bg-gray-100 text-gray-600 border border-gray-200')">
                                        {{ user.role }}
                                    </span>
                                </div>
                            </div>
                            
                            <div class="px-5 py-3.5 border-t border-gray-50 bg-gray-50/50 flex justify-between items-center">
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Joined</p>
                                <p class="text-[11px] text-gray-600 font-mono font-bold">{{ formatDate(user.created_at) }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div v-if="currentTab === 'auctions'" class="animate-fade-in w-full">
                    <div class="mb-8 sm:mb-10 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                        <div>
                            <h1 class="text-2xl sm:text-3xl font-black text-gray-950 tracking-tight">Auction Catalog</h1>
                            <p class="text-[13px] sm:text-[14px] text-gray-500 mt-1">Complete grid view of all items across the platform.</p>
                        </div>
                        
                        <div class="relative w-full sm:w-80">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </div>
                            <input v-model="searchQueryAuctions" type="text" class="bg-white border border-gray-200 text-gray-900 text-[13px] rounded-xl focus:ring-[3px] focus:ring-blue-500/10 focus:border-blue-500 block w-full pl-10 p-2.5 font-medium outline-none transition-all shadow-sm" placeholder="Search title, category, seller...">
                        </div>
                    </div>

                    <div v-if="filteredAllAuctions.length === 0" class="p-16 text-center bg-white border border-gray-200 rounded-[1.5rem] border-dashed">
                        <p class="text-[14px] text-gray-500 font-medium">No auctions found matching your search.</p>
                    </div>

                    <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 2xl:grid-cols-5 gap-5 sm:gap-6">
                        <div v-for="item in filteredAllAuctions" :key="item.id" class="bg-white border border-gray-200 rounded-[1.25rem] overflow-hidden shadow-sm hover:shadow-[0_8px_30px_rgba(0,0,0,0.06)] transition-all duration-300 flex flex-col group relative">
                            
                            <div class="aspect-[4/3] bg-transparent relative overflow-hidden p-3 group/img">
                                <img v-if="hasImages(item)" :src="getFirstImage(item)" class="w-full h-full object-cover rounded-xl shadow-[0_2px_8px_rgba(0,0,0,0.08)] transition-all duration-500 group-hover/img:blur-sm group-hover/img:scale-105" />
                                <div v-else class="w-full h-full flex items-center justify-center text-gray-400 bg-gray-50 rounded-xl border border-gray-200 transition-all duration-500 group-hover/img:blur-sm">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                </div>
                                
                                <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover/img:opacity-100 transition-opacity duration-300 z-20">
                                    <button @click="openItemReviewModal(item)" class="px-5 py-2.5 bg-gray-900 text-white font-bold rounded-xl shadow-lg hover:bg-black hover:scale-105 transition-transform text-[12px] outline-none">View Details</button>
                                </div>

                                <div class="absolute top-5 right-5 z-10 px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest shadow-sm border border-white/20" 
                                     :class="item.status === 'active' ? 'bg-green-500 text-white' : (item.status === 'pending' ? 'bg-orange-500 text-white' : 'bg-gray-500 text-white')">
                                    {{ item.status }}
                                </div>
                                <div class="absolute bottom-5 left-5 bg-black/70 backdrop-blur text-white text-[10px] font-mono font-bold px-2.5 py-1 rounded-md shadow-sm border border-white/10">
                                    LOT #{{ String(item.id).padStart(4, '0') }}
                                </div>
                            </div>
                            
                            <div class="px-5 pb-5 pt-2 flex-grow flex flex-col">
                                <h3 class="font-black text-gray-900 text-[15px] leading-snug line-clamp-1 mb-1.5">{{ item.title }}</h3>
                                <div class="flex items-center gap-2 mb-3">
                                    <span v-if="item.category" class="bg-blue-50 text-blue-600 border border-blue-100 text-[9px] font-bold px-2 py-0.5 rounded-full">{{ item.category }}</span>
                                    <span v-if="item.seller?.name" class="text-[10px] text-gray-500 font-medium flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                        {{ item.seller?.name }}
                                    </span>
                                </div>
                                
                                <div class="mt-auto pt-4 border-t border-gray-100 flex items-center justify-between">
                                    <div>
                                        <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest mb-0.5">Current Bid</p>
                                        <p class="text-[16px] font-black text-blue-600 leading-none mt-1">₱{{ formatMoney(item.current_bid || item.starting_bid) }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div v-if="currentTab === 'claims'" class="animate-fade-in w-full">
                    <div class="mb-8 sm:mb-10 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                        <div>
                            <h1 class="text-2xl sm:text-3xl font-black text-gray-950 tracking-tight">Claims Manager</h1>
                            <p class="text-[13px] sm:text-[14px] text-gray-500 mt-1">Track and update the status of claimed auction items.</p>
                        </div>
                        
                        <div class="relative w-full sm:w-80">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </div>
                            <input v-model="searchQueryClaims" type="text" class="bg-white border border-gray-200 text-gray-900 text-[13px] rounded-xl focus:ring-[3px] focus:ring-blue-500/10 focus:border-blue-500 block w-full pl-10 p-2.5 font-medium outline-none transition-all shadow-sm" placeholder="Search Reference ID, user...">
                        </div>
                    </div>

                    <div class="bg-white border border-gray-200/80 rounded-[1.25rem] shadow-sm overflow-hidden">
                        <div v-if="filteredClaims.length === 0" class="p-16 text-center bg-gray-50">
                            <svg class="w-8 h-8 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                            <p class="text-[14px] text-gray-500 font-medium">No claims records found.</p>
                        </div>

                        <div v-else class="overflow-x-auto custom-scrollbar">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-gray-50/50 border-b border-gray-200 text-[10px] uppercase tracking-widest text-gray-400 font-black">
                                        <th class="px-6 py-4 font-black">Reference ID</th>
                                        <th class="px-6 py-4 font-black">Winner Details</th>
                                        <th class="px-6 py-4 font-black">Auction Item</th>
                                        <th class="px-6 py-4 font-black">Final Amount</th>
                                        <th class="px-6 py-4 font-black">Status</th>
                                        <th class="px-6 py-4 text-right font-black">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    <tr v-for="claim in filteredClaims" :key="claim.id" class="hover:bg-gray-50/50 transition-colors">
                                        <td class="px-6 py-4">
                                            <span class="font-mono font-bold text-[13px] text-gray-900 bg-gray-100 px-2 py-1 rounded-md border border-gray-200">{{ claim.reference_id }}</span>
                                            <p class="text-[10px] text-gray-400 mt-1 font-bold">{{ formatDate(claim.created_at) }}</p>
                                        </td>
                                        <td class="px-6 py-4">
                                            <p class="text-[13px] font-bold text-gray-900">{{ claim.user?.name || 'Unknown User' }}</p>
                                            <p class="text-[11px] text-gray-500">{{ claim.user?.email || 'N/A' }}</p>
                                        </td>
                                        <td class="px-6 py-4">
                                            <p class="text-[13px] font-bold text-gray-900 truncate max-w-[200px]">{{ claim.auction?.title || 'Unknown Item' }}</p>
                                            <p class="text-[11px] text-gray-500">LOT #{{ String(claim.auction_id).padStart(4, '0') }}</p>
                                        </td>
                                        <td class="px-6 py-4">
                                            <p class="text-[14px] font-black text-blue-600">₱{{ formatMoney(claim.amount) }}</p>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest shadow-sm"
                                                  :class="{
                                                      'bg-orange-100 text-orange-700 border border-orange-200': claim.status === 'pending',
                                                      'bg-blue-100 text-blue-700 border border-blue-200': claim.status === 'processing',
                                                      'bg-green-100 text-green-700 border border-green-200': claim.status === 'completed'
                                                  }">
                                                {{ claim.status }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <div class="flex items-center justify-end gap-2">
                                                <button v-if="claim.status === 'pending'" @click="updateClaimStatus(claim.id, 'processing')" class="px-3 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-600 text-[11px] font-bold rounded-lg border border-blue-200 transition-colors">
                                                    Process
                                                </button>
                                                <button v-if="claim.status === 'processing'" @click="updateClaimStatus(claim.id, 'completed')" class="px-3 py-1.5 bg-green-50 hover:bg-green-100 text-green-600 text-[11px] font-bold rounded-lg border border-green-200 transition-colors">
                                                    Complete
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </main>

        <div v-if="selectedUser" class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-6 animate-fade-in">
            <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" @click="closeModal"></div>
            
            <div class="relative bg-white rounded-[1.5rem] shadow-[0_20px_60px_rgba(0,0,0,0.15)] w-full max-w-4xl max-h-[90vh] flex flex-col overflow-hidden">
                
                <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-white shrink-0">
                    <div>
                        <h2 class="text-lg font-black text-gray-900 tracking-tight">Identity Review</h2>
                    </div>
                    <button @click="closeModal" class="p-1.5 text-gray-400 hover:text-gray-900 rounded-md transition-colors outline-none bg-gray-50 border border-gray-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <div class="p-6 overflow-y-auto bg-gray-50/50 flex-grow custom-scrollbar">
                    
                    <div class="bg-white border border-gray-100 rounded-2xl p-4 mb-6 shadow-[0_2px_10px_-3px_rgba(0,0,0,0.02)] flex items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-gray-900 to-gray-800 text-white flex items-center justify-center font-black text-xl shadow-sm">
                                {{ selectedUser.name.charAt(0) }}
                            </div>
                            <div>
                                <h3 class="text-[16px] font-black text-gray-900 leading-tight">{{ selectedUser.name }}</h3>
                                <p class="text-[12px] font-medium text-gray-500">{{ selectedUser.email }}</p>
                            </div>
                        </div>
                        <div class="text-right hidden sm:block">
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-0.5">Role Request</p>
                            <p class="text-[13px] font-black text-blue-600 capitalize">{{ selectedUser.role }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 sm:gap-6">
                        <div class="bg-white rounded-[1.5rem] shadow-sm border border-gray-200/80 overflow-hidden flex flex-col group">
                            <div class="px-5 py-4 border-b border-gray-50 bg-white flex justify-between items-center">
                                <h3 class="text-[12px] font-bold text-gray-800 flex items-center gap-2">
                                    <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path></svg>
                                    Government ID
                                </h3>
                                <span class="text-[9px] font-black text-gray-400 uppercase tracking-widest bg-gray-100 px-2 py-0.5 rounded-md">Click to Zoom</span>
                            </div>
                            <div class="aspect-[4/3] bg-gray-100 relative cursor-pointer overflow-hidden flex items-center justify-center" @click="openZoom(selectedUser.verification_documents?.id_photo)">
                                <img v-if="selectedUser.verification_documents?.id_photo" :src="getImagePath(selectedUser.verification_documents.id_photo)" class="w-full h-full object-contain transition-transform duration-500 group-hover:scale-105" />
                                <div v-else class="w-full h-full flex flex-col items-center justify-center text-gray-400">
                                    <svg class="w-8 h-8 mb-2 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    <span class="text-[12px] font-medium">Missing Image</span>
                                </div>
                                <div class="absolute inset-0 bg-black/30 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                                    <div class="bg-white/90 backdrop-blur p-3 rounded-full text-gray-900 shadow-xl transform scale-90 group-hover:scale-100 transition-transform">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"></path></svg>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-[1.5rem] shadow-sm border border-gray-200/80 overflow-hidden flex flex-col group">
                            <div class="px-5 py-4 border-b border-gray-50 bg-white flex justify-between items-center">
                                <h3 class="text-[12px] font-bold text-gray-800 flex items-center gap-2">
                                    <svg class="w-4 h-4 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    Selfie with ID
                                </h3>
                                <span class="text-[9px] font-black text-gray-400 uppercase tracking-widest bg-gray-100 px-2 py-0.5 rounded-md">Click to Zoom</span>
                            </div>
                            <div class="aspect-[4/3] bg-gray-100 relative cursor-pointer overflow-hidden flex items-center justify-center" @click="openZoom(selectedUser.verification_documents?.selfie_photo)">
                                <img v-if="selectedUser.verification_documents?.selfie_photo" :src="getImagePath(selectedUser.verification_documents.selfie_photo)" class="w-full h-full object-contain transition-transform duration-500 group-hover:scale-105" />
                                <div v-else class="w-full h-full flex flex-col items-center justify-center text-gray-400">
                                    <svg class="w-8 h-8 mb-2 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    <span class="text-[12px] font-medium">Missing Image</span>
                                </div>
                                <div class="absolute inset-0 bg-black/30 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                                    <div class="bg-white/90 backdrop-blur p-3 rounded-full text-gray-900 shadow-xl transform scale-90 group-hover:scale-100 transition-transform">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"></path></svg>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="px-6 py-5 border-t border-gray-100 bg-white shrink-0">
                    <div v-if="!showRejectReasonUser" class="flex justify-end gap-3">
                        <button @click="showRejectReasonUser = true" class="px-6 py-3 border border-red-200 text-red-600 hover:bg-red-50 font-bold rounded-xl text-[13px] transition-colors outline-none">Reject Application</button>
                        <button @click="approveUser(selectedUser.id)" :disabled="actionForm.processing" class="px-6 py-3 bg-gray-900 hover:bg-black text-white font-bold rounded-xl text-[13px] shadow-[0_4px_14px_rgba(0,0,0,0.15)] transition-colors disabled:opacity-50 outline-none flex items-center gap-2">
                            <span v-if="actionForm.processing">Processing...</span>
                            <span v-else>Approve & Verify User</span>
                        </button>
                    </div>

                    <div v-else class="animate-fade-in">
                        <label class="block text-[11px] font-bold text-red-500 uppercase tracking-widest mb-2">Reason for Rejection</label>
                        <textarea v-model="actionForm.reason" rows="2" placeholder="Explain why the verification was rejected..." class="w-full bg-[#f8fafc] border border-red-200 text-gray-900 text-[13px] rounded-xl focus:ring-[3px] focus:ring-red-500/10 focus:border-red-500 block p-3 font-medium outline-none transition-all resize-none mb-4"></textarea>
                        
                        <div class="flex justify-end gap-3">
                            <button @click="showRejectReasonUser = false" class="px-6 py-3 text-gray-600 hover:bg-gray-100 font-bold rounded-xl text-[13px] transition-colors outline-none">Cancel</button>
                            <button @click="confirmRejectUser(selectedUser.id)" :disabled="actionForm.processing || !actionForm.reason" class="px-6 py-3 bg-red-600 hover:bg-red-700 text-white font-bold rounded-xl text-[13px] shadow-sm transition-colors disabled:opacity-50 outline-none flex items-center gap-2">
                                <span v-if="actionForm.processing">Rejecting...</span>
                                <span v-else>Confirm Rejection</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div v-if="selectedItem" class="fixed inset-0 z-[100] flex items-center justify-center p-3 sm:p-6 animate-fade-in">
            <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" @click="closeModal"></div>
            
            <div class="relative bg-white rounded-[1.5rem] shadow-[0_20px_60px_rgba(0,0,0,0.15)] w-full max-w-4xl max-h-[95vh] sm:max-h-[90vh] flex flex-col overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-100 flex justify-between items-center bg-white shrink-0">
                    <div>
                        <h2 class="text-lg font-black text-gray-900 tracking-tight">Review Auction Item</h2>
                        <div class="flex items-center gap-2 mt-1">
                            <p class="text-[11px] font-bold text-gray-500 uppercase tracking-widest">LOT #{{ String(selectedItem.id).padStart(4, '0') }}</p>
                            <span class="w-1 h-1 rounded-full bg-gray-300"></span>
                            <span class="text-[11px] font-black uppercase tracking-widest" :class="selectedItem.status === 'pending' ? 'text-orange-500' : (selectedItem.status === 'active' ? 'text-green-500' : 'text-gray-500')">Status: {{ selectedItem.status }}</span>
                        </div>
                    </div>
                    <button @click="closeModal" class="p-1.5 text-gray-400 hover:text-gray-900 rounded-md transition-colors outline-none bg-gray-50 border border-gray-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <div class="p-5 sm:p-6 overflow-y-auto bg-gray-50 flex-grow custom-scrollbar">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-8">
                        
                        <div class="flex flex-col">
                            <h3 class="text-[11px] font-bold text-gray-500 uppercase tracking-widest mb-3 hidden md:block">Item Gallery</h3>
                            
                            <div class="aspect-[4/3] w-full bg-white rounded-[1.25rem] overflow-hidden border border-gray-200 mb-3 shadow-sm relative group cursor-pointer" @click="openZoom(activeModalImage)">
                                <img v-if="activeModalImage" :src="getImagePath(activeModalImage)" class="w-full h-full object-contain bg-gray-50 transition-transform duration-500 group-hover:scale-105" />
                                <div v-else class="w-full h-full flex flex-col items-center justify-center text-gray-400 bg-gray-50">
                                    <svg class="w-10 h-10 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    <span class="text-[12px] font-medium">No images provided</span>
                                </div>
                                <div v-if="activeModalImage" class="absolute inset-0 bg-black/30 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                                    <div class="bg-white/90 backdrop-blur p-3 rounded-full text-gray-900 shadow-xl transform scale-90 group-hover:scale-100 transition-transform">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"></path></svg>
                                    </div>
                                </div>
                            </div>

                            <div v-if="getModalImagesArray().length > 1" class="flex gap-2 overflow-x-auto custom-scrollbar pb-2 pt-1 px-1">
                                <button v-for="(img, idx) in getModalImagesArray()" :key="idx" 
                                        @click="activeModalImage = img"
                                        class="shrink-0 w-[64px] h-[64px] sm:w-[72px] sm:h-[72px] rounded-[12px] overflow-hidden border-[3px] transition-all outline-none"
                                        :class="activeModalImage === img ? 'border-blue-500 shadow-md scale-[1.05]' : 'border-white hover:border-blue-200 opacity-80 hover:opacity-100 shadow-sm'">
                                    <img :src="getImagePath(img)" class="w-full h-full object-cover" />
                                </button>
                            </div>
                        </div>

                        <div class="flex flex-col">
                            <h3 class="text-[11px] font-bold text-gray-500 uppercase tracking-widest mb-3 hidden md:block">Item Specifications</h3>
                            <div class="bg-white p-5 sm:p-6 rounded-[1.25rem] shadow-sm border border-gray-200 flex-grow flex flex-col">
                                <div class="mb-4">
                                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Title</p>
                                    <p class="text-[18px] sm:text-[20px] font-black text-gray-900 leading-snug">{{ selectedItem.title }}</p>
                                </div>

                                <div class="mb-4" v-if="selectedItem.category">
                                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Category</p>
                                    <span class="bg-blue-50 text-blue-600 border border-blue-100 text-[11px] font-bold px-2.5 py-1 rounded-md">{{ selectedItem.category }}</span>
                                </div>
                                
                                <div class="mb-4" v-if="selectedItem.location">
                                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Location</p>
                                    <p class="text-[13px] font-bold text-gray-700 flex items-center gap-1.5">
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                        {{ selectedItem.location }}
                                    </p>
                                </div>

                                <div class="mb-5">
                                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Description</p>
                                    <div class="bg-gray-50 rounded-xl p-3 sm:p-4 border border-gray-100 max-h-[120px] overflow-y-auto custom-scrollbar">
                                        <p class="text-[13px] font-medium text-gray-700 whitespace-pre-wrap leading-relaxed">{{ selectedItem.description || 'No description provided.' }}</p>
                                    </div>
                                </div>
                                
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-5">
                                    <div class="bg-blue-50/50 p-3 rounded-xl border border-blue-100/50">
                                        <p class="text-[10px] font-bold text-blue-500 uppercase tracking-widest mb-1">Starting Bid</p>
                                        <p class="text-[18px] font-black text-blue-600">₱{{ formatMoney(selectedItem.starting_bid) }}</p>
                                    </div>
                                    <div v-if="selectedItem.status !== 'pending'" class="bg-green-50/50 p-3 rounded-xl border border-green-100/50">
                                        <p class="text-[10px] font-bold text-green-600 uppercase tracking-widest mb-1">Current Bid</p>
                                        <p class="text-[18px] font-black text-green-600">₱{{ formatMoney(selectedItem.current_bid || selectedItem.starting_bid) }}</p>
                                    </div>
                                    <div v-else class="bg-gray-50 p-3 rounded-xl border border-gray-100">
                                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Est. Value</p>
                                        <p class="text-[18px] font-bold text-gray-900">₱{{ formatMoney(selectedItem.estimated_price) }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="px-5 sm:px-6 py-4 border-t border-gray-100 bg-white shrink-0">
                    <div v-if="!showRejectReasonItem" class="flex justify-end gap-3 w-full">
                        <button v-if="selectedItem.status === 'pending'" @click="showRejectReasonItem = true" class="w-full sm:w-auto px-5 py-3 border border-red-200 text-red-600 hover:bg-red-50 font-bold rounded-xl text-[13px] transition-colors outline-none">Reject Listing</button>
                        <button v-if="selectedItem.status === 'pending'" @click="approveItem(selectedItem.id)" :disabled="actionForm.processing" class="w-full sm:w-auto px-6 py-3 bg-gray-900 hover:bg-black text-white font-bold rounded-xl text-[13px] shadow-[0_4px_14px_rgba(0,0,0,0.15)] transition-colors disabled:opacity-50 outline-none flex items-center justify-center gap-2">
                            <span v-if="actionForm.processing">Approving...</span>
                            <span v-else>Approve & Make Live</span>
                        </button>
                        <button v-if="selectedItem.status !== 'pending'" @click="closeModal" class="w-full sm:w-auto px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-800 font-bold rounded-xl text-[13px] transition-colors outline-none">Close Details</button>
                    </div>

                    <div v-else class="animate-fade-in">
                        <label class="block text-[11px] font-bold text-red-500 uppercase tracking-widest mb-2">Reason for Rejection</label>
                        <textarea v-model="actionForm.reason" rows="2" placeholder="Explain to the seller why this item is rejected..." class="w-full bg-[#f8fafc] border border-red-200 text-gray-900 text-[13px] rounded-xl focus:ring-[3px] focus:ring-red-500/10 focus:border-red-500 block p-3 font-medium outline-none transition-all resize-none mb-3"></textarea>
                        
                        <div class="flex justify-end gap-3">
                            <button @click="showRejectReasonItem = false" class="px-5 py-2.5 text-gray-600 hover:bg-gray-100 font-bold rounded-xl text-[13px] transition-colors outline-none">Cancel</button>
                            <button @click="confirmRejectItem(selectedItem.id)" :disabled="actionForm.processing || !actionForm.reason" class="px-6 py-2.5 bg-red-600 hover:bg-red-700 text-white font-bold rounded-xl text-[13px] shadow-sm transition-colors disabled:opacity-50 outline-none flex items-center gap-2">
                                <span v-if="actionForm.processing">Rejecting...</span>
                                <span v-else>Confirm Rejection</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <Transition name="zoom-fade">
            <div v-if="zoomedImage" class="fixed inset-0 z-[200] flex items-center justify-center p-4 sm:p-6 bg-black/90 backdrop-blur-md" @click="closeZoom">
                <button @click="closeZoom" class="absolute top-6 right-6 text-white hover:text-white bg-white/10 hover:bg-white/20 p-2.5 rounded-full transition-colors outline-none backdrop-blur-md z-[210]">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
                <img :src="zoomedImage" class="max-w-[95%] max-h-[95vh] object-contain rounded-lg shadow-2xl transition-transform duration-300 transform scale-100" @click.stop />
            </div>
        </Transition>

    </div>
</template>

<style scoped>
.custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; }
.custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
.custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
.custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

@keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
.animate-fade-in { animation: fadeIn 0.3s ease-out forwards; }

.zoom-fade-enter-active, .zoom-fade-leave-active { transition: opacity 0.3s ease; }
.zoom-fade-enter-from, .zoom-fade-leave-to { opacity: 0; }
</style>

<script setup>
import { ref, computed } from 'vue';
import { useForm, Link, router } from '@inertiajs/vue3';

const props = defineProps({
    auth: Object,
    pendingUsers: { type: Array, default: () => [] },
    pendingAuctions: { type: Array, default: () => [] },
    allUsers: { type: Array, default: () => [] },
    allAuctions: { type: Array, default: () => [] },
    claims: { type: Array, default: () => [] }, // ADDED: Claims Prop
    stats: { type: Object, default: () => ({}) }
});

const currentTab = ref('overview');
const actionForm = useForm({ reason: '' });

const selectedUser = ref(null);
const selectedItem = ref(null);
const activeModalImage = ref(null); 
const showRejectReasonUser = ref(false);
const showRejectReasonItem = ref(false);

// ZOOM STATE
const zoomedImage = ref(null);

// SEARCH QUERIES
const searchQueryApprovals = ref('');
const searchQueryUsers = ref('');
const searchQueryAuctions = ref('');
const searchQueryClaims = ref(''); // ADDED: Search for Claims

// COMPUTED FILTERED LISTS
const filteredPendingAuctions = computed(() => {
    if (!searchQueryApprovals.value) return props.pendingAuctions;
    const q = searchQueryApprovals.value.toLowerCase();
    return props.pendingAuctions.filter(item => 
        item.title?.toLowerCase().includes(q) || 
        item.seller?.name?.toLowerCase().includes(q)
    );
});

const filteredPendingUsers = computed(() => {
    if (!searchQueryApprovals.value) return props.pendingUsers;
    const q = searchQueryApprovals.value.toLowerCase();
    return props.pendingUsers.filter(user => 
        user.name?.toLowerCase().includes(q) || 
        user.email?.toLowerCase().includes(q)
    );
});

const filteredUsers = computed(() => {
    if (!searchQueryUsers.value) return props.allUsers;
    const q = searchQueryUsers.value.toLowerCase();
    return props.allUsers.filter(user => 
        user.name?.toLowerCase().includes(q) || 
        user.email?.toLowerCase().includes(q) ||
        user.role?.toLowerCase().includes(q)
    );
});

const filteredAllAuctions = computed(() => {
    if (!searchQueryAuctions.value) return props.allAuctions;
    const q = searchQueryAuctions.value.toLowerCase();
    return props.allAuctions.filter(item => 
        item.title?.toLowerCase().includes(q) || 
        item.category?.toLowerCase().includes(q) ||
        item.seller?.name?.toLowerCase().includes(q)
    );
});

// ADDED: Filtered Claims
const filteredClaims = computed(() => {
    if (!searchQueryClaims.value) return props.claims;
    const q = searchQueryClaims.value.toLowerCase();
    return props.claims.filter(claim => 
        claim.reference_id?.toLowerCase().includes(q) ||
        claim.user?.name?.toLowerCase().includes(q) ||
        claim.auction?.title?.toLowerCase().includes(q)
    );
});

const pendingClaimsCount = computed(() => {
    return props.claims.filter(c => c.status === 'pending').length;
});

const getImagePath = (path) => {
    if (!path) return '';
    if (path.startsWith('http')) return path;
    if (path.startsWith('/storage/')) return path;
    return `/storage/${path}`;
};

// ZOOM METHODS
const openZoom = (path) => {
    if (!path) return;
    zoomedImage.value = getImagePath(path);
};

const closeZoom = () => {
    zoomedImage.value = null;
};

const getModalImagesArray = () => {
    if (!selectedItem.value) return [];
    
    if (selectedItem.value.images && Array.isArray(selectedItem.value.images) && selectedItem.value.images.length > 0) {
        return selectedItem.value.images;
    }
    
    if (typeof selectedItem.value.images === 'string') {
        try {
            const parsed = JSON.parse(selectedItem.value.images);
            if (Array.isArray(parsed) && parsed.length > 0) return parsed;
        } catch (e) { /* ignore */ }
    }

    const singleImage = selectedItem.value.image_url || selectedItem.value.image;
    return singleImage ? [singleImage] : [];
};

const getFirstImage = (item) => {
    if(item.images && Array.isArray(item.images) && item.images.length > 0) return getImagePath(item.images[0]);
    if(typeof item.images === 'string') {
        try {
            const parsed = JSON.parse(item.images);
            if(Array.isArray(parsed) && parsed.length > 0) return getImagePath(parsed[0]);
        } catch(e) {}
    }
    if(item.image_url || item.image) return getImagePath(item.image_url || item.image);
    return '';
};

const hasImages = (item) => {
    return !!(item.image_url || item.image || (item.images && item.images.length > 0) || (typeof item.images === 'string' && item.images.length > 5));
};

const formatMoney = (amount) => {
    if (!amount) return '0.00';
    return Number(amount).toLocaleString('en-PH', { minimumFractionDigits: 2 });
};

const formatDate = (dateString) => {
    if (!dateString) return '';
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
};

const closeModal = () => {
    if(!actionForm.processing) {
        selectedUser.value = null;
        selectedItem.value = null;
        activeModalImage.value = null;
        showRejectReasonUser.value = false;
        showRejectReasonItem.value = false;
        actionForm.reset();
    }
};

const openUserReviewModal = (user) => { 
    selectedUser.value = user; 
    showRejectReasonUser.value = false;
    actionForm.reset();
};

const approveUser = (id) => {
    actionForm.post(route('admin.users.approve', id), {
        preserveScroll: true,
        onSuccess: () => closeModal()
    });
};

const confirmRejectUser = (id) => {
    actionForm.post(route('admin.users.reject', id), {
        preserveScroll: true,
        onSuccess: () => closeModal()
    });
};

const openItemReviewModal = (item) => {
    selectedItem.value = item;
    const imagesArray = getModalImagesArray();
    activeModalImage.value = imagesArray.length > 0 ? imagesArray[0] : null;
    showRejectReasonItem.value = false;
    actionForm.reset();
}

const approveItem = (id) => {
    actionForm.post(route('admin.auctions.approve', id), {
        preserveScroll: true,
        onSuccess: () => closeModal()
    });
};

const confirmRejectItem = (id) => {
    actionForm.post(route('admin.auctions.reject', id), {
        preserveScroll: true,
        onSuccess: () => closeModal()
    });
};

// ADDED: Update Claim Status Function
const updateClaimStatus = (id, newStatus) => {
    router.post(route('admin.claims.update', id), {
        status: newStatus
    }, {
        preserveScroll: true
    });
};
</script>