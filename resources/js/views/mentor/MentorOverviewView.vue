<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <span class="px-3 py-1 rounded-full bg-[#E6F0E6] text-[#164B32] text-xs font-semibold">
                    Portal Mentor PUSGENRI • Ditugaskan oleh Admin Wilayah
                </span>
                <h1 class="font-display font-bold text-2xl sm:text-3xl text-[#202820] mt-2">
                    Beranda Pendampingan — {{ store.currentUser.name }}
                </h1>
                <p class="text-sm text-[#69736A] mt-0.5">
                    1 mentor dapat mendampingi banyak UMKM sesuai penugasan dari Admin Wilayah PUSGENRI.
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                <router-link to="/mentorship/konsultasi" class="px-4 py-2.5 rounded-xl bg-[#164B32] text-white text-xs font-semibold">
                    + Buat Jadwal Konsultasi
                </router-link>
                <router-link to="/mentorship/binaan" class="px-4 py-2.5 rounded-xl bg-white border border-[#D8E2D8] text-[#202820] text-xs font-semibold">
                    Lihat Semua UMKM Binaan
                </router-link>
            </div>
        </div>

        <!-- KPIs -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-[#EBF7EE] rounded-2xl border border-[#CBE7D2] p-5">
                <div class="text-xs font-semibold text-[#164B32]">UMKM Ditugaskan</div>
                <div class="font-display font-extrabold text-3xl text-[#164B32] mt-1">{{ myAssignedUmkms.length }}</div>
                <div class="text-xs text-[#2D7A4A] mt-1">{{ assignedProvinces.length }} provinsi terjangkau</div>
            </div>
            <div class="bg-[#EBF4FC] rounded-2xl border border-[#CBE0F5] p-5">
                <div class="text-xs font-semibold text-sky-900">Jadwal Konsultasi</div>
                <div class="font-display font-extrabold text-3xl text-sky-950 mt-1">{{ store.consultations.length }}</div>
                <div class="text-xs text-sky-800 mt-1">Termasuk Legalitas & Branding</div>
            </div>
            <div class="bg-[#FEF5E7] rounded-2xl border border-[#F9DFB8] p-5">
                <div class="text-xs font-semibold text-amber-900">Rata-rata Progres</div>
                <div class="font-display font-extrabold text-3xl text-amber-950 mt-1">{{ avgProgress }}%</div>
                <div class="text-xs text-amber-800 mt-1">Evaluasi pembinaan aktif</div>
            </div>
            <div class="bg-[#F4EEFB] rounded-2xl border border-[#E0D1F5] p-5">
                <div class="text-xs font-semibold text-purple-900">Materi Pembelajaran</div>
                <div class="font-display font-extrabold text-3xl text-purple-950 mt-1">{{ store.materials.length }}</div>
                <div class="text-xs text-purple-800 mt-1">Siap dibagikan ke UMKM</div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- UMKM Binaan Teratas -->
            <div class="lg:col-span-7 bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="font-display font-bold text-lg text-[#202820]">UMKM Binaan Terbaru</h2>
                    <router-link to="/mentorship/binaan" class="text-xs font-bold text-[#164B32] hover:underline">Lihat Semua →</router-link>
                </div>
                <div class="space-y-3">
                    <div v-for="u in myAssignedUmkms.slice(0, 4)" :key="u.id" class="p-4 rounded-2xl bg-[#F8FAF7] border border-[#E6ECE6] flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <div class="font-bold text-sm text-[#202820] truncate">{{ u.name }}</div>
                            <div class="text-xs text-[#69736A]">{{ u.owner }} • {{ u.city }}, {{ u.province }}</div>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-[#E6F0E6] text-[#164B32] text-xs font-bold shrink-0">{{ u.mentorshipProgress }}%</span>
                    </div>
                </div>
            </div>

            <!-- Jadwal Mendatang -->
            <div class="lg:col-span-5 bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="font-display font-bold text-lg text-[#202820]">Jadwal Konsultasi Terdekat</h2>
                    <router-link to="/mentorship/konsultasi" class="text-xs font-bold text-[#164B32] hover:underline">Kelola →</router-link>
                </div>
                <div class="space-y-3">
                    <div v-for="c in store.consultations.slice(0, 4)" :key="c.id" class="p-3.5 rounded-2xl bg-[#F8FAF7] border border-[#E6ECE6]">
                        <div class="flex items-center justify-between gap-2 text-xs font-bold">
                            <span class="text-[#164B32] truncate">{{ c.topic }}</span>
                            <span class="px-2 py-0.5 rounded-full bg-[#E6F0E6] text-[#164B32] shrink-0">{{ c.status }}</span>
                        </div>
                        <div class="text-[11px] text-[#2D7A4A] mt-1">{{ c.date }}</div>
                        <p class="text-xs text-[#69736A] mt-0.5 line-clamp-2">{{ c.note }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { store } from '../../store/ecosystem';
import { useMentorData } from '../../composables/useMentorData';

const { myAssignedUmkms, assignedProvinces, avgProgress } = useMentorData();
</script>
