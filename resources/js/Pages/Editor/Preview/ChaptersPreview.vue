<script setup>
defineProps({
    numberedChapters: Array
});
</script>

<template>
    <div class="space-y-10 flex flex-col items-center">
        <div v-for="(chapter, index) in numberedChapters" :key="chapter.id" :id="`chapter-${chapter.id}`"
            class="thesis-page chapter-page relative h-auto">

            <!-- Handle New Rich Text Content -->
            <div v-if="chapter.content" class="rich-text-content px-0 w-full font-size-12"
                :style="{ '--chapter-num': `'${index + 1}'` }">
                <h2 class="text-center font-bold uppercase mb-12 font-size-14">
                    BAB {{ chapter.chapterNumber }}<br>
                    {{ chapter.title }}
                </h2>
                <div v-html="chapter.content" class="tiptap-content"></div>
            </div>

            <!-- Footnote / Page Number (Starting page of each chapter) -->
            <div class="absolute bottom-12 left-0 right-0 text-center text-gray-400 font-size-12 pointer-events-none">
                {{ index + 1 }}
            </div>
        </div>
    </div>
</template>
