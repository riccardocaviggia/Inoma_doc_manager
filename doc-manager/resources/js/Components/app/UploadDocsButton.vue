<script setup>
import UploadDocModal from './UploadDocModal.vue';
import { ref } from 'vue';

const showDocModal = ref(false);
const openDocModal = () => { showDocModal.value = true; };
const closeDocModal = () => { showDocModal.value = false; };
</script>

<template>
    <div>
        <button @click="openDocModal"
            class="flex items-center gap-2 text-sm font-bold tracking-wider text-gray-900 bg-green-500 hover:shadow-md hover:text-white px-3 py-2 rounded-md">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor" class="size-5 mb-1">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M9 8.25H7.5a2.25 2.25 0 0 0-2.25 2.25v9a2.25 2.25 0 0 0 2.25 2.25h9a2.25 2.25 0 0 0 2.25-2.25v-9a2.25 2.25 0 0 0-2.25-2.25H15m0-3-3-3m0 0-3 3m3-3V15" />
            </svg>
            UPLOAD DOCUMENT
        </button>
        <UploadDocModal :show="showDocModal" @close="closeDocModal" />
    </div>
</template>
