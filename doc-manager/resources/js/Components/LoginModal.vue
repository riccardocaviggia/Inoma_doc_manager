<script setup>
import { Head, useForm, usePage } from '@inertiajs/vue3';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import Checkbox from '@/Components/Checkbox.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { computed } from 'vue';

defineProps({
    show: Boolean,
    onClose: Function,
});

const emit = defineEmits(['close']);

const loginForm = useForm({
    email: '',
    password: '',
    remember: false,
});

const twofaForm = useForm({
    code: '',
});

const page = usePage();

const closeLogin = () => {
    emit('close');
    loginForm.resetAndClearErrors('password', 'email', 'remember');
};

const submitLogin = () => {
    loginForm.post(route('login'), {
        onFinish: () => {
            loginForm.reset('password');
        },
    });
};

</script>

<template>
    <div v-if="show" class="fixed inset-0 z-50 flex items-center justify-center bg-white bg-opacity-30">
        <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-8 relative">
            <button @click="closeLogin" class="absolute top-2 right-5 text-gray-400 hover:text-black text-3xl">&times;</button>
            <h2 class="text-xl font-semibold mb-6 text-center text-black">Log in</h2>
            <form @submit.prevent="submitLogin">
                <div>
                    <InputLabel for="login-email" value="Email or Name" />
                    <TextInput
                        id="login-email"
                        type="text"
                        class="mt-1 block w-full text-black"
                        v-model="loginForm.email"
                        autofocus
                        autocomplete="username"
                    />
                    <InputError class="mt-2" :message="loginForm.errors.email" />
                </div>
                <div class="mt-4">
                    <InputLabel for="login-password" value="Password" />
                    <TextInput
                        id="login-password"
                        type="password"
                        class="mt-1 block w-full text-black"
                        v-model="loginForm.password"
                        autocomplete="current-password"
                    />
                    <InputError class="mt-2" :message="loginForm.errors.password" />
                </div>
                <div class="mt-4 block">
                    <label class="flex items-center">
                        <Checkbox name="remember" v-model:checked="loginForm.remember" />
                        <span class="ms-2 text-sm text-gray-600">Remember me</span>
                    </label>
                </div>
                <div class="mt-6 flex items-center justify-end">
                    <PrimaryButton
                        class="ms-4"
                        :class="{ 'opacity-25': loginForm.processing }"
                        :disabled="loginForm.processing"
                    >
                        Log in
                    </PrimaryButton>
                </div>
            </form>
        </div>
    </div>
</template>
