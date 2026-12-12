<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">
        <SuperShellHeader title="National Program Management" />

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div v-for="prog in nationalPrograms" :key="prog.name" class="bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-3">
                <div class="flex items-center justify-between">
                    <span class="px-2.5 py-0.5 rounded-full bg-[#E6F0E6] text-[#164B32] text-xs font-bold">{{ prog.status }}</span>
                    <span class="text-xs text-[#69736A]">{{ prog.timeline }}</span>
                </div>
                <h3 class="font-display font-bold text-lg text-[#202820]">{{ prog.name }}</h3>
                <p class="text-xs text-[#69736A]">Sasaran: {{ prog.target }} • PIC: {{ prog.pic }}</p>
            </div>
        </div>
    </div>
</template>

<script setup>
import SuperShellHeader from '../../components/superadmin/SuperShellHeader.vue';

const nationalPrograms = [
    { name: 'Program Digitalisasi & Website Mandiri UMKM', status: 'Berjalan', timeline: 'Q4 2026', target: '250+ UMKM', pic: 'Direktorat Bina Usaha' },
    { name: 'Program Sertifikasi PIRT & Halal Gratis', status: 'Berjalan', timeline: 'Q1 2027', target: '150 UMKM Pangan', pic: 'Tim Legalitas Pusat' },
    { name: 'Program Akselerasi Ekspor Hasil Hutan', status: 'Persiapan', timeline: 'Q1 2027', target: '50 UMKM Unggulan', pic: 'Pokja Ekspor' },
    { name: 'Program Kemitraan & Akses Pembiayaan', status: 'Berjalan', timeline: 'Q4 2026', target: '100 UMKM Siap Modal', pic: 'Pokja Investasi' },
];
</script>
