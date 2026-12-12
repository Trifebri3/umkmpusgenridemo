<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">
        <WilayahShellHeader title="Monitoring Pertumbuhan & Tindakan" />

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-[#EBF7EE] rounded-2xl border border-[#CBE7D2] p-4">
                <div class="text-xs font-semibold text-[#164B32]">Tumbuh Pesat (≥80%)</div>
                <div class="font-display font-extrabold text-2xl text-[#164B32] mt-1">{{ fastGrowingCount }}</div>
            </div>
            <div class="bg-[#EBF4FC] rounded-2xl border border-[#CBE0F5] p-4">
                <div class="text-xs font-semibold text-sky-900">Tumbuh Stabil (60–79%)</div>
                <div class="font-display font-extrabold text-2xl text-sky-950 mt-1">{{ stableGrowingCount }}</div>
            </div>
            <div class="bg-[#FEF5E7] rounded-2xl border border-[#F9DFB8] p-4">
                <div class="text-xs font-semibold text-amber-900">Belum Berkembang (&lt;60%)</div>
                <div class="font-display font-extrabold text-2xl text-amber-950 mt-1">{{ slowGrowingCount }}</div>
            </div>
            <div class="bg-[#FBEAE9] rounded-2xl border border-[#F5D2D0] p-4">
                <div class="text-xs font-semibold text-rose-900">Butuh Intervensi Khusus</div>
                <div class="font-display font-extrabold text-2xl text-rose-950 mt-1">{{ attentionCount }}</div>
            </div>
        </div>

        <div class="bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-4">
            <div>
                <h2 class="font-display font-bold text-lg text-[#202820]">Daftar Rekomendasi & Tugas Tindak Lanjut Wilayah</h2>
                <p class="text-xs text-[#69736A]">Temuan otomatis beserta tindakan, penanggung jawab (PIC), tenggat waktu, dan status.</p>
            </div>

            <div class="space-y-3">
                <div
                    v-for="task in actionTasks"
                    :key="task.id"
                    class="p-4 rounded-2xl border border-[#E6ECE6] bg-[#F8FAF7] flex flex-col md:flex-row md:items-center justify-between gap-4"
                >
                    <div class="space-y-1">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 text-amber-900">
                                Temuan: {{ task.finding }}
                            </span>
                            <span class="text-xs text-[#69736A]">Tenggat: {{ task.deadline }}</span>
                        </div>
                        <div class="font-display font-bold text-sm text-[#202820]">Tindakan: {{ task.action }}</div>
                        <div class="text-xs text-[#2D7A4A]">PIC: {{ task.pic }}</div>
                    </div>

                    <button
                        type="button"
                        @click="task.done = !task.done; showToast(task.done ? 'Tindak lanjut ditandai selesai.' : 'Status dikembalikan ke proses.')"
                        class="px-4 py-2 rounded-xl text-xs font-bold shrink-0 cursor-pointer transition-colors"
                        :class="task.done ? 'bg-[#164B32] text-white' : 'bg-white border border-[#D8E2D8] text-[#202820]'"
                    >
                        {{ task.done ? 'Selesai ✓' : 'Tandai Selesai' }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { showToast } from '../../store/ecosystem';
import { useWilayahData } from '../../composables/useWilayahData';
import WilayahShellHeader from '../../components/admin-wilayah/WilayahShellHeader.vue';

const { fastGrowingCount, stableGrowingCount, slowGrowingCount, attentionCount } = useWilayahData();

const actionTasks = ref([
    { id: 't1', finding: 'Stok produk unggulan menipis (< 5 unit)', action: 'Pendampingan manajemen persediaan & jadwal produksi', pic: 'Dr. Hendra Kusuma', deadline: '20 Des 2026', done: false },
    { id: 't2', finding: 'Beberapa UMKM belum melengkapi legalitas PIRT', action: 'Workshop pendampingan OSS & PIRT gratis', pic: 'Bapak Dimas Prasetyo', deadline: '24 Des 2026', done: false },
    { id: 't3', finding: 'Foto produk perlu ditingkatkan kualitasnya', action: 'Pelatihan fotografi produk menggunakan smartphone', pic: 'Ibu Sari Wulandari', deadline: '28 Des 2026', done: true },
]);
</script>
