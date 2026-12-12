<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">
        <!-- Hero Banner -->
        <div class="relative rounded-3xl overflow-hidden bg-[#164B32] text-white min-h-[210px] flex items-center shadow-sm">
            <img
                src="https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=1200&q=80"
                alt="Kelas dan Webinar UMKM"
                class="absolute inset-0 w-full h-full object-cover opacity-40"
            />
            <div class="absolute inset-0 bg-gradient-to-r from-[#123D29]/95 via-[#123D29]/75 to-transparent"></div>
            <div class="relative z-10 p-6 sm:p-8 max-w-xl space-y-2.5">
                <span class="inline-block px-3 py-1 rounded-full bg-white/15 text-xs font-bold">
                    Mentorship & Development Center
                </span>
                <h1 class="font-display font-extrabold text-2xl sm:text-3xl leading-tight">
                    Kelas & Webinar Pengembangan UMKM
                </h1>
                <p class="text-sm text-[#E6F0E6]">
                    Ikuti pelatihan gratis bersama para mentor ahli untuk meningkatkan omzet, kemasan, dan kualitas produk Anda.
                </p>
            </div>
        </div>

        <!-- Webinar Cards with Thumbnails -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div v-for="w in webinars" :key="w.title" class="bg-white rounded-2xl border border-[#E6ECE6] overflow-hidden shadow-xs flex flex-col">
                <div class="relative h-40 bg-[#E6F0E6]">
                    <img :src="w.image" :alt="w.title" class="w-full h-full object-cover" />
                    <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-white/95 text-[#164B32] text-[11px] font-bold shadow-xs">
                        {{ w.date }}
                    </span>
                </div>
                <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                    <div>
                        <h2 class="font-display font-bold text-base text-[#202820]">{{ w.title }}</h2>
                        <p class="text-xs text-[#69736A] mt-1">Pemateri: <strong>{{ w.speaker }}</strong></p>
                    </div>
                    <button
                        type="button"
                        @click="showToast(`Berhasil mendaftar kelas: ${w.title}`)"
                        class="w-full py-2.5 rounded-xl bg-[#164B32] hover:bg-[#2D7A4A] text-white text-xs font-semibold cursor-pointer transition-colors"
                    >
                        Daftar Kelas Gratis
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { showToast } from '../../../store/ecosystem';

const webinars = [
    {
        title: 'Digital Marketing untuk UMKM',
        date: '12 Nov 2026 • Online',
        speaker: 'Dr. Hendra Kusuma',
        image: 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=700&q=80',
    },
    {
        title: 'Manajemen Keuangan UMKM',
        date: '15 Nov 2026 • Online',
        speaker: 'Ibu Sari Wulandari',
        image: 'https://images.unsplash.com/photo-1554224155-6726b3ff858f?auto=format&fit=crop&w=700&q=80',
    },
    {
        title: 'Standarisasi Produk Unggulan',
        date: '18 Nov 2026 • Offline',
        speaker: 'Bapak Dimas Prasetyo',
        image: '/images/prod-bambu.jpg',
    },
];
</script>
