<script setup>
import { ref, onMounted } from 'vue';
import { router } from '@inertiajs/vue3';
import RichTextEditor from './RichTextEditor.vue';

const props = defineProps({
    chapter: Object
});

const localContent = ref(props.chapter.content || '');

onMounted(() => {
    // If no content, migrate from sections once
    if (!props.chapter.content && props.chapter.sections?.length > 0) {
        let html = '';
        props.chapter.sections.forEach(section => {
            if (section.type === 'h2') html += `<h2>${section.content}</h2>`;
            else if (section.type === 'h3') html += `<h3>${section.content}</h3>`;
            else if (section.type === 'h4') html += `<h4>${section.content}</h4>`;
            else if (section.type === 'text') {
                section.content?.split('\n').filter(l => l.trim()).forEach(p => {
                    html += `<p>${p}</p>`;
                });
            } else if (section.type === 'image') {
                html += `<img src="/storage/${section.content}" />`;
            }
        });
        localContent.value = html;
    }
});

const saveContent = () => {
    router.patch(route('chapters.update', props.chapter.id), {
        content: localContent.value
    }, {
        preserveScroll: true
    });
};
</script>

<template>
    <div :id="`chapter-${chapter.id}`"
        class="bg-white rounded-xl shadow-sm border border-gray-100 transition hover:shadow-md mb-12 relative">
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
            </div>
        </div>

        <div class="p-0">
            <RichTextEditor v-model="localContent" :chapterId="chapter.id" :chapterIndex="chapter.chapterIndex"
                @save="saveContent" />
        </div>
    </div>
</template>
