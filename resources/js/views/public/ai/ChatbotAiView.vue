<template>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 py-8 space-y-6">
        <div>
            <span class="px-3 py-1 rounded-full bg-[#EBF4FC] text-sky-900 text-xs font-bold">Fitur Kecerdasan (AI)</span>
            <h1 class="font-display font-bold text-2xl text-[#202820] mt-2">2. Set Up Chatbot AI</h1>
            <p class="text-sm text-[#69736A]">Asisten AI di website toko yang menjawab pertanyaan harga, stok, dan ongkir 24 jam.</p>
        </div>

        <div class="bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-4">
            <div class="flex items-center justify-between">
                <span class="font-bold text-sm text-[#202820]">Chatbot AI Website Toko</span>
                <label class="flex items-center gap-2 text-xs font-bold cursor-pointer">
                    <input type="checkbox" v-model="enabled" class="accent-[#164B32]" />
                    <span>{{ enabled ? 'Aktif' : 'Nonaktif' }}</span>
                </label>
            </div>
            <div>
                <label class="block text-xs font-semibold text-[#202820] mb-1">Gaya Bahasa Asisten</label>
                <select v-model="tone" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-sm">
                    <option value="ramah">Ramah & Sopan (Bahasa Sehari-hari)</option>
                    <option value="profesional">Profesional & Ringkas</option>
                </select>
            </div>
            <button type="button" @click="showToast('Chatbot AI website toko diaktifkan!')" class="px-5 py-2.5 rounded-xl bg-[#164B32] text-white text-sm font-semibold cursor-pointer">
                Simpan & Aktifkan Chatbot AI
            </button>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { showToast } from '../../../store/ecosystem';

const enabled = ref(true);
const tone = ref('ramah');
</script>
