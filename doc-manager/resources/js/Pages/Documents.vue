<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Navigation from '@/Components/app/Navigation.vue';
import { Head, router, useForm, usePage } from '@inertiajs/vue3';
import UploadDocsButton from '@/Components/app/UploadDocsButton.vue';
import DownloadDocsButton from '@/Components/app/DownloadDocsButton.vue';
import { inject, onMounted, ref, watch } from 'vue';
import SearchBar from '@/Components/app/SearchBar.vue';
import Dropdown from '@/Components/Dropdown.vue';
import Checkbox from '@/Components/Checkbox.vue';
import { computed } from 'vue';
import AddToFavouritesButton from '@/Components/app/AddToFavouritesButton.vue';
import RemoveFromFavouritesButton from '@/Components/app/RemoveFromFavouritesButton.vue';
import DeleteDocsButton from '@/Components/app/DeleteDocsButton.vue';
import EmptyTrashButton from '@/Components/app/EmptyTrashButton.vue';
import RestoreTrashButton from '@/Components/app/RestoreTrashButton.vue';
import ShowDocInfoModal from '@/Components/app/ShowDocInfoModal.vue';

const showSearch = ref(false);
const selectedIds = ref([]);
const allIds = computed(() => page.props.documents.data.map(doc => doc.id));
const page = usePage();
const showSuccess = ref(!!page.props.success);
const showError = ref(false);
const isTrashPage = computed(() => page.url.includes('trash'));
const users = computed(() => page.props.users || []);
const categories = computed(() => page.props.categories);
const showModal = ref(false);
const modalDoc = ref(null);
const isAdmin = inject('isAdmin');

const props = defineProps({
    doc: {
        is_starred: false,
    },
})

const allSelected = computed({
    get() {
        return selectedIds.value.length > 0 && selectedIds.value.length === allIds.value.length;
    },
    set(val) {
        if (val) {
            selectedIds.value = [...allIds.value];
        } else {
            selectedIds.value = [];
        }
    }
});

watch(() => page.props.success, (val) => {
    if (val) {
        showSuccess.value = true;
        setTimeout(() => {
            showSuccess.value = false;
        }, 3500);
    }
});

watch(() => page.props.errors?.document_ids, (val) => {
    if (val) {
        showError.value = true;
        setTimeout(() => {
            showError.value = false;
        }, 3500);
    }
});

function openDocInfoModal(doc) {
    modalDoc.value = doc;
    showModal.value = true;
}

function closeModal() {
    showModal.value = false;
    modalDoc.value = null;
}

function toggleRow(id, checked) {
    if (checked) {
        if (!selectedIds.value.includes(id)) selectedIds.value.push(id);
    } else {
        selectedIds.value = selectedIds.value.filter(x => x !== id);
    }
}

function isCategoryFilterActive() {
    return page.url.includes('category=');
}

function isUserFilterActive() {
    return page.url.includes('user=');
}

function filterByCategory(categoryId) {
    router.get(page.url, { category: categoryId }, { preserveState: true, replace: true });
}

function filterByUser(userId) {
    router.get(page.url, { user: userId }, { preserveState: true, replace: true });
}

function removeFilter() {
    router.get(route('documents.show'), {}, { preserveState: true, replace: false });
}

function addToFavourites() {
    if (selectedIds.value.length === 0) return;
    router.post(route('documents.favourites.add'), { document_ids: selectedIds.value }, {
        onSuccess: () => {
            selectedIds.value = [];
            router.reload({ only: ['documents'] });
        },
        preserveState: true,
        replace: true,
    });
}

function removeFromFavourites() {
    if (selectedIds.value.length === 0) return;
    router.post(route('documents.favourites.remove'), { document_ids: selectedIds.value }, {
        onSuccess: () => {
            selectedIds.value = [];
            router.reload({ only: ['documents'] });
        },
        preserveState: true,
        replace: true,
    });
}

function isDocStarred(doc) {
    return !!doc.is_starred;
}

function deleteSelectedDocs() {
    if (selectedIds.value.length === 0) return;
    router.post(route('documents.delete'), { document_ids: selectedIds.value }, {
        onSuccess: () => {
            selectedIds.value = [];
            router.reload({ only: ['documents'] });
            toast.success('Documents moved to trash successfully!', {
                autoClose: 3000,
                position: 'top-right',
                theme: 'colored',
            });
        },
        preserveState: true,
        replace: true,
    });
}

function emptyTrash() {
    if (selectedIds.value.length === 0) return;
    router.post(route('trash.empty'), { document_ids: selectedIds.value }, {
        onSuccess: () => {
            selectedIds.value = [];
            router.reload({ only: ['documents'] });
            toast.success('Trash emptied successfully!', {
                autoClose: 3000,
                position: 'top-right',
                theme: 'colored',
            });
        },
        preserveState: true,
        replace: true,
    });
}

function restoreDocuments() {
    if (selectedIds.value.length === 0) return;
    router.post(route('trash.restore'), { document_ids: selectedIds.value }, {
        onSuccess: () => {
            selectedIds.value = [];
            router.reload({ only: ['documents'] });
            toast.success('Documents restored successfully!', {
                autoClose: 3000,
                position: 'top-right',
                theme: 'colored',
            });
        },
        preserveState: true,
        replace: true,
    });
}

function downloadSelectedDocs() {
    if (!selectedIds.value || selectedIds.value.length === 0) {
        alert('No documents selected for download.');
        return;
    }

    const formData = new FormData();
    selectedIds.value.forEach(id => formData.append('document_ids[]', id));

    fetch(route('documents.download'), {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
        .then(async res => {
            const contentType = res.headers.get('content-type');
            if (!res.ok) {
                if (contentType && contentType.includes('application/json')) {
                    const error = await res.json();
                    alert(error.error || 'Download failed.');
                    throw new Error(error.error || 'Download failed');
                } else {
                    alert('Download failed.');
                    throw new Error('Download failed');
                }
            }
            return res.blob();
        })
        .then(blob => {
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            let filename = 'documents.zip';
            if (selectedIds.value.length === 1) {
                const doc = page.props.documents.data.find(d => d.id === selectedIds.value[0]);
                filename = doc ? doc.title : 'document';
            }
            a.download = filename;
            document.body.appendChild(a);
            a.click();
            a.remove();
            window.URL.revokeObjectURL(url);
        })
        .catch(err => {
            console.error('Download error:', err);
        });
}


function truncatePath(path, maxLength = 25) {
    if (!path) return '';
    return path.length > maxLength ? path.slice(0, maxLength) + '...' : path;
}

</script>

<template>

    <Head title="Documents" />
    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="text-2xl font-semibold leading-tight text-gray-800">
                    Documents
                </h2>
                <div class="flex gap-4">
                    <DownloadDocsButton @click="downloadSelectedDocs" />
                    <DeleteDocsButton v-if="!isTrashPage" @click="deleteSelectedDocs" />
                    <div v-else class="flex gap-4">
                        <RestoreTrashButton @click="restoreDocuments" />
                        <EmptyTrashButton @click="emptyTrash" />
                    </div>
                </div>
            </div>
        </template>
        <div class="bg-gray-100 min-h-screen py-8">
            <div v-if="showSuccess"
                class="flex max-w-2xl mx-auto mb-6 p-4 bg-green-100 text-green-800 rounded-lg justify-center items-center text-center font-semibold shadow-sm transition-opacity duration-500">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="text-center mr-2 size-8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
                {{ page.props.success }}
            </div>
            <div v-if="showError && page.props.errors && page.props.errors.document_ids"
                class="flex max-w-2xl mx-auto mb-6 p-4 bg-red-100 text-red-800 rounded-lg justify-center items-center text-center font-semibold shadow-sm transition-opacity duration-500">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="text-center mr-2 size-8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M18.364 18.364A9 9 0 0 0 5.636 5.636m12.728 12.728A9 9 0 0 1 5.636 5.636m12.728 12.728L5.636 5.636" />
                </svg>
                {{ page.props.errors.document_ids }}
            </div>
            <div class="ml-6 max-w-7xl sm:px-6 lg:px-8">
                <div class="flex gap-10 rounded-lg items-start">
                    <!-- Sidebar -->
                    <div class="flex flex-col gap-4">
                        <UploadDocsButton class="mt-3" />
                        <Navigation section="documents" class="mt-2" />
                    </div>

                    <!-- Main Content -->
                    <div
                        class="flex flex-col flex-1 min-w-0 bg-white shadow-lg sm:rounded-xl p-6 border border-gray-200">
                        <!-- Header actions -->
                        <div class="flex flex-wrap justify-between items-center gap-4 mb-6 border-b pb-4">
                            <div class="flex items-center gap-2">
                                <SearchBar :show-search="showSearch"
                                    @update:show-search="val => showSearch.value = val" />
                                <template v-if="!showSearch">
                                    <button type="button" @click="showSearch = true"
                                        class="flex items-center justify-center w-10 h-10 text-gray-600 hover:text-[#FF2D20] transition">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="size-5 mt-1">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                                        </svg>
                                    </button>
                                </template>

                                <!-- Filter dropdown -->
                                <Dropdown align="right" width="48" class="ml-2">
                                    <template #trigger>
                                        <span class="inline-flex rounded-md">
                                            <button
                                                class="inline-flex px-2.5 py-2 text-sm font-medium border rounded-md bg-gray-100 text-gray-700 hover:bg-gray-200 focus:outline-none transition relative"
                                                :class="{ 'bg-[#FF2D20]/20 text-[#FF2D20] border-[#FF2D20]/40': isCategoryFilterActive() }">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                    stroke-width="1.5" stroke="currentColor" class="size-5"
                                                    :class="{ 'text-[#FF2D20]': isCategoryFilterActive() }">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 0 1-.659 1.591l-5.432 5.432a2.25 2.25 0 0 0-.659 1.591v2.927a2.25 2.25 0 0 1-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 0 0-.659-1.591L3.659 7.409A2.25 2.25 0 0 1 3 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0 1 12 3Z" />
                                                </svg>

                                                <svg class="ms-2 h-5 w-4"
                                                    :class="{ 'invisible': isCategoryFilterActive() }"
                                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                                                    fill="currentColor">
                                                    <path fill-rule="evenodd"
                                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                                        clip-rule="evenodd" />
                                                </svg>

                                                <button @click="removeFilter" class="absolute right-1.5 top-2.5"
                                                    v-if="isCategoryFilterActive()">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                        viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                        class="size-4 text-[#FF2D20]/70 hover:text-[#FF2D20]">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M6 18 18 6M6 6l12 12" />
                                                    </svg>
                                                </button>
                                            </button>
                                        </span>
                                    </template>

                                    <template #content>
                                        <ul class="py-1 text-gray-700">
                                            <li v-for="cat in categories" :key="cat.id"
                                                class="px-4 py-2 hover:bg-gray-100 cursor-pointer transition"
                                                @click="filterByCategory(cat.id)">
                                                {{ cat.name }}
                                            </li>
                                        </ul>
                                    </template>
                                </Dropdown>

                                <Dropdown v-if="isAdmin" align="right" width="48" class="ml-2">
                                    <template #trigger>
                                        <span class="inline-flex rounded-md">
                                            <button
                                                class="inline-flex px-2.5 py-2 text-sm font-medium border rounded-md bg-gray-100 text-gray-700 hover:bg-gray-200 focus:outline-none transition relative"
                                                :class="{ 'bg-[#FF2D20]/20 text-[#FF2D20] border-[#FF2D20]/40': isUserFilterActive() }">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                    stroke-width="1.5" stroke="currentColor" class="size-5"
                                                    :class="{ 'text-[#FF2D20]': isUserFilterActive() }">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
                                                </svg>


                                                <svg class="ms-2 h-5 w-4" :class="{ 'invisible': isUserFilterActive() }"
                                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                                                    fill="currentColor">
                                                    <path fill-rule="evenodd"
                                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                                        clip-rule="evenodd" />
                                                </svg>

                                                <button @click="removeFilter" class="absolute right-1.5 top-2.5"
                                                    v-if="isUserFilterActive()">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                        viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                        class="size-4 text-[#FF2D20]/70 hover:text-[#FF2D20]">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M6 18 18 6M6 6l12 12" />
                                                    </svg>
                                                </button>
                                            </button>
                                        </span>
                                    </template>

                                    <template #content>
                                        <ul class="py-1 text-gray-700">
                                            <li v-for="user in users" :key="user.id"
                                                class="px-4 py-2 hover:bg-gray-100 cursor-pointer transition"
                                                @click="filterByUser(user.id)">
                                                {{ user.name }}
                                            </li>
                                        </ul>
                                    </template>
                                </Dropdown>
                                <span class="text-sm text-gray-600 underline" v-if="isUserFilterActive()">
                                    Results filtered by '{{users.find(user => '?user=' + user.id)?.name || 'Users'}}'
                                </span>
                                <span class="text-sm text-gray-600 underline" v-if="isCategoryFilterActive()">
                                    Results filtered by category '{{categories.find(cat => '?category=' + cat.id)?.name
                                        ||
                                        'Categories'}}'
                                </span>
                            </div>

                            <div class="flex justify-end items-center gap-2">
                                <AddToFavouritesButton @click="addToFavourites" v-if="selectedIds.length > 0 && !selectedIds.some(id => {
                                    const doc = page.props.documents.data.find(d => d.id === id);
                                    return isDocStarred(doc);
                                })" />
                                <RemoveFromFavouritesButton @click="removeFromFavourites" v-if="selectedIds.length > 0 && selectedIds.every(id => {
                                    const doc = page.props.documents.data.find(d => d.id === id);
                                    return isDocStarred(doc);
                                })" />
                            </div>
                        </div>

                        <ShowDocInfoModal v-if="showModal" :doc="modalDoc" @close="closeModal" />
                        <!-- Table -->
                        <div class="overflow-x-auto w-full rounded-lg border border-gray-200">
                            <table class="min-w-full border-collapse">
                                <thead class="bg-gray-50 border-b text-gray-700">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-sm font-semibold">
                                            <Checkbox :checked="allSelected"
                                                @update:checked="val => allSelected = val" />
                                        </th>
                                        <th class="px-4 py-3"></th>
                                        <th class="px-4 py-3 text-left text-sm font-semibold">Owner</th>
                                        <th class="px-4 py-3 text-left text-sm font-semibold">Title</th>
                                        <th class="px-4 py-3 text-left text-sm font-semibold">Path</th>
                                        <th class="px-4 py-3 text-left text-sm font-semibold">Created</th>
                                        <th v-if="isTrashPage" class="px-4 py-3 text-left text-sm font-semibold">Deleted
                                        </th>
                                        <th v-else class="px-4 py-3 text-left text-sm font-semibold">Updated</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="doc in page.props.documents.data" :key="doc.id"
                                        @dblclick.stop="openDocInfoModal(doc)"
                                        class="border-b hover:bg-gray-50 transition">
                                        <td class="px-4 py-3">
                                            <Checkbox :checked="selectedIds.includes(doc.id)"
                                                @update:checked="val => toggleRow(doc.id, val)" />
                                        </td>
                                        <td class="px-4 py-3 text-gray-900">
                                            <svg v-if="isDocStarred(doc)" xmlns="http://www.w3.org/2000/svg"
                                                viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6 text-yellow-400">
                                                <path fill-rule="evenodd"
                                                    d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.006 5.404.434c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.434 2.082-5.005Z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-800">{{ doc.user.name }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-800 font-medium">{{ doc.title }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-600">{{ truncatePath(doc.path) }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-600">
                                            {{ new Date(doc.created_at).toLocaleString() }}</td>
                                        <td v-if="isTrashPage" class="px-4 py-3 text-sm text-gray-600">
                                            {{ new Date(doc.updated_at).toLocaleString() }}</td>
                                        <td v-else class="px-4 py-3 text-sm text-gray-600">
                                            {{ new Date(doc.updated_at).toLocaleString() }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div v-if="page.props.documents.total > 10"
                            class="flex justify-between items-center mt-4 px-4 text-sm text-gray-600">
                            <p>
                                Showing
                                <span class="font-semibold">{{ page.props.documents.from }}</span>
                                to
                                <span class="font-semibold">{{ page.props.documents.to }}</span>
                                of
                                <span class="font-semibold">{{ page.props.documents.total }}</span>
                                results
                            </p>
                            <div class="flex gap-2">
                                <button v-for="link in page.props.documents.links" :key="link.label" v-html="link.label"
                                    :disabled="!link.url" @click="$inertia.get(link.url)"
                                    class="px-3 py-1 border rounded-md bg-gray-100 hover:bg-gray-200 transition"
                                    :class="{ 'bg-[#FF2D20]/20 text-[#FF2D20] border-[#FF2D20]/40': link.active, 'text-gray-400 cursor-not-allowed': !link.url }" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
