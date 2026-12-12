<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">
        <SuperShellHeader title="Action Center — Pusat Tindakan Nasional" />

        <div class="bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-4">
            <div>
                <h2 class="font-display font-bold text-xl text-[#202820]">Action Center — Pusat Keputusan & Tindak Lanjut</h2>
                <p class="text-sm text-[#69736A]">Daftar temuan nasional yang membutuhkan keputusan PIC, prioritas, dan tenggat penyelesaian.</p>
            </div>
            <div class="space-y-3">
                <div v-for="act in nationalActions" :key="act.id" class="p-4 rounded-2xl border border-[#E6ECE6] bg-[#F8FAF7] flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold" :class="act.priority === 'Tinggi' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-900'">
                                Prioritas {{ act.priority }}
                            </span>
                            <span class="text-xs font-semibold text-[#69736A]">{{ act.finding }}</span>
                        </div>
                        <div class="font-display font-bold text-sm text-[#202820]">Tindakan: {{ act.action }}</div>
                        <div class="text-xs text-[#2D7A4A]">PIC: {{ act.pic }} • Tenggat: {{ act.deadline }}</div>
                    </div>
                    <button
                        type="button"
                        @click="act.done = !act.done; showToast(act.done ? 'Keputusan ditandai selesai.' : 'Dikembalikan ke antrean.')"
                        class="px-4 py-2 rounded-xl text-xs font-bold shrink-0 cursor-pointer"
                        :class="act.done ? 'bg-[#164B32] text-white' : 'bg-white border border-[#D8E2D8] text-[#202820]'"
                    >
                        {{ act.done ? 'Selesai ✓' : 'Eksekusi Tindakan' }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { showToast } from '../../store/ecosystem';
import SuperShellHeader from '../../components/superadmin/SuperShellHeader.vue';

const nationalActions = ref([
    { id: 'a1', priority: 'Tinggi', finding: 'UMKM menunggu verifikasi / butuh pendampingan aktif', action: 'Distribusikan antrean verifikasi ke Admin Wilayah terkait', pic: 'Koordinator Verifikasi', deadline: '20 Des 2026', done: false },
    { id: 'a2', priority: 'Tinggi', finding: 'Stok produk unggulan menipis (< 5 unit)', action: 'Kirim notifikasi ke pelaku UMKM & tugaskan pendampingan stok', pic: 'Tim Commerce & Stok', deadline: '22 Des 2026', done: false },
    { id: 'a3', priority: 'Sedang', finding: 'Sebagian UMKM luar Jawa memerlukan pelatihan digitalisasi', action: 'Jadwalkan webinar nasional & distribusi modul video', pic: 'Tim Mentorship Pusat', deadline: '28 Des 2026', done: true },
]);
</script>
