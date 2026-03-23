<script setup>
import StatusButton from '@/Components/app/StatusButton.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import CreateCategoryModal from '@/Components/app/CreateCategoryModal.vue';
import ModifyCategoryModal from '@/Components/app/ModifyCategoryModal.vue';
import DeleteCategoryModal from '@/Components/app/DeleteCategoryModal.vue';

const showAdminsTable = ref(false);
const showStandardsTable = ref(false);
const showCategoriesTable = ref(false);
const showCreateCategoryModal = ref(false);
const showModifyCategoryModal = ref(false);
const selectedCategory = ref(null);
const showDeleteCategoryModal = ref(false);

const props = defineProps({
    admins_count: Number,
    admins: Array,
    standard_users_count: Number,
    standards: Array,
    categories_count: Number,
    categories: Array,
});

function disableUser(userId) {
    router.post(route('settings.user.disable', { id: userId }), {
        onSuccess: () => {
            // Optionally, you can refresh the page or update the local state
            const user = props.standards.find(u => u.id === userId);
            if (user) {
                user.enabled = false;
            }
        },
    });
}

function enableUser(userId) {
    router.post(route('settings.user.enable', { id: userId }), {
        onSuccess: () => {
            // Optionally, you can refresh the page or update the local state
            const user = props.standards.find(u => u.id === userId);
            if (user) {
                user.enabled = true;
            }
        },
    });
}

function openCreateCategoryModal() {
    showCreateCategoryModal.value = true;
}

function openModifyCategoryModal(category) {
    selectedCategory.value = category;
    showModifyCategoryModal.value = true;
}

function closeModifyCategoryModal() {
    selectedCategory.value = null;
    showModifyCategoryModal.value = false;
}

function openDeleteCategoryModal(category) {
    if (category.documents_count > 0) {
        toast.error('Cannot delete category with associated documents.', {
            autoClose: 5000,
            position: 'top-right',
            theme: 'colored',
        });
    } else {
        selectedCategory.value = category;
        showDeleteCategoryModal.value = true;
    }
}

</script>

<template>
    <CreateCategoryModal v-if="showCreateCategoryModal" @close="showCreateCategoryModal = false" />
    <ModifyCategoryModal v-if="showModifyCategoryModal" :category="selectedCategory"
        @close="closeModifyCategoryModal" />
    <DeleteCategoryModal v-if="showDeleteCategoryModal" :category="selectedCategory"
        @close="showDeleteCategoryModal = false" />

    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-2xl font-semibold leading-tight text-gray-800">
                    Settings
                </h2>
            </div>
        </template>

        <div class="bg-gray-100 py-10 ">
            <div class="ml-6 max-w-7xl sm:px-6 lg:px-8">
                <div class="flex gap-10 rounded-lg">
                    <!-- Main Content -->
                    <div class="flex-1 overflow-hidden bg-white shadow-lg sm:rounded-xl p-8">
                        <!-- Overview -->
                        <div class="mb-10">
                            <h3 class="text-lg font-semibold text-gray-800">
                                Overview
                            </h3>
                            <p class="text-sm text-gray-500">
                                Click on the settings you want to modify.
                            </p>
                        </div>


                        <!-- Stats cards -->
                        <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3 mb-12">
                            <button @click="showStandardsTable = !showStandardsTable"
                                class="rounded-xl bg-white border border-gray-200 p-6 shadow-sm hover:shadow-md transition">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h4 class="text-gray-500 text-sm uppercase tracking-wide">
                                            Standard Users
                                        </h4>
                                        <p class="text-3xl font-semibold text-gray-800 mt-2">
                                            {{ props.standard_users_count }}
                                        </p>
                                    </div>
                                    <div class="bg-[#FF2D20]/10 p-4 rounded-full">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="size-7 text-[#FF2D20]">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                                        </svg>

                                    </div>
                                </div>
                            </button>

                            <button
                                class="rounded-xl bg-white border border-gray-200 p-6 shadow-sm hover:shadow-md transition"
                                @click="showAdminsTable = !showAdminsTable">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h4 class="text-gray-500 text-sm uppercase tracking-wide">
                                            Administrators
                                        </h4>
                                        <p class="text-3xl font-semibold text-gray-800 mt-2">
                                            {{ props.admins_count }}
                                        </p>
                                    </div>
                                    <div class="bg-[#FF2D20]/10 p-4 rounded-full">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="size-7 text-[#FF2D20]">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z" />
                                        </svg>

                                    </div>
                                </div>
                            </button>

                            <button @click="showCategoriesTable = !showCategoriesTable"
                                class="rounded-xl bg-white border border-gray-200 p-6 shadow-sm hover:shadow-md transition">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h4 class="text-gray-500 text-sm uppercase tracking-wide">
                                            Categories
                                        </h4>
                                        <p class="text-3xl font-semibold text-gray-800 mt-2">
                                            {{ props.categories_count }}
                                        </p>
                                    </div>
                                    <div class="bg-[#FF2D20]/10 p-4 rounded-full">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="size-7 text-[#FF2D20]">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M6 6h.008v.008H6V6Z" />
                                        </svg>
                                    </div>
                                </div>
                            </button>
                        </div>

                        <div v-if="showAdminsTable" class="mb-8">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">Admin users</h3>
                            <table class="min-w-full border-collapse bg-gray-100">
                                <thead class="bg-gray-200 border-b text-gray-700">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-sm font-semibold">Name</th>
                                        <th class="px-4 py-3 text-left text-sm font-semibold">Email</th>
                                        <th class="px-4 py-3 text-left text-sm font-semibold">Created</th>
                                        <th class="px-4 py-3 text-left text-sm font-semibold">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="admin in props.admins" :key="admin.id"
                                        class="border-b hover:bg-gray-50 transition">
                                        <td class="px-4 py-3 text-sm text-gray-800 font-medium">{{ admin.name }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-800">{{ admin.email }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-600">{{ new
                                            Date(admin.created_at).toLocaleString() }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-600">
                                            <StatusButton :user="admin" @enable="enableUser(admin.id)"
                                                @disable="disableUser(admin.id)" />
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div v-if="showStandardsTable" class="mb-8">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">Standard users</h3>
                            <table class="min-w-full border-collapse bg-gray-100">
                                <thead class="bg-gray-200 border-b text-gray-700">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-sm font-semibold">Name</th>
                                        <th class="px-4 py-3 text-left text-sm font-semibold">Email</th>
                                        <th class="px-4 py-3 text-left text-sm font-semibold">Created</th>
                                        <th class="px-4 py-3 text-left text-sm font-semibold">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="standard in props.standards" :key="standard.id"
                                        class="border-b hover:bg-gray-50 transition">
                                        <td class="px-4 py-3 text-sm text-gray-800 font-medium">{{ standard.name }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-800">{{ standard.email }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-600">
                                            {{ new Date(standard.created_at).toLocaleString() }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-600">
                                            <StatusButton :user="standard" @enable="enableUser(standard.id)"
                                                @disable="disableUser(standard.id)" />
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div v-if="showCategoriesTable" class="mb-8">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">Categories</h3>
                            <table class="min-w-full border-collapse bg-gray-100">
                                <thead class="bg-gray-200 border-b text-gray-700">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-sm font-semibold">Name</th>
                                        <th class="px-4 py-3 text-left text-sm font-semibold">Number of docs</th>
                                        <th class="px-4 py-3 text-left text-sm font-semibold">Created</th>
                                        <th class="px-4 py-3 text-left text-sm font-semibold">Updated</th>
                                        <th class="px-4 py-3 text-left text-sm font-semibold"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="category in props.categories" :key="category.id"
                                        class="border-b hover:bg-gray-50 transition">
                                        <td class="px-4 py-3 text-sm text-gray-800 font-medium">{{ category.name }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-800">
                                            {{ category.documents_count }}
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-600">{{ new
                                            Date(category.created_at).toLocaleString() }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-600">{{ new
                                            Date(category.updated_at).toLocaleString() }}</td>
                                        <td class="flex justify-end px-4 py-3 gap-3 text-sm text-gray-800 font-medium">
                                            <button @click="openModifyCategoryModal(category)">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                    stroke-width="1.5" stroke="currentColor" class="size-4">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                                </svg>

                                            </button>
                                            <button @click="openDeleteCategoryModal(category)">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                    stroke-width="1.5" stroke="currentColor"
                                                    class="size-4 text-[#FF2D20]">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                                </svg>
                                            </button>

                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <div class="flex justify-end">
                                <button @click="openCreateCategoryModal"
                                    class="flex items-center border rounded-md bg-blue-400 mt-2 px-2 py-1 text-sm font-medium text-black-700 hover:bg-blue-500 ">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="size-5 mr-1">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 4.5v15m7.5-7.5h-15" />
                                    </svg>
                                    NEW
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </AuthenticatedLayout>
</template>
