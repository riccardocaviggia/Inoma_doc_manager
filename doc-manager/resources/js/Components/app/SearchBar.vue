<script setup>
import { router } from '@inertiajs/vue3';
import TextInput from '@/Components/TextInput.vue';
import { onMounted, ref, watch, defineProps, defineEmits } from 'vue';


const props = defineProps({
    showSearch: {
        type: Boolean,
        default: false
    }
});

const emit = defineEmits(['update:show-search']);
const search = ref('');

// Always keep search as a string
watch(search, (val) => {
    if (val === null) search.value = '';
});
const showSearch = ref(props.showSearch);

watch(() => props.showSearch, (val) => {
    showSearch.value = val;
});

let params = ''

function onSearch() {

    params.set('search', search.value);
    router.get(window.location.pathname + '?' + params.toString())
}

onMounted(() => {
    params = new URLSearchParams(window.location.search)
    const val = params.get('search');
    search.value = val === null ? '' : val;
})

</script>

<template>
    <div>
        <form v-if="showSearch" class="flex items-center w-[240px] h-[40px] bg-white shadow rounded transition-all" @submit.prevent="onSearch">
            <TextInput type="text"
                       class="block w-full mr-2"
                       v-model="search"
                       :autocomplete="'off'"
                       placeholder="Search"
            />

        </form>
    </div>

</template>
