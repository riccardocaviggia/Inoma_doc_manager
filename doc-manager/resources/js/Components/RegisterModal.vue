<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';



defineProps({
    show: Boolean,
    onClose: Function,
});

const emit = defineEmits(['close']);

const registerForm = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const closeRegister = () => {
    emit('close');
    registerForm.resetAndClearErrors('password', 'name', 'email', 'password_confirmation');
};

const submitRegister = () => {
    registerForm.post(route('register'), {
        onFinish: () => registerForm.reset('password'),
    });
};
</script>

<template>
    <div v-if="show" class="fixed inset-0 z-50 flex items-center justify-center bg-white bg-opacity-30">
        <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-8 relative">
            <button @click="closeRegister" class="absolute top-2 right-5 text-gray-400 hover:text-black text-3xl">&times;</button>
            <h2 class="text-xl font-semibold mb-6 text-center text-black">Register</h2>
            <form @submit.prevent="submitRegister">
                <div>
                    <InputLabel for="name" value="Name" />
                    <TextInput
                        id="name"
                        type="text"
                        class="mt-1 block w-full text-black"
                        v-model="registerForm.name"
                        autofocus
                        autocomplete="name"
                    />
                    <InputError class="mt-2" :message="registerForm.errors.name" />
                </div>
                <div class="mt-4">
                    <InputLabel for="email" value="Email" />
                    <TextInput
                        id="email"
                        type="email"
                        class="mt-1 block w-full text-black"
                        v-model="registerForm.email"
                        autocomplete="username"
                    />
                    <InputError class="mt-2" :message="registerForm.errors.email" />
                </div>
                <div class="mt-4">
                    <InputLabel for="password" value="Password" />
                    <TextInput
                        id="password"
                        type="password"
                        class="mt-1 block w-full text-black"
                        v-model="registerForm.password"
                        autocomplete="new-password"
                    />
                    <InputError class="mt-2" :message="registerForm.errors.password" />
                </div>
                <div class="mt-4">
                    <InputLabel
                        for="password_confirmation"
                        value="Confirm Password"
                    />
                    <TextInput
                        id="password_confirmation"
                        type="password"
                        class="mt-1 block w-full text-black"
                        v-model="registerForm.password_confirmation"
                        autocomplete="new-password"
                    />
                    <InputError
                        class="mt-2"
                        :message="registerForm.errors.password_confirmation"
                    />
                </div>
                <div class="mt-4 flex items-center justify-end">
                    <Link
                        :href="route('login')"
                        class="rounded-md text-sm text-gray-600 underline hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                    >
                        Already registered?
                    </Link>
                    <PrimaryButton
                        class="ms-4"
                        :class="{ 'opacity-25': registerForm.processing }"
                        :disabled="registerForm.processing"
                    >
                        Register
                    </PrimaryButton>
                </div>
            </form>
        </div>
    </div>
</template>



