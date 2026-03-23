<script setup>
import { ref } from 'vue';
import { Head, router, usePage } from '@inertiajs/vue3';

const props = defineProps({
    qr: String, // QR code SVG or image
    recovery_codes: Array, // Array of recovery codes
    twofa_enabled: Boolean,
    twofa_secret_key: String,
});

const code = ref('');
const verifying = ref(false);
const error = ref('');
const recoveryCodes = ref(props.recovery_codes || []);


function verify2FA() {
    verifying.value = true;
    error.value = '';
    router.post('/2fa/verify', { code: code.value }, {
        onError: (e) => { error.value = e.code || 'Invalid code.'; },
        onFinish: () => { verifying.value = false; },
    });
}

function regenerateRecoveryCodes() {
    router.post('/2fa/recovery-codes', {}, {
        onSuccess: (page) => {
            if (page.props.recovery_codes) {
                recoveryCodes.value = page.props.recovery_codes;
            }
        }
    });
}

function close2FAEnable() {
    router.visit('/dashboard');
}
</script>

<template>
    <Head title="Two-Factor Setup" />
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-gray-200">
        <div class="w-full max-w-md bg-white p-8 rounded-lg shadow-2xl relative">
            <button @click="close2FAEnable" class="absolute top-0 right-3 text-gray-400 hover:text-black text-3xl">&times;</button>
            <h1 class="text-2xl font-bold mb-4">Two-Factor Authentication Setup</h1>
            <div v-if="!props.twofa_enabled">
                <div class="flex justify-center mb-2">
                    <p class="mb-2">Scan this QR code with your authenticator app:</p>
                </div>
                <div class="flex justify-center mb-4" v-html="props.qr"></div>
                <form @submit.prevent="verify2FA">
                    <div class="flex justify-center">
                        <label class="block mb-2">Enter the 6-digit code from your app:</label>
                    </div>
                    <div class="flex justify-center">
                        <input v-model="code" type="text" maxlength="6" class="w-1/2 align-center border rounded px-3 py-2 mb-2 text-center" required />
                    </div>
                    <div v-if="error" class="flex text-red-600 mb-4 justify-center">{{ error }}</div>
                    <div class="flex justify-center">
                        <button type="submit" :disabled="verifying" class="w-3/4 bg-blue-600 text-white py-2 rounded hover:bg-blue-700">
                        <span v-if="verifying">Verifying...</span>
                        <span v-else>Verify & Enable 2FA</span>
                        </button>
                    </div>
                </form>
            </div>
            <div v-else>
                <p class="flex justify-center mb-2 text-green-700 underline">2FA is enabled for your account.</p>
                <h3 class="font-semibold mt-4 mb-2">Recovery Codes</h3>
                <ul class="mb-4 grid grid-cols-2 gap-2">
                    <li v-for="code in props.recovery_codes" :key="code" class="bg-gray-200 rounded px-2 py-1 font-mono text-sm">{{ code }}</li>
                </ul>
                <button @click="regenerateRecoveryCodes" class="mb-2 mr-3 mt-3 px-2 py-1 bg-green-600 text-white rounded hover:bg-green-700">Regenerate Recovery Codes</button>
                <a href="/dashboard" class=" text-blue-600 underline">Back to Dashboard</a>
            </div>
        </div>
    </div>
</template>
