<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    jobs: Array,
});
</script>

<template>
    <Head title="Jobs" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">My Job Postings</h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <Link :href="route('jobs.create')" class="text-blue-600 underline">Add New Job</Link>

                        <div class="mt-6">
                            <template v-if="jobs.length">
                                <ul>
                                    <li v-for="job in jobs" :key="job.id" class="mb-4 border-b pb-2">
                                        <h3 class="font-semibold">{{ job.title }} <span class="text-sm text-gray-500">at {{ job.company || '—' }}</span></h3>
                                        <p class="text-sm text-gray-700">{{ job.description }}</p>
                                        <div class="text-xs text-gray-500">Location: {{ job.location || 'Remote' }} — Salary: {{ job.salary || 'N/A' }}</div>
                                    </li>
                                </ul>
                            </template>
                            <div v-else class="text-sm text-gray-600">No job postings yet.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
