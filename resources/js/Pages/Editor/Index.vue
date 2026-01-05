<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router, Link } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import ChapterList from './ChapterList.vue';
import DocumentPreview from './DocumentPreview.vue';

const props = defineProps({
    project: Object
});

const isSidebarOpen = ref(true);
const isPreview = ref(false);

const print = () => window.print();

// Auto-magic numbering logic
const numberedChapters = computed(() => {
    if (!props.project.chapters) return [];
    
    return props.project.chapters.map((chapter, cIndex) => {
        let imageCounter = 0;
        
        // We only care about Image numbering per the request: "1.x"
        // But we can also number sections if needed.
        // For now, let's just create the "context" for children.
        
        const sections = (chapter.sections || []).map((section) => {
            let figureNumber = null;
            if (section.type === 'image') {
                imageCounter++;
                figureNumber = `${cIndex + 1}.${imageCounter}`;
            }
            return { 
                ...section, 
                figureNumber 
            };
        });
        
        return {
            ...chapter,
            chapterNumber: cIndex + 1, // 1-based index
            sections
        };
    });
});

const addChapter = () => {
    const title = prompt("New Chapter Title (e.g. Pendahuluan):");
    if (title) {
        router.post(route('chapters.store'), {
            project_id: props.project.id,
            title: title
        });
    }
};
</script>

<template>
    <Head :title="project.title" />

    <div class="h-screen flex overflow-hidden bg-gray-100">
        <!-- Sidebar Navigation -->
        <aside 
            v-show="!isPreview"
            :class="isSidebarOpen ? 'w-72' : 'w-0'"
            class="bg-white border-r border-gray-200 transition-all duration-300 flex flex-col"
        >
            <div class="p-4 border-b border-gray-100 flex justify-between items-center">
                <Link :href="route('dashboard')" class="text-xs font-bold text-gray-400 hover:text-indigo-500 uppercase tracking-widest">
                    &larr; Projects
                </Link>
            </div>
            <div class="p-4 bg-gray-50 border-b border-gray-100">
                <h1 class="font-bold text-gray-800 line-clamp-2" :title="project.title">
                    {{ project.title }}
                </h1>
            </div>
            
            <nav class="flex-1 overflow-y-auto p-4 space-y-4">
                <div v-for="chapter in numberedChapters" :key="chapter.id">
                    <a :href="`#chapter-${chapter.id}`" class="block font-medium text-gray-700 hover:text-indigo-600 mb-2">
                        BAB {{ chapter.chapterNumber }}: {{ chapter.title }}
                    </a>
                    <ul class="ml-4 space-y-1">
                        <li v-for="section in chapter.sections" :key="section.id">
                            <span v-if="section.type === 'image'" class="text-xs text-gray-400 block truncate">
                                Fig {{ section.figureNumber }}
                            </span>
                        </li>
                    </ul>
                </div>
                
                <button 
                    @click="addChapter"
                    class="w-full mt-4 flex items-center justify-center px-4 py-2 border border-dashed border-gray-300 rounded-md text-sm font-medium text-gray-600 hover:border-indigo-500 hover:text-indigo-500 transition-colors"
                >
                    + Add Chapter
                </button>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 flex flex-col min-w-0 overflow-hidden relative">
            <!-- Top Bar -->
            <header class="bg-white border-b border-gray-200 p-4 flex items-center shadow-sm z-10 justify-between">
                <div class="flex items-center">
                    <button v-if="!isPreview" @click="isSidebarOpen = !isSidebarOpen" class="text-gray-500 hover:text-gray-700 mr-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>
                    
                    <div class="bg-gray-100 p-1 rounded-lg flex gap-1">
                         <button 
                            @click="isPreview = false" 
                            :class="!isPreview ? 'bg-white shadow text-gray-900' : 'text-gray-500 hover:text-gray-700'" 
                            class="px-4 py-1.5 rounded-md text-sm font-medium transition-all"
                        >
                            Write
                        </button>
                        <button 
                            @click="isPreview = true" 
                            :class="isPreview ? 'bg-white shadow text-gray-900' : 'text-gray-500 hover:text-gray-700'" 
                            class="px-4 py-1.5 rounded-md text-sm font-medium transition-all"
                        >
                            Preview
                        </button>
                    </div>
                </div>

                <div class="flex gap-2">
                    <button v-if="isPreview" @click="print" class="text-gray-600 hover:text-indigo-600 text-sm font-medium">
                        Print / Save PDF
                    </button>
                </div>
            </header>

            <!-- Scrollable Area -->
            <div v-if="!isPreview" class="flex-1 overflow-y-auto p-8 scroll-smooth bg-gray-50/50">
                <div class="max-w-4xl mx-auto space-y-12 pb-24">
                    <div v-if="numberedChapters.length === 0" class="text-center py-20 text-gray-400">
                        <p class="text-xl">Your thesis starts here.</p>
                        <button @click="addChapter" class="mt-4 px-6 py-2 bg-indigo-600 text-white rounded-full font-medium hover:bg-indigo-700 transition">Create First Chapter</button>
                    </div>

                    <ChapterList 
                        v-for="chapter in numberedChapters" 
                        :key="chapter.id" 
                        :chapter="chapter" 
                    />
                </div>
            </div>

            <!-- Preview Mode -->
            <div v-else class="flex-1 overflow-y-auto bg-gray-200 scroll-smooth">
                <DocumentPreview :project="project" :numberedChapters="numberedChapters" />
            </div>
        </main>
    </div>
</template>
