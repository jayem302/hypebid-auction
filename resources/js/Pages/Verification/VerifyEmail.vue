<template>
    <Head title="Email Verification" />

    <div class="min-h-screen flex font-sans bg-[#f8fafc] items-center justify-center p-4 sm:p-6 lg:p-8 relative overflow-hidden">
        
        <div class="absolute top-[-10%] left-[-10%] w-[50vw] h-[50vw] max-w-[600px] max-h-[600px] rounded-full bg-blue-400/10 blur-[100px] z-0 pointer-events-none"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[50vw] h-[50vw] max-w-[600px] max-h-[600px] rounded-full bg-indigo-400/10 blur-[100px] z-0 pointer-events-none"></div>
        <div class="absolute inset-0 opacity-[0.3] pointer-events-none" style="background-image: radial-gradient(#cbd5e1 1px, transparent 1px); background-size: 32px 32px;"></div>
        
        <div class="max-w-md w-full bg-white/90 backdrop-blur-2xl rounded-[2rem] shadow-[0_8px_40px_rgb(0,0,0,0.04)] border border-white overflow-hidden relative z-10 transition-all duration-500 hover:shadow-[0_16px_60px_rgb(0,0,0,0.06)]">
            
            <div class="p-8 sm:p-12 text-center relative">
                
                <div class="flex justify-center mb-10">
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
                
                <div class="w-24 h-24 rounded-[1.5rem] flex items-center justify-center mx-auto mb-8 relative group">
                    <div class="absolute inset-0 bg-blue-50 rounded-[1.5rem] transform rotate-3 transition-transform duration-500 group-hover:rotate-6 border border-blue-100"></div>
                    <div class="absolute inset-0 bg-white rounded-[1.5rem] shadow-sm transform -rotate-3 transition-transform duration-500 group-hover:-rotate-6 border border-gray-50"></div>
                    <div class="relative z-10 animate-mail-float">
                        <svg class="w-10 h-10 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                </div>

                <h1 class="text-3xl font-black text-gray-900 mb-3 tracking-tight">Check your inbox</h1>
                
                <p class="text-[15px] text-gray-500 font-medium leading-relaxed mb-8 max-w-[280px] mx-auto">
                    We've sent a special verification link to your email. Click it to unlock full access to Hypebid.
                </p>

                <div v-if="verificationLinkSent" class="mb-8 bg-green-50/80 backdrop-blur-sm border border-green-100 text-green-700 px-5 py-3.5 rounded-2xl text-[13px] font-bold animate-fade-in flex items-center justify-center gap-2">
                    <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                    A new link has been sent!
                </div>

                <form @submit.prevent="submit" class="space-y-6">
                    <button 
                        :class="{ 'opacity-70 cursor-not-allowed': form.processing }" 
                        :disabled="form.processing"
                        class="w-full relative overflow-hidden bg-gray-900 hover:bg-black text-white font-bold text-[14px] py-4 rounded-full shadow-[0_4px_14px_rgba(0,0,0,0.1)] transition-all duration-300 disabled:shadow-none flex items-center justify-center gap-2 active:scale-[0.98]"
                    >
                        <svg v-if="form.processing" class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        <span>{{ form.processing ? 'Sending...' : 'Resend Verification Link' }}</span>
                    </button>

                    <div class="pt-6">
                        <Link
                            :href="route('logout')"
                            method="post"
                            as="button"
                            class="text-[13px] font-semibold text-gray-400 hover:text-gray-900 transition-colors flex items-center justify-center gap-1.5 mx-auto group outline-none"
                        >
                            <svg class="w-3.5 h-3.5 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                            Log out and try another email
                        </Link>
                    </div>
                </form>
            </div>

            <div class="bg-gray-50/50 py-4 border-t border-gray-100 text-center">
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest flex items-center justify-center gap-1.5">
                    <svg class="w-3.5 h-3.5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    Secure Verification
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
    from { opacity: 0; transform: translateY(-5px); }
    to { opacity: 1; transform: translateY(0); }
}
.animate-fade-in {
    animation: fade-in 0.3s ease-out forwards;
}

@keyframes mail-float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-4px); }
}
.animate-mail-float {
    animation: mail-float 3s ease-in-out infinite;
}
</style>