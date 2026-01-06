<script setup>
import { computed } from 'vue';

const props = defineProps({
    numberedChapters: Array
});

const allFigures = computed(() => {
    const figures = [];
    props.numberedChapters.forEach(chapter => {
        chapter.sections.forEach(section => {
            if (section.type === 'image') {
                figures.push({
                    number: section.figureNumber,
                    caption: section.metadata?.caption || 'Tanpa keterangan',
                    id: section.id
                });
            }
        });
    });
    return figures;
});
</script>

<template>
    <div v-if="allFigures.length > 0" class="h-full">
        <h2 class="text-center font-bold uppercase mb-12 font-size-14">DAFTAR GAMBAR</h2>

        <div class="space-y-4 font-size-12">
            <div v-for="fig in allFigures" :key="fig.id" class="flex items-baseline">
                <div class="mr-2 whitespace-nowrap">Gambar {{ fig.number }}</div>
                <div class="mr-1 text-left">{{ fig.caption }}</div>
                <div class="flex-1 border-b border-dotted border-black mx-1 relative top-[-4px]"></div>
                <div class="text-xs text-gray-400"></div>
            </div>
        </div>
    </div>
</template>
