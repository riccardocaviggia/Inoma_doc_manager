<script setup>
import { Head, useForm, usePage } from '@inertiajs/vue3';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import Checkbox from '@/Components/Checkbox.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { computed } from 'vue';
import Dropdown from '../Dropdown.vue';
import CategoryDropdown from './CategoryDropdown.vue';

defineProps({
    show: Boolean,
    onClose: Function,
});

const emit = defineEmits(['close']);


const uploadForm = useForm({
    receiver: '',
    description: '',
    category: '',
    docs: null,
});

const page = usePage();

const categoryOptions = computed(() => {
    if (page.props.categories && Array.isArray(page.props.categories)) {
        // If categories are array of objects: [{id, name}, ...]
        if (page.props.categories.length && typeof page.props.categories[0] === 'object') {
            return page.props.categories.map(cat => ({ label: cat.name, value: cat.id }));
        }
        // If categories are array of strings
        return page.props.categories.map(cat => ({ label: cat, value: cat }));
    }
    return [];
});

const closeDocModal = () => {
    emit('close');
    uploadForm.resetAndClearErrors('receiver', 'description', 'category', 'all');
    page.props.errors = {};
};

const submitUpload = () => {
    uploadForm.category = Number(uploadForm.category);
    uploadForm.post(route('documents.upload'), {
        onFinish: () => uploadForm.reset('receiver', 'description', 'category', 'docs'),
        onSuccess: () => {
            toast.success('Document uploaded successfully!', {
                autoClose: 3000,
                position: 'top-right',
                theme: 'colored',
            });
            closeDocModal();
        },
    });
};

function onChange(event) {
    uploadForm.docs = event.target.files;
}

function isAdmin() {
    const user = page.props.auth && page.props.auth.user ? page.props.auth.user : null;
    if (!user || !Array.isArray(user.roles)) return false;
    return user.roles.some(role => role.name === 'admin');
}

</script>

<template>
    <div v-if="show" class="fixed inset-0 bg-gray-800 bg-opacity-40 backdrop-blur-sm flex items-center justify-center z-50 transition-opacity duration-200">
        <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-8 relative">
            <button @click="closeDocModal" class="absolute top-2 right-5 text-gray-400 hover:text-black text-3xl">&times;</button>
            <h2 class="text-xl font-semibold mb-6 text-center text-black">Upload Document</h2>
            <form @submit.prevent="submitUpload">
                <div v-if="page.props.errors && page.props.errors.docs" class="mb-4 p-3 bg-red-100 text-red-700 rounded">
                    <template v-if="Array.isArray(page.props.errors.docs)">
                        <div v-for="(err, idx) in page.props.errors.docs" :key="idx">{{ err }}</div>
                    </template>
                    <template v-else>
                        {{page.props.errors.docs}}
                    </template>
                </div>
                <div  v-if="isAdmin()">
                    <InputLabel for="receiver" value="Receiver" />
                    <TextInput
                        id="receiver"
                        type="text"
                        class="mt-1 block w-full text-black"
                        v-model="uploadForm.receiver"
                        autofocus
                        autocomplete="username"
                    />
                    <InputError class="mt-2" :message="uploadForm.errors.receiver" />
                </div>
                <div class="mt-4">
                    <InputLabel for="description" value="Description" />
                    <TextInput
                        id="description"
                        type="text"
                        class="mt-1 block w-full text-black"
                        v-model="uploadForm.description"
                        autocomplete="description"
                    />
                    <InputError class="mt-2" :message="uploadForm.errors.description" />
                </div>
                <div class="mt-4">
                    <InputLabel for="category" value="Category" />
                    <CategoryDropdown v-model="uploadForm.category" :options="categoryOptions" placeholder="Select a category" />
                    <InputError class="mt-2" :message="uploadForm.errors.category" />
                </div>
                <div class="mt-6">
                    <InputLabel for="fileInput" value="Select Documents" class="mb-2"/>
                    <input @change="onChange" type="file" id="fileInput" class="mt-0 mb-0" name="docs" multiple/>

                </div>
                <div class="flex mt-6 justify-end">
                    <button class="flex items-center gap-2 text-sm font-bold text-gray-600 hover:text-gray-900 bg-green-400 px-3 py-2 rounded-md">
                        Upload
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>
