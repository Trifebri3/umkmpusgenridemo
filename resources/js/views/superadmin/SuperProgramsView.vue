<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">
        <SuperShellHeader title="National Program Management" />

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-[#EBF7EE] rounded-2xl border border-[#CBE7D2] p-4">
                <div class="text-xs font-semibold text-[#164B32]">Total Program Nasional</div>
                <div class="font-display font-extrabold text-3xl text-[#164B32] mt-1">{{ nationalPrograms.length }}</div>
            </div>
            <div class="bg-[#EBF4FC] rounded-2xl border border-[#CBE0F5] p-4">
                <div class="text-xs font-semibold text-sky-900">Sedang Berjalan</div>
                <div class="font-display font-extrabold text-3xl text-sky-950 mt-1">{{ nationalPrograms.filter((p) => p.status === 'Berjalan').length }}</div>
            </div>
            <div class="bg-[#FEF5E7] rounded-2xl border border-[#F9DFB8] p-4">
                <div class="text-xs font-semibold text-amber-900">Total Target UMKM</div>
                <div class="font-display font-extrabold text-3xl text-amber-950 mt-1">{{ totalTarget }}</div>
            </div>
            <div class="bg-[#F4EEFB] rounded-2xl border border-[#E0D1F5] p-4">
                <div class="text-xs font-semibold text-purple-900">Rata-Rata Capaian</div>
                <div class="font-display font-extrabold text-3xl text-purple-950 mt-1">{{ avgProgress }}%</div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <form @submit.prevent="createProgram" class="lg:col-span-4 bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-4 h-fit">
                <div>
                    <h2 class="font-display font-bold text-lg text-[#164B32]">Buat Program Nasional Baru</h2>
                    <p class="text-xs text-[#69736A] mt-0.5">Tetapkan sasaran, wilayah pelaksanaan, PIC, dan target output.</p>
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Nama Program</label>
                    <input v-model="progForm.name" required type="text" placeholder="Contoh: Program Ekspor Kopi Hutan" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-sm" />
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold mb-1">Timeline</label>
                        <input v-model="progForm.timeline" required type="text" placeholder="Q1 2027" class="w-full px-3 py-2.5 rounded-xl border border-[#D8E2D8] text-xs" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Target UMKM</label>
                        <input v-model.number="progForm.targetCount" required min="10" type="number" class="w-full px-3 py-2.5 rounded-xl border border-[#D8E2D8] text-xs" />
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Wilayah & PIC Pelaksana</label>
                    <input v-model="progForm.pic" required type="text" placeholder="Direktorat Bina Usaha • Nasional" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-xs" />
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Deskripsi & Outcome</label>
                    <textarea v-model="progForm.outcome" rows="2" placeholder="Target dampak dan keluaran program..." class="w-full px-3.5 py-2 rounded-xl border border-[#D8E2D8] text-xs"></textarea>
                </div>
                <button type="submit" class="w-full py-3 rounded-xl bg-[#164B32] hover:bg-[#2D7A4A] text-white text-sm font-semibold cursor-pointer">
                    + Terbitkan Program Nasional
                </button>
            </form>

            <div class="lg:col-span-8 space-y-4">
                <div class="flex flex-wrap gap-2">
                    <button
                        v-for="st in ['Semua', 'Berjalan', 'Persiapan', 'Selesai']"
                        :key="st"
                        type="button"
                        @click="statusFilter = st"
                        class="px-4 py-2 rounded-xl text-xs font-bold cursor-pointer"
                        :class="statusFilter === st ? 'bg-[#164B32] text-white' : 'bg-white border border-[#E6ECE6] text-[#202820]'"
                    >
                        {{ st }}
                    </button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div v-for="prog in filteredPrograms" :key="prog.id" class="bg-white rounded-3xl border border-[#E6ECE6] p-5 space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <span
                                class="px-2.5 py-0.5 rounded-full text-xs font-bold"
                                :class="prog.status === 'Berjalan' ? 'bg-[#E6F0E6] text-[#164B32]' : prog.status === 'Selesai' ? 'bg-sky-100 text-sky-900' : 'bg-amber-100 text-amber-900'"
                            >
                                {{ prog.status }}
                            </span>
                            <span class="text-xs font-semibold text-[#69736A]">{{ prog.timeline }}</span>
                        </div>
                        <h3 class="font-display font-bold text-base text-[#202820]">{{ prog.name }}</h3>
                        <p class="text-xs text-[#69736A]">Sasaran: <strong>{{ prog.targetCount }} UMKM</strong> • PIC: {{ prog.pic }}</p>
                        <p class="text-xs text-[#202820]">{{ prog.outcome }}</p>

                        <div class="space-y-1">
                            <div class="flex justify-between text-[11px] font-semibold">
                                <span class="text-[#69736A]">Realisasi Capaian</span>
                                <span class="text-[#164B32]">{{ prog.progress }}%</span>
                            </div>
                            <div class="w-full h-2 rounded-full bg-[#E6ECE6] overflow-hidden">
                                <div class="h-full bg-[#164B32]" :style="{ width: prog.progress + '%' }"></div>
                            </div>
                        </div>

                        <div class="flex gap-2 pt-1">
                            <button
                                type="button"
                                @click="advanceProgram(prog)"
                                class="flex-1 py-2 rounded-xl bg-[#F8FAF7] hover:bg-[#E6F0E6] border border-[#D8E2D8] text-[#164B32] text-xs font-bold cursor-pointer"
                            >
                                +10% Realisasi
                            </button>
                            <button
                                type="button"
                                @click="cycleStatus(prog)"
                                class="px-3 py-2 rounded-xl bg-[#164B32] text-white text-xs font-semibold cursor-pointer"
                            >
                                Ubah Status
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, reactive, computed } from 'vue';
import { showToast } from '../../store/ecosystem';
import SuperShellHeader from '../../components/superadmin/SuperShellHeader.vue';

const statusFilter = ref('Semua');
const progForm = reactive({ name: '', timeline: 'Q1 2027', targetCount: 100, pic: 'Direktorat Bina Usaha • Nasional', outcome: '' });

const nationalPrograms = ref([
    { id: 'np1', name: 'Program Digitalisasi & Website Mandiri UMKM', status: 'Berjalan', timeline: 'Q4 2026', targetCount: 250, progress: 78, pic: 'Direktorat Bina Usaha', outcome: 'Minimal 80% UMKM memiliki katalog online & website mandiri aktif.' },
    { id: 'np2', name: 'Program Sertifikasi PIRT & Halal Gratis', status: 'Berjalan', timeline: 'Q1 2027', targetCount: 150, progress: 62, pic: 'Tim Legalitas Pusat', outcome: 'Penerbitan NIB, PIRT, dan sertifikasi halal gratis (SEHATI).' },
    { id: 'np3', name: 'Program Akselerasi Ekspor Hasil Hutan', status: 'Persiapan', timeline: 'Q1 2027', targetCount: 50, progress: 25, pic: 'Pokja Ekspor', outcome: 'Kurasi 50 UMKM siap ekspor dengan standar kemasan internasional.' },
    { id: 'np4', name: 'Program Kemitraan & Akses Pembiayaan', status: 'Berjalan', timeline: 'Q4 2026', targetCount: 100, progress: 84, pic: 'Pokja Investasi', outcome: 'Menghubungkan UMKM terverifikasi dengan mitra B2B & investor dampak.' },
]);

const filteredPrograms = computed(() =>
    statusFilter.value === 'Semua' ? nationalPrograms.value : nationalPrograms.value.filter((p) => p.status === statusFilter.value)
);
const totalTarget = computed(() => nationalPrograms.value.reduce((s, p) => s + p.targetCount, 0));
const avgProgress = computed(() => Math.round(nationalPrograms.value.reduce((s, p) => s + p.progress, 0) / Math.max(1, nationalPrograms.value.length)));

function createProgram() {
    nationalPrograms.value.unshift({
        id: 'np-' + Date.now(),
        name: progForm.name,
        status: 'Berjalan',
        timeline: progForm.timeline,
        targetCount: progForm.targetCount,
        progress: 10,
        pic: progForm.pic,
        outcome: progForm.outcome || 'Peningkatan kapasitas dan omzet UMKM binaan PUSGENRI.',
    });
    progForm.name = '';
    progForm.outcome = '';
    showToast('Program nasional baru berhasil diterbitkan!');
}

function advanceProgram(prog) {
    prog.progress = Math.min(100, prog.progress + 10);
    if (prog.progress === 100) prog.status = 'Selesai';
    showToast(`Realisasi "${prog.name}" diperbarui menjadi ${prog.progress}%.`);
}

function cycleStatus(prog) {
    const order = ['Persiapan', 'Berjalan', 'Selesai'];
    prog.status = order[(order.indexOf(prog.status) + 1) % order.length];
    showToast(`Status program diubah menjadi ${prog.status}.`);
}
</script>
