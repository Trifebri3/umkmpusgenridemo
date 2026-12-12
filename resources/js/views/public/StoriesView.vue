<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8">
        <div class="max-w-2xl mb-8">
            <span class="px-3 py-1 rounded-full bg-[#E6F0E6] text-[#164B32] text-xs font-semibold">Cerita Produk & Masyarakat</span>
            <h1 class="font-display font-bold text-3xl text-[#202820] mt-3">
                Di Balik Setiap Produk, Ada Hutan yang Dijaga
            </h1>
            <p class="text-[#69736A] mt-2">
                Mengenal lebih dekat para petani hutan, pengrajin bambu, dan pelaku usaha lokal yang menjaga kelestarian alam Indonesia.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <article
                v-for="umkm in store.umkms"
                :key="umkm.id"
                class="bg-white rounded-3xl border border-[#E6ECE6] overflow-hidden shadow-sm flex flex-col"
            >
                <img :src="umkm.bannerImage" :alt="umkm.name" class="h-48 w-full object-cover" />
                <div class="p-6 flex-1 flex flex-col justify-between space-y-4">
                    <div>
                        <div class="flex items-center gap-2 text-xs font-semibold text-[#2D7A4A]">
                            <MapPin class="w-3.5 h-3.5" />
                            <span>{{ umkm.city }}, {{ umkm.province }}</span>
                        </div>
                        <h2 class="font-display font-bold text-xl text-[#202820] mt-1.5">{{ umkm.name }}</h2>
                        <p class="text-sm text-[#69736A] mt-2 leading-relaxed">{{ umkm.story }}</p>
                    </div>

                    <div class="pt-4 border-t border-[#F0F4F0] flex items-center justify-between">
                        <span class="text-xs text-[#69736A]">Pengelola: <strong class="text-[#202820]">{{ umkm.owner }}</strong></span>
                        <router-link
                            :to="`/toko/${umkm.id}`"
                            class="text-xs font-bold text-[#164B32] hover:underline inline-flex items-center gap-1"
                        >
                            <span>Kunjungi Toko</span>
                            <ArrowRight class="w-3.5 h-3.5" />
                        </router-link>
                    </div>
                </div>
            </article>
        </div>
    </div>
</template>

<script setup>
import { MapPin, ArrowRight } from 'lucide-vue-next';
import { store } from '../../store/ecosystem';
</script>
