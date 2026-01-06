<script setup>
defineProps({
    project: Object
});
</script>

<template>
    <div class="text-justify space-y-6 h-full">
        <h2 class="text-center font-bold uppercase mb-12 font-size-14">HALAMAN PERNYATAAN</h2>

        <p class="font-size-12">Yang bertanda tangan di bawah ini:</p>

        <div class="ml-8 space-y-1 font-size-12">
            <div class="flex">
                <span class="w-24">Nama</span>
                <span>: {{ project.metadata?.student_name }}</span>
            </div>
            <div class="flex">
                <span class="w-24">NIM</span>
                <span>: {{ project.metadata?.student_id }}</span>
            </div>
        </div>

        <p class="font-size-12 indent-8">
            menyatakan bahwa dalam SKRIPSI yang berjudul “{{ project.title }}” tidak terdapat karya yang pernah
            diajukan untuk memperoleh gelar sarjana di suatu perguruan tinggi manapun. Sepanjang pengetahuan
            Saya, tidak terdapat karya atau pendapat yang pernah ditulis atau diterbitkan oleh orang lain,
            kecuali yang secara tertulis diacu dalam naskah ini dan disebutkan dalam Daftar Rujukan.
        </p>

        <p class="font-size-12">
            Demikian pernyataan ini dibuat dengan sebenar-benarnya. Saya sanggup menerima konsekuensi akademis
            dan hukum di kemudian hari apabila pernyataan yang dibuat ini tidak benar.
        </p>

        <div class="flex justify-end pt-12">
            <div class="text-center w-64 space-y-2">
                <p class="font-size-12">{{ project.metadata?.statement_date || 'Pontianak, ' }}</p>

                <div class="h-12 flex items-center justify-center">
                    <img v-if="project.metadata?.signature_path" :src="`/storage/${project.metadata.signature_path}`"
                        class="max-h-12 w-auto">
                    <div v-else class="h-12"></div>
                </div>

                <div class="font-size-12">
                    <p class="font-bold underline">{{ project.metadata?.student_name }}</p>
                    <p>NIM {{ project.metadata?.student_id }}</p>
                </div>
            </div>
        </div>
    </div>
</template>
