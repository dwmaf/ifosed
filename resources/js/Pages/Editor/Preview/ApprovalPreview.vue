<script setup>
defineProps({
    project: Object
});
</script>

<template>
    <div class="text-center font-size-12 h-full">
        <h2 class="font-bold uppercase mb-4 font-size-14">HALAMAN PENGESAHAN</h2>

        <p class="font-bold uppercase text-center">PENULISAN SKRIPSI UNTUK PROGRAM SARJANA<br>
            FAKULTAS TEKNIK UNIVERSITAS TANJUNGPURA PONTIANAK</p>

        <div class="my-6">
            <p>Jurusan Informatika<br>
                Program Studi Informatika</p>
        </div>

        <div class="my-6 text-center">
            <p>Oleh:</p>
            <p class="font-bold uppercase">{{ project.metadata?.student_name }}<br>
                NIM. {{ project.metadata?.student_id }}</p>
        </div>

        <div class="my-6">
            <p>Telah dipertahankan di depan Penguji Skripsi pada tanggal {{ project.metadata?.exam_date ||
                '......' }}<br>
                dan diterima sebagai salah satu persyaratan untuk memperoleh gelar sarjana</p>
        </div>

        <div class="mt-8 text-left max-w-2xl mx-auto space-y-6">
            <p class="font-bold text-center mb-4">Susunan Penguji Skripsi</p>

            <div class="grid grid-cols-[200px_5px_1fr]">
                <span>Dosen Pembimbing Utama</span> <span>:</span>
                <div>
                    <p>{{ project.metadata?.pembimbing_1 || '..............................' }}</p>
                    <p>NIP. {{ project.metadata?.pembimbing_1_nip || '..............................' }}</p>
                </div>

                <span>Dosen Pembimbing Kedua</span> <span>:</span>
                <div>
                    <p>{{ project.metadata?.pembimbing_2 || '..............................' }}</p>
                    <p>NIP. {{ project.metadata?.pembimbing_2_nip || '..............................' }}</p>
                </div>

                <span>Dosen Penguji Utama</span> <span>:</span>
                <div>
                    <p>{{ project.metadata?.penguji_1 || '..............................' }}</p>
                    <p>NIP. {{ project.metadata?.penguji_1_nip || '..............................' }}</p>
                </div>

                <span>Dosen Penguji Kedua</span> <span>:</span>
                <div>
                    <p>{{ project.metadata?.penguji_2 || '..............................' }}</p>
                    <p>NIP. {{ project.metadata?.penguji_2_nip || '..............................' }}</p>
                </div>
            </div>
        </div>

        <div class="mt-6 flex justify-between items-start text-left px-4">
            <div class="w-1/2">
                <p>{{ project.metadata?.approval_date || 'Pontianak, ......' }}</p>
                <p>Dekan,</p>
                <div class="h-16"></div>
                <p class="font-bold underline">{{ project.metadata?.dekan || '..............................' }}
                </p>
                <p>NIP. {{ project.metadata?.dekan_nip || '..............................' }}</p>
            </div>
            <div class="w-1/2 text-right">
                <p>&nbsp;</p>
                <p class="text-left inline-block w-48">Pembimbing Utama,</p>
                <div class="h-16"></div>
                <div class="text-left inline-block w-48 text-left">
                    <p class="font-bold underline">{{ project.metadata?.pembimbing_1 ||
                        '..............................' }}</p>
                    <p>NIP. {{ project.metadata?.pembimbing_1_nip || '..............................' }}</p>
                </div>
            </div>
        </div>
    </div>
</template>
