<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';

const form = useForm({
    title: '',
    author: '',
    description: '',
    published_year: '',
});

const submit = () => {
    form.post(route('books.store'));
};
</script>

<template>
    <Head title="Add Book" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Add Book</h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <form @submit.prevent="submit">
                            <div>
                                <label class="block">Title</label>
                                <input v-model="form.title" class="mt-1 block w-full" required />
                            </div>
                            <div class="mt-4">
                                <label class="block">Author</label>
                                <input v-model="form.author" class="mt-1 block w-full" required />
                            </div>
                            <div class="mt-4">
                                <label class="block">Description</label>
                                <textarea v-model="form.description" class="mt-1 block w-full"></textarea>
                            </div>
                            <div class="mt-4">
                                <label class="block">Published Year</label>
                                <input type="number" v-model="form.published_year" class="mt-1 block w-full" />
                            </div>

                            <div class="mt-4">
                                <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded">Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
