<template>
    <div class="min-h-screen bg-[#f8fafc] font-sans text-gray-900 pb-16">
        
        <nav class="bg-white/80 backdrop-blur-xl border-b border-gray-200/60 sticky top-0 z-50 shadow-sm transition-all duration-500">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16 lg:h-20 gap-4">
                    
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
                    
                    <div v-if="user" class="flex items-center gap-3">
                        <div class="text-right hidden sm:block">
                            <p class="text-[10px] lg:text-xs text-gray-500 font-bold uppercase tracking-widest">Logged in as</p>
                            <p class="text-xs lg:text-sm font-black text-gray-900 leading-tight tracking-tight">{{ user.name }}</p>
                        </div>
                        <div class="h-9 w-9 lg:h-11 lg:w-11 rounded-full bg-gradient-to-br from-blue-50 to-blue-100 text-blue-700 flex items-center justify-center font-black text-sm lg:text-lg ring-2 ring-offset-2 ring-white shadow-md border border-blue-200">
                            {{ user.name.charAt(0) }}
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 mt-10 sm:mt-16">
            
            <div v-if="user?.verification_status === 'approved'" class="bg-white rounded-[2rem] shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-green-100 p-8 sm:p-14 text-center">
                <div class="w-24 h-24 bg-green-50 rounded-full flex items-center justify-center mx-auto mb-6 shadow-sm border border-green-100">
                    <svg class="w-12 h-12 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h1 class="text-3xl sm:text-4xl font-black text-gray-900 mb-4 tracking-tight">Account Verified</h1>
                <p class="text-gray-500 text-[15px] sm:text-lg font-medium leading-relaxed max-w-lg mx-auto">Your identity has been fully verified. You now have full access to the Hypebid platform.</p>
                
                <Link v-if="user?.role === 'seller'" href="/dashboard" class="mt-8 inline-flex items-center gap-2 bg-gray-900 text-white font-bold text-[15px] px-8 py-4 rounded-full shadow-[0_4px_14px_rgba(0,0,0,0.2)] hover:bg-black hover:-translate-y-0.5 transition-all duration-300">
                    Go to Dashboard
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 5l7 7-7 7M5 5l7 7-7 7"></path></svg>
                </Link>
                
                <Link v-else href="/auctions" class="mt-8 inline-flex items-center gap-2 bg-gray-900 text-white font-bold text-[15px] px-8 py-4 rounded-full shadow-[0_4px_14px_rgba(0,0,0,0.2)] hover:bg-black hover:-translate-y-0.5 transition-all duration-300">
                    Explore Auctions
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                </Link>
            </div>

            <div v-else-if="user?.verification_status === 'pending'" class="bg-white rounded-[2rem] shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-blue-100 p-8 sm:p-14 text-center">
                <div class="w-24 h-24 bg-blue-50 rounded-full flex items-center justify-center mx-auto mb-6 border border-blue-100 shadow-sm relative">
                    <div class="absolute inset-0 rounded-full border-2 border-blue-400 border-t-transparent animate-spin opacity-40"></div>
                    <svg class="w-10 h-10 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h1 class="text-3xl sm:text-4xl font-black text-gray-900 mb-4 tracking-tight">Review in Progress</h1>
                <p class="text-gray-500 text-[15px] sm:text-lg font-medium leading-relaxed max-w-lg mx-auto">Your documents have been successfully submitted and are currently being reviewed by our administration team. This usually takes 1-2 business days.</p>
            </div>

            <div v-else-if="user?.verification_status === 'rejected'" class="bg-red-50/50 rounded-[2rem] shadow-sm border border-red-100 p-8 sm:p-10 text-center mb-8">
                <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center mx-auto mb-4 shadow-sm">
                    <svg class="w-8 h-8 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                </div>
                <h2 class="text-2xl font-black text-red-800 tracking-tight">Verification Failed</h2>
                <p class="text-red-600/80 mt-2 font-medium max-w-md mx-auto">The documents you provided were not accepted. Please ensure your ID is clear, valid, and matches your selfie, then try submitting again.</p>
            </div>

            <div v-if="!user?.verification_status || user?.verification_status === 'unverified' || user?.verification_status === 'rejected'" class="bg-white rounded-[2rem] shadow-[0_8px_40px_rgb(0,0,0,0.06)] border border-gray-100 overflow-hidden">
                
                <div class="bg-[#050505] px-8 py-12 text-center relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-64 h-64 bg-blue-600 rounded-full blur-[100px] opacity-30 -mr-20 -mt-20 pointer-events-none"></div>
                    <div class="absolute bottom-0 left-0 w-48 h-48 bg-indigo-600 rounded-full blur-[80px] opacity-20 -ml-20 -mb-20 pointer-events-none"></div>
                    <div class="absolute inset-0 opacity-[0.15] mix-blend-overlay pointer-events-none" style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 24px 24px;"></div>
                    
                    <div class="w-16 h-16 bg-white/10 backdrop-blur-md rounded-2xl flex items-center justify-center mx-auto mb-6 relative z-10 border border-white/10 shadow-xl">
                        <svg class="w-8 h-8 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    </div>
                    <h1 class="text-3xl sm:text-4xl font-black text-white relative z-10 tracking-tight">Verify Your Identity</h1>
                    <p class="text-gray-400 mt-3 text-[15px] font-medium max-w-md mx-auto relative z-10 leading-relaxed">To ensure a safe marketplace for everyone, we require all users to complete a one-time identity verification step.</p>
                </div>

                <form @submit.prevent="submit" class="p-8 sm:p-12">
                    
                    <div class="mb-12">
                        <div class="flex items-center gap-4 mb-3">
                            <div class="w-8 h-8 rounded-full bg-blue-50 text-blue-600 font-black flex items-center justify-center text-sm shadow-sm border border-blue-100 flex-shrink-0">1</div>
                            <h3 class="text-xl font-black text-gray-900 tracking-tight">Valid Government ID</h3>
                        </div>
                        <p class="text-[14px] text-gray-500 mb-5 ml-12 font-medium">Upload a clear picture of your Driver's License, Passport, or National ID. Ensure all text is readable.</p>
                        
                        <div class="ml-12 border-2 border-dashed border-gray-200 rounded-[1.5rem] p-8 text-center hover:bg-gray-50 hover:border-blue-300 transition-all cursor-pointer relative group" :class="{ 'border-blue-500 bg-blue-50/30': idPreview }">
                            <input type="file" @change="handleIdUpload" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-20" accept="image/jpeg, image/png, image/jpg" required>
                            
                            <div v-if="!idPreview" class="relative z-10 pointer-events-none">
                                <div class="w-14 h-14 bg-white rounded-full flex items-center justify-center mx-auto mb-4 shadow-sm border border-gray-100 group-hover:scale-110 transition-transform duration-300">
                                    <svg class="w-6 h-6 text-gray-400 group-hover:text-blue-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 21h7a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v11m0 5l4-8 4 8m-4-8v8"></path></svg>
                                </div>
                                <p class="text-[15px] font-bold text-gray-900 mb-1">Click to upload or drag and drop</p>
                                <p class="text-[12px] font-bold text-gray-400 uppercase tracking-widest">JPEG, PNG, JPG up to 5MB</p>
                            </div>
                            <div v-else class="flex flex-col items-center relative z-10 pointer-events-none">
                                <div class="w-full h-48 bg-white rounded-xl shadow-sm p-2 mb-4 border border-gray-100">
                                    <img :src="idPreview" class="w-full h-full object-contain rounded-lg" />
                                </div>
                                <span class="text-[13px] font-bold text-green-600 flex items-center gap-1.5 px-3 py-1 bg-green-50 rounded-full border border-green-100">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> 
                                    ID Selected
                                </span>
                            </div>
                        </div>
                        <p v-if="form.errors.id_photo" class="text-red-500 text-[13px] font-medium mt-2 ml-12">{{ form.errors.id_photo }}</p>
                    </div>

                    <div class="mb-12">
                        <div class="flex items-center gap-4 mb-3">
                            <div class="w-8 h-8 rounded-full bg-blue-50 text-blue-600 font-black flex items-center justify-center text-sm shadow-sm border border-blue-100 flex-shrink-0">2</div>
                            <h3 class="text-xl font-black text-gray-900 tracking-tight">Selfie with ID</h3>
                        </div>
                        <p class="text-[14px] text-gray-500 mb-5 ml-12 font-medium">Take a picture of yourself holding the same ID next to your face. Make sure your face and the ID are both clearly visible.</p>
                        
                        <div class="ml-12 border-2 border-dashed border-gray-200 rounded-[1.5rem] p-8 text-center hover:bg-gray-50 hover:border-blue-300 transition-all cursor-pointer relative group" :class="{ 'border-blue-500 bg-blue-50/30': selfiePreview }">
                            <input type="file" @change="handleSelfieUpload" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-20" accept="image/jpeg, image/png, image/jpg" required>
                            
                            <div v-if="!selfiePreview" class="relative z-10 pointer-events-none">
                                <div class="w-14 h-14 bg-white rounded-full flex items-center justify-center mx-auto mb-4 shadow-sm border border-gray-100 group-hover:scale-110 transition-transform duration-300">
                                    <svg class="w-6 h-6 text-gray-400 group-hover:text-blue-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                </div>
                                <p class="text-[15px] font-bold text-gray-900 mb-1">Click to upload or drag and drop</p>
                                <p class="text-[12px] font-bold text-gray-400 uppercase tracking-widest">JPEG, PNG, JPG up to 5MB</p>
                            </div>
                            <div v-else class="flex flex-col items-center relative z-10 pointer-events-none">
                                <div class="w-full h-48 bg-white rounded-xl shadow-sm p-2 mb-4 border border-gray-100">
                                    <img :src="selfiePreview" class="w-full h-full object-contain rounded-lg" />
                                </div>
                                <span class="text-[13px] font-bold text-green-600 flex items-center gap-1.5 px-3 py-1 bg-green-50 rounded-full border border-green-100">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> 
                                    Selfie Selected
                                </span>
                            </div>
                        </div>
                        <p v-if="form.errors.selfie_photo" class="text-red-500 text-[13px] font-medium mt-2 ml-12">{{ form.errors.selfie_photo }}</p>
                    </div>

                    <div class="ml-12 bg-gray-50 border border-gray-100 p-5 rounded-2xl flex items-start gap-3.5 mb-10 shadow-sm">
                        <div class="w-8 h-8 rounded-full bg-white flex items-center justify-center flex-shrink-0 shadow-sm">
                            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <p class="text-[13px] text-gray-500 font-medium leading-relaxed pt-1">
                            By submitting this form, you agree that your data will be securely processed and stored solely for identity verification purposes in accordance with our <a href="#" class="text-gray-900 underline font-bold">Privacy Policy</a>.
                        </p>
                    </div>

                    <div class="ml-12">
                        <button type="submit" 
                                :disabled="form.processing || !form.id_photo || !form.selfie_photo" 
                                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-black text-[15px] py-4 rounded-full shadow-[0_4px_20px_rgba(37,99,235,0.4)] transition-all duration-300 disabled:bg-gray-100 disabled:text-gray-400 disabled:shadow-none disabled:cursor-not-allowed group flex items-center justify-center gap-2">
                            <span v-if="form.processing" class="flex items-center gap-2">
                                <svg class="animate-spin h-5 w-5 text-current" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                SECURING DATA...
                            </span>
                            <span v-else class="flex items-center gap-2">
                                SUBMIT DOCUMENTS
                                <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                            </span>
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { useForm, Link } from '@inertiajs/vue3';

const props = defineProps({
    user: Object
});

const form = useForm({
    id_photo: null,
    selfie_photo: null,
});

const idPreview = ref(null);
const selfiePreview = ref(null);

const handleIdUpload = (e) => {
    const file = e.target.files[0];
    if (file) {
        form.id_photo = file;
        idPreview.value = URL.createObjectURL(file);
    }
};

const handleSelfieUpload = (e) => {
    const file = e.target.files[0];
    if (file) {
        form.selfie_photo = file;
        selfiePreview.value = URL.createObjectURL(file);
    }
};

const submit = () => {
    form.post(route('verification.store'), {
        forceFormData: true,
        preserveScroll: true,
    });
};
</script>