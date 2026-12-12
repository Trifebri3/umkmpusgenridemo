<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">
        <SuperShellHeader title="Commerce & Digital Presence Monitoring" />

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-[#EBF7EE] rounded-2xl border border-[#CBE7D2] p-5">
                <div class="text-xs font-semibold text-[#164B32]">Website UMKM Aktif</div>
                <div class="font-display font-extrabold text-3xl text-[#164B32] mt-1">{{ verifiedCount }}</div>
            </div>
            <div class="bg-[#EBF4FC] rounded-2xl border border-[#CBE0F5] p-5">
                <div class="text-xs font-semibold text-sky-900">Produk Dipublikasikan</div>
                <div class="font-display font-extrabold text-3xl text-sky-950 mt-1">{{ store.products.length }}</div>
            </div>
            <div class="bg-[#FEF5E7] rounded-2xl border border-[#F9DFB8] p-5">
                <div class="text-xs font-semibold text-amber-900">Transaksi Marketplace</div>
                <div class="font-display font-extrabold text-3xl text-amber-950 mt-1">{{ store.orders.length }}</div>
            </div>
            <div class="bg-[#F4EEFB] rounded-2xl border border-[#E0D1F5] p-5">
                <div class="text-xs font-semibold text-purple-900">Kustomisasi Tema Aktif</div>
                <div class="font-display font-extrabold text-3xl text-purple-950 mt-1">100%</div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { store } from '../../store/ecosystem';
import { useSuperAdminData } from '../../composables/useSuperAdminData';
import SuperShellHeader from '../../components/superadmin/SuperShellHeader.vue';

const { verifiedCount } = useSuperAdminData();
</script>
