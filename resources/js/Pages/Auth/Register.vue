<template>
    <div class="min-h-screen flex font-sans bg-white selection:bg-blue-600 selection:text-white">
        
        <div class="hidden lg:flex lg:w-1/2 relative bg-[#09090b] items-center justify-center overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-tr from-black via-[#09090b] to-blue-900/30 z-10"></div>
            <div class="absolute bottom-0 right-0 w-[80%] h-[80%] rounded-full bg-blue-500/10 blur-[150px] z-0 pointer-events-none"></div>
            
            <div class="relative z-20 p-16 max-w-xl w-full">
                <a href="/" class="inline-flex items-center gap-2.5 mb-12 group outline-none">
                    <div class="bg-white rounded-lg text-black h-8 px-2 flex items-center justify-center font-black shadow-sm group-hover:bg-gray-200 transition-colors">
                        <span class="italic text-lg">H</span>
                    </div>
                    <span class="text-2xl font-black tracking-tight text-white">HYPE<span class="text-blue-500">BID</span></span>
                </a>
                
                <h1 class="text-4xl lg:text-5xl font-black mb-5 leading-[1.1] text-white tracking-tight">
                    Join the ultimate <br><span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-cyan-400">marketplace.</span>
                </h1>
                <p class="text-gray-400 text-[15px] mb-8 max-w-md font-medium leading-relaxed">
                    Whether you are hunting for massive discounts or liquidating premium inventory, your journey starts here.
                </p>

                <div class="flex gap-3">
                    <div class="flex items-center gap-2 text-[12px] font-bold text-white bg-white/5 px-4 py-2 rounded-lg border border-white/10 backdrop-blur-md">
                        <svg class="w-3.5 h-3.5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Verified Items
                    </div>
                    <div class="flex items-center gap-2 text-[12px] font-bold text-white bg-white/5 px-4 py-2 rounded-lg border border-white/10 backdrop-blur-md">
                        <svg class="w-3.5 h-3.5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        Secure Bidding
                    </div>
                </div>
            </div>
        </div>

        <div class="w-full lg:w-1/2 flex items-center justify-center p-8 sm:p-12 lg:p-20 bg-white relative overflow-y-auto">
            
            <div class="absolute top-6 left-6 lg:hidden">
                <a href="/" class="inline-flex items-center gap-2 outline-none">
                    <div class="bg-gray-900 rounded-md text-white h-6 px-1.5 flex items-center justify-center font-black">
                        <span class="italic text-sm">H</span>
                    </div>
                    <span class="text-lg font-black tracking-tight text-gray-900">HYPE<span class="text-blue-600">BID</span></span>
                </a>
            </div>

            <div class="w-full max-w-md mt-10 lg:mt-0 pb-8">
                <h2 class="text-2xl lg:text-3xl font-black text-gray-950 mb-1.5 tracking-tight">Create an account</h2>
                <p class="text-gray-500 text-[14px] mb-8 font-medium">Join us today to start bidding or selling.</p>

                <form @submit.prevent="submit" class="space-y-4">
                    
                    <div class="mb-6">
                        <label class="block text-[12px] font-bold text-gray-700 mb-2">How do you want to use Hypebid?</label>
                        <div class="grid grid-cols-2 gap-3">
                            <label class="cursor-pointer group relative">
                                <input type="radio" v-model="form.role" value="bidder" class="peer sr-only" name="role_selection">
                                <div class="rounded-xl border border-gray-200 p-4 text-center transition-all duration-200 peer-checked:border-blue-600 peer-checked:bg-blue-50/50 peer-checked:shadow-[0_0_0_1px_rgba(37,99,235,1)] hover:border-gray-300 bg-white">
                                    <div class="w-10 h-10 mx-auto rounded-full flex items-center justify-center mb-2.5 transition-colors duration-200"
                                         :class="form.role === 'bidder' ? 'bg-blue-600 text-white shadow-sm' : 'bg-gray-50 text-gray-400 group-hover:bg-gray-100 group-hover:text-gray-600'">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                    </div>
                                    <h3 class="font-bold text-[13px] mb-0.5" :class="form.role === 'bidder' ? 'text-blue-900' : 'text-gray-900'">Bid & Buy</h3>
                                    <p class="text-[10px] font-medium" :class="form.role === 'bidder' ? 'text-blue-700/80' : 'text-gray-500'">Win items at discount</p>
                                    
                                    <div class="absolute top-2.5 right-2.5 opacity-0 transition-opacity peer-checked:opacity-100 text-blue-600">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                    </div>
                                </div>
                            </label>

                            <label class="cursor-pointer group relative">
                                <input type="radio" v-model="form.role" value="seller" class="peer sr-only" name="role_selection">
                                <div class="rounded-xl border border-gray-200 p-4 text-center transition-all duration-200 peer-checked:border-blue-600 peer-checked:bg-blue-50/50 peer-checked:shadow-[0_0_0_1px_rgba(37,99,235,1)] hover:border-gray-300 bg-white">
                                    <div class="w-10 h-10 mx-auto rounded-full flex items-center justify-center mb-2.5 transition-colors duration-200"
                                         :class="form.role === 'seller' ? 'bg-blue-600 text-white shadow-sm' : 'bg-gray-50 text-gray-400 group-hover:bg-gray-100 group-hover:text-gray-600'">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"></path></svg>
                                    </div>
                                    <h3 class="font-bold text-[13px] mb-0.5" :class="form.role === 'seller' ? 'text-blue-900' : 'text-gray-900'">Sell Items</h3>
                                    <p class="text-[10px] font-medium" :class="form.role === 'seller' ? 'text-blue-700/80' : 'text-gray-500'">Liquidate inventory</p>

                                    <div class="absolute top-2.5 right-2.5 opacity-0 transition-opacity peer-checked:opacity-100 text-blue-600">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                    </div>
                                </div>
                            </label>
                        </div>
                        <p v-if="form.errors.role" class="mt-1.5 text-[12px] text-red-500 font-medium">{{ form.errors.role }}</p>
                    </div>

                    <div>
                        <label for="name" class="block text-[12px] font-bold text-gray-700 mb-1.5">Full Name</label>
                        <input id="name" type="text" class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-[13px] rounded-xl focus:ring-[3px] focus:ring-blue-500/10 focus:border-blue-500 focus:bg-white block p-3 font-medium transition-all outline-none placeholder:text-gray-400" v-model="form.name" required autofocus autocomplete="name" placeholder="John Doe" />
                        <p v-if="form.errors.name" class="mt-1.5 text-[12px] text-red-500 font-medium">{{ form.errors.name }}</p>
                    </div>

                    <div>
                        <label for="email" class="block text-[12px] font-bold text-gray-700 mb-1.5">Email Address</label>
                        <input id="email" type="email" class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-[13px] rounded-xl focus:ring-[3px] focus:ring-blue-500/10 focus:border-blue-500 focus:bg-white block p-3 font-medium transition-all outline-none placeholder:text-gray-400" v-model="form.email" required autocomplete="username" placeholder="name@company.com" />
                        <p v-if="form.errors.email" class="mt-1.5 text-[12px] text-red-500 font-medium">{{ form.errors.email }}</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="password" class="block text-[12px] font-bold text-gray-700 mb-1.5">Password</label>
                            <input id="password" type="password" class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-[13px] rounded-xl focus:ring-[3px] focus:ring-blue-500/10 focus:border-blue-500 focus:bg-white block p-3 font-medium transition-all outline-none placeholder:text-gray-400" v-model="form.password" required autocomplete="new-password" placeholder="••••••••" />
                            <p v-if="form.errors.password" class="mt-1.5 text-[12px] text-red-500 font-medium">{{ form.errors.password }}</p>
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-[12px] font-bold text-gray-700 mb-1.5">Confirm Password</label>
                            <input id="password_confirmation" type="password" class="w-full bg-gray-50 border border-gray-200 text-gray-900 text-[13px] rounded-xl focus:ring-[3px] focus:ring-blue-500/10 focus:border-blue-500 focus:bg-white block p-3 font-medium transition-all outline-none placeholder:text-gray-400" v-model="form.password_confirmation" required autocomplete="new-password" placeholder="••••••••" />
                            <p v-if="form.errors.password_confirmation" class="mt-1.5 text-[12px] text-red-500 font-medium">{{ form.errors.password_confirmation }}</p>
                        </div>
                    </div>

                    <div class="pt-3">
                        <button :class="{ 'opacity-50 cursor-not-allowed': form.processing }" :disabled="form.processing" class="w-full bg-gray-950 hover:bg-black text-white font-semibold text-[14px] py-3 rounded-xl shadow-sm hover:shadow-md transition-all active:scale-[0.98]">
                            Create Account
                        </button>
                    </div>

                    <p class="text-center text-[13px] text-gray-500 font-medium mt-5">
                        Already have an account? 
                        <a href="/login" class="font-bold text-gray-900 hover:text-blue-600 transition-colors">Log in instead</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3';

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
    role: 'bidder', // Default role selection
});

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>