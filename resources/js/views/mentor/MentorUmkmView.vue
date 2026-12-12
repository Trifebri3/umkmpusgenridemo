<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="px-3 py-1 rounded-full bg-[#E6F0E6] text-[#164B32] text-xs font-semibold">Pendampingan Aktif</span>
                <h1 class="font-display font-bold text-2xl sm:text-3xl text-[#202820] mt-2">
                    Daftar UMKM Binaan Saya ({{ filteredUmkms.length }})
                </h1>
            </div>
            <div class="flex flex-wrap gap-2">
                <input v-model="searchQuery" type="text" placeholder="Cari UMKM, pemilik, kota..." class="px-3.5 py-2 rounded-xl border border-[#D8E2D8] bg-white text-xs" />
                <select v-model="provFilter" class="px-3 py-2 rounded-xl border border-[#D8E2D8] bg-white text-xs">
                    <option value="Semua">Semua Provinsi</option>
                    <option v-for="p in assignedProvinces" :key="p" :value="p">{{ p }}</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div v-for="u in visibleUmkms" :key="u.id" class="bg-white rounded-3xl border border-[#E6ECE6] p-5 space-y-3">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <img :src="u.storePhoto || u.bannerImage" :alt="u.name" class="w-14 h-14 rounded-xl object-cover shrink-0 border border-[#E6ECE6]" />
                        <div class="min-w-0">
                            <h3 class="font-display font-bold text-base text-[#202820] truncate">{{ u.name }}</h3>
                            <p class="text-xs text-[#69736A] truncate">{{ u.owner }} • {{ u.city }}, {{ u.province }}</p>
                            <a
                                v-if="u.phone"
                                :href="`https://wa.me/${String(u.phone).replace(/[^0-9]/g, '')}`"
                                target="_blank"
                                class="text-[11px] font-semibold text-[#2D7A4A] hover:underline"
                            >
                                WhatsApp: {{ u.phone }} ↗
                            </a>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-[#E6F0E6] text-[#164B32] shrink-0">
                        {{ u.mentorshipStage }}
                    </span>
                </div>

                <div>
                    <div class="flex justify-between text-xs font-semibold mb-1">
                        <span class="text-[#69736A]">Progres Pembinaan</span>
                        <span class="text-[#164B32]">{{ u.mentorshipProgress }}%</span>
                    </div>
                    <div class="w-full h-2.5 rounded-full bg-[#E6F0E6] overflow-hidden">
                        <div class="h-full rounded-full bg-[#164B32] transition-all" :style="{ width: u.mentorshipProgress + '%' }"></div>
                    </div>
                </div>

                <div class="flex flex-wrap gap-2 pt-1">
                    <button
                        type="button"
                        @click="$router.push({ path: '/mentorship/konsultasi', query: { umkm: u.id } })"
                        class="px-3.5 py-2 rounded-xl bg-[#164B32] text-white text-xs font-semibold cursor-pointer"
                    >
                        Buat Jadwal
                    </button>
                    <button
                        type="button"
                        @click="advanceProgress(u)"
                        class="px-3.5 py-2 rounded-xl border border-[#D8E2D8] text-xs font-semibold text-[#202820] hover:bg-[#F8FAF7] cursor-pointer"
                    >
                        +5% Progres
                    </button>
                    <a :href="`/toko/${u.id}`" target="_blank" class="px-3.5 py-2 rounded-xl border border-[#D8E2D8] text-xs font-semibold text-[#164B32] hover:bg-[#E6F0E6]">
                        Lihat Toko ↗
                    </a>
                </div>
            </div>
        </div>

        <button
            v-if="filteredUmkms.length > showLimit"
            type="button"
            @click="showLimit += 10"
            class="w-full py-2.5 rounded-xl border border-[#D8E2D8] bg-white text-xs font-bold text-[#164B32] cursor-pointer"
        >
            Tampilkan Lebih Banyak ({{ filteredUmkms.length - showLimit }} lainnya)
        </button>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { useMentorData } from '../../composables/useMentorData';

const searchQuery = ref('');
const provFilter = ref('Semua');
const showLimit = ref(12);

const { myAssignedUmkms, assignedProvinces, advanceProgress } = useMentorData();

const filteredUmkms = computed(() => {
    return myAssignedUmkms.value.filter((u) => {
        if (provFilter.value !== 'Semua' && u.province !== provFilter.value) return false;
        if (searchQuery.value.trim()) {
            const q = searchQuery.value.toLowerCase();
            if (!u.name.toLowerCase().includes(q) && !u.owner.toLowerCase().includes(q) && !u.city.toLowerCase().includes(q)) return false;
        }
        return true;
    });
});
const visibleUmkms = computed(() => filteredUmkms.value.slice(0, showLimit.value));
</script>
