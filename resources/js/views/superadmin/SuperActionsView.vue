<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">
        <SuperShellHeader title="Action Center — Pusat Tindakan Nasional" />

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Form Buat Instruksi / Tugas Nasional -->
            <form @submit.prevent="addAction" class="lg:col-span-4 bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-4 h-fit">
                <div>
                    <h2 class="font-display font-bold text-lg text-[#164B32]">Buat Instruksi Tindakan Baru</h2>
                    <p class="text-xs text-[#69736A] mt-0.5">Tetapkan temuan, PIC pelaksana, prioritas, dan tenggat penyelesaian.</p>
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Temuan / Masalah</label>
                    <input v-model="form.finding" required type="text" placeholder="Contoh: 15 UMKM belum memperbarui stok" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-xs" />
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Rencana Tindakan</label>
                    <textarea v-model="form.action" required rows="2" placeholder="Langkah tindak lanjut yang harus dikerjakan..." class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-xs"></textarea>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold mb-1">Prioritas</label>
                        <select v-model="form.priority" class="w-full px-3 py-2.5 rounded-xl border border-[#D8E2D8] text-xs bg-white">
                            <option value="Tinggi">Tinggi</option>
                            <option value="Sedang">Sedang</option>
                            <option value="Rendah">Rendah</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Tenggat</label>
                        <input v-model="form.deadline" required type="text" class="w-full px-3 py-2.5 rounded-xl border border-[#D8E2D8] text-xs" />
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">PIC Penanggung Jawab</label>
                    <input v-model="form.pic" required type="text" placeholder="Admin Wilayah / Koordinator" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-xs" />
                </div>
                <button type="submit" class="w-full py-3 rounded-xl bg-[#164B32] text-white text-xs font-semibold cursor-pointer">
                    + Tambahkan ke Action Center
                </button>
            </form>

            <!-- Daftar Tindakan -->
            <div class="lg:col-span-8 bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="font-display font-bold text-xl text-[#202820]">Daftar Keputusan & Tindak Lanjut ({{ filteredActions.length }})</h2>
                        <p class="text-xs text-[#69736A]">Temuan nasional otomatis & instruksi pimpinan PUSGENRI.</p>
                    </div>
                    <div class="flex gap-2">
                        <button
                            v-for="f in ['Semua', 'Perlu Tindakan', 'Selesai']"
                            :key="f"
                            type="button"
                            @click="filter = f"
                            class="px-3 py-1.5 rounded-xl text-xs font-bold cursor-pointer"
                            :class="filter === f ? 'bg-[#164B32] text-white' : 'bg-[#F8FAF7] border border-[#D8E2D8] text-[#202820]'"
                        >
                            {{ f }}
                        </button>
                    </div>
                </div>

                <div class="space-y-3">
                    <div v-for="act in filteredActions" :key="act.id" class="p-4 rounded-2xl border border-[#E6ECE6] bg-[#F8FAF7] flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div class="space-y-1">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span
                                    class="px-2.5 py-0.5 rounded-full text-[11px] font-bold"
                                    :class="act.priority === 'Tinggi' ? 'bg-rose-100 text-rose-800' : act.priority === 'Sedang' ? 'bg-amber-100 text-amber-900' : 'bg-sky-100 text-sky-900'"
                                >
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
    </div>
</template>

<script setup>
import { ref, reactive, computed } from 'vue';
import { showToast } from '../../store/ecosystem';
import { useSuperAdminData } from '../../composables/useSuperAdminData';
import SuperShellHeader from '../../components/superadmin/SuperShellHeader.vue';

const { pendingCount, lowStockCount } = useSuperAdminData();
const filter = ref('Semua');

const form = reactive({
    finding: '',
    action: '',
    priority: 'Tinggi',
    pic: 'Koordinator Wilayah',
    deadline: '30 Des 2026',
});

const nationalActions = ref([
    { id: 'a1', priority: 'Tinggi', finding: `${pendingCount.value} UMKM menunggu verifikasi / butuh pendampingan aktif`, action: 'Distribusikan antrean verifikasi ke Admin Wilayah terkait', pic: 'Koordinator Verifikasi', deadline: '20 Des 2026', done: false },
    { id: 'a2', priority: 'Tinggi', finding: `${lowStockCount.value} produk unggulan memiliki stok menipis (≤ 5 unit)`, action: 'Kirim notifikasi ke pelaku UMKM & tugaskan pendampingan stok', pic: 'Tim Commerce & Stok', deadline: '22 Des 2026', done: false },
    { id: 'a3', priority: 'Sedang', finding: 'Sebagian UMKM luar Jawa memerlukan pelatihan digitalisasi', action: 'Jadwalkan webinar nasional & distribusi modul video', pic: 'Tim Mentorship Pusat', deadline: '28 Des 2026', done: true },
]);

const filteredActions = computed(() => {
    if (filter.value === 'Perlu Tindakan') return nationalActions.value.filter((a) => !a.done);
    if (filter.value === 'Selesai') return nationalActions.value.filter((a) => a.done);
    return nationalActions.value;
});

function addAction() {
    nationalActions.value.unshift({
        id: 'a-' + Date.now(),
        priority: form.priority,
        finding: form.finding,
        action: form.action,
        pic: form.pic,
        deadline: form.deadline,
        done: false,
    });
    form.finding = '';
    form.action = '';
    showToast('Instruksi tindakan baru ditambahkan ke Action Center.');
}
</script>
