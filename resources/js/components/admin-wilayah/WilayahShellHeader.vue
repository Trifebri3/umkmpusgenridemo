<template>
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <span class="px-3 py-1 rounded-full bg-[#EBF4FC] text-sky-900 text-xs font-bold">
                Regional Command • Koordinator Wilayah PUSGENRI
            </span>
            <h1 class="font-display font-bold text-2xl sm:text-3xl text-[#202820] mt-2">
                Wilayah {{ selectedRegion }} — {{ title }}
            </h1>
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
                Ekspor Laporan Wilayah (CSV)
            </button>
        </div>
    </div>
</template>

<script setup>
import { useWilayahData } from '../../composables/useWilayahData';

defineProps({
    title: { type: String, required: true },
});

const { selectedRegion, exportRegionalCsv } = useWilayahData();
</script>
