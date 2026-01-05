<script setup>
import SectionList from './SectionList.vue';

defineProps({
    chapter: Object
});
</script>

<template>
    <div :id="`chapter-${chapter.id}`" class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden transition hover:shadow-md">
        <div class="bg-gray-50 border-b border-gray-100 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold text-indigo-500 uppercase tracking-widest">
                        BAB {{ chapter.chapterNumber }}
                    </span>
                    <h2 class="text-2xl font-bold text-gray-900 mt-1 font-serif">
                        {{ chapter.title }}
                    </h2>
                </div>
                <!-- Future: Delete/Edit Chapter actions -->
            </div>
        </div>
        
        <div class="p-6">
            <SectionList :chapter="chapter" :sections="chapter.sections" />
        </div>
    </div>
</template>
