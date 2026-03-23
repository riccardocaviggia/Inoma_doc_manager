<script setup>
import { ref } from 'vue';
import { Head, router } from '@inertiajs/vue3';

const code = ref('');
const verifying = ref(false);
const error = ref('');

function submitDisable() {
    verifying.value = true;
    error.value = '';
    router.post('/2fa/disable/verify', { code: code.value }, {
        onError: (e) => { error.value = e.code || 'Invalid code.'; },
        onFinish: () => { verifying.value = false; },
    });
}

function close2FADisable() {
    router.visit('/dashboard');
}

</script>

<template>
    <Head title="Disable Two-Factor Authentication" />
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-gray-200">
        <div class="w-full max-w-md bg-white p-8 rounded-lg shadow-2xl relative">
            <button @click="close2FADisable" class="absolute top-0 right-3 text-gray-400 hover:text-black text-3xl">&times;</button>
            <h1 class="text-2xl font-bold mb-6 text-red-700">Disable Two-Factor Authentication</h1>
            <div class="flex justify-center">
                <p class="mb-4">Enter the 6-digit code from your authenticator app.</p>
            </div>
            <form @submit.prevent="submitDisable">
                <div class="flex justify-center mb-2">
                    <input v-model="code" type="text" maxlength="6" class="w-1/3 align-center border rounded py-1 mb-2 text-center" />
                </div>
                <div v-if="error" class="flex justify-center text-red-600 mb-2">{{ error }}</div>
                <div class="flex justify-center">
                    <button type="submit" :disabled="verifying" class="w-1/2 bg-red-600 text-white py-2 rounded hover:bg-red-700">
                        <span v-if="verifying">Verifying...</span>
                        <span v-else>Disable 2FA</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>
