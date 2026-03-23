<script setup>
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';

defineProps({
    mustVerifyEmail: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const user = usePage().props.auth.user;

const usernameForm = useForm({
    name: user.name,
    password: '',
    password_confirmation: '',
});

const emailForm = useForm({
    email: user.email,
    password: '',
    password_confirmation: '',
});

const submitUsernameForm = () => {
    usernameForm.patch(route('profile.update.username'), {
        onSuccess: () => usernameForm.reset('password', 'password_confirmation'),
        onError: () => usernameForm.reset('password', 'password_confirmation'),
    });
};

const submitEmailForm = () => {
    emailForm.patch(route('profile.update.email'), {
        onSuccess: () => emailForm.reset('password', 'password_confirmation'),
        onError: () => emailForm.reset('password', 'password_confirmation'),
    });
}

</script>

<template>
    <section class="mx-auto max-w-1xl">
        <div class="flex flex-col items-center bg-gray-100 p-6 rounded-lg shadow-sm border border-gray-200 max-w-xl w-full mx-auto">
            <header class="flex flex-col items-center justify-center w-full mb-4">
                <h2 class="text-lg font-medium text-gray-900 text-center">
                    Profile Information
                </h2>
                <p class="mt-1 text-sm text-gray-600 text-center">
                    Update your username or email address. Password confirmation is required for both.
                </p>
            </header>

            <div class="flex justify-center gap-16 w-full">
                <!-- Username Change Form -->
                <form @submit.prevent="submitUsernameForm" class="mt-6 space-y-6 w-80">
                    <h3 class="flex items-center justify-center text-md font-semibold text-gray-800">Change Username</h3>
                    <div>
                        <InputLabel for="username" value="New Username" />
                        <TextInput id="username" type="text" class="mt-1 block w-full" v-model="usernameForm.name"
                            autocomplete="username" />
                        <InputError class="mt-2" :message="usernameForm.errors.name" />
                    </div>
                    <div>
                        <InputLabel for="username-password" value="Password" />
                        <TextInput id="username-password" type="password" class="mt-1 block w-full"
                            v-model="usernameForm.password" autocomplete="current-password" />
                        <InputError class="mt-2" :message="usernameForm.errors.password" />
                    </div>
                    <div>
                        <InputLabel for="username-password-confirm" value="Repeat Password" />
                        <TextInput id="username-password-confirm" type="password" class="mt-1 block w-full"
                            v-model="usernameForm.password_confirmation" autocomplete="repeat-password" />
                        <InputError class="mt-2" :message="usernameForm.errors.password_confirmation" />
                    </div>
                    <div class="flex flex-col items-center gap-4">
                        <Transition enter-active-class="transition ease-in-out" enter-from-class="opacity-0"
                            leave-active-class="transition ease-in-out" leave-to-class="opacity-0">
                            <p v-if="usernameForm.recentlySuccessful" class="text-sm text-green-600">Username updated.
                            </p>
                        </Transition>
                        <PrimaryButton :disabled="usernameForm.processing">Save Username</PrimaryButton>
                    </div>
                </form>

                <!-- Email Change Form -->
                <form @submit.prevent="submitEmailForm" class="mt-6 space-y-6 w-80">
                    <h3 class="flex items-center justify-center text-md font-semibold text-gray-800">Change Email</h3>
                    <div>
                        <InputLabel for="email" value="New Email" />
                        <TextInput id="email" type="email" class="mt-1 block w-full" v-model="emailForm.email"
                            autocomplete="email" />
                        <InputError class="mt-2" :message="emailForm.errors.email" />
                    </div>
                    <div>
                        <InputLabel for="email-password" value="Password" />
                        <TextInput id="email-password" type="password" class="mt-1 block w-full"
                            v-model="emailForm.password" autocomplete="current-password" />
                        <InputError class="mt-2" :message="emailForm.errors.password" />
                    </div>
                    <div>
                        <InputLabel for="email-password-confirm" value="Repeat Password" />
                        <TextInput id="email-password-confirm" type="password" class="mt-1 block w-full"
                            v-model="emailForm.password_confirmation" autocomplete="repeat-password" />
                        <InputError class="mt-2" :message="emailForm.errors.password_confirmation" />
                    </div>
                    <div class="flex flex-col items-center gap-4">
                        <Transition enter-active-class="transition ease-in-out" enter-from-class="opacity-0"
                            leave-active-class="transition ease-in-out" leave-to-class="opacity-0">
                            <p v-if="emailForm.recentlySuccessful" class="text-sm text-green-600">Email update
                                requested. Please confirm via the link sent to your new email.</p>
                        </Transition>
                        <PrimaryButton :disabled="emailForm.processing">Save Email</PrimaryButton>

                    </div>
                </form>
            </div>
        </div>
    </section>
</template>
