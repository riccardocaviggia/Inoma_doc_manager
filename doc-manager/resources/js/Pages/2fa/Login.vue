<script setup>
import { ref } from 'vue';
import { useForm} from '@inertiajs/vue3';

const props = defineProps({
    error: String,
});


const twofaForm = useForm({
    code: '',
});

const verifying = ref(false);
const useRecovery = ref(false);

function submit2FA() {
    verifying.value = true;
    twofaForm.post(route('2fa.login.verify'), {
        onFinish: () => { verifying.value = false; },
    });
}

function toggleRecovery() {
    useRecovery.value = !useRecovery.value;
    twofaForm.code = '';
}

</script>

<template>
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-gray-200">
        <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-8 relative">
            <h2 class="text-xl font-semibold mb-6 text-center text-black">Two-Factor Authentication Required</h2>
            <form @submit.prevent="submit2FA">
                <div class="flex flex-col items-center">
                    <template v-if="!useRecovery">
                        <p class="text-black mb-2">Enter the 6-digit code from your authenticator app</p>
                        <input
                            id="twofa-code"
                            type="text"
                            maxlength="6"
                            class="mt-1 block w-1/2 text-black border shadow-lg rounded px-3 py-2 text-center"
                            v-model="twofaForm.code"
                            autofocus
                        />
                        <a href="#" class="text-blue-600 text-sm mt-2 underline" @click.prevent="toggleRecovery">Use a recovery code</a>
                    </template>
                    <template v-else>
                        <p class="text-black mb-2">Enter one of your recovery codes</p>
                        <input
                            id="recovery-code"
                            type="text"
                            class="mt-1 block w-1/3 text-black border rounded px-3 py-2 text-center"
                            v-model="twofaForm.code"
                            autofocus
                        />
                        <a href="#" class="text-blue-600 text-sm mt-2 underline" @click.prevent="toggleRecovery">Use authenticator code</a>
                    </template>
                    <div v-if="props.error" class="text-red-600 mt-2">{{ $page.props.error }}</div>
                    <div v-if="$page.props.errors && $page.props.errors.code" class="text-red-600 mt-2">
                        {{ $page.props.errors.code }}
                    </div>
                </div>
                <div class="mt-6 flex items-center justify-center">
                    <button
                        type="submit"
                        class=" px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700"
                        :disabled="verifying"
                    >
                        <span v-if="verifying">Verifying...</span>
                        <button v-else>{{ useRecovery ? 'Verify Recovery Code' : 'Verify 2FA' }}</button>
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>
