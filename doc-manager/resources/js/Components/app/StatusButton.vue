<script setup>

const emit = defineEmits(['enable', 'disable']);
const props = defineProps({
    user: Object,
})
</script>

<template>
    <button v-if="user.enabled" @click="$emit('disable', user.id)"
        class="border border-green-500 px-1 py-1 rounded bg-green-100 text-xs">
        Enabled
    </button>
    <button v-else @click="$emit('enable', user.id)" class="border border-red-500 px-1 py-1 rounded bg-red-100 text-xs">
        Disabled
    </button>
</template>
