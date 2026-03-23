<script setup>
import { ref, watch } from 'vue';
import { useForm } from '@inertiajs/vue3';
import InputLabel from '../InputLabel.vue';
import TextInput from '../TextInput.vue';
import InputError from '../InputError.vue';

const props = defineProps({
    category: { type: Object, default: null },
});

const emit = defineEmits(['close']);

const createForm = useForm({
    name: '',
});

watch(
    () => props.category,
    (newCategory) => {
        if (newCategory) {
            createForm.name = newCategory.name ?? '';
        } else {
            createForm.reset();
            createForm.clearErrors();
        }
    },
    { immediate: true }
);

const closeCategoryModal = () => {
    emit('close');
    createForm.reset();
    createForm.clearErrors();
};

function modifyCategory() {
    if (!props.category || !props.category.id) {
        toast.error('ModifyCategoryModal: category or category.id missing');
        return;
    }

    createForm.put(route('settings.category.update', { id: props.category.id }), {
        onFinish: () => createForm.reset(),
        onSuccess: () => {
            toast.success('Category updated successfully!', {
                autoClose: 3000,
                position: 'top-right',
                theme: 'colored',
            });
            closeCategoryModal();
        },
        onError: () => {
            toast.error('Something went wrong while updating the category.', {
                autoClose: 3000,
                position: 'top-right',
                theme: 'colored',
            });
        }
    });
}

</script>


<template>
    <div
        class="fixed inset-0 bg-gray-800 bg-opacity-40 backdrop-blur-sm flex items-center justify-center z-50 transition-opacity duration-200">
        <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-8 relative">
            <button @click="closeCategoryModal"
                class="absolute top-2 right-5 text-gray-400 hover:text-black text-3xl">&times;</button>
            <h2 class="text-xl font-semibold mb-6 text-center text-black">Modify Category Name</h2>
            <form @submit.prevent="modifyCategory">
                <div>
                    <div class="flex items-center gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="size-5 text-gray-600">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z" />
                        </svg>
                        <InputLabel for="category" value="Category" />
                    </div>
                    <TextInput id="name" type="text" class="mt-1 block w-full text-black" autofocus
                        autocomplete="username" v-model="createForm.name" />
                    <InputError class="mt-2" :message="createForm.errors.name" />
                </div>
                <div class="flex mt-6 justify-end">
                    <button
                        class="flex items-center gap-2 text-sm font-bold text-gray-600 hover:text-gray-900 bg-green-400 px-3 py-2 rounded-md">
                        Save
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>
