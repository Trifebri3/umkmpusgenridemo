<template>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 py-8 space-y-6">
        <div>
            <span class="px-3 py-1 rounded-full bg-[#F4EEFB] text-purple-900 text-xs font-bold">Fitur Kecerdasan (AI)</span>
            <h1 class="font-display font-bold text-2xl text-[#202820] mt-2">3. Set Up Buddy AI (Manajemen Sistem)</h1>
            <p class="text-sm text-[#69736A]">Asisten pintar yang membantu mengelola sistem: pengingat stok, saran harga, & deskripsi produk.</p>
        </div>

        <div class="bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-4">
            <div class="flex items-center justify-between">
                <span class="font-bold text-sm text-[#202820]">Status Buddy AI</span>
                <label class="flex items-center gap-2 text-xs font-bold cursor-pointer">
                    <input type="checkbox" v-model="enabled" class="accent-[#164B32]" />
                    <span>{{ enabled ? 'Aktif' : 'Nonaktif' }}</span>
                </label>
            </div>
            <div class="p-4 rounded-2xl bg-[#F8FAF7] border border-[#E6ECE6] text-sm text-[#202820]">
                <strong>Rekomendasi Buddy AI saat ini:</strong>
                {{ lowStockCount > 0 ? `Ada ${lowStockCount} produk stok hampir habis. Segera catat batch produksi baru.` : 'Semua stok produk Anda dalam kondisi aman!' }}
            </div>
            <button type="button" @click="showToast('Pengaturan Buddy AI disimpan!')" class="px-5 py-2.5 rounded-xl bg-[#164B32] text-white text-sm font-semibold cursor-pointer">
                Simpan Pengaturan Buddy
            </button>
        </div>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { store, showToast } from '../../../store/ecosystem';

const enabled = ref(true);
const lowStockCount = computed(() =>
    store.products.filter((p) => p.umkmId === store.currentUser.umkmId && p.stock <= 5).length
);
</script>
