<script setup>
import { useForm } from '@inertiajs/vue3';


const props = defineProps({
    category: { type: Object, default: null },
});

const emit = defineEmits(['close']);

const closeCategoryModal = () => {
    emit('close');
};

function deleteCategory() {
    if (!props.category || !props.category.id) {
        toast.error('DeleteCategoryModal: category or category.id missing');
        return;
    }

    useForm()
        .delete(route('settings.category.delete', { id: props.category.id }), {
            onSuccess: () => {
                toast.success('Category deleted successfully!', {
                    autoClose: 3000,
                    position: 'top-right',
                    theme: 'colored',
                });
                closeCategoryModal();
            },
            onError: () => {
                toast.error('Something went wrong while deleting the category.', {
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
            <h2 class="text-xl font-semibold mb-6 text-center text-black">Delete Category</h2>
            <p class="text-gray-600 text-center">Are you sure you want to delete this category?</p>
            <div class="mt-6 flex justify-end gap-4">
                <button @click="closeCategoryModal"
                    class="flex items-center gap-2 text-sm font-bold text-gray-600 hover:text-gray-900 bg-gray-300 px-3 py-2 rounded-md">
                    Cancel
                </button>
                <button @click="deleteCategory"
                    class="flex items-center gap-2 text-sm font-bold text-gray-600 hover:text-gray-900 bg-red-400 px-3 py-2 rounded-md">
                    Delete
                </button>
            </div>
        </div>
    </div>
</template>
