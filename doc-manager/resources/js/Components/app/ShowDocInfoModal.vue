<script setup>
import { ref } from 'vue';
import CategoryDropdown from './CategoryDropdown.vue';
import { router, usePage } from '@inertiajs/vue3';

const props = defineProps({
    doc: {
        type: Object,
        required: true,
    },
});

const page = usePage();

const emit = defineEmits(['close', 'updated']);

const isEditing = ref(false);
const editTitle = ref(props.doc.title ?? '');
const editDescription = ref(props.doc.description ?? '');
const editCategory = ref(props.doc.category ?? null);

function modifyDoc() {
    editTitle.value = props.doc.title;
    editDescription.value = props.doc.description;
    editCategory.value = props.doc.category?.id ?? null;
    isEditing.value = true;
}

function saveEdit() {
    router.post(
        route('document.modify'),
        {
            document_id: props.doc.id,
            title: editTitle.value,
            description: editDescription.value,
            category_id: editCategory.value,
        },
        {
            onSuccess: () => {
                emit('updated', {
                    id: props.doc.id,
                    title: editTitle.value,
                    description: editDescription.value,
                    category_id: editCategory.value,
                });
                emit('close');
                isEditing.value = false;
            },
            onError: (errors) => {
                console.error('Errore di validazione:', errors);
            },
        }
    );
}

function cancelEdit() {
    editTitle.value = props.doc.title ?? '';
    editDescription.value = props.doc.description ?? '';
    editCategory.value = props.doc.category?.id ?? null;
    isEditing.value = false;
}
</script>


<template>
    <div
        class="fixed inset-0 bg-gray-800 bg-opacity-40 backdrop-blur-sm flex items-center justify-center z-50 transition-opacity duration-200">
        <div class="bg-white rounded-xl shadow-lg w-11/12 max-w-md p-6 relative border border-gray-200">
            <div class="absolute top-2 left-2 text-blue-500">
                <svg v-if="!isEditing" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                    stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                </svg>
                <svg v-else xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="size-5">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M11.42 15.17 17.25 21A2.652 2.652 0 0 0 21 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 1 1-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 0 0 4.486-6.336l-3.276 3.277a3.004 3.004 0 0 1-2.25-2.25l3.276-3.276a4.5 4.5 0 0 0-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085m-1.745 1.437L5.909 7.5H4.5L2.25 3.75l1.5-1.5L7.5 4.5v1.409l4.26 4.26m-1.745 1.437 1.745-1.437m6.615 8.206L15.75 15.75M4.867 19.125h.008v.008h-.008v-.008Z" />
                </svg>
            </div>
            <div class="absolute top-2 right-2 text-gray-500 hover:text-gray-900 cursor-pointer"
                @click="$emit('close')">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="size-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </div>
            <h2 class="text-xl font-semibold text-gray-800 text-center mb-6">
                Document Information
            </h2>
            <div v-if="!isEditing" class="space-y-3 text-gray-700  px-4 py-4">
                <div class="flex justify-between border-b border-gray-300 pb-2">
                    <span class="font-medium border rounded-md bg-blue-200 px-1 py-0 text-gray-600">Title</span>
                    <span class="text-gray-900 truncate max-w-[60%] text-right">
                        {{ doc.title || '—' }}
                    </span>
                </div>
                <div class="flex justify-between items-start border-b border-gray-300 pb-2">
                    <span class="font-medium border rounded-md bg-blue-200 px-1 py-0 text-gray-600">Description</span>
                    <span
                        class="text-gray-900 text-right bg-white px-2 py-1 rounded max-w-[200px] w-[200px] overflow-auto break-words">
                        {{ doc.description || '—' }}
                    </span>
                </div>
                <div class="flex justify-between border-b border-gray-300 pb-2">
                    <span class="font-medium border rounded-md bg-blue-200 px-1 py-0 text-gray-600">Category</span>
                    <span class="text-gray-900 text-right">
                        {{ doc.category?.name || doc.category_name || doc.category || '—' }}
                    </span>
                </div>
                <div class="flex justify-end border-gray-100">
                    <button v-if="!page.url.includes('/trash')" @click="modifyDoc"
                        class="bg-blue-500 text-sm text-white px-3 py-1 rounded-lg shadow-md hover:bg-blue-600 transition-colors">
                        Modify
                    </button>
                </div>
            </div>
            <div v-else
                class="space-y-3 text-gray-700 border-t border rounded-md border-gray-200 bg-gray-200 px-4 py-4">
                <div class="flex flex-col gap-2">
                    <label class="font-medium text-gray-600" for="editTitle">Title:</label>
                    <input id="editTitle" v-model="editTitle" type="text"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                </div>
                <div class="flex flex-col gap-2">
                    <label class="font-medium text-gray-600" for="editDescription">Description:</label>
                    <input id="editDescription" v-model="editDescription" type="text"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                </div>
                <div class="flex flex-col gap-2">
                    <label class="font-medium text-gray-600" for="editCategory">Category:</label>
                    <CategoryDropdown v-model="editCategory" />
                </div>
                <div class="flex justify-end gap-2 border-gray-100">
                    <button @click="cancelEdit"
                        class="bg-gray-500 text-sm text-white px-3 py-1 rounded-lg hover:bg-gray-600 transition-colors">
                        Back
                    </button>
                    <button @click="saveEdit"
                        class="bg-green-500 text-sm text-white px-3 py-1 rounded-lg hover:bg-green-600 transition-colors">
                        Save
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>
