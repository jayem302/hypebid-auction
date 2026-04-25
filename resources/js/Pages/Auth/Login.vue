<template>
    <div class="min-h-screen flex font-sans bg-white selection:bg-blue-600 selection:text-white">
        
        <div class="hidden lg:flex lg:w-1/2 relative bg-[#09090b] items-center justify-center overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-br from-blue-900/20 via-[#09090b] to-black z-10"></div>
            <div class="absolute -top-[20%] -left-[10%] w-[70%] h-[70%] rounded-full bg-blue-600/10 blur-[120px] z-0 pointer-events-none"></div>
            
            <div class="relative z-20 p-16 max-w-xl w-full">
                <a href="/" class="inline-flex items-center gap-2.5 mb-12 group outline-none">
                    <div class="bg-white rounded-lg text-black h-8 px-2 flex items-center justify-center font-black shadow-sm group-hover:bg-gray-200 transition-colors">
                        <span class="italic text-lg">H</span>
                    </div>
                    <span class="text-2xl font-black tracking-tight text-white">HYPE<span class="text-blue-500">BID</span></span>
                </a>
                
                <h1 class="text-4xl lg:text-5xl font-black mb-5 leading-[1.1] text-white tracking-tight">
                    Access the <br><span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-blue-600">Auction Floor.</span>
                </h1>
                <p class="text-gray-400 text-[15px] mb-12 max-w-md font-medium leading-relaxed">
                    Track your active bids, discover exclusive liquidations, and manage your inventory all in one seamless experience.
                </p>

                <div v-if="featuredAuction" class="bg-white/5 backdrop-blur-xl border border-white/10 rounded-2xl p-6 shadow-2xl transform -rotate-2 hover:rotate-0 transition-transform duration-500 max-w-sm">
                    <div class="flex items-center gap-2 mb-4">
                        <span class="relative flex h-2.5 w-2.5">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-green-500"></span>
                        </span>
                        <span class="text-[10px] font-bold text-gray-300 uppercase tracking-widest">Live Auction</span>
                    </div>
                    <p class="text-white font-bold text-base leading-tight mb-1 line-clamp-2">{{ featuredAuction.title }}</p>
                    <p class="text-gray-400 text-[10px] uppercase tracking-widest mb-2 mt-4">Current Highest Bid</p>
                    <p class="text-3xl font-black text-white tracking-tight">₱{{ formatMoney(featuredAuction.current_bid) }}</p>
                </div>
                
                <div v-else class="bg-white/5 backdrop-blur-xl border border-white/10 rounded-2xl p-6 shadow-2xl max-w-sm opacity-60">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Check back later</span>
                    </div>
                    <p class="text-white font-bold text-base leading-tight mt-4 mb-1">No Active Auctions</p>
                    <p class="text-gray-400 text-[12px] font-medium">New items will be listed soon.</p>
                </div>

            </div>
        </div>

        <div class="w-full lg:w-1/2 flex items-center justify-center p-8 sm:p-12 lg:p-24 bg-white relative">
            
            <div class="absolute top-6 left-6 lg:hidden">
                <a href="/" class="inline-flex items-center gap-2 outline-none">
                    <div class="bg-gray-900 rounded-md text-white h-6 px-1.5 flex items-center justify-center font-black">
                        <span class="italic text-sm">H</span>
                    </div>
                    <span class="text-lg font-black tracking-tight text-gray-900">HYPE<span class="text-blue-600">BID</span></span>
                </a>
            </div>

            <div class="w-full max-w-md">
                <h2 class="text-2xl lg:text-3xl font-black text-gray-950 mb-1.5 tracking-tight">Welcome back</h2>
                <p class="text-gray-500 text-[14px] mb-8 font-medium">Please enter your details to sign in.</p>

                <div v-if="status" class="mb-5 font-medium text-[13px] text-green-700 bg-green-50 border border-green-200 px-4 py-3 rounded-xl">
                    {{ status }}
                </div>

                <div class="flex gap-3 mb-6">
                    <button type="button" class="w-full flex items-center justify-center gap-2 bg-white border border-gray-200/80 text-gray-700 font-semibold text-[13px] py-2.5 rounded-xl hover:bg-gray-50 hover:border-gray-300 transition-all shadow-sm">
                        <svg class="w-4 h-4" viewBox="0 0 24 24"><path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/><path fill="none" d="M1 1h22v22H1z"/></svg>
                        Google
                    </button>
                    <button type="button" class="w-full flex items-center justify-center gap-2 bg-white border border-gray-200/80 text-gray-700 font-semibold text-[13px] py-2.5 rounded-xl hover:bg-gray-50 hover:border-gray-300 transition-all shadow-sm">
                        <svg class="w-4 h-4 text-[#1877F2]" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.477 2 2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12c0-5.523-4.477-10-10-10z"/></svg>
                        Facebook
                    </button>
                </div>

                <div class="relative mb-6">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-100"></div>
                    </div>
                    <div class="relative flex justify-center text-[12px]">
                        <span class="px-3 bg-white text-gray-400 font-medium">Or continue with email</span>
                    </div>
                </div>

                <form @submit.prevent="submit" class="space-y-4">
                    <div>
                        <label for="email" class="block text-[12px] font-bold text-gray-700 mb-1.5">Email Address</label>
                        <input id="email" type="email" class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-[13px] rounded-xl focus:ring-[3px] focus:ring-blue-500/10 focus:border-blue-500 focus:bg-white block p-3 font-medium transition-all outline-none placeholder:text-gray-400" v-model="form.email" required autofocus autocomplete="username" placeholder="name@company.com" />
                        <p v-if="form.errors.email" class="mt-1.5 text-[12px] text-red-500 font-medium">{{ form.errors.email }}</p>
                    </div>

                    <div>
                        <label for="password" class="block text-[12px] font-bold text-gray-700 mb-1.5">Password</label>
                        <input id="password" type="password" class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-[13px] rounded-xl focus:ring-[3px] focus:ring-blue-500/10 focus:border-blue-500 focus:bg-white block p-3 font-medium transition-all outline-none placeholder:text-gray-400" v-model="form.password" required autocomplete="current-password" placeholder="••••••••" />
                        <p v-if="form.errors.password" class="mt-1.5 text-[12px] text-red-500 font-medium">{{ form.errors.password }}</p>
                    </div>

                    <div class="flex items-center justify-between pt-1 pb-2">
                        <label class="flex items-center cursor-pointer group">
                            <input type="checkbox" name="remember" v-model="form.remember" class="w-4 h-4 rounded border-gray-300 text-gray-900 shadow-sm focus:ring-gray-900/20 transition-colors cursor-pointer" />
                            <span class="ml-2 text-[13px] text-gray-500 font-medium group-hover:text-gray-900 transition-colors">Remember me</span>
                        </label>
                        
                        <a v-if="canResetPassword" :href="route('password.request')" class="text-[13px] font-bold text-gray-900 hover:text-blue-600 transition-colors">
                            Forgot password?
                        </a>
                    </div>

                    <div class="pt-2">
                        <button :class="{ 'opacity-50 cursor-not-allowed': form.processing }" :disabled="form.processing" class="w-full bg-gray-950 hover:bg-black text-white font-semibold text-[14px] py-3 rounded-xl shadow-sm hover:shadow-md transition-all active:scale-[0.98]">
                            Sign In
                        </button>
                    </div>

                    <p class="text-center text-[13px] text-gray-500 font-medium mt-6">
                        Don't have an account? 
                        <a href="/register" class="font-bold text-gray-900 hover:text-blue-600 transition-colors">Create one</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3';

// Added featuredAuction to the props
const props = defineProps({
    canResetPassword: {
        type: Boolean,
    },
    status: {
        type: String,
    },
    featuredAuction: {
        type: Object,
    }
});

// Helper to format money dynamically
const formatMoney = (amount) => {
    return Number(amount).toLocaleString('en-PH', { minimumFractionDigits: 2 });
};

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>