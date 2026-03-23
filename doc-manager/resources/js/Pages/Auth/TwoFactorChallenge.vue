<script setup>
import { useForm } from '@inertiajs/vue3';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';

const form = useForm({
    code: '',
});

const submit = () => {
    form.post(route('2fa.verify'), {
        onFinish: () => form.reset('code'),
    });
};
</script>

<template>
    <div class="min-h-screen flex flex-col justify-center items-center bg-gray-100 dark:bg-gray-900">
        <div class="w-full max-w-md bg-white dark:bg-zinc-900 rounded-lg shadow-md p-8">
            <h2 class="text-2xl font-bold mb-6 text-center text-black dark:text-white">Two-Factor Authentication</h2>
            <form @submit.prevent="submit">
                <div>
                    <InputLabel for="code" value="Enter your recovery code" />
                    <TextInput
                        id="code"
                        type="text"
                        class="mt-1 block w-full text-black"
                        v-model="form.code"
                        autofocus
                        autocomplete="one-time-code"
                    />
                    <InputError class="mt-2" :message="form.errors.code" />
                </div>
                <div class="mt-6 flex items-center justify-end">
                    <PrimaryButton
                        :class="{ 'opacity-25': form.processing }"
                        :disabled="form.processing"
                    >
                        Verify
                    </PrimaryButton>
                </div>
            </form>
        </div>
    </div>
</template>
