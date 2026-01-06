<script setup>
import { useForm } from '@inertiajs/vue3';

const props = defineProps({
    project: Object
});

const form = useForm({
    metadata: {
        ...props.project.metadata,
        approval_date: props.project.metadata?.approval_date || 'Pontianak, ',
        exam_date: props.project.metadata?.exam_date || '',
        pembimbing_1: props.project.metadata?.pembimbing_1 || '',
        pembimbing_1_nip: props.project.metadata?.pembimbing_1_nip || '',
        pembimbing_2: props.project.metadata?.pembimbing_2 || '',
        pembimbing_2_nip: props.project.metadata?.pembimbing_2_nip || '',
        penguji_1: props.project.metadata?.penguji_1 || '',
        penguji_1_nip: props.project.metadata?.penguji_1_nip || '',
        penguji_2: props.project.metadata?.penguji_2 || '',
        penguji_2_nip: props.project.metadata?.penguji_2_nip || '',
        dekan: props.project.metadata?.dekan || '',
        dekan_nip: props.project.metadata?.dekan_nip || '',
    }
});

const submit = () => {
    form.put(route('projects.update', props.project.id), {
        preserveScroll: true,
    });
};
</script>

<template>
    <div class="max-w-3xl mx-auto space-y-6">
        <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-100">
            <h2 class="text-xl font-bold mb-6 text-gray-800 border-b pb-4">Halaman Pengesahan</h2>

            <form @change="submit" class="space-y-8">
                <!-- Info Sidang -->
                <div class="grid grid-cols-2 gap-6 p-4 bg-gray-50 rounded-lg">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Sidang (Teks)</label>
                        <input v-model="form.metadata.exam_date" type="text" placeholder="Contoh: 20 Juli 2022"
                            class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tempat, Tanggal Pengesahan</label>
                        <input v-model="form.metadata.approval_date" type="text" placeholder="Pontianak, 20 Juli 2022"
                            class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                </div>

                <!-- Pembimbing -->
                <div class="space-y-4">
                    <h3 class="font-bold text-gray-700">Dosen Pembimbing</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-4 p-4 border rounded-lg">
                            <p class="text-xs font-bold text-gray-400 uppercase">Pembimbing Utama</p>
                            <input v-model="form.metadata.pembimbing_1" type="text" placeholder="Nama Lengkap & Gelar"
                                class="w-full border-gray-300 rounded-lg text-sm">
                            <input v-model="form.metadata.pembimbing_1_nip" type="text" placeholder="NIP"
                                class="w-full border-gray-300 rounded-lg text-sm">
                        </div>
                        <div class="space-y-4 p-4 border rounded-lg">
                            <p class="text-xs font-bold text-gray-400 uppercase">Pembimbing Kedua</p>
                            <input v-model="form.metadata.pembimbing_2" type="text" placeholder="Nama Lengkap & Gelar"
                                class="w-full border-gray-300 rounded-lg text-sm">
                            <input v-model="form.metadata.pembimbing_2_nip" type="text" placeholder="NIP"
                                class="w-full border-gray-300 rounded-lg text-sm">
                        </div>
                    </div>
                </div>

                <!-- Penguji -->
                <div class="space-y-4">
                    <h3 class="font-bold text-gray-700">Dosen Penguji</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-4 p-4 border rounded-lg">
                            <p class="text-xs font-bold text-gray-400 uppercase">Penguji Utama</p>
                            <input v-model="form.metadata.penguji_1" type="text" placeholder="Nama Lengkap & Gelar"
                                class="w-full border-gray-300 rounded-lg text-sm">
                            <input v-model="form.metadata.penguji_1_nip" type="text" placeholder="NIP"
                                class="w-full border-gray-300 rounded-lg text-sm">
                        </div>
                        <div class="space-y-4 p-4 border rounded-lg">
                            <p class="text-xs font-bold text-gray-400 uppercase">Penguji Kedua</p>
                            <input v-model="form.metadata.penguji_2" type="text" placeholder="Nama Lengkap & Gelar"
                                class="w-full border-gray-300 rounded-lg text-sm">
                            <input v-model="form.metadata.penguji_2_nip" type="text" placeholder="NIP"
                                class="w-full border-gray-300 rounded-lg text-sm">
                        </div>
                    </div>
                </div>

                <!-- Dekan -->
                <div class="space-y-4 p-4 bg-gray-50 rounded-lg border">
                    <h3 class="font-bold text-gray-700">Dekan</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <input v-model="form.metadata.dekan" type="text" placeholder="Nama Dekan & Gelar"
                            class="w-full border-gray-300 rounded-lg text-sm">
                        <input v-model="form.metadata.dekan_nip" type="text" placeholder="NIP"
                            class="w-full border-gray-300 rounded-lg text-sm">
                    </div>
                </div>
            </form>
        </div>
    </div>
</template>
