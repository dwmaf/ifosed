<script setup>
import { useForm } from '@inertiajs/vue3';

const props = defineProps({
    project: Object
});

const form = useForm({
    title: props.project.title,
    metadata: {
        student_name: props.project.metadata?.student_name || '',
        student_id: props.project.metadata?.student_id || '',
        year: props.project.metadata?.year || new Date().getFullYear(),
        ...props.project.metadata // merge other fields
    }
});

const submit = () => {
    form.put(route('projects.update', props.project.id), {
        preserveScroll: true,
        preserveState: true
    });
};
</script>

<template>
    <div class="max-w-3xl mx-auto space-y-6">
        <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-100">
            <h2 class="text-xl font-bold mb-6 text-gray-800 border-b pb-4">Cover / Thesis Identity</h2>

            <form @change="submit" class="space-y-6">
                <!-- Title -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Thesis Title (Judul Skripsi)</label>
                    <textarea v-model="form.title" rows="3"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500"></textarea>
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <!-- Student Name -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Student Name</label>
                        <input v-model="form.metadata.student_name" type="text"
                            class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <!-- Student ID -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Student ID (NIM)</label>
                        <input v-model="form.metadata.student_id" type="text"
                            class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                </div>

                <div>
                    <!-- Year -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Year</label>
                        <input v-model="form.metadata.year" type="number"
                            class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                </div>
            </form>
        </div>
    </div>
</template>
