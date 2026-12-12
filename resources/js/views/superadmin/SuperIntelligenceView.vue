<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">
        <SuperShellHeader title="Analisis Pertumbuhan & Kesehatan Usaha" />

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-3">
                <div class="flex items-center justify-between">
                    <h2 class="font-display font-bold text-lg text-[#164B32]">Top Growing UMKM (Pertumbuhan Terbaik)</h2>
                    <span class="text-xs font-bold text-[#2D7A4A]">Skor Kesehatan ≥ 85%</span>
                </div>
                <div v-for="u in topGrowingUmkms" :key="u.id" class="p-3.5 rounded-2xl bg-[#EBF7EE] border border-[#CBE7D2] flex items-center justify-between gap-3">
                    <div>
                        <div class="font-bold text-sm text-[#202820]">{{ u.name }}</div>
                        <div class="text-xs text-[#69736A]">{{ u.city }}, {{ u.province }} • {{ u.mentorshipStage }}</div>
                    </div>
                    <button type="button" @click="selectedUmkm = u" class="px-3 py-1.5 rounded-xl bg-[#164B32] text-white text-xs font-bold cursor-pointer">
                        Skor {{ u.mentorshipProgress }}%
                    </button>
                </div>
            </div>

            <div class="bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-3">
                <div class="flex items-center justify-between">
                    <h2 class="font-display font-bold text-lg text-rose-800">UMKM Perlu Intervensi / Penurunan</h2>
                    <span class="text-xs font-bold text-rose-700">Skor &lt; 65% atau Stok Kritis</span>
                </div>
                <div v-for="u in attentionList.slice(0, 5)" :key="u.umkm.id" class="p-3.5 rounded-2xl bg-[#FBEAE9] border border-[#F5D2D0] flex items-center justify-between gap-3">
                    <div>
                        <div class="font-bold text-sm text-[#202820]">{{ u.umkm.name }}</div>
                        <div class="text-xs text-rose-900">{{ u.reason }} • {{ u.umkm.province }}</div>
                    </div>
                    <button type="button" @click="selectedUmkm = u.umkm" class="px-3 py-1.5 rounded-xl bg-white border border-rose-300 text-rose-900 text-xs font-bold cursor-pointer">
                        Tinjau
                    </button>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-4">
            <h2 class="font-display font-bold text-lg text-[#202820]">Analisis Produk Terlaris Nasional</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div v-for="p in topProducts" :key="p.id" class="p-4 rounded-2xl bg-[#F8FAF7] border border-[#E6ECE6] flex items-center gap-3">
                    <img :src="p.image" :alt="p.name" class="w-14 h-14 rounded-xl object-cover shrink-0" />
                    <div class="min-w-0">
                        <div class="font-bold text-xs text-[#202820] truncate">{{ p.name }}</div>
                        <div class="text-xs text-[#164B32] font-bold mt-0.5">Terjual {{ p.sold }}</div>
                        <div class="text-[11px] text-[#69736A]">Stok: {{ p.stock }} unit</div>
                    </div>
                </div>
            </div>
        </div>

        <SuperUmkmDrawer />
    </div>
</template>

<script setup>
import { computed, onMounted } from 'vue';
import { store } from '../../store/ecosystem';
import { useSuperAdminData } from '../../composables/useSuperAdminData';
import SuperShellHeader from '../../components/superadmin/SuperShellHeader.vue';
import SuperUmkmDrawer from '../../components/superadmin/SuperUmkmDrawer.vue';

const { selectedUmkm, attentionList, loadSuperAdminData } = useSuperAdminData();

const topGrowingUmkms = computed(() =>
    [...store.umkms].sort((a, b) => b.mentorshipProgress - a.mentorshipProgress).slice(0, 5)
);
const topProducts = computed(() => [...store.products].sort((a, b) => b.sold - a.sold).slice(0, 4));

onMounted(() => {
    loadSuperAdminData();
});
</script>
