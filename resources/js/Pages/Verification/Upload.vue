<template>
    <div class="min-h-screen bg-[#f8fafc] font-sans text-gray-900 pb-16">
        
        <nav class="bg-white border-b border-gray-200 sticky top-0 z-50 shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16 lg:h-20 gap-4">
                    <a href="/" class="flex-shrink-0 flex items-center group">
                        <span class="text-2xl lg:text-3xl font-black tracking-tighter italic text-gray-900 group-hover:opacity-80 transition-opacity">
                            HYPE<span class="text-blue-600">BID</span>
                        </span>
                    </a>
                    
                    <div class="flex items-center gap-3">
                        <div class="text-right hidden sm:block">
                            <p class="text-[10px] lg:text-xs text-gray-500 font-medium">Logged in as</p>
                            <p class="text-xs lg:text-sm font-bold text-gray-900 leading-tight">{{ user.name }}</p>
                        </div>
                        <div class="h-8 w-8 lg:h-10 lg:w-10 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center font-bold text-sm lg:text-lg ring-2 ring-offset-2 ring-blue-500 shadow-sm">
                            {{ user.name.charAt(0) }}
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 mt-10 sm:mt-16">
            
            <div v-if="user.verification_status === 'approved'" class="bg-white rounded-2xl shadow-sm border border-green-200 p-8 sm:p-12 text-center">
                <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h1 class="text-3xl font-black text-gray-900 mb-2">Account Verified</h1>
                <p class="text-gray-500 text-lg">Your identity has been fully verified. You have full access to Hypebid.</p>
                <a href="/auctions" class="mt-8 inline-block bg-gray-900 text-white font-bold px-8 py-3 rounded-lg hover:bg-black transition-colors">Go to Auctions</a>
            </div>

            <div v-else-if="user.verification_status === 'pending'" class="bg-white rounded-2xl shadow-sm border border-blue-200 p-8 sm:p-12 text-center">
                <div class="w-20 h-20 bg-blue-50 rounded-full flex items-center justify-center mx-auto mb-6 border-4 border-blue-100">
                    <svg class="w-10 h-10 text-blue-500 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h1 class="text-3xl font-black text-gray-900 mb-2">Review in Progress</h1>
                <p class="text-gray-500 text-lg max-w-lg mx-auto">Your documents have been successfully submitted and are currently being reviewed by our administration team. This usually takes 1-2 business days.</p>
            </div>

            <div v-else-if="user.verification_status === 'rejected'" class="bg-red-50 rounded-2xl shadow-sm border border-red-200 p-8 text-center mb-8">
                <svg class="w-12 h-12 text-red-500 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                <h2 class="text-xl font-bold text-red-800">Verification Failed</h2>
                <p class="text-red-600 mt-2">The documents you provided were not accepted. Please ensure your ID is clear, valid, and matches your selfie, then try submitting again.</p>
            </div>

            <div v-if="user.verification_status === 'unverified' || user.verification_status === 'rejected'" class="bg-white rounded-2xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-200 overflow-hidden">
                
                <div class="bg-[#0f172a] px-8 py-10 text-center relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-64 h-64 bg-blue-600 rounded-full blur-[80px] opacity-20 -mr-20 -mt-20"></div>
                    <svg class="w-12 h-12 text-blue-400 mx-auto mb-4 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    <h1 class="text-3xl font-black text-white relative z-10">Verify Your Identity</h1>
                    <p class="text-gray-300 mt-2 text-sm max-w-md mx-auto relative z-10">To ensure a safe marketplace for everyone, we require all users to complete a one-time identity verification step.</p>
                </div>

                <form @submit.prevent="submit" class="p-8 sm:p-10">
                    
                    <div class="mb-10">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-700 font-black flex items-center justify-center text-sm">1</div>
                            <h3 class="text-lg font-bold text-gray-900">Valid Government ID</h3>
                        </div>
                        <p class="text-sm text-gray-500 mb-4 ml-11">Upload a clear picture of your Driver's License, Passport, or National ID. Ensure all text is readable.</p>
                        
                        <div class="ml-11 border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:bg-gray-50 hover:border-blue-400 transition-colors cursor-pointer relative" :class="{ 'border-blue-500 bg-blue-50': idPreview }">
                            <input type="file" @change="handleIdUpload" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" accept="image/*" required>
                            
                            <div v-if="!idPreview">
                                <svg class="w-10 h-10 text-gray-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 21h7a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v11m0 5l4-8 4 8m-4-8v8"></path></svg>
                                <p class="text-sm font-bold text-blue-600">Click to upload or drag and drop</p>
                                <p class="text-xs text-gray-500 mt-1">JPEG, PNG, JPG up to 5MB</p>
                            </div>
                            <div v-else class="flex flex-col items-center">
                                <img :src="idPreview" class="h-32 object-contain rounded mb-3" />
                                <span class="text-sm font-bold text-green-600 flex items-center gap-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> ID Selected</span>
                            </div>
                        </div>
                        <p v-if="form.errors.id_photo" class="text-red-500 text-sm mt-2 ml-11">{{ form.errors.id_photo }}</p>
                    </div>

                    <div class="mb-10">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-700 font-black flex items-center justify-center text-sm">2</div>
                            <h3 class="text-lg font-bold text-gray-900">Selfie with ID</h3>
                        </div>
                        <p class="text-sm text-gray-500 mb-4 ml-11">Take a picture of yourself holding the same ID next to your face. Make sure your face and the ID are both clearly visible.</p>
                        
                        <div class="ml-11 border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:bg-gray-50 hover:border-blue-400 transition-colors cursor-pointer relative" :class="{ 'border-blue-500 bg-blue-50': selfiePreview }">
                            <input type="file" @change="handleSelfieUpload" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" accept="image/*" required>
                            
                            <div v-if="!selfiePreview">
                                <svg class="w-10 h-10 text-gray-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                <p class="text-sm font-bold text-blue-600">Click to upload or drag and drop</p>
                                <p class="text-xs text-gray-500 mt-1">JPEG, PNG, JPG up to 5MB</p>
                            </div>
                            <div v-else class="flex flex-col items-center">
                                <img :src="selfiePreview" class="h-32 object-contain rounded mb-3" />
                                <span class="text-sm font-bold text-green-600 flex items-center gap-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Selfie Selected</span>
                            </div>
                        </div>
                        <p v-if="form.errors.selfie_photo" class="text-red-500 text-sm mt-2 ml-11">{{ form.errors.selfie_photo }}</p>
                    </div>

                    <div class="ml-11 bg-gray-50 p-4 rounded-lg flex items-start gap-3 mb-8">
                        <svg class="w-5 h-5 text-gray-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <p class="text-xs text-gray-500 leading-relaxed">
                            By submitting this form, you agree that your data will be securely processed and stored solely for identity verification purposes in accordance with our Privacy Policy.
                        </p>
                    </div>

                    <div class="ml-11">
                        <button type="submit" :disabled="form.processing || !form.id_photo || !form.selfie_photo" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-black text-lg py-4 rounded-xl shadow-lg shadow-blue-600/30 transition-all disabled:bg-gray-300 disabled:shadow-none disabled:cursor-not-allowed">
                            <span v-if="form.processing">SUBMITTING...</span>
                            <span v-else>SUBMIT DOCUMENTS</span>
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';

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
        preserveScroll: true,
    });
};
</script>