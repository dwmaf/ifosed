<script setup>
defineProps({
    project: Object,
    numberedChapters: Array
});
</script>

<template>
    <div class="h-full">
        <h2 class="text-center font-bold uppercase mb-6 font-size-14">DAFTAR ISI</h2>

        <div class="space-y-2 font-size-12">
            <div class="flex items-baseline">
                <div class="font-bold mr-1">HALAMAN SAMPUL</div>
                <div class="flex-1 border-b border-dotted border-black mx-1 relative top-[-4px]"></div>
                <div class="text-xs text-gray-400">i</div>
            </div>
            <div v-if="project.metadata?.dedication" class="flex items-baseline">
                <div class="font-bold mr-1 text-left uppercase">HALAMAN PERSEMBAHAN</div>
                <div class="flex-1 border-b border-dotted border-black mx-1 relative top-[-4px]"></div>
                <div class="text-xs text-gray-400">ii</div>
            </div>
            <div v-if="project.metadata?.preface" class="flex items-baseline">
                <div class="font-bold mr-1 text-left uppercase">KATA PENGANTAR</div>
                <div class="flex-1 border-b border-dotted border-black mx-1 relative top-[-4px]"></div>
                <div class="text-xs text-gray-400">iii</div>
            </div>

            <div v-if="numberedChapters.some(c => c.sections.some(s => s.type === 'image'))"
                class="flex items-baseline">
                <div class="font-bold mr-1 text-left uppercase">DAFTAR GAMBAR</div>
                <div class="flex-1 border-b border-dotted border-black mx-1 relative top-[-4px]"></div>
                <div class="text-xs text-gray-400">iv</div>
            </div>

            <div v-for="chapter in numberedChapters" :key="chapter.id" class="mt-4">
                <div class="flex items-baseline">
                    <div class="font-bold whitespace-nowrap mr-2">BAB {{ chapter.chapterNumber }}</div>
                    <div class="font-bold mr-1 text-left uppercase">{{ chapter.title }}</div>
                    <div class="flex-1 border-b border-dotted border-black mx-1 relative top-[-4px]"></div>
                    <div class="text-xs text-gray-400"></div>
                </div>

                <!-- Sub-sections in TOC -->
                <template v-for="section in chapter.sections" :key="section.id">
                    <!-- Heading 2 -->
                    <div v-if="section.type === 'h2'" class="flex items-baseline ml-8 mt-1">
                        <div class="mr-1">{{ section.headingNumber }} {{ section.content }}</div>
                        <div class="flex-1 border-b border-dotted border-black mx-1 relative top-[-4px]"></div>
                        <div class="text-xs text-gray-400"></div>
                    </div>
                    <!-- Heading 3 -->
                    <div v-else-if="section.type === 'h3'"
                        class="flex items-baseline ml-16 mt-1 scale-95 origin-left text-gray-700">
                        <div class="mr-1">{{ section.headingNumber }} {{ section.content }}</div>
                        <div class="flex-1 border-b border-dotted border-black mx-1 relative top-[-4px]"></div>
                        <div class="text-xs text-gray-400"></div>
                    </div>
                    <!-- Heading 4 -->
                    <div v-else-if="section.type === 'h4'"
                        class="flex items-baseline ml-24 mt-1 scale-90 origin-left text-gray-500 italic">
                        <div class="mr-1">{{ section.headingNumber }} {{ section.content }}</div>
                        <div class="flex-1 border-b border-dotted border-black mx-1 relative top-[-4px]"></div>
                        <div class="text-xs text-gray-400"></div>
                    </div>
                </template>
            </div>
        </div>
    </div>
</template>
