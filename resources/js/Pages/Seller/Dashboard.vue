<template>
    <div class="min-h-screen bg-[#f8fafc] font-sans text-gray-900 selection:bg-blue-600 selection:text-white flex flex-col overflow-x-hidden antialiased scroll-smooth w-full">
        
        <Transition name="slide-fade">
            <div v-if="newBidNotification" class="fixed top-24 left-1/2 -translate-x-1/2 z-[100] w-[90%] max-w-md">
                <div class="bg-green-600 text-white p-4 rounded-2xl shadow-[0_20px_50px_rgba(22,163,74,0.3)] border-2 border-white flex items-center justify-between animate-pulse">
                    <div class="flex items-center gap-3">
                        <div class="bg-white/20 p-2 rounded-lg">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div>
                            <p class="text-[11px] font-black uppercase tracking-widest opacity-80 leading-none mb-1">New Bid Alert!</p>
                            <p class="text-[13px] font-bold leading-tight">₱{{ formatMoney(newBidNotification.amount) }} on "{{ newBidNotification.title }}"</p>
                        </div>
                    </div>
                    <button @click="newBidNotification = null" class="bg-white/20 hover:bg-white/40 p-1.5 rounded-lg transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
            </div>
        </Transition>

        <header class="bg-white/80 backdrop-blur-xl border-b border-gray-200/60 sticky top-0 z-50 transition-all duration-300">
            <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 h-16 lg:h-20 flex items-center justify-between">
                
                <div class="flex items-center gap-4 animate-fade-in">
                    <Link href="/" class="relative flex items-center group outline-none">
                        <div class="bg-gradient-to-br from-gray-900 to-black rounded-xl text-white h-8 md:h-10 px-2.5 md:px-3.5 flex items-center justify-center transition-all duration-500 group-hover:md:px-6 relative overflow-hidden font-black shadow-lg shadow-gray-900/20 group-hover:shadow-blue-500/30">
                            <span class="font-black text-xl tracking-tighter z-10 transition-transform duration-500 group-hover:scale-110 italic">H</span>
                            <span class="max-w-0 overflow-hidden whitespace-nowrap text-[9px] tracking-[0.4em] font-black transition-all duration-500 group-hover:max-w-[120px] group-hover:ml-3 uppercase italic hidden md:block">WORKSPACE</span>
                        </div>
                        <div class="flex flex-col ml-3 md:ml-4 leading-none text-left font-black">
                            <span class="text-xl font-black tracking-[-0.04em] uppercase transition-all group-hover:tracking-[0.05em] duration-500 text-gray-900">HYPEBID</span>
                            <span class="text-[7.5px] tracking-[0.45em] text-blue-600 uppercase mt-0.5 font-bold">Seller Portal</span>
                        </div>
                    </Link>
                </div>

                <div class="flex items-center gap-4 sm:gap-6 animate-fade-in delay-100">
                    <a href="/auctions" class="text-[13px] font-bold text-gray-500 hover:text-gray-900 transition-colors hidden sm:flex items-center gap-2 bg-gray-50 hover:bg-gray-100 border border-gray-200 px-3 py-1.5 rounded-lg shadow-sm">
                        Marketplace Preview
                        <svg class="w-4 h-4 inline-block -mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                    </a>
                    
                    <div class="hidden sm:block w-px h-5 bg-gray-200"></div>
                    
                    <div class="relative group">
                        <button class="flex items-center gap-3.5 focus:outline-none p-1.5 rounded-xl hover:bg-white transition-colors duration-300">
                            <div class="text-right hidden md:block leading-none">
                                <p class="text-[13px] font-bold text-gray-900 tracking-tight">{{ currentUser.name }}</p>
                                <p class="text-[10px] font-bold text-blue-600 uppercase tracking-widest mt-1">
                                    {{ isSellerVerified ? 'Verified Seller' : 'Unverified Seller' }}
                                </p>
                            </div>
                            <div class="h-9 w-9 md:h-10 md:w-10 rounded-xl bg-gradient-to-br border-2 border-white text-white flex items-center justify-center font-black text-sm md:text-lg transition-transform duration-300 group-hover:scale-105 shadow-[0_4px_14px_rgba(0,0,0,0.1)]"
                                 :class="isSellerVerified ? 'from-blue-500 to-blue-600 shadow-blue-500/30' : 'from-red-500 to-red-600 shadow-red-500/30'">
                                {{ currentUser.name.charAt(0) }}
                            </div>
                        </button>
                        
                        <div class="absolute right-0 mt-2 w-48 bg-white border border-gray-100 rounded-xl shadow-[0_10px_40px_rgba(0,0,0,0.08)] opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 py-1.5 z-50 transform origin-top-right group-hover:scale-100 scale-95 overflow-hidden">
                            <div class="px-4 py-2 border-b border-gray-100 mb-1 md:hidden">
                                <p class="text-[13px] font-bold text-gray-900 truncate tracking-tight">{{ currentUser.name }}</p>
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-0.5">Seller</p>
                            </div>
                            <a :href="route('profile.edit')" class="flex items-center gap-2.5 px-4 py-2 text-[13px] font-medium text-gray-600 hover:text-blue-600 hover:bg-blue-50/50 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                Account Settings
                            </a>
                            <Link :href="route('logout')" method="post" as="button" class="w-full flex items-center gap-2.5 px-4 py-2 text-[13px] font-medium text-red-500 hover:bg-red-50/50 transition-colors text-left outline-none">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                Sign out
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <main class="flex-grow max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10 w-full animate-fade-in delay-200">
            
            <div class="mb-6 sm:mb-8 flex flex-col sm:flex-row sm:items-end justify-between gap-2">
                <div>
                    <h1 class="text-2xl sm:text-3xl lg:text-4xl font-black text-gray-950 tracking-tight leading-none">Seller Overview</h1>
                    <p class="text-[13px] sm:text-[14px] text-gray-500 font-medium mt-1.5">Manage your inventory, organize by category, and track analytics.</p>
                </div>
            </div>

            <div v-if="!isSellerVerified" class="bg-red-50 border-2 border-red-200 rounded-2xl p-6 sm:p-8 mb-8 shadow-sm flex flex-col sm:flex-row items-center gap-6 animate-fade-up text-center sm:text-left">
                <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center shrink-0">
                    <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                </div>
                <div class="flex-grow">
                    <h2 class="text-xl font-black text-red-900 tracking-tight mb-1">Account Verification Required</h2>
                    <p class="text-[13px] font-medium text-red-700 leading-relaxed max-w-2xl">
                        To maintain a trusted marketplace, all sellers must complete their identity verification before adding items to the inventory or going live with auctions.
                    </p>
                </div>
                <a href="/verify-identity" class="shrink-0 bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-6 rounded-xl shadow-[0_4px_14px_rgba(220,38,38,0.3)] transition-all duration-300">
                    Complete Verification
                </a>
            </div>

            <div :class="{ 'opacity-50 pointer-events-none filter grayscale-[30%]': !isSellerVerified }">
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 sm:gap-6 mb-8 sm:mb-10 staggered-animation-container">
                    <div class="bg-white rounded-2xl border border-gray-200/80 p-6 shadow-[0_2px_10px_-3px_rgba(0,0,0,0.05)] relative overflow-hidden group hover:shadow-md transition-shadow">
                        <div class="absolute top-0 right-0 w-24 h-24 bg-gradient-to-br from-gray-50 to-transparent rounded-bl-[100px] opacity-50 group-hover:scale-110 transition-transform"></div>
                        <div class="flex justify-between items-start mb-4 relative z-10">
                            <div class="w-10 h-10 rounded-xl bg-gray-50 text-gray-600 flex items-center justify-center border border-gray-100">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                            </div>
                        </div>
                        <h3 class="text-3xl font-black text-gray-900 tracking-tight relative z-10">{{ stats.total }}</h3>
                        <p class="text-[12px] font-bold text-gray-400 uppercase tracking-widest mt-1 relative z-10">Total Uploads</p>
                    </div>

                    <div class="bg-white rounded-2xl border border-gray-200/80 p-6 shadow-[0_2px_10px_-3px_rgba(0,0,0,0.05)] relative overflow-hidden group hover:shadow-md transition-shadow">
                        <div class="absolute top-0 right-0 w-24 h-24 bg-gradient-to-br from-green-50 to-transparent rounded-bl-[100px] opacity-50 group-hover:scale-110 transition-transform"></div>
                        <div class="flex justify-between items-start mb-4 relative z-10">
                            <div class="w-10 h-10 rounded-xl bg-green-50 text-green-600 flex items-center justify-center border border-green-100/50">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            </div>
                        </div>
                        <h3 class="text-3xl font-black text-gray-900 tracking-tight relative z-10">{{ stats.live }}</h3>
                        <p class="text-[12px] font-bold text-gray-400 uppercase tracking-widest mt-1 relative z-10">Live Auctions</p>
                    </div>

                    <div class="bg-white rounded-2xl border border-gray-200/80 p-6 shadow-[0_2px_10px_-3px_rgba(0,0,0,0.05)] relative overflow-hidden group hover:shadow-md transition-shadow">
                        <div class="absolute top-0 right-0 w-24 h-24 bg-gradient-to-br from-orange-50 to-transparent rounded-bl-[100px] opacity-50 group-hover:scale-110 transition-transform"></div>
                        <div class="flex justify-between items-start mb-4 relative z-10">
                            <div class="w-10 h-10 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center border border-orange-100/50">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                        </div>
                        <h3 class="text-3xl font-black text-orange-600 tracking-tight relative z-10">{{ stats.pending }}</h3>
                        <p class="text-[12px] font-bold text-gray-400 uppercase tracking-widest mt-1 relative z-10">Pending Approval</p>
                    </div>

                    <div class="bg-gray-900 rounded-2xl border border-gray-800 p-6 shadow-[0_8px_30px_rgba(0,0,0,0.12)] relative overflow-hidden group">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-blue-900/40 to-transparent rounded-bl-[120px] opacity-50 group-hover:scale-110 transition-transform"></div>
                        <div class="flex justify-between items-start mb-4 relative z-10">
                            <div class="w-10 h-10 rounded-xl bg-gray-800 text-blue-400 flex items-center justify-center border border-gray-700">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                        </div>
                        <h3 class="text-2xl sm:text-3xl font-black text-white tracking-tight relative z-10">₱{{ formatMoney(stats.totalValue) }}</h3>
                        <p class="text-[12px] font-bold text-gray-400 uppercase tracking-widest mt-1 relative z-10">Total Est. Value</p>
                    </div>
                </div>

                <div class="flex flex-col lg:grid lg:grid-cols-12 gap-6 lg:gap-8 items-start animate-staggered-fade-up" style="animation-delay: 300ms;">
                    
                    <div class="w-full lg:col-span-4 bg-white rounded-2xl p-5 sm:p-7 shadow-[0_8px_30px_rgba(0,0,0,0.04)] border border-gray-200/80 sticky top-28">
                        <h2 class="text-[16px] sm:text-lg font-black text-gray-900 mb-6 flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-50 border border-blue-100/50 flex items-center justify-center">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            </div>
                            Create New Listing
                        </h2>

                        <form @submit.prevent="submitItem" class="space-y-4 sm:space-y-5">
                            
                            <div>
                                <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-widest mb-2">Item Photos (Select multiple)</label>
                                
                                <div class="relative w-full rounded-xl border-2 border-dashed border-gray-200 bg-gray-50 hover:bg-blue-50/50 hover:border-blue-300 transition-colors flex flex-col items-center justify-center cursor-pointer overflow-hidden group py-6">
                                    <input type="file" @change="handleMultipleImages" accept="image/*" multiple class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" :disabled="!isSellerVerified" />
                                    <div class="text-center group-hover:scale-105 transition-transform duration-300">
                                        <svg class="mx-auto h-8 w-8 text-gray-300 mb-2 group-hover:text-blue-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        <span class="text-[12px] font-semibold text-gray-600 group-hover:text-blue-600 transition-colors">Click or drag images here</span>
                                    </div>
                                </div>

                                <div v-if="imagePreviews.length > 0" class="mt-3 grid grid-cols-3 sm:grid-cols-4 gap-2">
                                    <div v-for="(preview, index) in imagePreviews" :key="index" 
                                         class="relative aspect-square rounded-lg overflow-hidden border-2 transition-all group"
                                         :class="form.thumbnail_index === index ? 'border-blue-500 shadow-md scale-[1.02]' : 'border-transparent'">
                                        
                                        <img :src="preview" class="w-full h-full object-cover" />
                                        
                                        <div class="absolute inset-0 bg-gray-900/40 opacity-0 group-hover:opacity-100 transition-opacity flex flex-col justify-between p-1.5">
                                            <button @click.prevent="removeImage(index)" class="self-end bg-red-500 text-white rounded-full p-1 hover:bg-red-600 transition-colors shadow-sm outline-none">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                            </button>
                                            <button v-if="form.thumbnail_index !== index" @click.prevent="setThumbnail(index)" class="w-full bg-white/90 backdrop-blur-sm text-gray-900 text-[9px] font-black uppercase py-1 rounded shadow-sm hover:bg-blue-50 hover:text-blue-600 transition-colors outline-none">
                                                Set Cover
                                            </button>
                                        </div>
                                        
                                        <div v-if="form.thumbnail_index === index" class="absolute bottom-1 left-1 bg-blue-500 text-white text-[9px] font-black uppercase px-1.5 py-0.5 rounded shadow-sm flex items-center gap-1">
                                            Cover
                                        </div>
                                    </div>
                                </div>
                                <p v-if="form.errors.images" class="text-red-500 text-[11px] mt-1.5 font-semibold">{{ form.errors.images }}</p>
                            </div>

                            <div>
                                <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-widest mb-1.5">Item Name</label>
                                <input v-model="form.title" type="text" placeholder="e.g. Apple MacBook Pro M3" class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-[13px] sm:text-[14px] rounded-xl focus:ring-[3px] focus:ring-blue-500/10 focus:border-blue-500 block p-3 font-medium outline-none transition-all placeholder:text-gray-400" :disabled="!isSellerVerified">
                                <p v-if="form.errors.title" class="text-red-500 text-[11px] mt-1 font-semibold">{{ form.errors.title }}</p>
                            </div>

                            <div>
                                <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-widest mb-1.5">Category</label>
                                <div class="relative group">
                                    <select v-model="form.category" class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-[13px] sm:text-[14px] rounded-xl focus:ring-[3px] focus:ring-blue-500/10 focus:border-blue-500 block p-3 font-medium outline-none transition-all appearance-none cursor-pointer" :disabled="!isSellerVerified">
                                        <option value="" disabled>Select best fit</option>
                                        <option v-for="cat in availableCategories" :key="cat" :value="cat">{{ cat }}</option>
                                    </select>
                                    <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none group-hover:text-blue-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </div>
                                <p v-if="form.errors.category" class="text-red-500 text-[11px] mt-1 font-semibold">{{ form.errors.category }}</p>
                            </div>

                            <div>
                                <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-widest mb-1.5">Location</label>
                                <div class="relative group">
                                    <select v-model="form.location" class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-[13px] sm:text-[14px] rounded-xl focus:ring-[3px] focus:ring-blue-500/10 focus:border-blue-500 block p-3 font-medium outline-none transition-all appearance-none cursor-pointer" :disabled="!isSellerVerified">
                                        <option value="" disabled>Select pickup location</option>
                                        <option v-for="loc in availableLocations" :key="loc" :value="loc">{{ loc }}</option>
                                    </select>
                                    <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none group-hover:text-blue-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </div>
                                <p v-if="form.errors.location" class="text-red-500 text-[11px] mt-1 font-semibold">{{ form.errors.location }}</p>
                            </div>

                            <div>
                                <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-widest mb-1.5">Description</label>
                                <textarea v-model="form.description" rows="3" placeholder="Describe condition, specs, etc..." class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-[13px] sm:text-[14px] rounded-xl focus:ring-[3px] focus:ring-blue-500/10 focus:border-blue-500 block p-3 font-medium outline-none transition-all placeholder:text-gray-400 resize-none custom-scrollbar" :disabled="!isSellerVerified"></textarea>
                                <p v-if="form.errors.description" class="text-red-500 text-[11px] mt-1 font-semibold">{{ form.errors.description }}</p>
                            </div>

                            <div class="grid grid-cols-2 gap-3 sm:gap-4">
                                <div>
                                    <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-widest mb-1.5">Est. Retail (₱)</label>
                                    <input v-model="form.estimated_price" type="number" placeholder="0.00" class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-[13px] sm:text-[14px] rounded-xl focus:ring-[3px] focus:ring-blue-500/10 focus:border-blue-500 block p-3 font-bold outline-none transition-all" :disabled="!isSellerVerified">
                                    <p v-if="form.errors.estimated_price" class="text-red-500 text-[11px] mt-1 font-semibold">{{ form.errors.estimated_price }}</p>
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-widest mb-1.5">Starting Bid (₱)</label>
                                    <input v-model="form.starting_bid" type="number" placeholder="0.00" class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-[13px] sm:text-[14px] rounded-xl focus:ring-[3px] focus:ring-blue-500/10 focus:border-blue-500 block p-3 font-bold outline-none transition-all text-blue-600" :disabled="!isSellerVerified">
                                    <p v-if="form.errors.starting_bid" class="text-red-500 text-[11px] mt-1 font-semibold">{{ form.errors.starting_bid }}</p>
                                </div>
                            </div>

                            <div>
                                <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-widest mb-1.5">Auction End Time</label>
                                <input v-model="form.end_time" type="datetime-local" class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-[13px] sm:text-[14px] rounded-xl focus:ring-[3px] focus:ring-blue-500/10 focus:border-blue-500 block p-3 font-medium outline-none transition-all cursor-pointer" :disabled="!isSellerVerified">
                                <p v-if="form.errors.end_time" class="text-red-500 text-[11px] mt-1 font-semibold">{{ form.errors.end_time }}</p>
                            </div>

                            <div class="pt-3">
                                <button type="submit" :disabled="form.processing || !isSellerVerified" class="w-full bg-gray-900 hover:bg-black text-white font-bold text-[13px] sm:text-[14px] py-3.5 rounded-xl shadow-[0_4px_14px_rgba(0,0,0,0.15)] transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed flex justify-center items-center gap-2 active:scale-[0.98]">
                                    <span v-if="form.processing" class="flex items-center gap-2">
                                        <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                        Uploading Assets...
                                    </span>
                                    <span v-else>Submit for Approval</span>
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="w-full lg:col-span-8">
                        <div class="mb-5 flex justify-between items-end">
                            <h2 class="text-[16px] sm:text-lg font-black text-gray-900 tracking-tight">Your Inventory Vault</h2>
                            <span class="bg-white text-gray-600 text-[10px] sm:text-[11px] font-bold px-3 py-1.5 rounded-lg border border-gray-200 shadow-sm">
                                {{ stats.total }} Entries
                            </span>
                        </div>

                        <div v-if="!myAuctions || myAuctions.length === 0" class="p-16 text-center bg-white border border-gray-200 rounded-[1.5rem] border-dashed shadow-sm">
                            <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-5 border border-gray-100 shadow-inner">
                                <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                            </div>
                            <h3 class="text-xl font-black text-gray-900">Your vault is empty</h3>
                            <p class="text-[14px] text-gray-500 mt-2 font-medium">Use the form to add your first auction item.</p>
                        </div>

                        <div v-else class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5 sm:gap-6">
                            <div v-for="item in myAuctions" :key="item.id" class="bg-white border border-gray-200/80 rounded-2xl overflow-hidden shadow-sm hover:shadow-[0_8px_30px_rgba(0,0,0,0.06)] transition-all duration-300 flex flex-col">
                                
                                <div class="aspect-[4/3] bg-transparent relative overflow-hidden p-3 group/img">
                                    <img v-if="hasImages(item)" :src="getFirstImage(item)" class="w-full h-full object-cover rounded-xl shadow-[0_2px_8px_rgba(0,0,0,0.08)] transition-all duration-500 group-hover/img:blur-sm group-hover/img:scale-110" />
                                    <div v-else class="w-full h-full flex items-center justify-center text-gray-400 bg-gray-50 rounded-xl border border-gray-200 transition-all duration-500 group-hover/img:blur-sm">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    </div>
                                    
                                    <div class="absolute inset-0 flex items-center justify-center gap-3 opacity-0 group-hover/img:opacity-100 transition-opacity duration-300 z-20">
                                        <button v-if="item.status === 'pending' || item.status === 'rejected'" @click="openEditModal(item)" class="px-4 py-2 bg-white text-gray-900 font-bold rounded-lg shadow-lg hover:scale-105 transition-transform text-[12px] outline-none">Edit</button>
                                        
                                        <a v-if="item.status === 'active' || item.status === 'ENDED'" :href="`/auctions/${item.id}`" class="px-4 py-2 bg-blue-600 text-white font-bold rounded-lg shadow-lg hover:bg-blue-700 hover:scale-105 transition-transform text-[12px]">View</a>
                                    </div>
                                    
                                    <div class="absolute top-5 right-5 z-10 px-2.5 py-1 rounded-md text-[9px] font-black uppercase tracking-widest shadow-sm backdrop-blur border border-white/20" 
                                         :class="item.status === 'active' ? 'bg-green-500/95 text-white' : (item.status === 'pending' ? 'bg-orange-500/95 text-white' : (item.status === 'rejected' ? 'bg-red-500/95 text-white' : 'bg-gray-800/90 text-white'))">
                                        {{ item.status }}
                                    </div>

                                    <div class="absolute bottom-5 left-5 bg-black/60 backdrop-blur text-white text-[10px] font-mono font-bold px-2.5 py-1 rounded-md shadow-sm border border-white/10">
                                        LOT #{{ String(item.id).padStart(4, '0') }}
                                    </div>
                                </div>
                                
                                <div class="px-5 pb-5 pt-2 flex-grow flex flex-col">
                                    <h3 class="font-black text-gray-900 text-[15px] leading-snug line-clamp-2 mb-2">
                                        <a v-if="item.status === 'active' || item.status === 'ENDED'" :href="`/auctions/${item.id}`" class="hover:text-blue-600 transition-colors">{{ item.title }}</a>
                                        <span v-else>{{ item.title }}</span>
                                    </h3>

                                    <div class="flex items-center gap-2 mb-3">
                                        <span v-if="item.category" class="bg-blue-50 text-blue-600 border border-blue-100 text-[9px] font-bold px-2 py-0.5 rounded-full">{{ item.category }}</span>
                                        <span v-if="item.location" class="text-[10px] text-gray-500 font-medium flex items-center gap-1">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                            {{ item.location }}
                                        </span>
                                    </div>
                                    
                                    <div class="mt-auto pt-4 border-t border-gray-100 flex items-center justify-between">
                                        <div>
                                            <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest mb-0.5">Start / Current</p>
                                            <p class="text-[16px] font-black text-blue-600 leading-none mt-1 transition-all duration-300">₱{{ formatMoney(item.current_bid || item.starting_bid) }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
        </main>

        <div v-if="editingItem" class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-6 animate-fade-in">
            <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" @click="closeEditModal"></div>
            
            <div class="relative bg-white rounded-[1.5rem] shadow-[0_20px_60px_rgba(0,0,0,0.15)] w-full max-w-lg max-h-[90vh] flex flex-col overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50 shrink-0">
                    <div>
                        <h2 class="text-[15px] sm:text-lg font-black text-gray-900 tracking-tight">Edit Auction Details</h2>
                        <p class="text-[11px] text-orange-600 font-bold uppercase tracking-widest mt-0.5">Editing requires re-approval</p>
                    </div>
                    <button @click="closeEditModal" class="p-1.5 text-gray-400 hover:text-gray-900 rounded-md transition-colors outline-none bg-white border border-gray-200 shadow-sm">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <div class="p-5 sm:p-6 overflow-y-auto custom-scrollbar flex-grow">
                    <div class="grid grid-cols-2 gap-3 mb-6">
                        <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Starting Bid</p>
                            <p class="text-[16px] font-bold text-gray-600">₱{{ formatMoney(editForm.starting_bid) }}</p>
                        </div>
                        <div class="bg-blue-50/80 p-4 rounded-xl border border-blue-200 shadow-[inset_0_2px_4px_rgba(0,0,0,0.02)]">
                            <p class="text-[10px] font-bold text-blue-600 uppercase tracking-widest mb-1">Current Bid</p>
                            <p class="text-[20px] font-black text-blue-700 leading-none mt-1">₱{{ formatMoney(editingItem.current_bid || editingItem.starting_bid) }}</p>
                        </div>
                    </div>

                    <form @submit.prevent="submitEdit" class="space-y-4">
                        <div class="bg-blue-50/50 border border-blue-100 p-3 rounded-xl flex gap-3 items-start mb-2">
                            <svg class="w-5 h-5 text-blue-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <p class="text-[12px] text-blue-800 font-medium leading-relaxed">Updating details will change the status back to <span class="font-bold">Pending Review</span> and pause the auction.</p>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-widest mb-1.5">Item Name</label>
                            <input v-model="editForm.title" type="text" class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-[13px] rounded-xl focus:ring-[3px] focus:ring-blue-500/10 focus:border-blue-500 block p-3 font-medium outline-none transition-all">
                        </div>
                        
                        <div>
                            <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-widest mb-1.5">Category</label>
                            <div class="relative group">
                                <select v-model="editForm.category" class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-[13px] rounded-xl focus:ring-[3px] focus:ring-blue-500/10 focus:border-blue-500 block p-3 font-medium outline-none transition-all appearance-none cursor-pointer">
                                    <option value="" disabled>Select best fit</option>
                                    <option v-for="cat in availableCategories" :key="cat" :value="cat">{{ cat }}</option>
                                </select>
                                <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none group-hover:text-blue-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-widest mb-1.5">Location</label>
                            <div class="relative group">
                                <select v-model="editForm.location" class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-[13px] rounded-xl focus:ring-[3px] focus:ring-blue-500/10 focus:border-blue-500 block p-3 font-medium outline-none transition-all appearance-none cursor-pointer">
                                    <option value="" disabled>Select pickup location</option>
                                    <option v-for="loc in availableLocations" :key="loc" :value="loc">{{ loc }}</option>
                                </select>
                                <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none group-hover:text-blue-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </div>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-widest mb-1.5">Description</label>
                            <textarea v-model="editForm.description" rows="3" class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-[13px] rounded-xl focus:ring-[3px] focus:ring-blue-500/10 focus:border-blue-500 block p-3 font-medium outline-none transition-all resize-none custom-scrollbar"></textarea>
                        </div>

                        <div class="grid grid-cols-2 gap-3 sm:gap-4">
                            <div>
                                <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-widest mb-1.5">Est. Retail (₱)</label>
                                <input v-model="editForm.estimated_price" type="number" class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-[13px] rounded-xl focus:ring-[3px] focus:ring-blue-500/10 focus:border-blue-500 block p-3 font-bold outline-none transition-all">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-widest mb-1.5">Starting Bid (₱)</label>
                                <input v-model="editForm.starting_bid" type="number" class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-[13px] rounded-xl focus:ring-[3px] focus:ring-blue-500/10 focus:border-blue-500 block p-3 font-bold outline-none transition-all text-blue-600">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-widest mb-1.5">Auction End Time</label>
                            <input v-model="editForm.end_time" type="datetime-local" class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-[13px] rounded-xl focus:ring-[3px] focus:ring-blue-500/10 focus:border-blue-500 block p-3 font-medium outline-none transition-all cursor-pointer">
                        </div>
                    </form>
                </div>

                <div class="px-5 sm:px-6 py-4 border-t border-gray-100 bg-white flex justify-end gap-3 flex-shrink-0">
                    <button @click="closeEditModal" class="px-5 py-2.5 text-gray-600 hover:bg-gray-100 font-bold rounded-xl text-[13px] transition-colors outline-none">Cancel</button>
                    <button @click="submitEdit" :disabled="editForm.processing" class="px-6 py-2.5 bg-gray-900 hover:bg-black text-white font-bold rounded-xl text-[13px] shadow-[0_4px_14px_rgba(0,0,0,0.15)] transition-colors disabled:opacity-50 outline-none flex items-center gap-2">
                        <span v-if="editForm.processing">Saving...</span>
                        <span v-else>Update & Request Review</span>
                    </button>
                </div>
            </div>
        </div>

    </div>
</template>

<style scoped>
.hide-scrollbar::-webkit-scrollbar { display: none; }
.hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

.custom-scrollbar::-webkit-scrollbar { width: 6px; }
.custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 10px; }
.custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
.custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

/* Premium Animations */
@keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
@keyframes fadeUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }

.slide-fade-enter-active { transition: all 0.3s ease-out; }
.slide-fade-leave-active { transition: all 0.3s cubic-bezier(1, 0.5, 0.8, 1); }
.slide-fade-enter-from, .slide-fade-leave-to { transform: translateY(-20px); opacity: 0; }

.animate-fade-in { animation: fadeIn 0.4s ease-out forwards; opacity: 0; }
.animate-staggered-fade-up { animation: fadeUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; opacity: 0; }
.delay-100 { animation-delay: 100ms; }
.delay-200 { animation-delay: 200ms; }
</style>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { useForm, Link, usePage } from '@inertiajs/vue3';

const props = defineProps({
    myAuctions: {
        type: Array,
        default: () => []
    }
});

const page = usePage();
const currentUser = page.props.auth?.user;

// ✅ VERIFICATION CHECKER
const isSellerVerified = computed(() => {
    if (!currentUser) return false;
    return currentUser.email_verified_at && (currentUser.verification_status === 'verified' || currentUser.verification_status === 'approved');
});

// ✅ UPDATED CATEGORIES & LOCATIONS
const availableCategories = [
    'Electronics',
    'Home & Garden',
    'Appliances',
    'Computers',
    'Tools & Hardware',
    'Furniture'
];

const availableLocations = [
    'Quezon City, Metro Manila',
    'Manila, Metro Manila',
    'Makati, Metro Manila',
    'Taguig, Metro Manila',
    'Pasig, Metro Manila',
    'Cebu City, Cebu',
    'Davao City, Davao'
];

const newBidNotification = ref(null);

onMounted(() => {
    if (window.Echo) {
        window.Echo.channel('auctions')
            .listen('.AuctionUpdated', (e) => {
                // Find if the updated auction belongs to this seller's inventory
                const itemIndex = props.myAuctions.findIndex(a => a.id === e.auction.id);
                
                if (itemIndex !== -1) {
                    // Update price in real-time on the seller's dashboard
                    props.myAuctions[itemIndex].current_bid = e.auction.current_bid;

                    // Show successful new bid alert
                    newBidNotification.value = { 
                        title: e.auction.title,
                        amount: e.auction.current_bid 
                    };
                    
                    setTimeout(() => {
                        newBidNotification.value = null;
                    }, 6000); // 6 seconds before disappearing
                }
            });
    }
});

const stats = computed(() => {
    const total = props.myAuctions.length;
    const live = props.myAuctions.filter(item => item.status === 'active').length;
    const pending = props.myAuctions.filter(item => item.status === 'pending').length;
    
    const totalValue = props.myAuctions.reduce((sum, item) => {
        return sum + (Number(item.estimated_price) || 0);
    }, 0);

    return { total, live, pending, totalValue };
});

const form = useForm({
    title: '',
    description: '',
    category: '', 
    location: '', 
    estimated_price: '',
    starting_bid: '',
    end_time: '',
    images: [],          
    thumbnail_index: 0,  
});

const imagePreviews = ref([]);

const handleMultipleImages = (event) => {
    const files = Array.from(event.target.files);
    files.forEach(file => {
        form.images.push(file);
        imagePreviews.value.push(URL.createObjectURL(file));
    });
};

const removeImage = (index) => {
    form.images.splice(index, 1);
    imagePreviews.value.splice(index, 1);
    
    if (form.thumbnail_index === index) form.thumbnail_index = 0;
    if (form.thumbnail_index > index) form.thumbnail_index--;
};

const setThumbnail = (index) => {
    form.thumbnail_index = index;
};

const submitItem = () => {
    if(!isSellerVerified.value) return; 

    form.post(route('auctions.store'), {
        preserveScroll: true,
        forceFormData: true, 
        onSuccess: () => {
            form.reset();
            imagePreviews.value = [];
            alert('Item successfully submitted with images for admin approval!');
        },
    });
};

const editingItem = ref(null);

const editForm = useForm({
    title: '',
    description: '',
    category: '',
    location: '',
    estimated_price: '',
    starting_bid: '',
    end_time: '',
});

const openEditModal = (item) => {
    editingItem.value = item;
    
    let formattedDate = '';
    if(item.end_time) {
        formattedDate = item.end_time.replace(' ', 'T').substring(0, 16);
    }

    editForm.title = item.title;
    editForm.description = item.description;
    editForm.category = item.category || ''; 
    editForm.location = item.location || '';
    editForm.estimated_price = item.estimated_price;
    editForm.starting_bid = item.starting_bid;
    editForm.end_time = formattedDate;
};

const closeEditModal = () => {
    editingItem.value = null;
    editForm.reset();
};

const submitEdit = () => {
    editForm.put(route('auctions.update', editingItem.value.id), {
        preserveScroll: true,
        onSuccess: () => {
            closeEditModal();
            alert('Auction details updated and sent to Admin for review.');
        }
    });
};

const getImagePath = (path) => {
    if (!path) return '';
    if (path.startsWith('http')) return path;
    if (path.startsWith('/storage/')) return path;
    return `/storage/${path}`;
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
    return !!(item.image_url || item.image || (item.images && item.images.length > 0));
};

const formatMoney = (amount) => {
    if (!amount) return '0.00';
    return Number(amount).toLocaleString('en-PH', { minimumFractionDigits: 2 });
};

const formatDate = (dateString) => {
    if (!dateString) return '';
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' });
};
</script>