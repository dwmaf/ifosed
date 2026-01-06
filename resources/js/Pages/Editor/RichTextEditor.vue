<script setup>
import { useEditor, EditorContent } from '@tiptap/vue-3'
import StarterKit from '@tiptap/starter-kit'
import Underline from '@tiptap/extension-underline'
import TextAlign from '@tiptap/extension-text-align'
import Image from '@tiptap/extension-image'
import Placeholder from '@tiptap/extension-placeholder'
import Heading from '@tiptap/extension-heading'
import { watch, onBeforeUnmount, ref } from 'vue'
import axios from 'axios'

const props = defineProps({
    modelValue: String,
    chapterId: [Number, String],
    chapterIndex: Number,
    placeholder: {
        type: String,
        default: 'Mulai menulis skripsi mas di sini...'
    }
})

const emit = defineEmits(['update:modelValue', 'save'])

const editor = useEditor({
    content: props.modelValue,
    extensions: [
        StarterKit.configure({
            heading: false,
        }),
        Heading.configure({
            levels: [2, 3, 4],
        }),
        Underline,
        TextAlign.configure({
            types: ['heading', 'paragraph'],
        }),
        Image,
        Placeholder.configure({
            placeholder: props.placeholder,
        }),
    ],
    onUpdate: ({ editor }) => {
        emit('update:modelValue', editor.getHTML())
    },
    editorProps: {
        attributes: {
            class: 'tiptap focus:outline-none min-h-[500px] max-w-none',
        },
    },
})

watch(() => props.modelValue, (newValue) => {
    if (!editor.value || editor.value.getHTML() === newValue) return
    editor.value.commands.setContent(newValue, false)
})

onBeforeUnmount(() => {
    if (editor.value) editor.value.destroy()
})

const fileInput = ref(null)

const toggleBold = () => editor.value.chain().focus().toggleBold().run()
const toggleItalic = () => editor.value.chain().focus().toggleItalic().run()
const toggleUnderline = () => editor.value.chain().focus().toggleUnderline().run()
const setHeading = (level) => editor.value.chain().focus().toggleHeading({ level }).run()
const setTextAlign = (align) => editor.value.chain().focus().setTextAlign(align).run()

const onFileSelected = async (event) => {
    const file = event.target.files[0]
    if (!file) return

    const formData = new FormData()
    formData.append('image', file)
    formData.append('chapter_id', props.chapterId)
    formData.append('type', 'image')

    try {
        const response = await axios.post('/sections', formData, {
            headers: { 'Content-Type': 'multipart/form-data' }
        })

        // Use a blob for immediate feedback while it saves in the background
        const blobUrl = URL.createObjectURL(file)
        editor.value.chain().focus().setImage({ src: blobUrl }).run()
    } catch (error) {
        console.error('Upload failed', error)
    }
}
</script>

<template>
    <div class="bg-gray-50 flex flex-col items-center">
        <input type="file" ref="fileInput" @change="onFileSelected" class="hidden" accept="image/*">

        <!-- Toolbar: STICKY -->
        <div v-if="editor"
            class="w-full border-b bg-white/90 backdrop-blur-sm p-2 flex flex-wrap gap-1 sticky top-0 z-20 shadow-sm justify-center">
            <button @click="setHeading(2)"
                :class="{ 'bg-indigo-100 text-indigo-700': editor.isActive('heading', { level: 2 }) }"
                class="px-3 py-1.5 rounded hover:bg-gray-100 text-xs font-bold transition-colors">H2</button>
            <button @click="setHeading(3)"
                :class="{ 'bg-indigo-100 text-indigo-700': editor.isActive('heading', { level: 3 }) }"
                class="px-3 py-1.5 rounded hover:bg-gray-100 text-xs font-bold transition-colors">H3</button>
            <button @click="setHeading(4)"
                :class="{ 'bg-indigo-100 text-indigo-700': editor.isActive('heading', { level: 4 }) }"
                class="px-3 py-1.5 rounded hover:bg-gray-100 text-xs font-bold transition-colors">H4</button>

            <div class="w-px h-6 bg-gray-200 mx-1 self-center"></div>

            <button @click="toggleBold" :class="{ 'bg-indigo-100 text-indigo-700': editor.isActive('bold') }"
                class="w-9 h-9 flex items-center justify-center rounded hover:bg-gray-100 font-bold">B</button>
            <button @click="toggleItalic" :class="{ 'bg-indigo-100 text-indigo-700': editor.isActive('italic') }"
                class="w-9 h-9 flex items-center justify-center rounded hover:bg-gray-100 italic font-serif">I</button>
            <button @click="toggleUnderline" :class="{ 'bg-indigo-100 text-indigo-700': editor.isActive('underline') }"
                class="w-9 h-9 flex items-center justify-center rounded hover:bg-gray-100 underline">U</button>

            <div class="w-px h-6 bg-gray-200 mx-1 self-center"></div>

            <button @click="setTextAlign('left')"
                :class="{ 'bg-indigo-100 text-indigo-700': editor.isActive({ textAlign: 'left' }) }"
                class="w-9 h-9 flex items-center justify-center rounded hover:bg-gray-100">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h10M4 18h16">
                    </path>
                </svg>
            </button>
            <button @click="setTextAlign('center')"
                :class="{ 'bg-indigo-100 text-indigo-700': editor.isActive({ textAlign: 'center' }) }"
                class="w-9 h-9 flex items-center justify-center rounded hover:bg-gray-100">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M7 12h10M4 18h16">
                    </path>
                </svg>
            </button>
            <button @click="setTextAlign('justify')"
                :class="{ 'bg-indigo-100 text-indigo-700': editor.isActive({ textAlign: 'justify' }) }"
                class="w-9 h-9 flex items-center justify-center rounded hover:bg-gray-100">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16">
                    </path>
                </svg>
            </button>

            <div class="w-px h-6 bg-gray-200 mx-1 self-center"></div>

            <button @click="fileInput.click()"
                class="px-3 py-1.5 rounded hover:bg-gray-100 flex items-center gap-2 text-sm font-medium text-gray-700">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                    </path>
                </svg>
                Gambar
            </button>

            <div class="flex-1"></div>

            <button @click="$emit('save')"
                class="bg-indigo-600 text-white px-5 py-1.5 rounded-lg text-sm font-semibold hover:bg-indigo-700 shadow-md transition-all active:scale-95">
                Simpan
            </button>
        </div>

        <!-- Editor Viewport (No internal scroll now) -->
        <div class="w-full p-4 md:p-12 bg-gray-100 flex flex-col items-center gap-8">
            <!-- Paper Sheet -->
            <div :style="{ '--chapter-num': `'${chapterIndex}'` }"
                class="w-full max-w-[21.59cm] min-h-[27.94cm] bg-white shadow-[0_0_50px_-12px_rgba(0,0,0,0.25)] p-[3cm] relative ring-1 ring-black/5">
                <!-- Visual Page Break Indicators -->
                <div class="absolute inset-0 pointer-events-none"
                    style="background-image: linear-gradient(to bottom, transparent 27.93cm, #eee 27.93cm, #eee 27.95cm, transparent 27.95cm); background-size: 100% 27.94cm;">
                </div>

                <editor-content :editor="editor" class="relative z-10" />
            </div>

            <div class="text-xs text-gray-400 pb-4">Akhir dari BAB ini</div>
        </div>
    </div>
</template>

<style>
.tiptap {
    font-family: "Times New Roman", Times, serif;
    font-size: 12pt;
    line-height: 1.5;
    color: black;
    counter-reset: h2-counter;
}

.tiptap h2 {
    counter-increment: h2-counter;
    counter-reset: h3-counter;
    display: flex;
    align-items: flex-start;
    font-size: 12pt !important;
    font-weight: bold;
    text-align: left;
    margin-top: 1.5rem;
    margin-bottom: 0.5rem;
}

.tiptap h2::before {
    content: var(--chapter-num) "." counter(h2-counter) " ";
    width: 1.25cm;
    flex-shrink: 0;
    display: inline-block;
}

.tiptap h3 {
    counter-increment: h3-counter;
    counter-reset: h4-counter;
    display: flex;
    align-items: flex-start;
    font-size: 12pt !important;
    font-weight: bold;
    text-align: left;
    margin-top: 1.25rem;
    margin-bottom: 0.5rem;
}

.tiptap h3::before {
    content: var(--chapter-num) "." counter(h2-counter) "." counter(h3-counter) " ";
    width: 1.25cm;
    flex-shrink: 0;
    display: inline-block;
}

.tiptap h4 {
    counter-increment: h4-counter;
    display: flex;
    align-items: flex-start;
    font-size: 12pt !important;
    font-weight: bold;
    font-style: italic;
    text-align: left;
    margin-top: 1rem;
    margin-bottom: 0.5rem;
}

.tiptap h4::before {
    content: var(--chapter-num) "." counter(h2-counter) "." counter(h3-counter) "." counter(h4-counter) " ";
    width: 1.25cm;
    flex-shrink: 0;
    display: inline-block;
}

.tiptap p {
    text-align: justify;
    margin-bottom: 1rem;
    text-indent: 1.25cm;
    padding-left: 1.25cm;
}

.tiptap img {
    display: block;
    margin: 2rem auto;
    max-width: 100%;
    border-radius: 4px;
}

/* Placeholder */
.tiptap p.is-editor-empty:first-child::before {
    color: #adb5bd;
    content: attr(data-placeholder);
    float: left;
    height: 0;
    pointer-events: none;
}
</style>
