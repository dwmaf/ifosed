<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router, Link } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import ChapterList from './ChapterList.vue';
import DocumentPreview from './DocumentPreview.vue';

import CoverForm from './Forms/CoverForm.vue';
import TextForm from './Forms/TextForm.vue';
import StatementForm from './Forms/StatementForm.vue';
import ApprovalForm from './Forms/ApprovalForm.vue';

const props = defineProps({
    project: Object
});

const isSidebarOpen = ref(true);
const isPreview = ref(false);
const activeSection = ref('cover'); // cover, statement, approval, dedication, preface, abstract_id, abstract_en, chapters

const getSectionTitle = (id) => {
    const titles = {
        cover: 'Cover / Identity',
        statement: 'Halaman Pernyataan',
        approval: 'Halaman Pengesahan',
        dedication: 'Halaman Persembahan',
        preface: 'Kata Pengantar / Prakata',
        abstract_id: 'Abstrak (Bahasa Indonesia)',
        abstract_en: 'Abstract (English)'
    };
    return titles[id] || id;
};

const print = () => window.print();

const toRoman = (num) => {
    const map = { 5: 'V', 4: 'IV', 1: 'I' }; // Simplest for 1-5
    let result = '';
    while (num >= 5) { result += 'V'; num -= 5; }
    if (num === 4) { result += 'IV'; num -= 4; }
    while (num >= 1) { result += 'I'; num -= 1; }
    return result;
};

// Auto-magic numbering logic
const numberedChapters = computed(() => {
    if (!props.project.chapters) return [];

    return props.project.chapters.map((chapter, cIndex) => {
        let imageCounter = 0;
        let h2Counter = 0;
        let h3Counter = 0;
        let h4Counter = 0;

        // If rich text content exists, we ideally want to parse it for headings
        // for the TOC and automatic numbering. For now, we keep the sections legacy
        // but if content exists, we can try to extract headings via regex
        const extractedHeadings = [];
        if (chapter.content) {
            const headingRegex = /<(h[234])>(.*?)<\/h[234]>/gi;
            let match;
            while ((match = headingRegex.exec(chapter.content)) !== null) {
                const type = match[1].toLowerCase();
                const content = match[2].replace(/<[^>]*>?/gm, ''); // Strip any nested tags

                let headingNumber = '';
                if (type === 'h2') {
                    h2Counter++; h3Counter = 0; h4Counter = 0;
                    headingNumber = `${cIndex + 1}.${h2Counter}`;
                } else if (type === 'h3') {
                    h3Counter++; h4Counter = 0;
                    headingNumber = `${cIndex + 1}.${h2Counter}.${h3Counter}`;
                } else if (type === 'h4') {
                    h4Counter++;
                    headingNumber = `${cIndex + 1}.${h2Counter}.${h3Counter}.${h4Counter}`;
                }

                extractedHeadings.push({
                    id: Math.random(),
                    type,
                    content,
                    headingNumber
                });
            }
        }

        const sections = (chapter.sections || []).map((section) => {
            let figureNumber = null;
            let headingNumber = null;

            if (section.type === 'image') {
                imageCounter++;
                figureNumber = `${cIndex + 1}.${imageCounter}`;
            } else if (section.type === 'h2') {
                h2Counter++;
                h3Counter = 0;
                h4Counter = 0;
                headingNumber = `${cIndex + 1}.${h2Counter}`;
            } else if (section.type === 'h3') {
                h3Counter++;
                h4Counter = 0;
                headingNumber = `${cIndex + 1}.${h2Counter}.${h3Counter}`;
            } else if (section.type === 'h4') {
                h4Counter++;
                headingNumber = `${cIndex + 1}.${h2Counter}.${h3Counter}.${h4Counter}`;
            }

            return {
                ...section,
                figureNumber,
                headingNumber
            };
        });

        return {
            ...chapter,
            chapterNumber: toRoman(cIndex + 1),
            chapterIndex: cIndex + 1,
            sections: chapter.content ? extractedHeadings : sections,
            imageCount: imageCounter // for List of Figures
        };
    });
});

</script>

<template>

    <Head :title="project.title"></Head>
    <div class="h-screen flex overflow-hidden bg-gray-100">
        <!-- Sidebar Navigation -->
        <aside v-show="!isPreview" :class="isSidebarOpen ? 'w-72' : 'w-0'"
            class="bg-white border-r border-gray-200 transition-all duration-300 flex flex-col">
            <div class="p-4 border-b border-gray-100 flex justify-between items-center">
                <Link :href="route('dashboard')"
                    class="text-xs font-bold text-gray-400 hover:text-indigo-500 uppercase tracking-widest">
                    &larr; Projects
                </Link>
            </div>

            <nav class="flex-1 overflow-y-auto p-4 space-y-1">
                <div class="mb-6">
                    <p class="px-2 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Front Matter</p>
                    <button @click="activeSection = 'cover'"
                        :class="activeSection === 'cover' ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-50'"
                        class="w-full text-left px-2 py-1.5 rounded-md text-sm font-medium">
                        Cover / Identity
                    </button>
                    <button @click="activeSection = 'statement'"
                        :class="activeSection === 'statement' ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-50'"
                        class="w-full text-left px-2 py-1.5 rounded-md text-sm font-medium">Halaman Pernyataan</button>
                    <button @click="activeSection = 'approval'"
                        :class="activeSection === 'approval' ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-50'"
                        class="w-full text-left px-2 py-1.5 rounded-md text-sm font-medium">Halaman Pengesahan</button>
                    <button @click="activeSection = 'dedication'"
                        :class="activeSection === 'dedication' ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-50'"
                        class="w-full text-left px-2 py-1.5 rounded-md text-sm font-medium">Halaman Persembahan</button>
                    <button @click="activeSection = 'preface'"
                        :class="activeSection === 'preface' ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-50'"
                        class="w-full text-left px-2 py-1.5 rounded-md text-sm font-medium">Kata Pengantar</button>
                    <button @click="activeSection = 'abstract_id'"
                        :class="activeSection === 'abstract_id' ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-50'"
                        class="w-full text-left px-2 py-1.5 rounded-md text-sm font-medium">Abstrak (Indo)</button>
                    <button @click="activeSection = 'abstract_en'"
                        :class="activeSection === 'abstract_en' ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-50'"
                        class="w-full text-left px-2 py-1.5 rounded-md text-sm font-medium">Abstract (English)</button>
                </div>

                <div>
                    <p class="px-2 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Isi Skripsi</p>

                    <div v-for="chapter in numberedChapters" :key="chapter.id" class="mb-1">
                        <a :href="`#chapter-${chapter.id}`" @click="activeSection = 'chapters'"
                            class="block px-2 py-1 text-sm text-gray-600 hover:bg-gray-50 rounded-md transition-colors truncate"
                            :class="activeSection === 'chapters' ? 'text-indigo-600' : 'text-gray-600'">
                            BAB {{ chapter.chapterNumber }} {{ chapter.title }}
                        </a>
                    </div>
                </div>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 flex flex-col min-w-0 overflow-hidden relative">
            <!-- Top Bar -->
            <header class="bg-white border-b border-gray-200 p-4 flex items-center shadow-sm z-10 justify-between">
                <div class="flex items-center">
                    <button v-if="!isPreview" @click="isSidebarOpen = !isSidebarOpen"
                        class="text-gray-500 hover:text-gray-700 mr-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>

                    <div class="bg-gray-100 p-1 rounded-lg flex gap-1">
                        <button @click="isPreview = false"
                            :class="!isPreview ? 'bg-white shadow text-gray-900' : 'text-gray-500 hover:text-gray-700'"
                            class="px-4 py-1.5 rounded-md text-sm font-medium transition-all">
                            Write
                        </button>
                        <button @click="isPreview = true"
                            :class="isPreview ? 'bg-white shadow text-gray-900' : 'text-gray-500 hover:text-gray-700'"
                            class="px-4 py-1.5 rounded-md text-sm font-medium transition-all">
                            Preview
                        </button>
                    </div>
                </div>

                <div class="flex gap-2">
                    <button v-if="isPreview" @click="print"
                        class="text-gray-600 hover:text-indigo-600 text-sm font-medium">
                        Print / Save PDF
                    </button>
                </div>
            </header>

            <!-- Scrollable Area -->
            <div v-if="!isPreview" class="flex-1 overflow-y-auto scroll-smooth bg-gray-50/50">
                <div class="p-8">
                    <!-- Active Form View -->
                    <div v-if="activeSection === 'cover'">
                        <CoverForm :project="project" />
                    </div>

                    <div v-else-if="activeSection === 'statement'">
                        <StatementForm :project="project" />
                    </div>

                    <div v-else-if="activeSection === 'approval'">
                        <ApprovalForm :project="project" />
                    </div>

                    <div v-else-if="['dedication', 'preface', 'abstract_id', 'abstract_en'].includes(activeSection)">
                        <TextForm :project="project" :type="activeSection" :title="getSectionTitle(activeSection)" />
                    </div>

                    <div v-else class="max-w-4xl mx-auto space-y-12 pb-24">
                        <h2 class="text-2xl font-bold text-gray-800 border-b pb-4 mb-8">Isi Skripsi (BAB I - BAB V)</h2>

                        <ChapterList v-for="chapter in numberedChapters" :key="chapter.id" :chapter="chapter" />
                    </div>
                </div>
            </div>

            <!-- Preview Mode -->
            <div v-else class="flex-1 overflow-hidden bg-gray-200 shadow-inner">
                <DocumentPreview :project="project" :numberedChapters="numberedChapters" />
            </div>
        </main>
    </div>
</template>

<style>
@media print {

    /* Hide sidebar and header */
    aside,
    header {
        display: none !important;
    }

    /* Reset main container layout */
    .h-screen {
        height: auto !important;
        overflow: visible !important;
    }

    main {
        overflow: visible !important;
        height: auto !important;
    }

    /* Ensure preview area is visible and takes full width */
    .flex-1.overflow-y-auto {
        overflow: visible !important;
        background-color: white !important;
    }
}
</style>
