<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    projects: Array
});

const form = useForm({
    title: ''
});

const submit = () => {
    form.post(route('projects.store'), {
        onSuccess: () => form.reset()
    });
};
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">My Projects</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- Create Project -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6 p-6">
                    <form @submit.prevent="submit" class="flex gap-4">
                        <input 
                            v-model="form.title" 
                            type="text" 
                            placeholder="New Thesis Title..." 
                            class="flex-1 border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                            required
                        >
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg transition">
                            Start Writing
                        </button>
                    </form>
                </div>

                <!-- Project List -->
                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    <Link 
                        v-for="project in projects" 
                        :key="project.id" 
                        :href="route('projects.show', project.id)"
                        class="block bg-white overflow-hidden shadow-sm sm:rounded-lg hover:shadow-md transition p-6 border border-transparent hover:border-indigo-500 cursor-pointer"
                    >
                        <h3 class="font-bold text-lg text-gray-900 mb-2">{{ project.title }}</h3>
                        <p class="text-sm text-gray-500">Last updated: {{ new Date(project.updated_at).toLocaleDateString() }}</p>
                    </Link>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
