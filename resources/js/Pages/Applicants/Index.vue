<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';

const props = defineProps({
    applicants: Array,
});
</script>

<template>
    <Head title="Applicants" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Applicants</h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-4xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <template v-if="applicants.length">
                            <ul>
                                <li v-for="a in applicants" :key="a.id" class="mb-4 border-b pb-2">
                                    <div class="font-semibold">{{ a.name }} <span class="text-sm text-gray-500">• {{ a.email }}</span></div>
                                    <div class="text-sm text-gray-700">Applied to: {{ a.job.title }} at {{ a.job.company || '—' }}</div>
                                    <div class="text-sm text-gray-700 mt-1">{{ a.resume }}</div>
                                </li>
                            </ul>
                        </template>
                        <div v-else class="text-sm text-gray-600">No applicants yet.</div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
