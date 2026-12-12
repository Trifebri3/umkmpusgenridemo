<template>
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <span class="px-3 py-1 rounded-full bg-[#E6F0E6] text-[#164B32] text-xs font-bold">
                PUSGENRI COMMAND CENTER • ONE COMMAND • ONE DATA • ONE ANALYTIC SYSTEM
            </span>
            <h1 class="font-display font-bold text-2xl sm:text-3xl text-[#202820] mt-2">
                {{ title }}
            </h1>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <select v-model="periodFilter" class="px-3.5 py-2.5 rounded-xl bg-white border border-[#D8E2D8] text-xs font-semibold">
                <option value="Harian">Periode: Harian</option>
                <option value="Mingguan">Periode: Mingguan</option>
                <option value="Bulanan">Periode: Bulanan</option>
                <option value="Triwulanan">Periode: Triwulanan</option>
                <option value="Tahunan">Periode: Tahunan</option>
            </select>
            <router-link
                to="/peta"
                class="px-4 py-2.5 rounded-xl border border-[#D8E2D8] bg-white hover:bg-[#E6F0E6] text-[#164B32] text-xs font-semibold"
            >
                Peta Geospasial Besar
            </router-link>
            <button
                type="button"
                @click="exportNationalCsv"
                class="px-4 py-2.5 rounded-xl bg-[#164B32] hover:bg-[#2D7A4A] text-white text-xs font-semibold cursor-pointer"
            >
                Ekspor Laporan Nasional (CSV)
            </button>
        </div>
    </div>
</template>

<script setup>
import { useSuperAdminData } from '../../composables/useSuperAdminData';

defineProps({
    title: { type: String, required: true },
});

const { periodFilter, exportNationalCsv } = useSuperAdminData();
</script>
