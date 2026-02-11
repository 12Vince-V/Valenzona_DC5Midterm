<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps({
    job: Object,
    applicants: Array,
});

const form = useForm({
    job_id: props.job.id,
    name: '',
    email: '',
    resume: '',
});

const submit = () => {
    form.post(route('applicants.store'));
};
</script>

<template>
    <Head :title="job.title" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">{{ job.title }}</h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="mb-4">
                            <div class="text-sm text-gray-600">Company: {{ job.company || '—' }} • Location: {{ job.location || 'Remote' }}</div>
                            <div class="mt-4">{{ job.description }}</div>
                            <div class="mt-2 text-xs text-gray-500">Salary: {{ job.salary || 'N/A' }}</div>
                        </div>

                        <div class="mt-6">
                            <h3 class="font-semibold">Apply for this job</h3>
                            <form @submit.prevent="submit" class="mt-3">
                                <div>
                                    <label class="block">Name</label>
                                    <input v-model="form.name" class="mt-1 block w-full" required />
                                </div>
                                <div class="mt-4">
                                    <label class="block">Email</label>
                                    <input v-model="form.email" type="email" class="mt-1 block w-full" required />
                                </div>
                                <div class="mt-4">
                                    <label class="block">Resume / Notes</label>
                                    <textarea v-model="form.resume" class="mt-1 block w-full"></textarea>
                                </div>

                                <div class="mt-4">
                                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded">Apply</button>
                                </div>
                            </form>
                        </div>

                        <div class="mt-8">
                            <h3 class="font-semibold">Applicants</h3>
                            <div class="mt-3">
                                <template v-if="applicants.length">
                                    <ul>
                                        <li v-for="app in applicants" :key="app.id" class="mb-3 border-b pb-2">
                                            <div class="font-medium">{{ app.name }} • <span class="text-xs text-gray-500">{{ app.email }}</span></div>
                                            <div class="text-sm text-gray-700">{{ app.resume }}</div>
                                            <div class="text-xs text-gray-500">Status: {{ app.status }}</div>
                                        </li>
                                    </ul>
                                </template>
                                <div v-else class="text-sm text-gray-600">No applicants yet.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
