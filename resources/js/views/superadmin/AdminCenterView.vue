<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">
        <!-- Header -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <span class="px-3 py-1 rounded-full bg-[#E6F0E6] text-[#164B32] text-xs font-bold">
                    PUSGENRI Command Center Pusat • Kementerian Kehutanan RI
                </span>
                <h1 class="font-display font-bold text-2xl sm:text-3xl text-[#202820] mt-2">
                    Monitoring Ekosistem UMKM Nasional
                </h1>
                <p class="text-sm text-[#69736A] mt-0.5">
                    Pantau persebaran wilayah, verifikasi, stok, transaksi, pendampingan mentor, dan kelola formulir nasional (Data Simulasi).
                </p>
            </div>

            <div class="flex flex-wrap gap-2.5">
                <router-link
                    to="/peta"
                    class="px-4 py-2.5 rounded-xl border border-[#D8E2D8] bg-white hover:bg-[#E6F0E6] text-[#164B32] text-xs sm:text-sm font-semibold"
                >
                    Buka Peta Heatmap Besar
                </router-link>
                <button
                    type="button"
                    @click="exportNationalCsv"
                    class="px-4 py-2.5 rounded-xl bg-[#164B32] hover:bg-[#2D7A4A] text-white text-xs sm:text-sm font-semibold cursor-pointer"
                >
                    Unduh Laporan Nasional (CSV)
                </button>
            </div>
        </div>

        <!-- National KPIs -->
        <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
            <div class="bg-[#EBF7EE] rounded-2xl border border-[#CBE7D2] p-4">
                <div class="text-xs font-semibold text-[#164B32]">Total UMKM Terdaftar</div>
                <div class="font-display font-extrabold text-2xl sm:text-3xl text-[#164B32] mt-1">{{ store.umkms.length }}</div>
                <div class="text-xs text-[#2D7A4A] mt-1">{{ provinceCount }} provinsi terjangkau</div>
            </div>
            <div class="bg-[#EBF4FC] rounded-2xl border border-[#CBE0F5] p-4">
                <div class="text-xs font-semibold text-sky-900">UMKM Terverifikasi</div>
                <div class="font-display font-extrabold text-2xl sm:text-3xl text-sky-950 mt-1">{{ verifiedCount }}</div>
                <div class="text-xs text-sky-800 mt-1">{{ pendingCount }} menunggu / butuh dampingan</div>
            </div>
            <div class="bg-[#F4EEFB] rounded-2xl border border-[#E0D1F5] p-4">
                <div class="text-xs font-semibold text-purple-900">Total Produk Aktif</div>
                <div class="font-display font-extrabold text-2xl sm:text-3xl text-purple-950 mt-1">{{ store.products.length }}</div>
                <div class="text-xs text-purple-800 mt-1">{{ lowStockCount }} stok menipis</div>
            </div>
            <div class="bg-[#FEF5E7] rounded-2xl border border-[#F9DFB8] p-4">
                <div class="text-xs font-semibold text-amber-900">Total Pesanan</div>
                <div class="font-display font-extrabold text-2xl sm:text-3xl text-amber-950 mt-1">{{ store.orders.length }}</div>
                <div class="text-xs text-amber-800 mt-1">Lintas marketplace & toko</div>
            </div>
            <div class="col-span-2 lg:col-span-1 bg-[#FBEAE9] rounded-2xl border border-[#F5D2D0] p-4">
                <div class="text-xs font-semibold text-rose-900">Total Nilai Transaksi</div>
                <div class="font-display font-extrabold text-xl sm:text-2xl text-rose-950 mt-1">{{ formatRupiah(nationalGmv) }}</div>
                <div class="text-xs text-rose-800 mt-1">Data simulasi nasional</div>
            </div>
        </div>

        <!-- Command Center Tabs -->
        <div class="flex flex-wrap gap-2">
            <button
                type="button"
                @click="activeTab = 'overview'"
                class="px-4 py-2 rounded-xl text-xs font-bold cursor-pointer transition-colors"
                :class="activeTab === 'overview' ? 'bg-[#164B32] text-white' : 'bg-white border border-[#E6ECE6] text-[#202820]'"
            >
                Ringkasan & Peta Nasional
            </button>
            <button
                type="button"
                @click="activeTab = 'monitoring'"
                class="px-4 py-2 rounded-xl text-xs font-bold cursor-pointer transition-colors"
                :class="activeTab === 'monitoring' ? 'bg-[#164B32] text-white' : 'bg-white border border-[#E6ECE6] text-[#202820]'"
            >
                Monitoring Detail UMKM ({{ filteredUmkms.length }})
            </button>
            <button
                type="button"
                @click="activeTab = 'form'"
                class="px-4 py-2 rounded-xl text-xs font-bold cursor-pointer transition-colors"
                :class="activeTab === 'form' ? 'bg-[#164B32] text-white' : 'bg-white border border-[#E6ECE6] text-[#202820]'"
            >
                Kustomisasi Formulir Verifikasi ({{ formFields.length }})
            </button>
        </div>

        <!-- TAB 1: OVERVIEW (MAP + REGIONAL DISTRIBUTION + ATTENTION) -->
        <div v-if="activeTab === 'overview'" class="space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <div class="lg:col-span-7">
                    <IndonesiaMap
                        :umkms="store.umkms"
                        @open-explorer="(prov) => $router.push(prov ? { path: '/peta', query: { provinsi: prov } } : '/peta')"
                        @open-umkm="(u) => (selectedUmkm = u)"
                    />
                </div>

                <div class="lg:col-span-5 bg-white rounded-3xl border border-[#E6ECE6] p-5 flex flex-col justify-between space-y-4">
                    <div>
                        <h2 class="font-display font-bold text-lg text-[#202820] mb-3">Persebaran per Wilayah</h2>
                        <div class="space-y-2.5">
                            <div v-for="r in regionalDistribution" :key="r.region" class="space-y-1">
                                <div class="flex justify-between text-xs font-semibold">
                                    <span class="text-[#202820]">{{ r.region }}</span>
                                    <span class="text-[#164B32]">{{ r.count }} UMKM ({{ r.pct }}%)</span>
                                </div>
                                <div class="w-full h-2.5 rounded-full bg-[#F0F4F0] overflow-hidden">
                                    <div class="h-full rounded-full bg-[#164B32]" :style="{ width: r.pct + '%' }"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-[#F0F4F0]">
                        <h3 class="font-display font-bold text-sm text-[#202820] mb-2">Prioritas Tindak Lanjut</h3>
                        <div class="space-y-2 max-h-40 overflow-y-auto">
                            <div
                                v-for="alert in attentionList.slice(0, 4)"
                                :key="alert.umkm.id"
                                class="p-3 rounded-xl bg-amber-50/70 border border-amber-200 flex items-center justify-between gap-2 text-xs"
                            >
                                <div class="min-w-0">
                                    <div class="font-bold text-[#202820] truncate">{{ alert.umkm.name }}</div>
                                    <div class="text-amber-900 truncate">{{ alert.reason }}</div>
                                </div>
                                <button
                                    type="button"
                                    @click="selectedUmkm = alert.umkm"
                                    class="px-3 py-1.5 rounded-lg bg-white border border-amber-300 font-semibold shrink-0 cursor-pointer"
                                >
                                    Periksa
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 2: DETAILED MONITORING TABLE -->
        <div v-if="activeTab === 'monitoring'" class="bg-white rounded-3xl border border-[#E6ECE6] p-5 sm:p-6 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="font-display font-bold text-xl text-[#202820]">Data Monitoring Rinci Seluruh UMKM</h2>
                <div class="flex flex-wrap gap-2">
                    <input
                        v-model="searchQuery"
                        type="text"
                        placeholder="Cari UMKM, pengelola, kota..."
                        class="px-3.5 py-2 rounded-xl border border-[#D8E2D8] bg-[#F8FAF7] text-sm"
                    />
                    <select v-model="regionFilter" class="px-3.5 py-2 rounded-xl border border-[#D8E2D8] text-sm bg-[#F8FAF7]">
                        <option value="Semua">Semua Wilayah</option>
                        <option value="Sumatera">Sumatera</option>
                        <option value="Jawa">Jawa</option>
                        <option value="Kalimantan">Kalimantan</option>
                        <option value="Sulawesi">Sulawesi</option>
                        <option value="Bali & Nusa Tenggara">Bali & Nusa Tenggara</option>
                        <option value="Maluku & Papua">Maluku & Papua</option>
                    </select>
                    <select v-model="statusFilter" class="px-3.5 py-2 rounded-xl border border-[#D8E2D8] text-sm bg-[#F8FAF7]">
                        <option value="Semua">Semua Status</option>
                        <option value="Menunggu Verifikasi">Menunggu Verifikasi</option>
                        <option value="Terverifikasi">Terverifikasi</option>
                        <option value="Perlu Pendampingan">Perlu Pendampingan</option>
                    </select>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-[#E6ECE6] text-xs uppercase text-[#69736A] bg-[#F8FAF7]">
                        <tr>
                            <th class="py-3 px-3">Nama UMKM</th>
                            <th class="py-3 px-3">Pengelola</th>
                            <th class="py-3 px-3">Kabupaten & Provinsi</th>
                            <th class="py-3 px-3">Mentor</th>
                            <th class="py-3 px-3">Produk</th>
                            <th class="py-3 px-3">Progres</th>
                            <th class="py-3 px-3">Status</th>
                            <th class="py-3 px-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F0F4F0]">
                        <tr v-for="u in visibleUmkms" :key="u.id" class="hover:bg-[#F8FAF7]">
                            <td class="py-3.5 px-3 font-bold text-[#202820]">{{ u.name }}</td>
                            <td class="py-3.5 px-3 text-[#69736A]">{{ u.owner }}</td>
                            <td class="py-3.5 px-3">{{ u.city }}, {{ u.province }}</td>
                            <td class="py-3.5 px-3 text-xs font-medium text-[#2D7A4A]">{{ u.assignedMentorName || '-' }}</td>
                            <td class="py-3.5 px-3 font-semibold">{{ productCountFor(u.id) }}</td>
                            <td class="py-3.5 px-3 font-bold text-[#164B32]">{{ u.mentorshipProgress }}%</td>
                            <td class="py-3.5 px-3">
                                <span
                                    class="px-2.5 py-1 rounded-full text-xs font-semibold"
                                    :class="u.status === 'Terverifikasi' ? 'bg-[#E6F0E6] text-[#164B32]' : 'bg-amber-100 text-amber-900'"
                                >
                                    {{ u.status }}
                                </span>
                            </td>
                            <td class="py-3.5 px-3 text-right">
                                <button
                                    type="button"
                                    @click="selectedUmkm = u"
                                    class="px-3.5 py-1.5 rounded-xl bg-[#164B32] text-white text-xs font-semibold cursor-pointer"
                                >
                                    Detail Lengkap
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <button
                v-if="filteredUmkms.length > showLimit"
                type="button"
                @click="showLimit += 15"
                class="w-full py-2.5 rounded-xl border border-[#D8E2D8] bg-[#F8FAF7] text-xs font-bold text-[#164B32] cursor-pointer"
            >
                Tampilkan Lebih Banyak ({{ filteredUmkms.length - showLimit }} UMKM lainnya)
            </button>
        </div>

        <!-- TAB 3: CUSTOM GOOGLE FORM BUILDER -->
        <div v-if="activeTab === 'form'" class="bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-5">
            <div>
                <h2 class="font-display font-bold text-xl text-[#202820]">
                    Kustomisasi Formulir Verifikasi UMKM (Ala Google Form)
                </h2>
                <p class="text-sm text-[#69736A] mt-0.5">
                    Pertanyaan di bawah ini wajib diisi oleh setiap UMKM baru sebelum akunnya dapat diaktifkan.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <div class="lg:col-span-7 space-y-2.5">
                    <div
                        v-for="(f, idx) in formFields"
                        :key="f.id"
                        class="p-4 rounded-2xl bg-[#F8FAF7] border border-[#E6ECE6] flex items-center justify-between gap-3"
                    >
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-bold text-[#164B32]">#{{ idx + 1 }}</span>
                                <span class="font-semibold text-sm text-[#202820]">{{ f.label }}</span>
                                <span v-if="f.required" class="px-2 py-0.5 rounded-full bg-rose-100 text-rose-800 text-[10px] font-bold">Wajib</span>
                            </div>
                            <div class="text-xs text-[#69736A] mt-0.5">Tipe isian: {{ f.type }}</div>
                        </div>
                        <button
                            type="button"
                            @click="removeField(f.id)"
                            class="px-3 py-1.5 rounded-xl border border-rose-200 bg-rose-50 text-rose-700 text-xs font-semibold cursor-pointer"
                        >
                            Hapus
                        </button>
                    </div>
                </div>

                <form @submit.prevent="addField" class="lg:col-span-5 p-5 rounded-2xl bg-[#EBF7EE] border border-[#CBE7D2] space-y-3 h-fit">
                    <h3 class="font-display font-bold text-base text-[#164B32]">Tambah Pertanyaan Baru</h3>
                    <div>
                        <label class="block text-xs font-semibold text-[#202820] mb-1">Label Pertanyaan</label>
                        <input v-model="newField.label" required type="text" placeholder="Contoh: Nomor NPWP / NIB (Jika Ada)" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] bg-white text-sm" />
                    </div>
                    <div class="grid grid-cols-2 gap-2.5">
                        <div>
                            <label class="block text-xs font-semibold text-[#202820] mb-1">Tipe Jawaban</label>
                            <select v-model="newField.type" class="w-full px-3 py-2.5 rounded-xl border border-[#D8E2D8] bg-white text-sm">
                                <option value="text">Teks Singkat</option>
                                <option value="textarea">Paragraf</option>
                                <option value="select">Pilihan Dropdown</option>
                            </select>
                        </div>
                        <div class="flex items-end pb-2">
                            <label class="flex items-center gap-2 text-xs font-semibold text-[#202820] cursor-pointer">
                                <input type="checkbox" v-model="newField.required" class="accent-[#164B32]" />
                                <span>Wajib diisi</span>
                            </label>
                        </div>
                    </div>
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-[#164B32] text-white text-xs font-semibold cursor-pointer">
                        + Tambahkan ke Formulir
                    </button>
                </form>
            </div>
        </div>

        <!-- COMPREHENSIVE UMKM MONITORING DETAIL DRAWER -->
        <Teleport to="body">
            <div v-if="selectedUmkm" class="fixed inset-0 z-50 flex justify-end">
                <div class="fixed inset-0 bg-black/45" @click="selectedUmkm = null"></div>
                <div class="relative z-10 w-full max-w-xl bg-white h-full shadow-2xl p-6 overflow-y-auto space-y-5">
                    <div class="flex items-center justify-between pb-4 border-b border-[#E6ECE6]">
                        <div>
                            <span class="text-xs font-semibold text-[#2D7A4A]">{{ selectedUmkm.city }}, {{ selectedUmkm.province }}</span>
                            <h3 class="font-display font-bold text-xl text-[#202820]">{{ selectedUmkm.name }}</h3>
                        </div>
                        <button type="button" @click="selectedUmkm = null" class="p-2 rounded-full hover:bg-[#F8FAF7] cursor-pointer">
                            <X class="w-5 h-5" />
                        </button>
                    </div>

                    <img :src="selectedUmkm.storePhoto || selectedUmkm.bannerImage" alt="Foto Toko" class="w-full h-44 object-cover rounded-2xl border border-[#E6ECE6]" />

                    <div class="grid grid-cols-2 gap-3 text-xs">
                        <div class="p-3 rounded-xl bg-[#F8FAF7]">
                            <div class="text-[#69736A]">Pengelola & Kontak</div>
                            <div class="font-bold text-[#202820]">{{ selectedUmkm.owner }}</div>
                            <div class="text-[#2D7A4A]">{{ selectedUmkm.phone }}</div>
                        </div>
                        <div class="p-3 rounded-xl bg-[#F8FAF7]">
                            <div class="text-[#69736A]">Mentor & Tahap</div>
                            <div class="font-bold text-[#164B32]">{{ selectedUmkm.assignedMentorName || 'Belum ditugaskan' }}</div>
                            <div>{{ selectedUmkm.mentorshipStage }} ({{ selectedUmkm.mentorshipProgress }}%)</div>
                        </div>
                        <div class="col-span-2 p-3 rounded-xl bg-[#F8FAF7]">
                            <div class="text-[#69736A]">Alamat & GPS Toko</div>
                            <div class="font-bold text-[#202820]">{{ selectedUmkm.storeAddress }}</div>
                            <div class="text-[#2D7A4A]">{{ selectedUmkm.latitude }}, {{ selectedUmkm.longitude }}</div>
                        </div>
                    </div>

                    <!-- Products & Stock -->
                    <div>
                        <h4 class="font-display font-bold text-sm mb-2">Produk & Stok Terkini ({{ selectedUmkmProducts.length }})</h4>
                        <div v-if="selectedUmkmProducts.length === 0" class="text-xs text-[#69736A]">Belum ada produk diunggah.</div>
                        <div class="space-y-2">
                            <div
                                v-for="p in selectedUmkmProducts"
                                :key="p.id"
                                class="p-3 rounded-xl border border-[#E6ECE6] flex items-center justify-between text-xs"
                            >
                                <div>
                                    <div class="font-semibold text-[#202820]">{{ p.name }}</div>
                                    <div class="text-[#69736A]">{{ formatRupiah(p.price) }} • Terjual {{ p.sold }}</div>
                                </div>
                                <span
                                    class="px-2.5 py-1 rounded-full font-bold"
                                    :class="p.stock <= 5 ? 'bg-amber-100 text-amber-900' : 'bg-[#E6F0E6] text-[#164B32]'"
                                >
                                    Stok: {{ p.stock }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Orders / Transactions -->
                    <div>
                        <h4 class="font-display font-bold text-sm mb-2">Riwayat Transaksi ({{ selectedUmkmOrders.length }})</h4>
                        <div v-if="selectedUmkmOrders.length === 0" class="text-xs text-[#69736A]">Belum ada transaksi tercatat.</div>
                        <div class="space-y-2">
                            <div
                                v-for="o in selectedUmkmOrders"
                                :key="o.id"
                                class="p-3 rounded-xl bg-[#F8FAF7] border border-[#E6ECE6] flex items-center justify-between text-xs"
                            >
                                <div>
                                    <div class="font-bold text-[#202820]">{{ o.id }} • {{ o.buyerName }}</div>
                                    <div class="text-[#69736A]">{{ o.createdAt }} • {{ o.status }}</div>
                                </div>
                                <span class="font-bold text-[#164B32]">{{ formatRupiah(o.total) }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="pt-3 flex flex-wrap gap-2.5">
                        <button
                            v-if="selectedUmkm.verificationStatus !== 'verified'"
                            type="button"
                            @click="verifyUmkm(selectedUmkm)"
                            class="flex-1 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-center text-xs font-semibold cursor-pointer"
                        >
                            Setujui & Verifikasi UMKM
                        </button>
                        <a
                            :href="`/toko/${selectedUmkm.id}`"
                            target="_blank"
                            class="flex-1 py-2.5 rounded-xl bg-[#164B32] text-white text-center text-xs font-semibold"
                        >
                            Buka Website UMKM ↗
                        </a>
                    </div>
                </div>
            </div>
        </Teleport>
    </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted } from 'vue';
import { X } from 'lucide-vue-next';
import { store, formatRupiah, showToast, loadEcosystem } from '../../store/ecosystem';
import IndonesiaMap from '../../components/IndonesiaMap.vue';

const activeTab = ref('overview');
const searchQuery = ref('');
const regionFilter = ref('Semua');
const statusFilter = ref('Semua');
const showLimit = ref(15);
const selectedUmkm = ref(null);
const formFields = ref([]);
const newField = reactive({ label: '', type: 'text', required: true });

onMounted(async () => {
    try {
        const res = await fetch('/api/verification/fields');
        if (res.ok) {
            const data = await res.json();
            formFields.value = data.fields || [];
        }
    } catch {
        // Ignore
    }
});

const provinceCount = computed(() => new Set(store.umkms.map((u) => u.province)).size);
const verifiedCount = computed(() => store.umkms.filter((u) => u.status === 'Terverifikasi').length);
const pendingCount = computed(() => store.umkms.length - verifiedCount.value);
const lowStockCount = computed(() => store.products.filter((p) => p.stock <= 5).length);
const nationalGmv = computed(() => store.orders.reduce((s, o) => s + o.total, 0));

const regionalDistribution = computed(() => {
    const counts = {};
    for (const u of store.umkms) {
        counts[u.region] = (counts[u.region] || 0) + 1;
    }
    const total = store.umkms.length || 1;
    return Object.entries(counts)
        .map(([region, count]) => ({ region, count, pct: Math.round((count / total) * 100) }))
        .sort((a, b) => b.count - a.count);
});

const filteredUmkms = computed(() => {
    return store.umkms.filter((u) => {
        if (regionFilter.value !== 'Semua' && u.region !== regionFilter.value) return false;
        if (statusFilter.value !== 'Semua' && u.status !== statusFilter.value) return false;
        if (searchQuery.value.trim()) {
            const q = searchQuery.value.toLowerCase();
            if (!u.name.toLowerCase().includes(q) && !u.owner.toLowerCase().includes(q) && !u.city.toLowerCase().includes(q) && !u.province.toLowerCase().includes(q)) {
                return false;
            }
        }
        return true;
    });
});

const visibleUmkms = computed(() => filteredUmkms.value.slice(0, showLimit.value));

const selectedUmkmProducts = computed(() =>
    selectedUmkm.value ? store.products.filter((p) => p.umkmId === selectedUmkm.value.id) : []
);
const selectedUmkmOrders = computed(() =>
    selectedUmkm.value ? store.orders.filter((o) => o.umkmId === selectedUmkm.value.id) : []
);

const attentionList = computed(() => {
    const list = [];
    for (const u of store.umkms) {
        const low = store.products.find((p) => p.umkmId === u.id && p.stock <= 5);
        if (u.status !== 'Terverifikasi') {
            list.push({ umkm: u, reason: u.status });
        } else if (low) {
            list.push({ umkm: u, reason: `Stok ${low.name} tersisa ${low.stock} unit` });
        }
    }
    return list;
});

function productCountFor(umkmId) {
    return store.products.filter((p) => p.umkmId === umkmId).length;
}

async function verifyUmkm(umkm) {
    try {
        const res = await fetch(`/api/admin-wilayah/umkms/${umkm.id}/verify`, {
            method: 'PATCH',
            headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
            body: JSON.stringify({ status: 'Terverifikasi' }),
        });
        if (!res.ok) throw new Error();
        await loadEcosystem();
        selectedUmkm.value = store.umkms.find((u) => u.id === umkm.id) || null;
        showToast(`${umkm.name} berhasil diverifikasi! Akun UMKM kini aktif.`);
    } catch {
        showToast('Gagal memverifikasi UMKM.', 'error');
    }
}

async function addField() {
    try {
        const res = await fetch('/api/verification/fields', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
            body: JSON.stringify({
                label: newField.label,
                type: newField.type,
                required: newField.required,
                options: newField.type === 'select' ? ['Ya', 'Tidak'] : null,
            }),
        });
        if (!res.ok) throw new Error();
        const data = await res.json();
        formFields.value.push(data.field);
        newField.label = '';
        showToast('Pertanyaan baru ditambahkan ke formulir verifikasi.');
    } catch {
        showToast('Gagal menambah pertanyaan.', 'error');
    }
}

async function removeField(id) {
    try {
        await fetch(`/api/verification/fields/${id}`, { method: 'DELETE' });
        formFields.value = formFields.value.filter((f) => f.id !== id);
        showToast('Pertanyaan dihapus dari formulir.');
    } catch {
        showToast('Gagal menghapus pertanyaan.', 'error');
    }
}

function exportNationalCsv() {
    const rows = [
        ['Nama UMKM', 'Pengelola', 'Kabupaten/Kota', 'Provinsi', 'Wilayah', 'Mentor', 'Progres', 'Status'],
        ...store.umkms.map((u) => [u.name, u.owner, u.city, u.province, u.region, u.assignedMentorName || '-', u.mentorshipProgress + '%', u.status]),
    ];
    const csv = rows.map((r) => r.join(',')).join('\n');
    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'laporan-nasional-umkm-pusgenri.csv';
    a.click();
    URL.revokeObjectURL(url);
    showToast('Laporan Nasional UMKM (CSV) berhasil diunduh!');
}
</script>
