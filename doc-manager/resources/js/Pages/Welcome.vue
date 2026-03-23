<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { ref } from 'vue';
import LoginModal from '@/Components/LoginModal.vue';
import RegisterModal from '@/Components/RegisterModal.vue';

const props = defineProps({
    canLogin: Boolean,
    canRegister: Boolean,
    laravelVersion: String,
    phpVersion: String,
    errors: Object,
});

const showLogin = ref(false);
const openLogin = () => (showLogin.value = true);
const closeLogin = () => (showLogin.value = false);

const showRegister = ref(false);
const openRegister = () => (showRegister.value = true);
const closeRegister = () => (showRegister.value = false);
</script>

<template>
    <Head title="Welcome" />

    <div class="relative min-h-screen bg-gray-50 text-gray-800 dark:bg-zinc-950 dark:text-gray-200 overflow-hidden">
        <!-- Background -->
        <img
            class="absolute inset-0 w-full h-full object-cover object-center opacity-30 dark:opacity-20"
            src="/img/pexels-jplenio-1996035 (1).jpg"
            alt="Background"
        />
        <div class="absolute inset-0 bg-gradient-to-b from-white/70 to-white/90 dark:from-black/60 dark:to-black/90"></div>

        <div class="relative z-10 flex flex-col items-center justify-center min-h-screen px-6 lg:px-10">
            <!-- Header -->
            <header class="w-full flex justify-between items-center py-6">
                <p class="text-3xl font-semibold text-black dark:text-white">
                    Inoma <span class="text-[#FF2D20]">Docs</span>
                </p>

                <nav v-if="canLogin" class="flex items-center gap-4">
                    <Link
                        v-if="$page.props.auth.user"
                        href="/dashboard"
                        class="rounded-md px-4 py-2 font-medium text-black hover:text-[#FF2D20] dark:text-white dark:hover:text-[#FF2D20] transition"
                    >
                        Dashboard
                    </Link>
                    <template v-else>
                        <button
                            @click="openLogin"
                            class="rounded-md px-4 py-2 font-medium text-black hover:text-[#FF2D20] dark:text-white dark:hover:text-[#FF2D20] transition"
                        >
                            Log in
                        </button>
                        <LoginModal :show="showLogin" @close="closeLogin" />

                        <button
                            @click="openRegister"
                            class="rounded-md px-4 py-2 font-medium text-black hover:text-[#FF2D20] dark:text-white dark:hover:text-[#FF2D20] transition"
                        >
                            Register
                        </button>
                        <RegisterModal :show="showRegister" @close="closeRegister" />
                    </template>
                </nav>
            </header>

            <!-- Hero -->
            <section class="text-center max-w-3xl mt-16">
                <h1 class="text-5xl font-bold text-black dark:text-white mb-6 leading-tight">
                    Organize, Manage & Share Your Documents with <span class="text-[#FF2D20]">Simplicity</span>
                </h1>
                <p class="text-lg text-gray-700 dark:text-gray-300 mb-10">
                    Inoma Document Manager simplifies document handling for agencies and companies.
                    Secure, intuitive, and accessible from anywhere.
                </p>

                <div class="flex justify-center gap-4">
                    <button
                        @click="openLogin"
                        class="bg-[#FF2D20] text-white px-6 py-3 rounded-lg text-lg font-semibold shadow-md hover:bg-[#e0261d] transition"
                    >
                        Log in
                    </button>
                    <button
                        @click="openRegister"
                        class="bg-transparent border border-[#FF2D20] text-[#FF2D20] px-6 py-3 rounded-lg text-lg font-semibold hover:bg-[#FF2D20] hover:text-white transition"
                    >
                        Register
                    </button>
                </div>
            </section>

            <!-- Features -->
            <main class="mt-24 grid gap-8 lg:grid-cols-3 max-w-6xl">
                <!-- Card 1 -->
                <div
                    class="group bg-white/80 dark:bg-zinc-900 rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 ring-1 ring-gray-200/50 dark:ring-zinc-700 hover:-translate-y-1"
                >
                    <div class="flex items-center gap-4 mb-4">
                        <div class="flex items-center justify-center w-14 h-14 bg-[#FF2D20]/10 rounded-full">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="w-8 h-8 text-[#FF2D20]">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25Z" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-semibold text-black dark:text-white">
                            Document Management
                        </h3>
                    </div>
                    <p class="text-gray-600 dark:text-gray-400">
                        Upload, manage, and share your files in a secure and organized environment.
                        Keep all your documents in one place.
                    </p>
                </div>

                <!-- Card 2 -->
                <div
                    class="group bg-white/80 dark:bg-zinc-900 rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 ring-1 ring-gray-200/50 dark:ring-zinc-700 hover:-translate-y-1"
                >
                    <div class="flex items-center gap-4 mb-4">
                        <div class="flex items-center justify-center w-14 h-14 bg-[#FF2D20]/10 rounded-full">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="w-7 h-7 text-[#FF2D20]">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 0 1-.825-.242m9.345-8.334a2.126 2.126 0 0 0-.476-.095 48.64 48.64 0 0 0-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0 0 11.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-semibold text-black dark:text-white">
                            Live Support
                        </h3>
                    </div>
                    <p class="text-gray-600 dark:text-gray-400">
                        Get real-time help whenever you need it.
                        Our support team is here to assist you every step of the way.
                    </p>
                </div>

                <!-- Card 3 -->
                <div
                    class="group bg-white/80 dark:bg-zinc-900 rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 ring-1 ring-gray-200/50 dark:ring-zinc-700 hover:-translate-y-1"
                >
                    <div class="flex items-center gap-4 mb-4">
                        <div class="flex items-center justify-center w-14 h-14 bg-[#FF2D20]/10 rounded-full">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="w-7 h-7 text-[#FF2D20]">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M14.25 9.75v-4.5m0 4.5h4.5m-4.5 0 6-6m-3 18c-8.284 0-15-6.716-15-15V4.5A2.25 2.25 0 0 1 4.5 2.25h1.372c.516 0 .966.351 1.091.852l1.106 4.423c.11.44-.054.902-.417 1.173l-1.293.97a1.062 1.062 0 0 0-.38 1.21 12.035 12.035 0 0 0 7.143 7.143c.441.162.928-.004 1.21-.38l.97-1.293a1.125 1.125 0 0 1 1.173-.417l4.423 1.106c.5.125.852.575.852 1.091V19.5a2.25 2.25 0 0 1-2.25 2.25h-2.25Z" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-semibold text-black dark:text-white">
                            Contact Us
                        </h3>
                    </div>
                    <p class="text-gray-600 dark:text-gray-400">
                        Have a question or a proposal?
                        Our team is ready to listen and support you with tailored solutions.
                    </p>
                </div>
            </main>

            <!-- Footer -->
            <footer class="mt-24 pb-10 text-sm text-gray-600 dark:text-gray-500">
                Laravel v{{ laravelVersion }} (PHP v{{ phpVersion }}) — Inoma Document Manager © 2025
            </footer>
        </div>
    </div>
</template>
