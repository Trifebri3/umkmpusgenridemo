<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">
        <WilayahShellHeader title="Stok, Transaksi & Pelaporan Wilayah" />

        <!-- Monitoring Stok Produk -->
        <div class="bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="font-display font-bold text-lg text-[#202820]">Monitoring Stok & Produk Wilayah {{ selectedRegion }} ({{ filteredProducts.length }})</h2>
                    <p class="text-xs text-[#69736A]">Pantau ketersediaan stok seluruh UMKM binaan di wilayah Anda.</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <select v-model="stockFilter" class="px-3.5 py-2 rounded-xl border border-[#D8E2D8] bg-[#F8FAF7] text-xs font-semibold">
                        <option value="Semua">Semua Stok</option>
                        <option value="Kritis">Stok Menipis (≤ 5 unit)</option>
                        <option value="Aman">Stok Aman (&gt; 5 unit)</option>
                    </select>
                    <button type="button" @click="exportRegionalCsv" class="px-4 py-2 rounded-xl bg-[#164B32] text-white text-xs font-semibold cursor-pointer">
                        Unduh Laporan CSV
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div v-for="p in filteredProducts" :key="p.id" class="p-4 rounded-2xl border border-[#E6ECE6] bg-[#F8FAF7] flex items-center gap-3.5">
                    <img :src="p.image" :alt="p.name" class="w-16 h-16 rounded-xl object-cover shrink-0" />
                    <div class="min-w-0 flex-1">
                        <div class="font-bold text-sm text-[#202820] truncate">{{ p.name }}</div>
                        <div class="text-xs text-[#69736A]">{{ formatRupiah(p.price) }} • Terjual {{ p.sold }}</div>
                        <div class="mt-1 inline-block px-2 py-0.5 rounded-full text-[11px] font-bold" :class="p.stock <= 5 ? 'bg-rose-100 text-rose-800' : 'bg-[#E6F0E6] text-[#164B32]'">
                            Stok: {{ p.stock }} unit
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Riwayat Transaksi Wilayah -->
        <div class="bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="font-display font-bold text-lg text-[#202820]">Riwayat Transaksi Wilayah ({{ regionOrders.length }})</h2>
                <span class="text-xs font-bold text-[#164B32]">Total Omzet: {{ formatRupiah(regionGmv) }}</span>
            </div>
            <div v-if="regionOrders.length === 0" class="text-xs text-[#69736A]">Belum ada transaksi tercatat di wilayah ini.</div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div v-for="o in regionOrders" :key="o.id" class="p-4 rounded-2xl bg-[#F8FAF7] border border-[#E6ECE6] flex items-center justify-between text-xs">
                    <div>
                        <div class="font-bold text-[#202820]">{{ o.id }} • {{ o.buyerName }}</div>
                        <div class="text-[#69736A]">{{ o.createdAt }} • {{ o.status }}</div>
                    </div>
                    <span class="font-bold text-[#164B32] text-sm">{{ formatRupiah(o.total) }}</span>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { formatRupiah } from '../../store/ecosystem';
import { useWilayahData } from '../../composables/useWilayahData';
import WilayahShellHeader from '../../components/admin-wilayah/WilayahShellHeader.vue';

const { selectedRegion, regionProducts, regionOrders, regionGmv, exportRegionalCsv } = useWilayahData();
const stockFilter = ref('Semua');

const filteredProducts = computed(() => {
    if (stockFilter.value === 'Kritis') return regionProducts.value.filter((p) => p.stock <= 5);
    if (stockFilter.value === 'Aman') return regionProducts.value.filter((p) => p.stock > 5);
    return regionProducts.value;
});
</script>
