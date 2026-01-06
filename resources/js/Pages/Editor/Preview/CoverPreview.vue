<script setup>
defineProps({
    project: Object
});
</script>

<template>
    <div class="text-center">
        <h1 class="font-bold font-size-14 uppercase">{{ project.title }}</h1>
        <!-- Jarak setelah judul: 3 kali enter font 12 -->
        <div style="height: 36pt"></div>

        <p class="font-size-12">SKRIPSI</p>
        <!-- Jarak setelah skripsi: 1 enter font 12 -->
        <div style="height: 12pt"></div>

        <p class="font-size-12">Program Studi Informatika</p>
        <p class="font-size-12">Jurusan Informatika</p>
        <!-- Jarak setelah jurusan: 5 enter font 10 -->
        <div style="height: 40pt"></div>

        <div>
            <img src="/logo-untan.png" class="h-40 mx-auto object-contain" alt="Logo">
        </div>
        <!-- Jarak setelah logo: 3 kali enter font 10 dan 8 kali enter font 12 -->
        <div style="height: 126pt"></div>

        <div>
            <p class="font-size-14">Oleh:</p>
            <p class="font-bold font-size-14 underline">{{ project.metadata?.student_name || 'Student Name' }}
            </p>
            <p class="font-size-14">{{ project.metadata?.student_id || 'NIM' }}</p>
            <!-- Jarak setelah NIM: 1 enter font 14 dan 2 enter font 10 -->
            <div style="height: 34pt"></div>

            <div class="mt-12 text-center uppercase font-bold">
                <p>FAKULTAS TEKNIK</p>
                <p>UNIVERSITAS TANJUNGPURA</p>
                <p>PONTIANAK</p>
                <p>{{ project.metadata?.year || new Date().getFullYear() }}</p>
            </div>
        </div>
    </div>
</template>
