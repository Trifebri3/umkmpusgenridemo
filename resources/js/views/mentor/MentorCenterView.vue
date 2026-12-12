<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">
        <!-- Header & Mentor KPIs -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <span class="px-3 py-1 rounded-full bg-[#E6F0E6] text-[#164B32] text-xs font-semibold">
                    Portal Mentor PUSGENRI • Ditugaskan oleh Admin Wilayah
                </span>
                <h1 class="font-display font-bold text-2xl sm:text-3xl text-[#202820] mt-2">
                    Pendampingan UMKM Binaan Saya
                </h1>
                <p class="text-sm text-[#69736A] mt-0.5">
                    1 mentor dapat mendampingi banyak UMKM sesuai penugasan dari Admin Wilayah PUSGENRI.
                </p>
            </div>
        </div>

        <!-- KPIs -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-[#EBF7EE] rounded-2xl border border-[#CBE7D2] p-5">
                <div class="text-xs font-semibold text-[#164B32]">UMKM Ditugaskan ke Saya</div>
                <div class="font-display font-extrabold text-3xl text-[#164B32] mt-1">{{ myAssignedUmkms.length }}</div>
                <div class="text-xs text-[#2D7A4A] mt-1">Lintas kabupaten & provinsi</div>
            </div>
            <div class="bg-[#EBF4FC] rounded-2xl border border-[#CBE0F5] p-5">
                <div class="text-xs font-semibold text-sky-900">Jadwal & Pengajuan Konsultasi</div>
                <div class="font-display font-extrabold text-3xl text-sky-950 mt-1">{{ store.consultations.length }}</div>
                <div class="text-xs text-sky-800 mt-1">Termasuk pengajuan Legalitas & Branding</div>
            </div>
            <div class="bg-[#FEF5E7] rounded-2xl border border-[#F9DFB8] p-5">
                <div class="text-xs font-semibold text-amber-900">Rata-rata Progres Binaan</div>
                <div class="font-display font-extrabold text-3xl text-amber-950 mt-1">{{ avgProgress }}%</div>
                <div class="text-xs text-amber-800 mt-1">Evaluasi pembinaan aktif</div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Left: Assigned UMKMs List (with Search & Province Filter) -->
            <div class="lg:col-span-7 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 class="font-display font-bold text-xl text-[#202820]">
                        Daftar UMKM Binaan ({{ filteredUmkms.length }})
                    </h2>
                    <div class="flex gap-2">
                        <input
                            v-model="searchQuery"
                            type="text"
                            placeholder="Cari UMKM / kota..."
                            class="px-3.5 py-2 rounded-xl border border-[#D8E2D8] bg-white text-xs"
                        />
                        <select v-model="provFilter" class="px-3 py-2 rounded-xl border border-[#D8E2D8] bg-white text-xs">
                            <option value="Semua">Semua Provinsi</option>
                            <option v-for="p in assignedProvinces" :key="p" :value="p">{{ p }}</option>
                        </select>
                    </div>
                </div>

                <div
                    v-for="u in visibleUmkms"
                    :key="u.id"
                    class="bg-white rounded-2xl border border-[#E6ECE6] p-5 space-y-3"
                >
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h3 class="font-display font-bold text-lg text-[#202820]">{{ u.name }}</h3>
                            <p class="text-xs text-[#69736A]">{{ u.owner }} • {{ u.city }}, {{ u.province }}</p>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-[#E6F0E6] text-[#164B32]">
                            {{ u.mentorshipStage }}
                        </span>
                    </div>

                    <div>
                        <div class="flex justify-between text-xs font-semibold mb-1">
                            <span class="text-[#69736A]">Progres Pembinaan</span>
                            <span class="text-[#164B32]">{{ u.mentorshipProgress }}%</span>
                        </div>
                        <div class="w-full h-2.5 rounded-full bg-[#E6F0E6] overflow-hidden">
                            <div class="h-full rounded-full bg-[#164B32] transition-all" :style="{ width: u.mentorshipProgress + '%' }"></div>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-2 pt-1">
                        <button
                            type="button"
                            @click="selectForSchedule(u)"
                            class="px-3.5 py-2 rounded-xl bg-[#164B32] text-white text-xs font-semibold cursor-pointer"
                        >
                            Buat Jadwal Konsultasi
                        </button>
                        <button
                            type="button"
                            @click="advanceProgress(u)"
                            class="px-3.5 py-2 rounded-xl border border-[#D8E2D8] text-xs font-semibold text-[#202820] hover:bg-[#F8FAF7] cursor-pointer"
                        >
                            Tambah Progres (+5%)
                        </button>
                    </div>
                </div>

                <button
                    v-if="filteredUmkms.length > showLimit"
                    type="button"
                    @click="showLimit += 10"
                    class="w-full py-2.5 rounded-xl border border-[#D8E2D8] bg-white text-xs font-bold text-[#164B32] cursor-pointer"
                >
                    Tampilkan Lebih Banyak ({{ filteredUmkms.length - showLimit }} lainnya)
                </button>
            </div>

            <!-- Right: Schedule Form & Incoming Requests -->
            <div class="lg:col-span-5 space-y-6">
                <div class="bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-4">
                    <h2 class="font-display font-bold text-lg text-[#202820]">Buat Jadwal Konsultasi Baru</h2>

                    <div>
                        <label class="block text-xs font-semibold text-[#202820] mb-1">Pilih UMKM Binaan Saya</label>
                        <select v-model="form.umkmId" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-sm">
                            <option v-for="u in myAssignedUmkms.slice(0, 50)" :key="u.id" :value="u.id">
                                {{ u.name }} ({{ u.city }})
                            </option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-[#202820] mb-1">Topik Pendampingan</label>
                        <input
                            v-model="form.topic"
                            type="text"
                            placeholder="Contoh: Foto Produk & Penentuan Harga"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-sm"
                        />
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-[#202820] mb-1">Waktu Pertemuan</label>
                        <input
                            v-model="form.date"
                            type="text"
                            placeholder="Contoh: Kamis, 19 Des 2026 • 10:00 WIB"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-sm"
                        />
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-[#202820] mb-1">Catatan Singkat untuk UMKM</label>
                        <textarea
                            v-model="form.note"
                            rows="2"
                            placeholder="Pesan persiapan untuk pelaku UMKM..."
                            class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-sm"
                        ></textarea>
                    </div>

                    <button
                        type="button"
                        @click="submitConsultation"
                        class="w-full py-3 rounded-xl bg-[#164B32] hover:bg-[#2D7A4A] text-white font-semibold text-sm cursor-pointer"
                    >
                        Simpan Jadwal Konsultasi
                    </button>
                </div>

                <div class="bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-3">
                    <h2 class="font-display font-bold text-lg text-[#202820]">Jadwal & Permintaan Masuk</h2>
                    <div
                        v-for="c in store.consultations.slice(0, 6)"
                        :key="c.id"
                        class="p-4 rounded-2xl bg-[#F8FAF7] border border-[#E6ECE6]"
                    >
                        <div class="flex items-center justify-between gap-2 text-xs font-bold">
                            <span class="text-[#164B32]">{{ c.topic }}</span>
                            <span class="px-2 py-0.5 rounded-full bg-[#E6F0E6] text-[#164B32]">{{ c.status }}</span>
                        </div>
                        <div class="text-[11px] text-[#2D7A4A] mt-1">{{ c.date }}</div>
                        <p class="text-xs text-[#69736A] mt-1">{{ c.note }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, reactive, computed } from 'vue';
import { store, showToast, updateProgressApi, createConsultationApi } from '../../store/ecosystem';

const searchQuery = ref('');
const provFilter = ref('Semua');
const showLimit = ref(10);

const myAssignedUmkms = computed(() => {
    const email = store.currentUser.email || 'mentor@pusgenri.id';
    const assigned = store.umkms.filter((u) => !u.assignedMentorEmail || u.assignedMentorEmail === email);
    return assigned.length > 0 ? assigned : store.umkms;
});

const assignedProvinces = computed(() => [...new Set(myAssignedUmkms.value.map((u) => u.province))]);

const filteredUmkms = computed(() => {
    return myAssignedUmkms.value.filter((u) => {
        if (provFilter.value !== 'Semua' && u.province !== provFilter.value) return false;
        if (searchQuery.value.trim()) {
            const q = searchQuery.value.toLowerCase();
            if (!u.name.toLowerCase().includes(q) && !u.city.toLowerCase().includes(q)) return false;
        }
        return true;
    });
});

const visibleUmkms = computed(() => filteredUmkms.value.slice(0, showLimit.value));

const avgProgress = computed(() => {
    if (!myAssignedUmkms.value.length) return 0;
    const sum = myAssignedUmkms.value.reduce((s, u) => s + u.mentorshipProgress, 0);
    return Math.round(sum / myAssignedUmkms.value.length);
});

const form = reactive({
    umkmId: store.umkms[0]?.id || 'kopi-lestari',
    topic: '',
    date: 'Jumat, 20 Des 2026 • 10:00 WIB',
    note: '',
});

function selectForSchedule(umkm) {
    form.umkmId = umkm.id;
    showToast(`Siap membuat jadwal untuk ${umkm.name}.`);
}

async function advanceProgress(umkm) {
    const nextProgress = Math.min(100, umkm.mentorshipProgress + 5);
    try {
        await updateProgressApi(umkm.id, nextProgress);
        showToast(`Progres pembinaan ${umkm.name} diperbarui menjadi ${nextProgress}%.`);
    } catch {
        showToast('Gagal memperbarui progres.', 'error');
    }
}

async function submitConsultation() {
    if (!form.topic.trim()) {
        showToast('Mohon isi topik pendampingan terlebih dahulu.', 'error');
        return;
    }
    try {
        await createConsultationApi({
            umkmId: form.umkmId,
            mentorName: store.currentUser.name,
            topic: form.topic,
            date: form.date,
            note: form.note || 'Silakan bergabung tepat waktu.',
        });
        form.topic = '';
        form.note = '';
        showToast('Jadwal konsultasi berhasil disimpan ke database dan dikirim ke Dasbor UMKM.');
    } catch {
        showToast('Gagal membuat jadwal konsultasi.', 'error');
    }
}
</script>
