<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">
        <SuperShellHeader title="Mentor Performance & Evaluation" />

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div v-for="(m, idx) in mentorPerformance" :key="m.name" class="bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-3">
                <div class="flex items-center justify-between">
                    <span class="px-2.5 py-0.5 rounded-full bg-[#FEF5E7] text-amber-900 text-xs font-bold">Peringkat #{{ idx + 1 }}</span>
                    <span class="text-xs font-bold text-[#164B32]">Skor Kinerja {{ m.score }}%</span>
                </div>
                <h3 class="font-display font-bold text-lg text-[#202820]">{{ m.name }}</h3>
                <div class="text-xs text-[#69736A]">UMKM Didampingi: <strong>{{ m.count }}</strong> • Rata-rata Progres Binaan: <strong>{{ m.avgProgress }}%</strong></div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import { store } from '../../store/ecosystem';
import SuperShellHeader from '../../components/superadmin/SuperShellHeader.vue';

const mentorPerformance = computed(() => {
    const names = ['Dr. Hendra Kusuma', 'Ibu Sari Wulandari', 'Bapak Dimas Prasetyo'];
    return names
        .map((name) => {
            const list = store.umkms.filter((u) => u.assignedMentorName === name);
            const avg = list.length ? Math.round(list.reduce((s, u) => s + u.mentorshipProgress, 0) / list.length) : 75;
            return { name, count: list.length, avgProgress: avg, score: Math.min(98, avg + 8) };
        })
        .sort((a, b) => b.score - a.score);
});
</script>
