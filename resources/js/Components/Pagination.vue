<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    links: {
        type: Array,
        required: true,
    },
    meta: {
        type: Object,
        required: true,
    },
});
</script>

<template>
    <div v-if="meta.total > 0" class="mt-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">

        <!-- 🔹 Showing X to Y of Z -->
        <div class="text-sm text-gray-600 dark:text-gray-400">
            Showing 
            <span class="font-semibold text-gray-900 dark:text-gray-100">{{ meta.from }}</span>
            to 
            <span class="font-semibold text-gray-900 dark:text-gray-100">{{ meta.to }}</span>
            of 
            <span class="font-semibold text-gray-900 dark:text-gray-100">{{ meta.total }}</span>
            results
        </div>

        <!-- 🔹 Pagination Links -->
        <div v-if="links.length > 3" class="flex flex-wrap justify-center md:justify-end gap-1">
            <template v-for="(link, key) in links" :key="key">
                
                <div
                    v-if="link.url === null"
                    class="px-3 py-2 text-sm text-gray-400 border rounded-lg cursor-not-allowed bg-gray-50 dark:bg-gray-800 dark:border-gray-700"
                    v-html="link.label"
                />

                <Link
                    v-else
                    class="px-3 py-2 text-sm border rounded-lg transition-all duration-200 hover:bg-white dark:hover:bg-gray-700 focus:border-indigo-500 focus:text-indigo-500"
                    :class="{ 
                        'bg-indigo-600 text-white border-indigo-600 hover:bg-indigo-700 font-bold': link.active,
                        'dark:text-gray-300 dark:border-gray-700': !link.active 
                    }"
                    :href="link.url"
                    preserve-scroll
                >
                    <span v-html="link.label" />
                </Link>

            </template>
        </div>
    </div>
</template>
