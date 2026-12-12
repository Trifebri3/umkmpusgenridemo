<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">
        <div>
            <span class="px-3 py-1 rounded-full bg-[#FDF6E2] text-amber-900 text-xs font-semibold">
                Portal Mitra & Investor • Nusantara Impact
            </span>
            <h1 class="font-display font-bold text-2xl sm:text-3xl text-[#202820] mt-2">
                Peluang Kemitraan & Dampak UMKM Kehutanan
            </h1>
            <p class="text-sm text-[#69736A] mt-0.5">
                Temukan UMKM binaan siap skala ekspor, pantau performa penjualan, dan ajukan kemitraan strategis (Simulasi).
            </p>
        </div>

        <!-- Impact Summary -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-[#EBF7EE] rounded-2xl border border-[#CBE7D2] p-5">
                <div class="text-xs font-semibold text-[#164B32]">UMKM Siap Bermitra</div>
                <div class="font-display font-extrabold text-3xl text-[#164B32] mt-1">{{ store.umkms.length }}</div>
                <div class="text-xs text-[#2D7A4A] mt-1">Tersebar di seluruh Indonesia</div>
            </div>
            <div class="bg-[#FEF5E7] rounded-2xl border border-[#F9DFB8] p-5">
                <div class="text-xs font-semibold text-amber-900">Rata-rata Kesiapan Usaha</div>
                <div class="font-display font-extrabold text-3xl text-amber-950 mt-1">{{ avgReadiness }}%</div>
                <div class="text-xs text-amber-800 mt-1">Berdasarkan progres pembinaan</div>
            </div>
            <div class="bg-[#EBF4FC] rounded-2xl border border-[#CBE0F5] p-5">
                <div class="text-xs font-semibold text-sky-900">Komitmen Dampak</div>
                <div class="font-display font-extrabold text-3xl text-sky-950 mt-1">240+</div>
                <div class="text-xs text-sky-800 mt-1">Keluarga petani & pengrajin hutan</div>
            </div>
        </div>

        <!-- UMKM Partnership Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            <div
                v-for="u in store.umkms"
                :key="u.id"
                class="bg-white rounded-3xl border border-[#E6ECE6] overflow-hidden shadow-sm flex flex-col"
            >
                <img :src="u.bannerImage" :alt="u.name" class="h-40 w-full object-cover" />
                <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#E6F0E6] text-[#164B32]">
                                {{ u.mentorshipStage }}
                            </span>
                            <span class="text-xs font-bold text-[#2D7A4A]">Skor {{ u.mentorshipProgress }}%</span>
                        </div>
                        <h3 class="font-display font-bold text-lg text-[#202820] mt-2">{{ u.name }}</h3>
                        <p class="text-xs text-[#69736A]">{{ u.city }}, {{ u.province }} • {{ u.owner }}</p>
                        <p class="text-sm text-[#202820]/80 mt-2 line-clamp-2">{{ u.tagline }}</p>
                    </div>

                    <div class="pt-3 border-t border-[#F0F4F0] flex gap-2">
                        <button
                            type="button"
                            @click="proposePartnership(u)"
                            class="flex-1 py-2.5 rounded-xl bg-[#164B32] hover:bg-[#2D7A4A] text-white text-xs font-semibold cursor-pointer"
                        >
                            Ajukan Kemitraan
                        </button>
                        <router-link
                            :to="`/toko/${u.id}`"
                            class="px-4 py-2.5 rounded-xl border border-[#D8E2D8] text-xs font-semibold text-[#202820] hover:bg-[#F8FAF7]"
                        >
                            Profil
                        </router-link>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import { store, showToast } from '../../store/ecosystem';

const avgReadiness = computed(() => {
    if (!store.umkms.length) return 0;
    const sum = store.umkms.reduce((s, u) => s + u.mentorshipProgress, 0);
    return Math.round(sum / store.umkms.length);
});

function proposePartnership(umkm) {
    showToast(`Minat kemitraan dengan ${umkm.name} tercatat! Tim PUSGENRI akan menghubungkan Anda.`);
}
</script>
