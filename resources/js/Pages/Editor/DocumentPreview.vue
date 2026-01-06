<script setup>
import { computed } from 'vue';
import CoverPreview from './Preview/CoverPreview.vue';
import StatementPreview from './Preview/StatementPreview.vue';
import ApprovalPreview from './Preview/ApprovalPreview.vue';
import TableOfContents from './Preview/TableOfContents.vue';
import FigureList from './Preview/FigureList.vue';
import ChaptersPreview from './Preview/ChaptersPreview.vue';

const props = defineProps({
    project: Object,
    numberedChapters: Array
});

const toSmallRoman = (num) => {
    if (num <= 0) return '';
    const val = [10, 9, 5, 4, 1];
    const syb = ["x", "ix", "v", "iv", "i"];
    let res = "";
    for (let i = 0; i < val.length; i++) {
        while (num >= val[i]) {
            res += syb[i];
            num -= val[i];
        }
    }
    return res;
};

const frontPages = computed(() => {
    let current = 1;
    const map = {};

    // Cover doesn't get a number, Statement starts at 1
    map.statement = current++;
    map.approval = current++;
    if (props.project.metadata?.dedication) map.dedication = current++;
    if (props.project.metadata?.preface) map.preface = current++;
    if (props.project.metadata?.abstract_id) map.abstract_id = current++;
    if (props.project.metadata?.abstract_en) map.abstract_en = current++;
    map.toc = current++;
    if (props.numberedChapters.some(c => c.sections.some(s => s.type === 'image'))) map.figures = current++;

    return map;
});
</script>

<template>
    <div
        class="bg-gray-600 h-full overflow-y-auto scroll-smooth flex flex-col items-center p-12 gap-10 print:p-0 print:overflow-visible print:block">
        <!-- Sampul -->
        <div id="page-sampul" class="thesis-page">
            <CoverPreview :project="project" />
        </div>

        <!-- Pernyataan -->
        <div id="page-pernyataan" class="thesis-page relative">
            <StatementPreview :project="project" />
            <div class="absolute bottom-12 left-0 right-0 text-center text-gray-400 font-size-12">
                {{ toSmallRoman(frontPages.statement) }}
            </div>
        </div>

        <!-- Pengesahan -->
        <div id="page-pengesahan" class="thesis-page relative">
            <ApprovalPreview :project="project" />
            <div class="absolute bottom-12 left-0 right-0 text-center text-gray-400 font-size-12">
                {{ toSmallRoman(frontPages.approval) }}
            </div>
        </div>

        <!-- Front Matter Items -->
        <div id="page-persembahan" class="thesis-page relative" v-if="project.metadata?.dedication">
            <div class="text-center italic px-12 font-size-12 h-content-limit">
                <h2 class="font-bold uppercase mb-12 not-italic font-size-14">Halaman Persembahan</h2>
                <p>{{ project.metadata.dedication }}</p>
            </div>
            <div class="absolute bottom-12 left-0 right-0 text-center text-gray-400 font-size-12">
                {{ toSmallRoman(frontPages.dedication) }}
            </div>
        </div>

        <div id="page-pengantar" class="thesis-page relative" v-if="project.metadata?.preface">
            <div class="flex flex-col h-full pb-20">
                <h2 class="text-center font-bold uppercase mb-12 font-size-14">Kata Pengantar</h2>
                <div class="whitespace-pre-wrap text-justify indent-8 font-size-12 flex-1">{{
                    project.metadata.preface }}
                </div>
                <div class="flex justify-end pt-12">
                    <div class="text-center w-64 space-y-1">
                        <p class="font-size-12 text-left">{{ project.metadata?.preface_date || 'Pontianak, ' }}</p>
                        <p class="font-size-12 text-left">Penulis,</p>
                        <div class="h-12 flex items-center justify-start text-left">
                            <img v-if="project.metadata?.signature_path"
                                :src="`/storage/${project.metadata.signature_path}`" class="max-h-12 w-auto">
                        </div>
                    </div>
                </div>
            </div>
            <div class="absolute bottom-12 left-0 right-0 text-center text-gray-400 font-size-12">
                {{ toSmallRoman(frontPages.preface) }}
            </div>
        </div>

        <div id="page-abstrak" class="thesis-page relative" v-if="project.metadata?.abstract_id">
            <div class="pb-20">
                <h2 class="text-center font-bold uppercase mb-6 font-size-14">ABSTRAK</h2>
                <div class="whitespace-pre-wrap text-justify font-size-12">{{ project.metadata.abstract_id }}</div>
            </div>
            <div class="absolute bottom-12 left-0 right-0 text-center text-gray-400 font-size-12">
                {{ toSmallRoman(frontPages.abstract_id) }}
            </div>
        </div>

        <div class="thesis-page relative" v-if="project.metadata?.abstract_en">
            <div class="pb-20">
                <h2 class="text-center font-bold uppercase mb-6 font-size-14 italic">ABSTRACT</h2>
                <div class="whitespace-pre-wrap text-justify font-size-12 italic">{{ project.metadata.abstract_en }}
                </div>
            </div>
            <div class="absolute bottom-12 left-0 right-0 text-center text-gray-400 font-size-12">
                {{ toSmallRoman(frontPages.abstract_en) }}
            </div>
        </div>

        <!-- Daftar Isi -->
        <div id="page-toc" class="thesis-page relative">
            <TableOfContents :project="project" :numberedChapters="numberedChapters" />
            <div class="absolute bottom-12 left-0 right-0 text-center text-gray-400 font-size-12">
                {{ toSmallRoman(frontPages.toc) }}
            </div>
        </div>

        <!-- Daftar Gambar -->
        <div id="page-figures" v-if="numberedChapters.some(c => c.sections.some(s => s.type === 'image'))"
            class="thesis-page relative">
            <FigureList :numberedChapters="numberedChapters" />
            <div class="absolute bottom-12 left-0 right-0 text-center text-gray-400 font-size-12">
                {{ toSmallRoman(frontPages.figures) }}
            </div>
        </div>

        <!-- Chapters -->
        <ChaptersPreview :numberedChapters="numberedChapters" />
    </div>
</template>

<style>
/* Base Page Styles (Common) */
.thesis-page {
    background-color: white !important;
    width: 21.59cm;
    min-height: 27.94cm;
    box-sizing: border-box;
    font-family: "Times New Roman", Times, serif !important;
    position: relative;
    /* Back to relative for absolute footer */
    color: black !important;
    display: block !important;
    /* Ensure it stays a block */
}

/* Specific logic for multi-page chapters in preview */
@media screen {
    .chapter-page {
        height: auto !important;
        /* Simulated page breaks every 27.94cm */
        background-image: linear-gradient(to bottom, transparent 27.93cm, #e5e7eb 27.93cm, #e5e7eb 27.95cm, transparent 27.95cm) !important;
        background-size: 100% 27.94cm !important;
    }
}

/* Print styles */
@media print {
    @page {
        size: letter;
        margin: 3cm 3cm 3cm 4cm;
    }

    /* CRITICAL: Force containers to expand for print */
    html,
    body,
    #app,
    [data-v-app],
    .h-screen,
    .h-full,
    .overflow-hidden {
        height: auto !important;
        overflow: visible !important;
        display: block !important;
    }

    .thesis-page {
        padding: 0 !important;
        margin: 0 !important;
        box-shadow: none !important;
        width: 100% !important;
        height: auto !important;
        min-height: 0 !important;
        page-break-after: always;
        display: block !important;
    }

    aside {
        display: none !important;
    }

    .bg-gray-600 {
        background-color: transparent !important;
        padding: 0 !important;
        display: block !important;
    }

    .chapter-page {
        height: auto !important;
        /* Exception for chapters */
    }

    .font-size-14 {
        font-size: 14pt !important;
    }

    .font-size-12 {
        font-size: 12pt !important;
    }

    .font-size-10 {
        font-size: 10pt !important;
    }

    /* Tiptap HTML Content Styling */
    .tiptap-content {
        font-family: "Times New Roman", Times, serif !important;
        font-size: 12pt !important;
        line-height: 1.5 !important;
        color: black !important;
        counter-reset: h2-counter;
        /* Reset H2 counter for each chapter */
    }

    /* Auto Numbering Logic using CSS Counters */
    .tiptap-content h2 {
        counter-increment: h2-counter;
        counter-reset: h3-counter;
        display: flex;
        align-items: flex-start;
        text-align: left !important;
        font-size: 12pt !important;
        font-weight: bold !important;
        /* Standard Heading size */
        margin-top: 1.5rem !important;
        margin-bottom: 0.5rem !important;
        text-transform: none !important;
        /* Don't force uppercase */
    }

    .tiptap-content h2::before {
        content: var(--chapter-num) "." counter(h2-counter) " ";
        width: 1.25cm;
        flex-shrink: 0;
        display: inline-block;
    }

    .tiptap-content h3 {
        counter-increment: h3-counter;
        counter-reset: h4-counter;
        display: flex;
        align-items: flex-start;
        text-align: left !important;
        font-size: 12pt !important;
        font-weight: bold !important;
        margin-top: 1.25rem !important;
        margin-bottom: 0.5rem !important;
    }

    .tiptap-content h3::before {
        content: var(--chapter-num) "." counter(h2-counter) "." counter(h3-counter) " ";
        width: 1.25cm;
        flex-shrink: 0;
        display: inline-block;
    }

    .tiptap-content h4 {
        counter-increment: h4-counter;
        display: flex;
        align-items: flex-start;
        text-align: left !important;
        font-size: 12pt !important;
        font-weight: bold !important;
        font-style: italic !important;
        margin-top: 1rem !important;
        margin-bottom: 0.5rem !important;
    }

    .tiptap-content h4::before {
        content: var(--chapter-num) "." counter(h2-counter) "." counter(h3-counter) "." counter(h4-counter) " ";
        width: 1.25cm;
        flex-shrink: 0;
        display: inline-block;
    }

    .tiptap-content p {
        text-align: justify !important;
        margin-bottom: 1rem !important;
        padding-left: 1.25cm;
        /* Match the heading number width */
        text-indent: 1.25cm !important;
    }

    .tiptap-content img {
        display: block !important;
        margin: 2rem auto !important;
        max-width: 100% !important;
        padding-left: 1.25cm;
    }
}

/* Screen Preview styles */
@media screen {
    .bg-gray-600 {
        background-color: #4b5563 !important;
    }

    .thesis-page {
        padding: 3cm 3cm 3cm 4cm;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.4);
        margin-bottom: 2.5rem;
        height: 27.94cm;
        /* Fixed height for single pages */
    }

    .chapter-page {
        height: auto !important;
        /* Exception for chapters */
    }

    .font-size-14 {
        font-size: 14pt !important;
    }

    .font-size-12 {
        font-size: 12pt !important;
    }

    .font-size-10 {
        font-size: 10pt !important;
    }

    /* Tiptap HTML Content Styling */
    .tiptap-content {
        font-family: "Times New Roman", Times, serif !important;
        font-size: 12pt !important;
        line-height: 1.5 !important;
        color: black !important;
        counter-reset: h2-counter;
        /* Reset H2 counter for each chapter */
    }

    /* Auto Numbering Logic using CSS Counters */
    .tiptap-content h2 {
        counter-increment: h2-counter;
        counter-reset: h3-counter;
        display: flex;
        align-items: flex-start;
        text-align: left !important;
        font-size: 12pt !important;
        font-weight: bold !important;
        /* Standard Heading size */
        margin-top: 1.5rem !important;
        margin-bottom: 0.5rem !important;
        text-transform: none !important;
        /* Don't force uppercase */
    }

    .tiptap-content h2::before {
        content: var(--chapter-num) "." counter(h2-counter) " ";
        width: 1.25cm;
        flex-shrink: 0;
        display: inline-block;
    }

    .tiptap-content h3 {
        counter-increment: h3-counter;
        counter-reset: h4-counter;
        display: flex;
        align-items: flex-start;
        text-align: left !important;
        font-size: 12pt !important;
        font-weight: bold !important;
        margin-top: 1.25rem !important;
        margin-bottom: 0.5rem !important;
    }

    .tiptap-content h3::before {
        content: var(--chapter-num) "." counter(h2-counter) "." counter(h3-counter) " ";
        width: 1.25cm;
        flex-shrink: 0;
        display: inline-block;
    }

    .tiptap-content h4 {
        counter-increment: h4-counter;
        display: flex;
        align-items: flex-start;
        text-align: left !important;
        font-size: 12pt !important;
        font-weight: bold !important;
        font-style: italic !important;
        margin-top: 1rem !important;
        margin-bottom: 0.5rem !important;
    }

    .tiptap-content h4::before {
        content: var(--chapter-num) "." counter(h2-counter) "." counter(h3-counter) "." counter(h4-counter) " ";
        width: 1.25cm;
        flex-shrink: 0;
        display: inline-block;
    }

    .tiptap-content p {
        text-align: justify !important;
        margin-bottom: 1rem !important;
        padding-left: 1.25cm;
        /* Match the heading number width */
        text-indent: 1.25cm !important;
    }

    .tiptap-content img {
        display: block !important;
        margin: 2rem auto !important;
        max-width: 100% !important;
        padding-left: 1.25cm;
    }
}
</style>
