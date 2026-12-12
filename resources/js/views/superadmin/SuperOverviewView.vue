<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">
        <SuperShellHeader title="National Overview & Command Center" />

        <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
            <div class="bg-[#EBF7EE] rounded-2xl border border-[#CBE7D2] p-4">
                <div class="text-xs font-semibold text-[#164B32]">Total UMKM Nasional</div>
                <div class="font-display font-extrabold text-3xl text-[#164B32] mt-1">{{ store.umkms.length }}</div>
                <div class="text-xs text-[#2D7A4A] mt-1">{{ provinceCount }} provinsi terjangkau</div>
            </div>
            <div class="bg-[#EBF4FC] rounded-2xl border border-[#CBE0F5] p-4">
                <div class="text-xs font-semibold text-sky-900">UMKM Aktif & Terverifikasi</div>
                <div class="font-display font-extrabold text-3xl text-sky-950 mt-1">{{ verifiedCount }}</div>
                <div class="text-xs text-sky-800 mt-1">{{ Math.round((verifiedCount / Math.max(1, store.umkms.length)) * 100) }}% dari total binaan</div>
            </div>
            <div class="bg-[#F4EEFB] rounded-2xl border border-[#E0D1F5] p-4">
                <div class="text-xs font-semibold text-purple-900">Total Produk & Kategori</div>
                <div class="font-display font-extrabold text-3xl text-purple-950 mt-1">{{ store.products.length }}</div>
                <div class="text-xs text-purple-800 mt-1">{{ lowStockCount }} stok menipis</div>
            </div>
            <div class="bg-[#FEF5E7] rounded-2xl border border-[#F9DFB8] p-4">
                <div class="text-xs font-semibold text-amber-900">Butuh Intervensi</div>
                <div class="font-display font-extrabold text-3xl text-amber-950 mt-1">{{ pendingCount }}</div>
                <div class="text-xs text-amber-800 mt-1">Antrean verifikasi / dampingan</div>
            </div>
            <div class="col-span-2 lg:col-span-1 bg-[#FBEAE9] rounded-2xl border border-[#F5D2D0] p-4">
                <div class="text-xs font-semibold text-rose-900">Total Omzet ({{ periodFilter }})</div>
                <div class="font-display font-extrabold text-2xl text-rose-950 mt-1">{{ formatRupiah(nationalGmv) }}</div>
                <div class="text-xs text-rose-800 mt-1">Data simulasi nasional</div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-7">
                <IndonesiaMap
                    :umkms="store.umkms"
                    @open-explorer="(prov) => $router.push(prov ? { path: '/peta', query: { provinsi: prov } } : '/peta')"
                    @open-umkm="(u) => (selectedUmkm = u)"
                />
            </div>
            <div class="lg:col-span-5 bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-4">
                <h2 class="font-display font-bold text-lg text-[#202820]">National Growth Trend ({{ periodFilter }})</h2>
                <div class="h-44 flex items-end gap-3 pt-2">
                    <div v-for="b in nationalTrend" :key="b.label" class="flex-1 flex flex-col items-center gap-1.5">
                        <span class="text-[10px] font-bold text-[#164B32]">{{ b.val }}</span>
                        <div class="w-full rounded-t-xl bg-gradient-to-t from-[#164B32] to-[#3B945E]" :style="{ height: b.pct + '%' }"></div>
                        <span class="text-[11px] text-[#69736A]">{{ b.label }}</span>
                    </div>
                </div>
                <div class="pt-3 border-t border-[#F0F4F0] text-xs text-[#69736A]">
                    Seluruh angka dan grafik merupakan data simulasi terhubung dari MySQL ekosistem PUSGENRI.
                </div>
            </div>
        </div>

        <SuperUmkmDrawer />
    </div>
</template>

<script setup>
import { onMounted } from 'vue';
import { store, formatRupiah } from '../../store/ecosystem';
import { useSuperAdminData } from '../../composables/useSuperAdminData';
import SuperShellHeader from '../../components/superadmin/SuperShellHeader.vue';
import SuperUmkmDrawer from '../../components/superadmin/SuperUmkmDrawer.vue';
import IndonesiaMap from '../../components/IndonesiaMap.vue';

const {
    periodFilter,
    selectedUmkm,
    provinceCount,
    verifiedCount,
    pendingCount,
    lowStockCount,
    nationalGmv,
    loadSuperAdminData,
} = useSuperAdminData();

const nationalTrend = [
    { label: 'Jul', val: '42jt', pct: 38 },
    { label: 'Agu', val: '58jt', pct: 50 },
    { label: 'Sep', val: '74jt', pct: 64 },
    { label: 'Okt', val: '91jt', pct: 76 },
    { label: 'Nov', val: '112jt', pct: 89 },
    { label: 'Des', val: '136jt', pct: 100 },
];

onMounted(() => {
    loadSuperAdminData();
});
</script>
