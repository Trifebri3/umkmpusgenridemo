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

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Form Buat Tugas Tindak Lanjut Wilayah -->
            <form @submit.prevent="addTask" class="lg:col-span-4 bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-4 h-fit">
                <div>
                    <h2 class="font-display font-bold text-lg text-[#164B32]">Buat Tugas Tindak Lanjut</h2>
                    <p class="text-xs text-[#69736A] mt-0.5">Tetapkan PIC mentor dan tenggat waktu untuk UMKM yang membutuhkan intervensi.</p>
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Temuan Wilayah</label>
                    <input v-model="taskForm.finding" required type="text" placeholder="Contoh: Website toko belum memiliki banner" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-xs" />
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Rekomendasi Tindakan</label>
                    <textarea v-model="taskForm.action" required rows="2" placeholder="Pendampingan pengisian katalog..." class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-xs"></textarea>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold mb-1">PIC Mentor</label>
                        <select v-model="taskForm.pic" class="w-full px-3 py-2.5 rounded-xl border border-[#D8E2D8] text-xs bg-white">
                            <option v-for="m in mentorOptions" :key="m.email" :value="m.name">{{ m.name }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Tenggat</label>
                        <input v-model="taskForm.deadline" required type="text" class="w-full px-3 py-2.5 rounded-xl border border-[#D8E2D8] text-xs" />
                    </div>
                </div>
                <button type="submit" class="w-full py-3 rounded-xl bg-[#164B32] text-white text-xs font-semibold cursor-pointer">
                    + Tambah Tugas Wilayah
                </button>
            </form>

            <!-- Daftar Tugas Tindak Lanjut -->
            <div class="lg:col-span-8 bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-4">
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

        <!-- UMKM dengan Progres Terendah di Wilayah -->
        <div class="bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-4">
            <h2 class="font-display font-bold text-lg text-[#202820]">UMKM Prioritas Pendampingan di Wilayah {{ selectedRegion }}</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div v-for="u in priorityUmkms" :key="u.id" class="p-4 rounded-2xl bg-[#FBEAE9] border border-[#F5D2D0] space-y-2 text-xs">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-bold text-sm text-[#202820] truncate">{{ u.name }}</span>
                        <span class="px-2 py-0.5 rounded-full bg-white text-rose-800 font-bold">{{ u.mentorshipProgress }}%</span>
                    </div>
                    <div class="text-rose-900">{{ u.city }}, {{ u.province }} • {{ u.status }}</div>
                    <button type="button" @click="inspectUmkm = u" class="w-full py-2 rounded-xl bg-white border border-rose-300 text-rose-900 font-semibold cursor-pointer">
                        Tinjau & Validasi
                    </button>
                </div>
            </div>
        </div>

        <WilayahUmkmDrawer />
    </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted } from 'vue';
import { showToast } from '../../store/ecosystem';
import { useWilayahData } from '../../composables/useWilayahData';
import WilayahShellHeader from '../../components/admin-wilayah/WilayahShellHeader.vue';
import WilayahUmkmDrawer from '../../components/admin-wilayah/WilayahUmkmDrawer.vue';

const {
    selectedRegion,
    inspectUmkm,
    mentorOptions,
    regionUmkms,
    fastGrowingCount,
    stableGrowingCount,
    slowGrowingCount,
    attentionCount,
    loadWilayahMentors,
} = useWilayahData();

const taskForm = reactive({
    finding: '',
    action: '',
    pic: 'Dr. Hendra Kusuma',
    deadline: '30 Des 2026',
});

const actionTasks = ref([
    { id: 't1', finding: 'Stok produk unggulan menipis (< 5 unit)', action: 'Pendampingan manajemen persediaan & jadwal produksi', pic: 'Dr. Hendra Kusuma', deadline: '20 Des 2026', done: false },
    { id: 't2', finding: 'Beberapa UMKM belum melengkapi legalitas PIRT', action: 'Workshop pendampingan OSS & PIRT gratis', pic: 'Bapak Dimas Prasetyo', deadline: '24 Des 2026', done: false },
    { id: 't3', finding: 'Foto produk perlu ditingkatkan kualitasnya', action: 'Pelatihan fotografi produk menggunakan smartphone', pic: 'Ibu Sari Wulandari', deadline: '28 Des 2026', done: true },
]);

const priorityUmkms = computed(() =>
    [...regionUmkms.value].sort((a, b) => a.mentorshipProgress - b.mentorshipProgress).slice(0, 6)
);

function addTask() {
    actionTasks.value.unshift({
        id: 't-' + Date.now(),
        finding: taskForm.finding,
        action: taskForm.action,
        pic: taskForm.pic,
        deadline: taskForm.deadline,
        done: false,
    });
    taskForm.finding = '';
    taskForm.action = '';
    showToast('Tugas tindak lanjut wilayah berhasil ditambahkan.');
}

onMounted(() => {
    loadWilayahMentors();
});
</script>
