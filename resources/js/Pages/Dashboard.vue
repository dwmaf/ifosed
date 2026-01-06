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

const confirmDelete = (project) => {
    if (confirm(`Apakah Anda yakin ingin menghapus proyek "${project.title}"?`)) {
        form.delete(route('projects.destroy', project.id));
    }
};
</script>

<template>

    <Head title="Dashboard"></Head>
    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">My Projects</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- Create Project -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6 p-6">
                    <form @submit.prevent="submit" class="flex gap-4">
                        <input v-model="form.title" type="text" placeholder="New Thesis Title..."
                            class="flex-1 border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                            required>
                        <button type="submit"
                            class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg transition">
                            Start Writing
                        </button>
                    </form>
                </div>

                <!-- Project List -->
                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    <div v-for="project in projects" :key="project.id"
                        class="group relative bg-white overflow-hidden shadow-sm sm:rounded-lg hover:shadow-md transition p-6 border border-transparent hover:border-indigo-500">
                        <Link :href="route('projects.show', project.id)" class="block">
                            <h3
                                class="font-bold text-lg text-gray-900 mb-2 group-hover:text-indigo-600 transition-colors">
                                {{ project.title }}
                            </h3>
                            <p class="text-sm text-gray-500">Last updated: {{ new
                                Date(project.updated_at).toLocaleDateString() }}
                            </p>
                        </Link>

                        <!-- Delete Button -->
                        <button @click.stop="confirmDelete(project)"
                            class="absolute top-4 right-4 p-2 text-gray-400 hover:text-red-600 opacity-0 group-hover:opacity-100 transition-all rounded-full hover:bg-red-50"
                            title="Delete Project">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
