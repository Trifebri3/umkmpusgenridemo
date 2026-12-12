<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">
        <WilayahShellHeader title="Stok & Pelaporan Wilayah" />

        <div class="bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="font-display font-bold text-lg text-[#202820]">Monitoring Stok & Produk Wilayah {{ selectedRegion }}</h2>
                <button type="button" @click="exportRegionalCsv" class="px-4 py-2 rounded-xl bg-[#164B32] text-white text-xs font-semibold cursor-pointer">
                    Unduh Laporan CSV
                </button>
            </div>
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
    </div>
</template>

<script setup>
import { useWilayahData } from '../../composables/useWilayahData';
import WilayahShellHeader from '../../components/admin-wilayah/WilayahShellHeader.vue';

const { selectedRegion, regionProducts, exportRegionalCsv } = useWilayahData();
</script>
