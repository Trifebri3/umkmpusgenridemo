<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">
        <div>
            <span class="px-3 py-1 rounded-full bg-[#E6F0E6] text-[#164B32] text-xs font-bold">Mentorship & Development Center</span>
            <h1 class="font-display font-bold text-2xl text-[#202820] mt-2">Evaluasi & Jejak Perkembangan UMKM</h1>
            <p class="text-sm text-[#69736A]">Seluruh tahapan pembinaan, catatan mentor, dan momen pencapaian usaha Anda terekam rapi di sini.</p>
        </div>

        <!-- Overall Progress + Stage Steps -->
        <div class="bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="font-display font-bold text-xl text-[#202820]">{{ myUmkm.name }}</h2>
                    <p class="text-xs text-[#69736A] mt-0.5">Tahap saat ini: <strong class="text-[#164B32]">{{ myUmkm.mentorshipStage }}</strong></p>
                </div>
                <span class="font-display font-extrabold text-3xl text-[#164B32]">{{ myUmkm.mentorshipProgress }}%</span>
            </div>

            <div class="w-full h-3.5 rounded-full bg-[#E6F0E6] overflow-hidden">
                <div class="h-full bg-[#164B32] rounded-full transition-all" :style="{ width: myUmkm.mentorshipProgress + '%' }"></div>
            </div>

            <!-- 5 Milestone Stages -->
            <div class="grid grid-cols-2 sm:grid-cols-5 gap-2.5 pt-2">
                <div
                    v-for="(st, idx) in stages"
                    :key="st.label"
                    class="p-3 rounded-2xl border text-xs"
                    :class="myUmkm.mentorshipProgress >= st.min ? 'bg-[#EBF7EE] border-[#CBE7D2] text-[#164B32]' : 'bg-[#F8FAF7] border-[#E6ECE6] text-[#69736A]'"
                >
                    <div class="font-bold">Tahap {{ idx + 1 }}</div>
                    <div class="font-semibold mt-0.5">{{ st.label }}</div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Timeline Log Setiap Tahapan & Proses -->
            <div class="lg:col-span-7 bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-4">
                <h3 class="font-display font-bold text-lg text-[#202820]">Log & Jejak Perjalanan Usaha</h3>

                <div class="relative pl-6 border-l-2 border-[#D3E3D3] space-y-5">
                    <div v-for="log in timelineLogs" :key="log.id" class="relative">
                        <span
                            class="absolute -left-[31px] top-1 w-3.5 h-3.5 rounded-full border-2 border-white shadow-xs"
                            :class="log.badge === 'Mentor' ? 'bg-[#D5A85A]' : 'bg-[#164B32]'"
                        ></span>
                        <div class="p-4 rounded-2xl bg-[#F8FAF7] border border-[#E6ECE6] space-y-1.5">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="font-display font-bold text-sm text-[#202820]">{{ log.title }}</span>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-[#E6F0E6] text-[#164B32]">
                                    {{ log.badge }}
                                </span>
                            </div>
                            <div class="text-[11px] font-semibold text-[#2D7A4A]">{{ log.date }}</div>
                            <p class="text-xs text-[#69736A] leading-relaxed">{{ log.note }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Tambah Catatan Kenangan / Capaian Usaha -->
            <form @submit.prevent="addNote" class="lg:col-span-5 bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-4 h-fit">
                <h3 class="font-display font-bold text-lg text-[#164B32]">Catat Momen & Perkembangan Baru</h3>
                <p class="text-xs text-[#69736A]">
                    Simpan catatan penting perjalanan usaha Anda agar setiap proses selalu terekam dan dapat dikenang.
                </p>

                <div>
                    <label class="block text-xs font-semibold text-[#202820] mb-1">Judul Tahapan / Momen</label>
                    <input
                        v-model="noteForm.title"
                        required
                        type="text"
                        placeholder="Contoh: Pengiriman Perdana ke Luar Pulau"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-sm"
                    />
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#202820] mb-1">Cerita & Catatan Perkembangan</label>
                    <textarea
                        v-model="noteForm.note"
                        required
                        rows="3"
                        placeholder="Tulis pengalaman, pembelajaran, atau pencapaian hari ini..."
                        class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-sm"
                    ></textarea>
                </div>

                <button type="submit" class="w-full py-3 rounded-xl bg-[#164B32] hover:bg-[#2D7A4A] text-white text-sm font-semibold cursor-pointer">
                    Simpan ke Jejak Perkembangan
                </button>
            </form>
        </div>
    </div>
</template>

<script setup>
import { ref, reactive, computed } from 'vue';
import { store, showToast } from '../../../store/ecosystem';

const LOG_KEY = 'pusgenri_umkm_logs_v1';
const myUmkm = computed(() => store.umkms.find((u) => u.id === store.currentUser.umkmId) || store.umkms[0]);
const myConsultations = computed(() => store.consultations.filter((c) => c.umkmId === myUmkm.value.id));

const stages = [
    { label: 'Verifikasi Awal', min: 10 },
    { label: 'Digitalisasi Katalog', min: 35 },
    { label: 'Kemasan & Branding', min: 55 },
    { label: 'Legalitas & PIRT', min: 75 },
    { label: 'Mandiri & Ekspor', min: 90 },
];

const personalLogs = ref(
    JSON.parse(
        localStorage.getItem(LOG_KEY) ||
            JSON.stringify([
                {
                    id: 'log-1',
                    title: 'Terverifikasi Resmi sebagai UMKM Binaan PUSGENRI',
                    date: '10 Nov 2026',
                    badge: 'Pencapaian',
                    note: 'Titik lokasi toko dan foto usaha telah diverifikasi. Website toko mandiri resmi aktif.',
                },
                {
                    id: 'log-2',
                    title: 'Produk Pertama Tayang di Marketplace Nasional',
                    date: '18 Nov 2026',
                    badge: 'Tahap Usaha',
                    note: 'Berhasil mengunggah katalog produk beserta foto dan stok yang terhubung langsung.',
                },
            ])
    )
);

const timelineLogs = computed(() => {
    const consultLogs = myConsultations.value.map((c) => ({
        id: 'c-' + c.id,
        title: c.topic,
        date: c.date,
        badge: 'Mentor',
        note: `${c.mentorName} — ${c.note}`,
    }));
    return [...personalLogs.value, ...consultLogs];
});

const noteForm = reactive({ title: '', note: '' });

function addNote() {
    personalLogs.value.unshift({
        id: 'log-' + Date.now(),
        title: noteForm.title,
        date: new Date().toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' }),
        badge: 'Catatan Usaha',
        note: noteForm.note,
    });
    localStorage.setItem(LOG_KEY, JSON.stringify(personalLogs.value));
    noteForm.title = '';
    noteForm.note = '';
    showToast('Catatan tahapan berhasil direkam ke jejak perkembangan!');
}
</script>
