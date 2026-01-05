<script setup>
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
// Simple debounce function to avoid lodash dependency if not present, though likely present in Laravel mix. 
// Just in case, I'll use a local timer.
let timeout = null;

const props = defineProps({
    section: Object
});

const form = useForm({
    content: props.section.content || '',
    type: props.section.type,
    image: null,
    _method: 'PUT' // For Laravel generic resource update with files
});

const onInput = () => {
    if (timeout) clearTimeout(timeout);
    timeout = setTimeout(() => {
        form.post(route('sections.update', props.section.id), {
            preserveScroll: true,
            preserveState: true,
        });
    }, 1000);
};

const onFileChange = (e) => {
    const file = e.target.files[0];
    if (!file) return;

    form.image = file;
    form.post(route('sections.update', props.section.id), {
        forceFormData: true,
        preserveScroll: true,
        preserveState: true,
        onSuccess: () => {
            form.image = null; // Reset
        }
    });
};
</script>

<template>
    <div class="relative group transition-all duration-300">
        <!-- Decoration / Line -->
        <div class="absolute -left-6 top-0 bottom-0 w-0.5 bg-gray-100 group-hover:bg-indigo-100 transition-colors"></div>

        <!-- Text Section -->
        <div v-if="section.type === 'text'">
            <label class="block mb-2 text-xs font-bold text-gray-400 uppercase tracking-widest hidden group-hover:block transition">
                Paragraph Content
            </label>
            <textarea 
                v-model="form.content"
                @input="onInput"
                placeholder="Start typing your section content here..."
                class="w-full border-0 focus:ring-0 focus:bg-gray-50/50 rounded-lg p-3 -ml-3 resize-none bg-transparent text-gray-800 leading-relaxed text-lg placeholder-gray-300 min-h-[80px] transition-colors"
                @keydown.enter.ctrl="onInput"
            ></textarea> <!-- Autosize logic could be added here -->
        </div>

        <!-- Image Section -->
        <div v-else-if="section.type === 'image'" class="relative pl-2">
            <div class="border-2 border-dashed border-gray-100 rounded-xl p-4 bg-gray-50/30 flex flex-col items-center justify-center min-h-[200px] relative hover:border-indigo-200 transition-colors group">
                
                <div v-if="section.content" class="text-center w-full">
                    <img :src="`/storage/${section.content}`" class="rounded-lg shadow-sm max-h-[500px] mx-auto object-contain mb-4 bg-white ring-1 ring-gray-900/5">
                    
                    <div class="inline-flex items-center gap-2 px-3 py-1 bg-white rounded-full border border-gray-200 shadow-sm text-sm font-semibold text-gray-700">
                        <span class="text-indigo-600">Figure {{ section.figureNumber }}</span>
                    </div>
                </div>
                
                <div v-else class="text-center py-10">
                     <div class="mx-auto w-12 h-12 text-gray-300 mb-3">
                         <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                     </div>
                     <label class="cursor-pointer">
                        <span class="text-indigo-600 font-medium hover:underline">Click to upload image</span>
                        <input type="file" @change="onFileChange" class="hidden" accept="image/*">
                    </label>
                    <p class="text-xs text-gray-400 mt-2">PNG, JPG, up to 10MB</p>
                </div>

                <!-- Swap/Edit Image Button -->
                <label v-if="section.content" class="absolute top-4 right-4 cursor-pointer bg-white p-2 rounded-full shadow-md text-gray-500 hover:text-indigo-600 hover:scale-105 transition transform opacity-0 group-hover:opacity-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                    <input type="file" @change="onFileChange" class="hidden" accept="image/*">
                </label>
            </div>
        </div>
    </div>
</template>
