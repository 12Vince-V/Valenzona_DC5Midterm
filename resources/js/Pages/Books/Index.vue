<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    books: Array,
});
</script>

<template>
    <Head title="Books" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">My Books</h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <Link href="/books/create" class="text-blue-600 underline">Add New Book</Link>

                        <div class="mt-6">
                            <template v-if="books.length">
                                <ul>
                                    <li v-for="book in books" :key="book.id" class="mb-4 border-b pb-2">
                                        <h3 class="font-semibold">{{ book.title }} <span class="text-sm text-gray-500">by {{ book.author }}</span></h3>
                                        <p class="text-sm text-gray-700">{{ book.description }}</p>
                                        <div class="text-xs text-gray-500">Published: {{ book.published_year || 'N/A' }}</div>
                                    </li>
                                </ul>
                            </template>
                            <div v-else class="text-sm text-gray-600">No books yet.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
