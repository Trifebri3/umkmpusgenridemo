<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">
        <!-- Header -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <span class="px-3 py-1 rounded-full bg-[#EBF4FC] text-sky-900 text-xs font-bold">
                    Portal Koordinator Wilayah PUSGENRI
                </span>
                <h1 class="font-display font-bold text-2xl sm:text-3xl text-[#202820] mt-2">
                    Manajemen & Verifikasi Wilayah {{ selectedRegion }}
                </h1>
                <p class="text-sm text-[#69736A] mt-0.5">
                    Periksa formulir pendaftaran, verifikasi lokasi toko, tugaskan mentor, dan pantau performa UMKM di wilayah Anda.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <select
                    v-model="selectedRegion"
                    class="px-4 py-2.5 rounded-xl bg-white border border-[#D8E2D8] text-sm font-semibold text-[#202820]"
                >
                    <option value="Jawa">Wilayah Jawa</option>
                    <option value="Sumatera">Wilayah Sumatera</option>
                    <option value="Kalimantan">Wilayah Kalimantan</option>
                    <option value="Sulawesi">Wilayah Sulawesi</option>
                    <option value="Bali & Nusa Tenggara">Bali & Nusa Tenggara</option>
                    <option value="Maluku & Papua">Maluku & Papua</option>
                </select>
                <button
                    type="button"
                    @click="exportRegionalCsv"
                    class="px-4 py-2.5 rounded-xl bg-[#164B32] hover:bg-[#2D7A4A] text-white text-xs sm:text-sm font-semibold cursor-pointer"
                >
                    Unduh Laporan Wilayah (CSV)
                </button>
            </div>
        </div>

        <!-- 4 Regional KPI Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-[#EBF7EE] rounded-2xl border border-[#CBE7D2] p-5">
                <div class="text-xs font-semibold text-[#164B32]">Total UMKM Wilayah {{ selectedRegion }}</div>
                <div class="font-display font-extrabold text-3xl text-[#164B32] mt-1">{{ regionUmkms.length }}</div>
                <div class="text-xs text-[#2D7A4A] mt-1">{{ provincesInRegion.length }} provinsi terjangkau</div>
            </div>
            <div class="bg-[#EBF4FC] rounded-2xl border border-[#CBE0F5] p-5">
                <div class="text-xs font-semibold text-sky-900">Sudah Terverifikasi</div>
                <div class="font-display font-extrabold text-3xl text-sky-950 mt-1">{{ verifiedInRegion }}</div>
                <div class="text-xs text-sky-800 mt-1">Aktif di marketplace & website</div>
            </div>
            <div class="bg-[#FEF5E7] rounded-2xl border border-[#F9DFB8] p-5">
                <div class="text-xs font-semibold text-amber-900">Menunggu / Perlu Pendampingan</div>
                <div class="font-display font-extrabold text-3xl text-amber-950 mt-1">{{ attentionCount }}</div>
                <div class="text-xs text-amber-800 mt-1">Prioritas tindak lanjut</div>
            </div>
            <div class="bg-[#F4EEFB] rounded-2xl border border-[#E0D1F5] p-5">
                <div class="text-xs font-semibold text-purple-900">Sudah Punya Mentor</div>
                <div class="font-display font-extrabold text-3xl text-purple-950 mt-1">{{ mentoredCount }}</div>
                <div class="text-xs text-purple-800 mt-1">Dalam pendampingan aktif</div>
            </div>
        </div>

        <!-- Sub-view Tabs -->
        <div class="flex flex-wrap gap-2">
            <button
                type="button"
                @click="activeSubTab = 'list'"
                class="px-4 py-2 rounded-xl text-xs font-bold cursor-pointer transition-colors"
                :class="activeSubTab === 'list' ? 'bg-[#164B32] text-white' : 'bg-white border border-[#E6ECE6] text-[#202820]'"
            >
                Verifikasi & Penugasan Mentor ({{ filteredUmkms.length }})
            </button>
            <button
                type="button"
                @click="activeSubTab = 'stock'"
                class="px-4 py-2 rounded-xl text-xs font-bold cursor-pointer transition-colors"
                :class="activeSubTab === 'stock' ? 'bg-[#164B32] text-white' : 'bg-white border border-[#E6ECE6] text-[#202820]'"
            >
                Monitoring Stok & Produk Wilayah ({{ regionProducts.length }})
            </button>
        </div>

        <!-- TAB 1: VERIFICATION & MENTOR ASSIGNMENT -->
        <div v-if="activeSubTab === 'list'" class="bg-white rounded-3xl border border-[#E6ECE6] p-5 sm:p-6 space-y-4">
            <!-- Filters -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <input
                    v-model="searchQuery"
                    type="text"
                    placeholder="Cari nama UMKM, pemilik, atau kabupaten..."
                    class="px-4 py-2.5 rounded-xl border border-[#D8E2D8] bg-[#F8FAF7] text-sm"
                />
                <select v-model="provinceFilter" class="px-4 py-2.5 rounded-xl border border-[#D8E2D8] bg-[#F8FAF7] text-sm">
                    <option value="Semua">Semua Provinsi di {{ selectedRegion }}</option>
                    <option v-for="p in provincesInRegion" :key="p" :value="p">{{ p }}</option>
                </select>
                <select v-model="statusFilter" class="px-4 py-2.5 rounded-xl border border-[#D8E2D8] bg-[#F8FAF7] text-sm">
                    <option value="Semua">Semua Status</option>
                    <option value="Menunggu Verifikasi">Menunggu Verifikasi</option>
                    <option value="Terverifikasi">Terverifikasi</option>
                    <option value="Perlu Pendampingan">Perlu Pendampingan</option>
                </select>
            </div>

            <!-- UMKM Cards -->
            <div class="space-y-3">
                <div
                    v-for="u in visibleUmkms"
                    :key="u.id"
                    class="p-4 rounded-2xl border border-[#E6ECE6] flex flex-col lg:flex-row lg:items-center justify-between gap-4 hover:bg-[#F8FAF7]"
                >
                    <div class="flex items-center gap-4">
                        <img :src="u.storePhoto || u.bannerImage" :alt="u.name" class="w-16 h-16 rounded-xl object-cover shrink-0 border border-[#E6ECE6]" />
                        <div>
                            <div class="flex items-center gap-2 flex-wrap">
                                <h3 class="font-display font-bold text-base text-[#202820]">{{ u.name }}</h3>
                                <span
                                    class="px-2.5 py-0.5 rounded-full text-xs font-semibold"
                                    :class="u.status === 'Terverifikasi' ? 'bg-[#E6F0E6] text-[#164B32]' : 'bg-amber-100 text-amber-900'"
                                >
                                    {{ u.status }}
                                </span>
                            </div>
                            <p class="text-xs text-[#69736A] mt-0.5">{{ u.owner }} • {{ u.city }}, {{ u.province }}</p>
                            <p class="text-xs text-[#2D7A4A] mt-1">
                                Tahap: {{ u.mentorshipStage }} ({{ u.mentorshipProgress }}%) • Mentor: <strong>{{ u.assignedMentorName || 'Belum ditugaskan' }}</strong>
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <button
                            type="button"
                            @click="inspectUmkm = u"
                            class="px-3.5 py-2 rounded-xl border border-[#D8E2D8] bg-white hover:bg-[#E6F0E6] text-xs font-semibold text-[#202820] cursor-pointer"
                        >
                            Periksa Berkas & Lokasi
                        </button>

                        <select
                            :value="u.assignedMentorEmail || ''"
                            @change="(e) => assignMentor(u, e.target.value)"
                            class="px-3 py-2 rounded-xl border border-[#D8E2D8] bg-[#F8FAF7] text-xs font-semibold text-[#202820]"
                        >
                            <option value="" disabled>Tugaskan Mentor...</option>
                            <option v-for="m in mentorOptions" :key="m.email" :value="m.email">{{ m.name }}</option>
                        </select>

                        <button
                            v-if="u.status !== 'Terverifikasi'"
                            type="button"
                            @click="setVerification(u, 'Terverifikasi')"
                            class="px-4 py-2 rounded-xl bg-[#164B32] text-white text-xs font-semibold cursor-pointer"
                        >
                            Verifikasi UMKM
                        </button>
                        <button
                            v-else
                            type="button"
                            @click="setVerification(u, 'Perlu Pendampingan')"
                            class="px-4 py-2 rounded-xl border border-amber-300 bg-amber-50 text-amber-900 text-xs font-semibold cursor-pointer"
                        >
                            Tandai Pendampingan
                        </button>
                    </div>
                </div>
            </div>

            <button
                v-if="filteredUmkms.length > showLimit"
                type="button"
                @click="showLimit += 12"
                class="w-full py-2.5 rounded-xl border border-[#D8E2D8] bg-[#F8FAF7] text-xs font-bold text-[#164B32] cursor-pointer"
            >
                Tampilkan Lebih Banyak ({{ filteredUmkms.length - showLimit }} lainnya)
            </button>
        </div>

        <!-- TAB 2: REGIONAL STOCK & PRODUCTS MONITORING -->
        <div v-if="activeSubTab === 'stock'" class="bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-4">
            <h2 class="font-display font-bold text-lg text-[#202820]">Stok & Produk di Wilayah {{ selectedRegion }}</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div v-for="p in regionProducts" :key="p.id" class="p-4 rounded-2xl border border-[#E6ECE6] bg-[#F8FAF7] flex items-center gap-3.5">
                    <img :src="p.image" :alt="p.name" class="w-16 h-16 rounded-xl object-cover shrink-0" />
                    <div class="min-w-0 flex-1">
                        <div class="font-bold text-sm text-[#202820] truncate">{{ p.name }}</div>
                        <div class="text-xs text-[#69736A]">{{ p.region }} • Terjual {{ p.sold }}</div>
                        <div class="mt-1 inline-block px-2 py-0.5 rounded-full text-[11px] font-bold" :class="p.stock <= 5 ? 'bg-rose-100 text-rose-800' : 'bg-[#E6F0E6] text-[#164B32]'">
                            Stok: {{ p.stock }} unit
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- VERIFICATION & LOCATION INSPECTION DRAWER -->
        <Teleport to="body">
            <div v-if="inspectUmkm" class="fixed inset-0 z-50 flex justify-end">
                <div class="fixed inset-0 bg-black/45" @click="inspectUmkm = null"></div>
                <div class="relative z-10 w-full max-w-lg bg-white h-full shadow-2xl p-6 overflow-y-auto space-y-5">
                    <div class="flex items-center justify-between pb-4 border-b border-[#E6ECE6]">
                        <div>
                            <span class="text-xs font-bold text-[#2D7A4A]">Pemeriksaan Verifikasi Wilayah</span>
                            <h3 class="font-display font-bold text-xl text-[#202820]">{{ inspectUmkm.name }}</h3>
                        </div>
                        <button type="button" @click="inspectUmkm = null" class="p-2 rounded-full hover:bg-[#F8FAF7] cursor-pointer">
                            <X class="w-5 h-5" />
                        </button>
                    </div>

                    <img :src="inspectUmkm.storePhoto || inspectUmkm.bannerImage" alt="Foto Toko" class="w-full h-48 object-cover rounded-2xl border border-[#E6ECE6]" />

                    <div class="grid grid-cols-2 gap-3 text-xs">
                        <div class="p-3 rounded-xl bg-[#F8FAF7]">
                            <div class="text-[#69736A]">Pengelola</div>
                            <div class="font-bold text-[#202820] mt-0.5">{{ inspectUmkm.owner }}</div>
                        </div>
                        <div class="p-3 rounded-xl bg-[#F8FAF7]">
                            <div class="text-[#69736A]">WhatsApp</div>
                            <div class="font-bold text-[#202820] mt-0.5">{{ inspectUmkm.phone }}</div>
                        </div>
                        <div class="col-span-2 p-3 rounded-xl bg-[#F8FAF7]">
                            <div class="text-[#69736A]">Alamat & Titik Koordinat Toko</div>
                            <div class="font-bold text-[#202820] mt-0.5">{{ inspectUmkm.storeAddress }}</div>
                            <div class="text-[#2D7A4A] mt-0.5">GPS: {{ inspectUmkm.latitude }}, {{ inspectUmkm.longitude }}</div>
                        </div>
                    </div>

                    <div v-if="Object.keys(inspectUmkm.customFormAnswers || {}).length > 0" class="space-y-2">
                        <h4 class="font-display font-bold text-sm text-[#202820]">Jawaban Formulir Verifikasi</h4>
                        <div v-for="(val, key) in inspectUmkm.customFormAnswers" :key="key" class="p-3 rounded-xl bg-[#F8FAF7] text-xs">
                            <div class="text-[#69736A] uppercase text-[10px] font-bold">{{ key.replace(/_/g, ' ') }}</div>
                            <div class="font-semibold text-[#202820] mt-0.5">{{ val || '-' }}</div>
                        </div>
                    </div>

                    <div class="pt-3 flex gap-2.5">
                        <button
                            v-if="inspectUmkm.status !== 'Terverifikasi'"
                            type="button"
                            @click="setVerification(inspectUmkm, 'Terverifikasi'); inspectUmkm = null"
                            class="flex-1 py-3 rounded-xl bg-[#164B32] text-white text-xs font-bold cursor-pointer"
                        >
                            Setujui & Verifikasi Sekarang
                        </button>
                        <a
                            :href="`/toko/${inspectUmkm.id}`"
                            target="_blank"
                            class="flex-1 py-3 rounded-xl border border-[#D8E2D8] text-center text-xs font-bold text-[#202820]"
                        >
                            Buka Website Toko ↗
                        </a>
                    </div>
                </div>
            </div>
        </Teleport>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { X } from 'lucide-vue-next';
import { store, showToast, persistState } from '../../store/ecosystem';

const selectedRegion = ref(store.currentUser.region || 'Jawa');
const activeSubTab = ref('list');
const searchQuery = ref('');
const provinceFilter = ref('Semua');
const statusFilter = ref('Semua');
const showLimit = ref(12);
const inspectUmkm = ref(null);

const mentorOptions = [
    { email: 'mentor@pusgenri.id', name: 'Dr. Hendra Kusuma' },
    { email: 'sari.mentor@pusgenri.id', name: 'Ibu Sari Wulandari' },
    { email: 'dimas.mentor@pusgenri.id', name: 'Bapak Dimas Prasetyo' },
];

const regionUmkms = computed(() => store.umkms.filter((u) => u.region === selectedRegion.value));
const provincesInRegion = computed(() => [...new Set(regionUmkms.value.map((u) => u.province))]);
const verifiedInRegion = computed(() => regionUmkms.value.filter((u) => u.status === 'Terverifikasi').length);
const attentionCount = computed(() => regionUmkms.value.length - verifiedInRegion.value);
const mentoredCount = computed(() => regionUmkms.value.filter((u) => Boolean(u.assignedMentorEmail)).length);

const filteredUmkms = computed(() => {
    return regionUmkms.value.filter((u) => {
        if (provinceFilter.value !== 'Semua' && u.province !== provinceFilter.value) return false;
        if (statusFilter.value !== 'Semua' && u.status !== statusFilter.value) return false;
        if (searchQuery.value.trim()) {
            const q = searchQuery.value.toLowerCase();
            if (!u.name.toLowerCase().includes(q) && !u.owner.toLowerCase().includes(q) && !u.city.toLowerCase().includes(q)) return false;
        }
        return true;
    });
});

const visibleUmkms = computed(() => filteredUmkms.value.slice(0, showLimit.value));

const regionProducts = computed(() => {
    const umkmIds = new Set(regionUmkms.value.map((u) => u.id));
    return store.products.filter((p) => umkmIds.has(p.umkmId));
});

async function assignMentor(umkm, mentorEmail) {
    const m = mentorOptions.find((x) => x.email === mentorEmail);
    if (!m) return;
    try {
        const res = await fetch(`/api/admin-wilayah/umkms/${umkm.id}/assign-mentor`, {
            method: 'PATCH',
            headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
            body: JSON.stringify({ mentorEmail: m.email, mentorName: m.name }),
        });
        if (!res.ok) throw new Error();
        umkm.assignedMentorEmail = m.email;
        umkm.assignedMentorName = m.name;
        persistState();
        showToast(`${m.name} ditugaskan mendampingi ${umkm.name}.`);
    } catch {
        showToast('Gagal menugaskan mentor.', 'error');
    }
}

async function setVerification(umkm, status) {
    try {
        const res = await fetch(`/api/admin-wilayah/umkms/${umkm.id}/verify`, {
            method: 'PATCH',
            headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
            body: JSON.stringify({ status }),
        });
        if (!res.ok) throw new Error();
        umkm.status = status;
        umkm.verificationStatus = status === 'Terverifikasi' ? 'verified' : 'pending_verification';
        persistState();
        showToast(`Status ${umkm.name} diperbarui menjadi "${status}".`);
    } catch {
        showToast('Gagal memperbarui status verifikasi.', 'error');
    }
}

function exportRegionalCsv() {
    const rows = [
        ['Nama UMKM', 'Pengelola', 'Kota', 'Provinsi', 'Status', 'Mentor', 'Progres'],
        ...regionUmkms.value.map((u) => [u.name, u.owner, u.city, u.province, u.status, u.assignedMentorName || '-', u.mentorshipProgress + '%']),
    ];
    const csv = rows.map((r) => r.join(',')).join('\n');
    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `laporan-wilayah-${selectedRegion.value.toLowerCase()}.csv`;
    a.click();
    URL.revokeObjectURL(url);
    showToast(`Laporan Wilayah ${selectedRegion.value} berhasil diunduh!`);
}
</script>
