<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import axios from 'axios';
import debounce from 'lodash/debounce';

const form = useForm({
    id: null,
    title: '',
    company: '',
    location: '',
    description: '',
    salary: '',
});

const saving = ref(false);

const doAutosave = debounce(async () => {
    try {
        saving.value = true;
        const payload = {
            id: form.id,
            title: form.title,
            company: form.company,
            location: form.location,
            description: form.description,
            salary: form.salary,
        };

        const res = await axios.post(route('jobs.autosave'), payload);
        if (res?.data?.job) {
            form.id = res.data.job.id;
        }
    } finally {
        saving.value = false;
    }
}, 1000);

watch(
    () => [form.title, form.company, form.location, form.description, form.salary],
    () => {
        // Trigger autosave when user types
        doAutosave();
    },
    { deep: true },
);

const submit = () => {
    // fallback full submit
    if (form.id) {
        // update via autosave route
        axios.post(route('jobs.autosave'), { ...form });
    } else {
        form.post(route('jobs.store'));
    }
};
</script>

<template>
    <Head title="Add Job" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Add Job Posting</h2>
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
                                <label class="block">Company</label>
                                <input v-model="form.company" class="mt-1 block w-full" />
                            </div>
                            <div class="mt-4">
                                <label class="block">Location</label>
                                <input v-model="form.location" class="mt-1 block w-full" />
                            </div>
                            <div class="mt-4">
                                <label class="block">Description</label>
                                <textarea v-model="form.description" class="mt-1 block w-full"></textarea>
                            </div>
                            <div class="mt-4">
                                <label class="block">Salary</label>
                                <input v-model="form.salary" class="mt-1 block w-full" />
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
