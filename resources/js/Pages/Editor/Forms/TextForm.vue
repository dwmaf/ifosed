<script setup>
import { ref, onMounted, nextTick, watch } from 'vue';
import { useForm } from '@inertiajs/vue3';

const props = defineProps({
    project: Object,
    type: String, // 'abstract_id', 'abstract_en', 'preface', 'dedication'
    title: String
});

const textarea = ref(null);

const form = useForm({
    metadata: {
        ...props.project.metadata,
        [props.type]: props.project.metadata?.[props.type] || '',
        preface_date: props.project.metadata?.preface_date || 'Pontianak, '
    }
});

const autoResize = () => {
    nextTick(() => {
        if (textarea.value) {
            textarea.value.style.height = 'auto';
            textarea.value.style.height = textarea.value.scrollHeight + 'px';
        }
    });
};

const submit = () => {
    autoResize();
    form.put(route('projects.update', props.project.id), {
        preserveScroll: true,
        onSuccess: () => {
            console.log('Saved successfully');
        }
    });
};

// Sync form when project data updates or section changes
watch(() => props.project.metadata, (newMeta) => {
    if (newMeta) {
        // Only update if not currently editing to avoid jumping cursor
        if (!form.processing) {
            form.metadata = { ...form.metadata, ...newMeta };
        }
    }
}, { deep: true });

watch(() => props.type, () => {
    autoResize();
});

onMounted(() => {
    autoResize();
});
</script>

<template>
    <div class="max-w-4xl mx-auto py-12 px-4">
        <div class="bg-white p-8 rounded-xl shadow-sm border border-gray-100 flex flex-col relative group">
            <!-- Save Status Indicator -->
            <div class="absolute top-4 right-8 flex items-center gap-2">
                <span v-if="form.processing"
                    class="text-xs text-indigo-500 animate-pulse font-medium">Menyimpan...</span>
                <span v-else-if="form.recentlySuccessful" class="text-xs text-green-500 font-medium">Tersimpan</span>

                <button @click="submit" :disabled="form.processing"
                    class="ml-4 bg-gray-50 hover:bg-indigo-50 text-gray-400 hover:text-indigo-600 p-2 rounded-lg transition-colors border border-transparent hover:border-indigo-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                    </svg>
                </button>
            </div>

            <h2 class="text-xl font-bold mb-6 text-gray-800 border-b pb-4">{{ title }}</h2>

            <textarea ref="textarea" v-model="form.metadata[type]" @blur="submit"
                class="w-full border-0 focus:ring-0 text-lg leading-relaxed resize-none p-0 min-h-[300px]"
                placeholder="Mulai mengetik di sini..."></textarea>

            <div v-if="type === 'preface'" class="mt-8 pt-6 border-t border-gray-100 grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Tempat, Tanggal Kata
                        Pengantar</label>
                    <input v-model="form.metadata.preface_date" type="text" @input="submit"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                </div>
            </div>
        </div>
    </div>
</template>
