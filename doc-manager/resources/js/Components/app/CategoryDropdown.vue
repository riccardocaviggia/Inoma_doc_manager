<script setup>
import { usePage } from '@inertiajs/vue3';
import { defineProps, defineEmits, computed } from 'vue';

const page = usePage();
const categories = computed(() => page.props.categories || []);

const props = defineProps({
    modelValue: [String, Number],
    placeholder: {
        type: String,
        default: 'Select a category',
    },
});

const emit = defineEmits(['update:modelValue']);

function onChange(event) {
    let value = event.target.value;
    emit('update:modelValue', value);
}
</script>

<template>
    <select
        :value="modelValue"
        @change="onChange"
        class="block w-full mt-1 rounded-md border-gray-300 shadow-sm focus:border-gray-500 focus:ring focus:ring-gray-200 focus:ring-opacity-50 text-black"
    >
            <option disabled value="">
                {{ placeholder }}
            </option>
        <option v-for="cat in categories" :key="cat.value" :value="cat.value">
            {{ cat.name }}
        </option>
    </select>
</template>
