<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">
        <WilayahShellHeader title="Dashboard Wilayah" />

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="bg-[#EBF7EE] rounded-2xl border border-[#CBE7D2] p-4">
                <div class="text-xs font-semibold text-[#164B32]">Total UMKM Binaan</div>
                <div class="font-display font-extrabold text-3xl text-[#164B32] mt-1">{{ regionUmkms.length }}</div>
                <div class="text-[11px] text-[#2D7A4A] mt-1">{{ provincesInRegion.length }} provinsi aktif</div>
            </div>
            <div class="bg-[#EBF4FC] rounded-2xl border border-[#CBE0F5] p-4">
                <div class="text-xs font-semibold text-sky-900">UMKM Aktif & Terverifikasi</div>
                <div class="font-display font-extrabold text-3xl text-sky-950 mt-1">{{ verifiedInRegion }}</div>
                <div class="text-[11px] text-sky-800 mt-1">{{ Math.round((verifiedInRegion / Math.max(1, regionUmkms.length)) * 100) }}% terverifikasi</div>
            </div>
            <div class="bg-[#FEF5E7] rounded-2xl border border-[#F9DFB8] p-4">
                <div class="text-xs font-semibold text-amber-900">Perlu Perhatian / Verifikasi</div>
                <div class="font-display font-extrabold text-3xl text-amber-950 mt-1">{{ attentionCount }}</div>
                <div class="text-[11px] text-amber-800 mt-1">Butuh verifikasi / pendampingan</div>
            </div>
            <div class="bg-[#F4EEFB] rounded-2xl border border-[#E0D1F5] p-4">
                <div class="text-xs font-semibold text-purple-900">UMKM Berkembang Pesat</div>
                <div class="font-display font-extrabold text-3xl text-purple-950 mt-1">{{ fastGrowingCount }}</div>
                <div class="text-[11px] text-purple-800 mt-1">Skor pertumbuhan ≥ 80%</div>
            </div>
            <div class="bg-white rounded-2xl border border-[#E6ECE6] p-4">
                <div class="text-xs font-semibold text-[#69736A]">Total Produk Wilayah</div>
                <div class="font-display font-extrabold text-2xl text-[#202820] mt-1">{{ regionProducts.length }}</div>
            </div>
            <div class="bg-white rounded-2xl border border-[#E6ECE6] p-4">
                <div class="text-xs font-semibold text-[#69736A]">Total Transaksi Wilayah</div>
                <div class="font-display font-extrabold text-2xl text-[#202820] mt-1">{{ regionOrders.length }}</div>
            </div>
            <div class="bg-white rounded-2xl border border-[#E6ECE6] p-4">
                <div class="text-xs font-semibold text-[#69736A]">Total Omzet (Simulasi)</div>
                <div class="font-display font-extrabold text-xl text-[#164B32] mt-1">{{ formatRupiah(regionGmv) }}</div>
            </div>
            <div class="bg-white rounded-2xl border border-[#E6ECE6] p-4">
                <div class="text-xs font-semibold text-[#69736A]">Mentor Bertugas</div>
                <div class="font-display font-extrabold text-2xl text-[#202820] mt-1">{{ mentorStats.length }}</div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-5 bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-4">
                <div>
                    <h2 class="font-display font-bold text-lg text-[#202820]">Grafik Pertumbuhan Bulanan</h2>
                    <p class="text-xs text-[#69736A]">Perkembangan omzet & keaktifan wilayah {{ selectedRegion }} (Simulasi)</p>
                </div>
                <div class="h-48 flex items-end gap-3 pt-4">
                    <div v-for="b in regionalTrend" :key="b.label" class="flex-1 flex flex-col items-center gap-1.5">
                        <span class="text-[10px] font-bold text-[#164B32]">{{ b.val }}</span>
                        <div class="w-full rounded-t-xl bg-gradient-to-t from-[#164B32] to-[#3B945E]" :style="{ height: b.pct + '%' }"></div>
                        <span class="text-[11px] text-[#69736A]">{{ b.label }}</span>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7">
                <IndonesiaMap
                    :umkms="regionUmkms"
                    @open-explorer="() => $router.push('/peta')"
                    @open-umkm="(u) => (inspectUmkm = u)"
                />
            </div>
        </div>

        <WilayahUmkmDrawer />
    </div>
</template>

<script setup>
import { onMounted } from 'vue';
import { formatRupiah } from '../../store/ecosystem';
import { useWilayahData } from '../../composables/useWilayahData';
import WilayahShellHeader from '../../components/admin-wilayah/WilayahShellHeader.vue';
import WilayahUmkmDrawer from '../../components/admin-wilayah/WilayahUmkmDrawer.vue';
import IndonesiaMap from '../../components/IndonesiaMap.vue';

const {
    selectedRegion,
    inspectUmkm,
    regionUmkms,
    provincesInRegion,
    verifiedInRegion,
    attentionCount,
    fastGrowingCount,
    regionProducts,
    regionOrders,
    regionGmv,
    mentorStats,
    loadWilayahMentors,
} = useWilayahData();

const regionalTrend = [
    { label: 'Jul', val: '12jt', pct: 40 },
    { label: 'Agu', val: '15jt', pct: 52 },
    { label: 'Sep', val: '18jt', pct: 64 },
    { label: 'Okt', val: '21jt', pct: 75 },
    { label: 'Nov', val: '25jt', pct: 88 },
    { label: 'Des', val: '29jt', pct: 100 },
];

onMounted(() => {
    loadWilayahMentors();
});
</script>
