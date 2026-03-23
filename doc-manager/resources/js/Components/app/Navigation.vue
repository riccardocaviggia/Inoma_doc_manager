<script setup>
import { usePage } from '@inertiajs/vue3';
import NavLink from '../NavLink.vue';

const props = defineProps({
    section: {
        type: String,
        default: 'dashboard',
    },
});

const $page = usePage();

function isAdmin() {
    const user = $page.props.auth && $page.props.auth.user ? $page.props.auth.user : null;
    if (!user || !Array.isArray(user.roles)) return false;
    return user.roles.some(role => role.name === 'admin');
}
</script>

<template>
    <div
        v-if="props.section === 'documents'"
        class="w-56 bg-white shadow-md rounded-xl border border-gray-200"
    >
        <div class="p-5">
            <h3 class="text-sm font-semibold text-gray-500 uppercase mb-4 tracking-wide">
                Documents
            </h3>

            <div class="flex flex-col gap-2">
                <template v-if="isAdmin()">
                    <NavLink
                        :href="route('myDocuments.show')"
                        :active="$page.props.route_name === 'myDocuments.show'"
                        class="block px-4 py-2 rounded-md hover:bg-gray-100 transition text-gray-700 font-medium"
                    >
                        My Documents
                    </NavLink>

                    <NavLink
                        :href="route('documents.shared')"
                        :active="$page.props.route_name === 'documents.shared'"
                        class="block px-4 py-2 rounded-md hover:bg-gray-100 transition text-gray-700 font-medium"
                    >
                        Shared
                    </NavLink>

                    <NavLink
                        :href="route('documents.starred')"
                        :active="$page.props.route_name === 'documents.starred'"
                        class="block px-4 py-2 rounded-md hover:bg-gray-100 transition text-gray-700 font-medium"
                    >
                        Starred
                    </NavLink>

                    <NavLink
                        :href="route('documents.trash')"
                        :active="$page.props.route_name === 'documents.trash'"
                        class="block px-4 py-2 rounded-md hover:bg-gray-100 transition text-gray-700 font-medium"
                    >
                        Trash
                    </NavLink>
                </template>

                <template v-else>
                    <NavLink
                        :href="route('documents.shared')"
                        :active="$page.props.route_name === 'documents.shared'"
                        class="block px-4 py-2 rounded-md hover:bg-gray-100 transition text-gray-700 font-medium"
                    >
                        Shared
                    </NavLink>

                    <NavLink
                        :href="route('documents.starred')"
                        :active="$page.props.route_name === 'documents.starred'"
                        class="block px-4 py-2 rounded-md hover:bg-gray-100 transition text-gray-700 font-medium"
                    >
                        Starred
                    </NavLink>

                    <NavLink
                        :href="route('documents.trash')"
                        :active="$page.props.route_name === 'documents.trash'"
                        class="block px-4 py-2 rounded-md hover:bg-gray-100 transition text-gray-700 font-medium"
                    >
                        Trash
                    </NavLink>
                </template>
            </div>
        </div>
    </div>
</template>
