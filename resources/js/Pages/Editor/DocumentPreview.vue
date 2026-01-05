<script setup>
defineProps({
    project: Object,
    numberedChapters: Array
});

const scrollToId = (id) => {
    document.getElementById(id)?.scrollIntoView({ behavior: 'smooth' });
};
</script>

<template>
    <div class="bg-gray-100 p-8 min-h-screen">
        <div class="max-w-[21cm] mx-auto bg-white shadow-lg min-h-[29.7cm] p-[2.54cm] font-serif text-black leading-relaxed">
            <!-- Cover / Title -->
            <div class="text-center mb-24 pt-12">
                <h1 class="font-bold text-2xl uppercase mb-4">{{ project.title }}</h1>
                <p class="text-lg">THESIS PROJECT</p>
                <div class="mt-24">
                    <p>Created by:</p>
                    <p class="font-bold">{{ project.user_id ? 'Author Info Here' : 'Student Name' }}</p>
                </div>
            </div>

            <div class="page-break"></div>

            <!-- Table of Contents -->
            <div class="mb-12">
                <h2 class="text-center font-bold uppercase mb-6">DAFTAR ISI</h2>
                
                <div class="space-y-2">
                    <div v-for="chapter in numberedChapters" :key="chapter.id" class="flex items-baseline">
                        <div class="font-bold whitespace-nowrap mr-2">BAB {{ chapter.chapterNumber }}</div>
                        <div class="font-bold mr-1">{{ chapter.title }}</div>
                        <div class="flex-1 border-b border-dotted border-black mx-1 relative top-[-4px]"></div>
                        <!-- Page numbers would require real PDF rendering engine to know, standard web preview just links or simpler -->
                        <div class="text-xs text-gray-400 select-none">[Link]</div> 
                    </div>
                </div>
            </div>

            <div class="page-break"></div>

            <!-- Content -->
            <div v-for="chapter in numberedChapters" :key="chapter.id" class="mb-8">
                <h2 class="text-center font-bold uppercase mb-6 text-xl">
                    BAB {{ chapter.chapterNumber }}<br>
                    {{ chapter.title }}
                </h2>

                <div v-for="section in chapter.sections" :key="section.id" class="mb-4 text-justify">
                    <div v-if="section.type === 'text'" class="whitespace-pre-wrap indent-8">
                        {{ section.content }}
                    </div>
                    
                    <div v-else-if="section.type === 'image'" class="my-6 text-center">
                        <img v-if="section.content" :src="`/storage/${section.content}`" class="max-w-[80%] max-h-[10cm] mx-auto object-contain mb-2">
                        <p class="font-bold text-sm">Figure {{ section.figureNumber }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
@media print {
    .page-break {
        page-break-before: always;
    }
}
</style>
