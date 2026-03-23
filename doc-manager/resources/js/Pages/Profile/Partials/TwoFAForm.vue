<script setup>
import { router, usePage } from '@inertiajs/vue3';
import { ref, computed } from 'vue';

const enabling = ref(false);
const disabling = ref(false);

const page = usePage();

const is2FAEnabled = computed(() => {
    return page.props.auth.user.twofa_enabled;
});


function enable2FA() {
    enabling.value = true;
    router.post('/2fa/enable', {}, {
        onFinish: () => {
            enabling.value = false;
            router.visit('/2fa/setup');
        },
    });
}


function disable2FA() {
    disabling.value = true;
    router.visit('/2fa/disable', {}, {
        onFinish: () => {
            disabling.value = false;
            router.post('/2fa/disable');
        },
    });
}

</script>

<template>
    <section class="mx-auto">
        <div class="flex flex-col items-center bg-gray-100 p-6 rounded-lg shadow-sm border border-gray-200">
            <header class="flex flex-col items-center justify-center w-full mb-4">
                <h2 class="text-lg font-medium mb-3 text-gray-900">
                    Enable Two-Factor Authentication
                </h2>

                <p class="mt-1 text-sm text-gray-600 text-center flex flex-col items-center justify-center">
                    Protect your account using two-factor authentication.<br>
                    This adds an extra layer of security by requiring a second form of verification.<br>
                    Requires a mobile device or authenticator app.
                </p>
            </header>
            <div class="mt-6">
                <div v-if="is2FAEnabled">
                    <button @click="disable2FA"
                        class="inline-flex items-center rounded-md border border-transparent bg-red-600 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white transition duration-150 ease-in-out hover:bg-red-500 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 active:bg-red-700">
                        <span v-if="disabling">Disabling...</span>
                        <span v-else>Disable 2FA</span>
                    </button>
                    <a href="/2fa/setup" class="ml-2 text-blue-600 underline text-xs">Show Recovery Codes</a>
                </div>
                <div v-else>
                    <button @click="enable2FA" :disabled="enabling"
                        class="inline-flex items-center rounded-md border border-transparent bg-green-600 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white transition duration-150 ease-in-out hover:bg-green-500 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 active:bg-green-700">
                        <span v-if="enabling">Enabling...</span>
                        <span v-else>Enable 2FA</span>
                    </button>
                </div>
            </div>
        </div>
    </section>
</template>
