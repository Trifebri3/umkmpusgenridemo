<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">
        <SuperShellHeader title="Regional Performance Management" />

        <div class="bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-6">
            <h2 class="font-display font-bold text-xl text-[#202820]">Regional Performance & Perbandingan Wilayah</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div v-for="r in regionalComparison" :key="r.region" class="p-5 rounded-2xl bg-[#F8FAF7] border border-[#E6ECE6] space-y-2">
                    <div class="flex items-center justify-between">
                        <h3 class="font-display font-bold text-base text-[#202820]">{{ r.region }}</h3>
                        <span class="px-2.5 py-0.5 rounded-full bg-[#E6F0E6] text-[#164B32] text-xs font-bold">{{ r.count }} UMKM</span>
                    </div>
                    <div class="text-xs text-[#69736A]">Terverifikasi: <strong>{{ r.verified }}</strong> • Rata-rata Progres: <strong class="text-[#164B32]">{{ r.avgProgress }}%</strong></div>
                    <div class="w-full h-2 rounded-full bg-[#E6ECE6] overflow-hidden">
                        <div class="h-full bg-[#164B32]" :style="{ width: r.avgProgress + '%' }"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import { store } from '../../store/ecosystem';
import SuperShellHeader from '../../components/superadmin/SuperShellHeader.vue';

const regionalComparison = computed(() => {
    const groups = {};
    for (const u of store.umkms) {
        if (!groups[u.region]) groups[u.region] = { region: u.region, count: 0, verified: 0, progSum: 0 };
        groups[u.region].count++;
        if (u.status === 'Terverifikasi') groups[u.region].verified++;
        groups[u.region].progSum += u.mentorshipProgress;
    }
    return Object.values(groups)
        .map((g) => ({ ...g, avgProgress: Math.round(g.progSum / g.count) }))
        .sort((a, b) => b.count - a.count);
});
</script>
