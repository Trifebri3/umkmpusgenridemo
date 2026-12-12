<template>
    <Teleport to="body">
        <div v-if="inspectUmkm" class="fixed inset-0 z-50 flex justify-end">
            <div class="fixed inset-0 bg-black/45" @click="inspectUmkm = null"></div>
            <div class="relative z-10 w-full max-w-lg bg-white h-full shadow-2xl p-6 overflow-y-auto space-y-5">
                <div class="flex items-center justify-between pb-4 border-b border-[#E6ECE6]">
                    <div>
                        <span class="text-xs font-bold text-[#2D7A4A]">Profil Lengkap & Validasi Wilayah</span>
                        <h3 class="font-display font-bold text-xl text-[#202820]">{{ inspectUmkm.name }}</h3>
                    </div>
                    <button type="button" @click="inspectUmkm = null" class="p-2 rounded-full hover:bg-[#F8FAF7] cursor-pointer">
                        <X class="w-5 h-5" />
                    </button>
                </div>

                <img :src="inspectUmkm.storePhoto || inspectUmkm.bannerImage" alt="Foto Toko" class="w-full h-48 object-cover rounded-2xl border border-[#E6ECE6]" />

                <div class="grid grid-cols-2 gap-3 text-xs">
                    <div class="p-3 rounded-xl bg-[#F8FAF7]">
                        <div class="text-[#69736A]">Pengelola</div>
                        <div class="font-bold text-[#202820] mt-0.5">{{ inspectUmkm.owner }}</div>
                    </div>
                    <div class="p-3 rounded-xl bg-[#F8FAF7]">
                        <div class="text-[#69736A]">WhatsApp</div>
                        <div class="font-bold text-[#202820] mt-0.5">{{ inspectUmkm.phone }}</div>
                    </div>
                    <div class="col-span-2 p-3 rounded-xl bg-[#F8FAF7]">
                        <div class="text-[#69736A]">Alamat & Titik Koordinat Toko</div>
                        <div class="font-bold text-[#202820] mt-0.5">{{ inspectUmkm.storeAddress }}</div>
                        <div class="text-[#2D7A4A] mt-0.5">GPS: {{ inspectUmkm.latitude }}, {{ inspectUmkm.longitude }}</div>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#202820] mb-1">Catatan Evaluasi / Verifikasi Wilayah</label>
                    <textarea v-model="evalNote" rows="2" placeholder="Tulis catatan hasil validasi atau permintaan perbaikan..." class="w-full px-3.5 py-2 rounded-xl border border-[#D8E2D8] text-xs"></textarea>
                </div>

                <div class="pt-3 flex flex-wrap gap-2.5">
                    <button
                        v-if="inspectUmkm.status !== 'Terverifikasi'"
                        type="button"
                        @click="setVerification(inspectUmkm, 'Terverifikasi'); inspectUmkm = null"
                        class="flex-1 py-3 rounded-xl bg-[#164B32] text-white text-xs font-bold cursor-pointer"
                    >
                        Setujui & Verifikasi
                    </button>
                    <button
                        type="button"
                        @click="setVerification(inspectUmkm, 'Perlu Pendampingan'); inspectUmkm = null"
                        class="flex-1 py-3 rounded-xl border border-amber-300 bg-amber-50 text-amber-900 text-xs font-bold cursor-pointer"
                    >
                        Minta Perbaikan / Dampingi
                    </button>
                </div>
            </div>
        </div>
    </Teleport>
</template>

<script setup>
import { ref } from 'vue';
import { X } from 'lucide-vue-next';
import { useWilayahData } from '../../composables/useWilayahData';

const evalNote = ref('');
const { inspectUmkm, setVerification } = useWilayahData();
</script>
