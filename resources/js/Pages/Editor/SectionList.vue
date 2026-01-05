<script setup>
import { router } from '@inertiajs/vue3';
import SectionItem from './SectionItem.vue';

const props = defineProps({
    chapter: Object,
    sections: Array
});

const addText = () => {
    router.post(route('sections.store'), {
        chapter_id: props.chapter.id,
        type: 'text',
        content: ''
    }, { preserveScroll: true });
};

const addImage = () => {
     router.post(route('sections.store'), {
        chapter_id: props.chapter.id,
        type: 'image'
    }, { preserveScroll: true });
};
</script>

<template>
    <div class="space-y-8">
        <SectionItem 
            v-for="section in sections" 
            :key="section.id"
            :section="section"
        />

        <!-- Add Actions -->
        <div class="flex gap-4 pt-4 opacity-50 hover:opacity-100 transition duration-200">
            <button @click="addText" class="flex-1 py-4 border-2 border-dashed border-gray-300 rounded-xl text-gray-500 hover:border-indigo-500 hover:text-indigo-600 hover:bg-indigo-50 transition flex flex-col justify-center items-center gap-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                <span class="font-medium text-sm">Add Text Paragraph</span>
            </button>
            <button @click="addImage" class="flex-1 py-4 border-2 border-dashed border-gray-300 rounded-xl text-gray-500 hover:border-indigo-500 hover:text-indigo-600 hover:bg-indigo-50 transition flex flex-col justify-center items-center gap-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                <span class="font-medium text-sm">Add Image Figure</span>
            </button>
        </div>
    </div>
</template>
