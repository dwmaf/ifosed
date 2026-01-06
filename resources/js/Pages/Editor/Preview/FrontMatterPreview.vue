<script setup>
defineProps({
    project: Object
});
</script>

<template>
    <div>
        <!-- Dedication -->
        <div v-if="project.metadata?.dedication" class="min-h-[27.94cm] text-center italic px-12 font-size-12">
            <h2 class="font-bold uppercase mb-12 not-italic font-size-14">Halaman Persembahan</h2>
            <p>{{ project.metadata.dedication }}</p>
        </div>
        <div v-if="project.metadata?.dedication" class="page-break"></div>

        <!-- Preface -->
        <div v-if="project.metadata?.preface" class="min-h-[27.94cm] flex flex-col">
            <h2 class="text-center font-bold uppercase mb-12 font-size-14">Kata Pengantar</h2>
            <div class="whitespace-pre-wrap text-justify indent-8 font-size-12 flex-1">{{ project.metadata.preface
                }}</div>

            <div class="flex justify-end pt-12">
                <div class="text-center w-64 space-y-1">
                    <p class="font-size-12 text-left">{{ project.metadata?.preface_date || 'Pontianak, ' }}</p>
                    <p class="font-size-12 text-left">Penulis,</p>

                    <div class="h-12 flex items-center justify-start text-left">
                        <img v-if="project.metadata?.signature_path"
                            :src="`/storage/${project.metadata.signature_path}`" class="max-h-12 w-auto">
                        <div v-else class="h-12 text-left inline-block"></div>
                    </div>
                </div>
            </div>
        </div>
        <div v-if="project.metadata?.preface" class="page-break"></div>

        <!-- Abstract ID -->
        <div v-if="project.metadata?.abstract_id" class="min-h-[27.94cm]">
            <h2 class="text-center font-bold uppercase mb-6 font-size-14">ABSTRAK</h2>
            <div class="whitespace-pre-wrap text-justify font-size-12">{{ project.metadata.abstract_id }}</div>
        </div>
        <div v-if="project.metadata?.abstract_id" class="page-break"></div>

        <!-- Abstract EN -->
        <div v-if="project.metadata?.abstract_en" class="min-h-[27.94cm]">
            <h2 class="text-center font-bold uppercase mb-6 font-size-14 italic">ABSTRACT</h2>
            <div class="whitespace-pre-wrap text-justify font-size-12 italic">{{ project.metadata.abstract_en }}</div>
        </div>
        <div v-if="project.metadata?.abstract_en" class="page-break"></div>
    </div>
</template>
