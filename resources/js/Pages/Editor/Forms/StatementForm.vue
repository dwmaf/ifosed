<script setup>
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    project: Object
});

const form = useForm({
    _method: 'put',
    metadata: {
        ...props.project.metadata,
        statement_date: props.project.metadata?.statement_date || 'Pontianak, ',
    },
    signature_file: null
});

const imagePreview = ref(props.project.metadata?.signature_path ? `/storage/${props.project.metadata.signature_path}` : null);

const onFileChange = (e) => {
    const file = e.target.files[0];
    if (file) {
        form.signature_file = file;
        imagePreview.value = URL.createObjectURL(file);
        submit();
    }
};

const submit = () => {
    // We use POST with _method PUT to support file uploads in Laravel
    form.post(route('projects.update', props.project.id), {
        preserveScroll: true,
        onSuccess: () => {
            // imagePreview.value will be updated by props if re-rendered
        }
    });
};
</script>

<template>
    <div class="max-w-3xl mx-auto space-y-6">
        <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-100">
            <h2 class="text-xl font-bold mb-6 text-gray-800 border-b pb-4">Halaman Pernyataan</h2>

            <div class="mb-8 p-4 bg-amber-50 rounded-lg text-sm text-amber-800 border border-amber-100">
                <p class="font-bold mb-1">Preview Teks Pernyataan:</p>
                <div class="italic text-xs space-y-2 opacity-75">
                    <p>Nama: {{ project.metadata?.student_name }}</p>
                    <p>NIM: {{ project.metadata?.student_id }}</p>
                    <p>Menyatakan bahwa dalam SKRIPSI yang berjudul "{{ project.title }}" tidak terdapat karya...</p>
                </div>
            </div>

            <form @submit.prevent="submit" class="space-y-6">
                <!-- Date/Location -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tempat, Tanggal TTD (Contoh: Pontianak,
                        20 Mei 2022)</label>
                    <input v-model="form.metadata.statement_date" type="text" @blur="submit"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                <!-- Signature Upload -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Unggah Tanda tangan (PNG Transparan
                        disarankan)</label>

                    <div class="flex items-start gap-4">
                        <div v-if="imagePreview" class="relative group">
                            <img :src="imagePreview" class="h-24 w-auto border rounded bg-gray-50 p-2 object-contain">
                            <div
                                class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 flex items-center justify-center transition rounded">
                                <label class="text-white text-xs cursor-pointer font-medium underline">Ganti</label>
                            </div>
                        </div>

                        <label v-else
                            class="h-24 w-40 border-2 border-dashed border-gray-300 rounded-lg flex flex-col items-center justify-center cursor-pointer hover:border-indigo-400 hover:bg-indigo-50 transition">
                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path d="M12 4v16m8-8H4" stroke-width="2" stroke-linecap="round" />
                            </svg>
                            <span class="text-xs text-gray-500 mt-2">Upload TTD</span>
                            <input type="file" @change="onFileChange" class="hidden" accept="image/*">
                        </label>

                        <input v-if="imagePreview" type="file" @change="onFileChange" class="hidden" id="change-sig">
                        <label v-if="imagePreview" for="change-sig"
                            class="mt-2 text-indigo-600 text-sm font-medium cursor-pointer hover:underline">Ganti
                            Gambar</label>
                    </div>
                </div>

                <div class="pt-4 flex justify-end">
                    <button type="submit" :disabled="form.processing"
                        class="px-6 py-2 bg-indigo-600 text-white rounded-lg font-medium hover:bg-indigo-700 disabled:opacity-50">
                        {{ form.processing ? 'Menyimpan...' : 'Simpan Perubahan' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>
