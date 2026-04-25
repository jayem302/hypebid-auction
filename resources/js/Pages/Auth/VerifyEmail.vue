<template>
    <Head title="Email Verification" />

    <div class="min-h-screen flex font-sans bg-[#f8fafc] items-center justify-center p-4 sm:p-6 lg:p-8 relative overflow-hidden">
        
        <div class="absolute -top-[10%] -left-[10%] w-[50%] h-[50%] rounded-full bg-blue-500/10 blur-[120px] z-0 pointer-events-none"></div>
        
        <div class="max-w-md w-full bg-white rounded-3xl shadow-[0_15px_50px_-10px_rgba(0,0,0,0.06)] border border-gray-100 overflow-hidden relative z-10 transition-all duration-500 hover:shadow-[0_20px_60px_-5px_rgba(0,0,0,0.08)]">
            
            <div class="bg-[#0f172a] p-8 lg:p-10 text-center relative overflow-hidden group">
                <div class="absolute inset-0 bg-gradient-to-br from-blue-900/40 via-gray-950 to-black z-10 opacity-95"></div>
                <div class="absolute inset-0 opacity-10 z-0 transition-transform duration-1000 group-hover:scale-110" style="background-image: radial-gradient(#3b82f6 1px, transparent 1px); background-size: 24px 24px;"></div>
                
                <a href="/" class="inline-block transform hover:scale-105 transition-transform relative z-20">
                    <span class="text-3xl font-black tracking-tighter italic text-white uppercase">
                        HYPE<span class="text-blue-500">BID</span>
                    </span>
                </a>
            </div>

            <div class="p-8 sm:p-10 text-center relative">
                
                <div class="w-24 h-24 bg-blue-50 rounded-full flex items-center justify-center mx-auto mb-8 border-4 border-blue-100 shadow-sm transition-all duration-500 hover:border-blue-200 hover:scale-105">
                    <svg class="w-12 h-12 text-blue-600 animate-mail-float" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>

                <h1 class="text-3xl font-black text-gray-950 mb-4 tracking-tight leading-tight">Check your inbox.</h1>
                
                <p class="text-gray-600 font-medium leading-relaxed mb-10 max-w-sm mx-auto text-sm sm:text-base">
                    We've sent a special verification link to your email. Click it to unlock full access to Hypebid. Can't find it? Check your spam folder.
                </p>

                <div v-if="verificationLinkSent" class="mb-8 bg-green-50 border border-green-100 text-green-800 px-5 py-4 rounded-xl text-sm font-bold animate-fade-in flex items-center gap-3 shadow-inner">
                    <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                    A new link has been sent to your email.
                </div>

                <form @submit.prevent="submit" class="space-y-6">
                    <button 
                        :class="{ 'opacity-60 cursor-not-allowed': form.processing }" 
                        :disabled="form.processing"
                        class="w-full relative group overflow-hidden bg-blue-600 hover:bg-blue-700 text-white font-black text-lg py-5 rounded-xl shadow-[0_8px_20px_-2px_rgba(37,99,235,0.35)] transition-all transform hover:-translate-y-1 active:scale-95 active:shadow-inner tracking-wide"
                    >
                        <div class="absolute inset-0 w-0 bg-blue-800 transition-all duration-300 ease-out group-hover:w-full"></div>
                        
                        <span class="relative z-10 flex items-center justify-center gap-2">
                             <svg v-if="form.processing" class="animate-spin h-5 w-5 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                             {{ form.processing ? 'SENDING...' : 'RESEND VERIFICATION EMAIL' }}
                        </span>
                    </button>

                    <div class="pt-6 border-t border-gray-100 mt-10">
                        <Link
                            :href="route('logout')"
                            method="post"
                            as="button"
                            class="text-sm font-bold text-red-500 hover:text-red-700 transition-colors flex items-center justify-center gap-1.5 mx-auto group"
                        >
                            <svg class="w-4 h-4 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                            Log out and try another email
                        </Link>
                    </div>
                </form>
            </div>

            <div class="bg-gray-50 py-4 px-8 border-t border-gray-100 text-center">
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest flex items-center justify-center gap-2">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    Hypebid Security Protocol Active
                </p>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    status: {
        type: String,
    },
});

const form = useForm({});

const submit = () => {
    form.post(route('verification.send'));
};

const verificationLinkSent = computed(() => props.status === 'verification-link-sent');
</script>

<style scoped>
@keyframes fade-in {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}
.animate-fade-in {
    animation: fade-in 0.3s ease-out forwards;
}

@keyframes mail-float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-5px); }
}
.animate-mail-float {
    animation: mail-float 2.5s ease-in-out infinite;
}
</style>