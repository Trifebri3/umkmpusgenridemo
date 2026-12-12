<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">
        <SuperShellHeader title="Commerce & Digital Presence Monitoring" />

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-[#EBF7EE] rounded-2xl border border-[#CBE7D2] p-5">
                <div class="text-xs font-semibold text-[#164B32]">Website UMKM Aktif</div>
                <div class="font-display font-extrabold text-3xl text-[#164B32] mt-1">{{ verifiedCount }}</div>
                <div class="text-[11px] text-[#2D7A4A] mt-1">Subdomain mandiri .pusgenri.id</div>
            </div>
            <div class="bg-[#EBF4FC] rounded-2xl border border-[#CBE0F5] p-5">
                <div class="text-xs font-semibold text-sky-900">Produk Dipublikasikan</div>
                <div class="font-display font-extrabold text-3xl text-sky-950 mt-1">{{ store.products.length }}</div>
                <div class="text-[11px] text-sky-800 mt-1">{{ lowStockProducts.length }} produk stok menipis</div>
            </div>
            <div class="bg-[#FEF5E7] rounded-2xl border border-[#F9DFB8] p-5">
                <div class="text-xs font-semibold text-amber-900">Transaksi Marketplace</div>
                <div class="font-display font-extrabold text-3xl text-amber-950 mt-1">{{ store.orders.length }}</div>
                <div class="text-[11px] text-amber-800 mt-1">Total GMV {{ formatRupiah(nationalGmv) }}</div>
            </div>
            <div class="bg-[#F4EEFB] rounded-2xl border border-[#E0D1F5] p-5">
                <div class="text-xs font-semibold text-purple-900">Kustomisasi Tema Aktif</div>
                <div class="font-display font-extrabold text-3xl text-purple-950 mt-1">100%</div>
                <div class="text-[11px] text-purple-800 mt-1">Template mandiri aktif</div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Monitoring Transaksi Marketplace -->
            <div class="lg:col-span-7 bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-4">
                <h2 class="font-display font-bold text-lg text-[#202820]">Monitoring Transaksi Marketplace Nasional</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="border-b border-[#E6ECE6] bg-[#F8FAF7] text-[#69736A] uppercase">
                            <tr>
                                <th class="py-2.5 px-3">ID & Pembeli</th>
                                <th class="py-2.5 px-3">Toko UMKM</th>
                                <th class="py-2.5 px-3">Total</th>
                                <th class="py-2.5 px-3">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#F0F4F0]">
                            <tr v-for="o in store.orders.slice(0, 10)" :key="o.id">
                                <td class="py-3 px-3">
                                    <div class="font-bold text-[#202820]">{{ o.id }}</div>
                                    <div class="text-[#69736A]">{{ o.buyerName }}</div>
                                </td>
                                <td class="py-3 px-3 font-medium text-[#164B32]">{{ umkmName(o.umkmId) }}</td>
                                <td class="py-3 px-3 font-bold">{{ formatRupiah(o.total) }}</td>
                                <td class="py-3 px-3">
                                    <span class="px-2.5 py-0.5 rounded-full bg-[#E6F0E6] text-[#164B32] font-bold">{{ o.status }}</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Stok Kritis Produk -->
            <div class="lg:col-span-5 bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-4">
                <h2 class="font-display font-bold text-lg text-rose-800">Peringatan Stok Menipis (≤ 5 unit)</h2>
                <div v-if="lowStockProducts.length === 0" class="text-xs text-[#69736A]">Semua stok produk nasional dalam kondisi aman.</div>
                <div class="space-y-2.5 max-h-[340px] overflow-y-auto">
                    <div v-for="p in lowStockProducts" :key="p.id" class="p-3 rounded-2xl bg-[#FBEAE9] border border-[#F5D2D0] flex items-center justify-between gap-3 text-xs">
                        <div class="min-w-0">
                            <div class="font-bold text-[#202820] truncate">{{ p.name }}</div>
                            <div class="text-rose-900 truncate">{{ umkmName(p.umkmId) }} • {{ p.region }}</div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-white text-rose-800 font-bold shrink-0">Sisa {{ p.stock }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Monitoring Website Mandiri UMKM -->
        <div class="bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="font-display font-bold text-lg text-[#202820]">Monitoring Website Mandiri UMKM</h2>
                <input v-model="webSearch" type="text" placeholder="Cari nama toko atau subdomain..." class="px-3.5 py-2 rounded-xl border border-[#D8E2D8] bg-[#F8FAF7] text-xs" />
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <div v-for="u in filteredWebsites.slice(0, 9)" :key="u.id" class="p-4 rounded-2xl bg-[#F8FAF7] border border-[#E6ECE6] space-y-2">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-display font-bold text-sm text-[#202820] truncate">{{ u.name }}</span>
                        <span class="px-2 py-0.5 rounded-full bg-[#E6F0E6] text-[#164B32] text-[10px] font-bold uppercase">{{ u.template }}</span>
                    </div>
                    <div class="text-xs text-[#2D7A4A] truncate">{{ u.subdomain }}</div>
                    <div class="flex items-center justify-between text-xs pt-1">
                        <span class="text-[#69736A]">{{ productCount(u.id) }} produk</span>
                        <a :href="`/toko/${u.id}`" target="_blank" class="font-bold text-[#164B32] hover:underline">Buka Website ↗</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { store, formatRupiah } from '../../store/ecosystem';
import { useSuperAdminData } from '../../composables/useSuperAdminData';
import SuperShellHeader from '../../components/superadmin/SuperShellHeader.vue';

const { verifiedCount, nationalGmv } = useSuperAdminData();
const webSearch = ref('');

const lowStockProducts = computed(() => store.products.filter((p) => p.stock <= 5));
const filteredWebsites = computed(() => {
    if (!webSearch.value.trim()) return store.umkms;
    const q = webSearch.value.toLowerCase();
    return store.umkms.filter((u) => u.name.toLowerCase().includes(q) || (u.subdomain || '').toLowerCase().includes(q));
});

function umkmName(umkmId) {
    return store.umkms.find((u) => u.id === umkmId)?.name || umkmId;
}

function productCount(umkmId) {
    return store.products.filter((p) => p.umkmId === umkmId).length;
}
</script>
