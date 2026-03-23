<script setup>
import Navigation from '@/Components/app/Navigation.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const page = usePage();
const isAdmin = computed(() => {
    const roles = page.props.auth?.user?.roles;
    return Array.isArray(roles) && roles.some(role => role.name === 'admin');
});
const props = defineProps({
    totalDocuments: Number,
    userDocuments: Number,
    totalUsers: Number,
    lastUploaded: String,
    lastModified: String,
});
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-2xl font-semibold leading-tight text-gray-800">
                    Dashboard
                </h2>
                <p class="text-sm text-gray-500">
                    Welcome back,
                    <span class="font-medium text-gray-700">
                        {{ isAdmin ? 'Administrator' : 'User' }}
                    </span>
                </p>
            </div>
        </template>

        <div class="bg-gray-100 py-10 min-h-screen">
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
                                Quick summary of your account activity.
                            </p>
                        </div>

                        <!-- Stats cards -->
                        <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3 mb-12">
                            <div
                                class="rounded-xl bg-white border border-gray-200 p-6 shadow-sm hover:shadow-md transition"
                            >
                                <div class="flex items-center justify-between">
                                    <div v-if="props.is_administrator">
                                        <h4 class="text-gray-500 text-sm uppercase tracking-wide">
                                            Documents
                                        </h4>
                                        <p class="text-3xl font-semibold text-gray-800 mt-2">
                                            {{props.totalDocuments}}
                                        </p>
                                    </div>
                                    <div v-else>
                                        <h4 class="text-gray-500 text-sm uppercase tracking-wide">
                                            Your Documents
                                        </h4>
                                        <p class="text-3xl font-semibold text-gray-800 mt-2">
                                            {{ props.userDocuments }}
                                        </p>

                                    </div>
                                    <div class="bg-[#FF2D20]/10 p-4 rounded-full">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                            viewBox="0 0 24 24" stroke-width="1.5"
                                            stroke="currentColor"
                                            class="w-7 h-7 text-[#FF2D20]">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M9 12h6m-6 3h6m-9 3h12a2.25 2.25 0 0 0 2.25-2.25V6A2.25 2.25 0 0 0 18 3.75H6A2.25 2.25 0 0 0 3.75 6v9A2.25 2.25 0 0 0 6 17.25Z" />
                                        </svg>
                                    </div>
                                </div>
                            </div>

                            <div
                                class="rounded-xl bg-white border border-gray-200 p-6 shadow-sm hover:shadow-md transition"
                            >
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h4 class="text-gray-500 text-sm uppercase tracking-wide">
                                            Users
                                        </h4>
                                        <p class="text-3xl font-semibold text-gray-800 mt-2">
                                            {{ props.totalUsers }}
                                        </p>
                                    </div>
                                    <div class="bg-[#FF2D20]/10 p-4 rounded-full">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                            viewBox="0 0 24 24" stroke-width="1.5"
                                            stroke="currentColor"
                                            class="w-7 h-7 text-[#FF2D20]">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M15 19.128a9.003 9.003 0 0 0 6.657-8.128A9.003 9.003 0 0 0 3 10.999a9.003 9.003 0 0 0 12 8.129Zm-3-8.128a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" />
                                        </svg>
                                    </div>
                                </div>
                            </div>

                            <div
                                class="rounded-xl bg-white border border-gray-200 p-6 shadow-sm hover:shadow-md transition"
                            >
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h4 class="text-gray-500 text-sm uppercase tracking-wide">
                                            Storage Used
                                        </h4>
                                        <p class="text-3xl font-semibold text-gray-800 mt-2">
                                            2.8 GB
                                        </p>
                                    </div>
                                    <div class="bg-[#FF2D20]/10 p-4 rounded-full">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                            viewBox="0 0 24 24" stroke-width="1.5"
                                            stroke="currentColor"
                                            class="w-7 h-7 text-[#FF2D20]">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M3 12.75V9.75m0 3V9.75M3 9.75V6.75A2.25 2.25 0 0 1 5.25 4.5h13.5A2.25 2.25 0 0 1 21 6.75v3" />
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Recent Activity -->
                        <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm">
                            <h4 class="text-lg font-semibold text-gray-800 mb-4">
                                Recent Activity
                            </h4>
                            <ul class="space-y-3 text-sm text-gray-700">
                                <li>📄 You uploaded <span class="font-medium">"{{ props.lastUploaded.title }}".</span></li>
                                <li>⚙️ Document <span class="font-medium">“{{ props.lastModified.title }}”</span> updated.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
