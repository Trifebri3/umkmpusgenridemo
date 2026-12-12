<template>
    <div v-if="umkm" class="min-h-screen bg-[#F8FAF7] text-[#202820] py-8 px-4 sm:px-6">
        <div class="max-w-5xl mx-auto space-y-6">
            <!-- Executive Header -->
            <div class="bg-white rounded-3xl border border-[#E6ECE6] p-6 sm:p-8 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="flex items-start gap-4">
                    <img :src="umkm.storePhoto || umkm.bannerImage" :alt="umkm.name" class="w-20 h-20 rounded-2xl object-cover border border-[#E6ECE6] shrink-0" />
                    <div>
                        <span class="px-3 py-1 rounded-full bg-[#E6F0E6] text-[#164B32] text-xs font-bold">
                            Profil Performa & Pitch UMKM • Terverifikasi PUSGENRI
                        </span>
                        <h1 class="font-display font-extrabold text-2xl sm:text-3xl text-[#202820] mt-2">{{ umkm.name }}</h1>
                        <p class="text-sm text-[#69736A]">{{ umkm.owner }} • {{ umkm.city }}, {{ umkm.province }}</p>
                    </div>
                </div>

                <div class="flex flex-wrap gap-2.5 shrink-0">
                    <router-link :to="`/toko/${umkm.id}`" class="px-4 py-2.5 rounded-xl border border-[#D8E2D8] text-xs font-semibold hover:bg-[#F8FAF7]">
                        Lihat Website Toko
                    </router-link>
                    <button
                        type="button"
                        @click="showToast(`Permintaan diskusi bisnis terkirim ke ${umkm.name} (${umkm.phone}).`)"
                        class="px-5 py-2.5 rounded-xl bg-[#164B32] text-white text-xs font-semibold cursor-pointer"
                    >
                        Hubungi Pengelola
                    </button>
                </div>
            </div>

            <!-- Live Performance Metrics -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-[#EBF7EE] rounded-2xl border border-[#CBE7D2] p-5">
                    <div class="text-xs font-semibold text-[#164B32]">Total Omzet Tercatat</div>
                    <div class="font-display font-extrabold text-2xl text-[#164B32] mt-1">{{ formatRupiah(totalSales) }}</div>
                </div>
                <div class="bg-[#EBF4FC] rounded-2xl border border-[#CBE0F5] p-5">
                    <div class="text-xs font-semibold text-sky-900">Total Produk Terjual</div>
                    <div class="font-display font-extrabold text-2xl text-sky-950 mt-1">{{ totalSold }} unit</div>
                </div>
                <div class="bg-[#FEF5E7] rounded-2xl border border-[#F9DFB8] p-5">
                    <div class="text-xs font-semibold text-amber-900">Skor Kesiapan Usaha</div>
                    <div class="font-display font-extrabold text-2xl text-amber-950 mt-1">{{ umkm.mentorshipProgress }}%</div>
                </div>
                <div class="bg-[#F4EEFB] rounded-2xl border border-[#E0D1F5] p-5">
                    <div class="text-xs font-semibold text-purple-900">Produk Aktif</div>
                    <div class="font-display font-extrabold text-2xl text-purple-950 mt-1">{{ umkmProducts.length }}</div>
                </div>
            </div>

            <!-- Pitch Deck Summary -->
            <div class="bg-white rounded-3xl border border-[#E6ECE6] p-6 sm:p-8 space-y-5">
                <h2 class="font-display font-bold text-xl text-[#202820]">Ringkasan Pitch Deck & Rencana Pengembangan</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                    <div class="p-4 rounded-2xl bg-[#F8FAF7] border border-[#E6ECE6]">
                        <div class="text-xs font-bold text-[#164B32]">Target Kebutuhan Modal / Kemitraan</div>
                        <div class="font-display font-bold text-lg text-[#202820] mt-1">{{ pitch.fundingTarget }}</div>
                    </div>
                    <div class="p-4 rounded-2xl bg-[#F8FAF7] border border-[#E6ECE6]">
                        <div class="text-xs font-bold text-[#164B32]">Rencana Penggunaan Dana</div>
                        <div class="text-xs text-[#202820] mt-1">{{ pitch.useOfFunds }}</div>
                    </div>
                    <div class="p-4 rounded-2xl bg-[#F8FAF7] border border-[#E6ECE6]">
                        <div class="text-xs font-bold text-[#164B32]">Dampak Sosial & Lingkungan</div>
                        <div class="text-xs text-[#202820] mt-1">{{ pitch.impact }}</div>
                    </div>
                </div>
                <p class="text-sm text-[#69736A] leading-relaxed">{{ umkm.story }}</p>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import { useRoute } from 'vue-router';
import { store, formatRupiah, showToast } from '../../../store/ecosystem';

const route = useRoute();
const umkm = computed(() => store.umkms.find((u) => u.id === route.params.id) || store.umkms[0]);
const umkmProducts = computed(() => store.products.filter((p) => p.umkmId === umkm.value.id));
const totalSold = computed(() => umkmProducts.value.reduce((s, p) => s + p.sold, 0));
const totalSales = computed(() =>
    store.orders.filter((o) => o.umkmId === umkm.value.id).reduce((s, o) => s + o.total, 0)
);

const savedPitch = JSON.parse(localStorage.getItem('pusgenri_pitch_v1') || '{}');
const pitch = computed(() => ({
    fundingTarget: savedPitch.fundingTarget || 'Rp 50.000.000 (Modal Kerja & Kemasan)',
    useOfFunds: savedPitch.useOfFunds || 'Pengadaan mesin pengemasan modern, stok bahan baku panen, dan sertifikasi ekspor.',
    impact: savedPitch.impact || 'Memberdayakan 45 keluarga petani hutan & menjaga kelestarian agroforestri.',
}));
</script>
