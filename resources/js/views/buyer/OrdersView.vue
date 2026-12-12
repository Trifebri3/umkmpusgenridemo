<template>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 py-8">
        <div class="flex items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="font-display font-bold text-2xl sm:text-3xl text-[#202820]">Riwayat & Status Pesanan</h1>
                <p class="text-sm text-[#69736A] mt-1">Pantau perkembangan pesanan Anda secara langsung (Data Simulasi).</p>
            </div>
            <router-link
                to="/katalog"
                class="px-4 py-2 rounded-xl bg-[#164B32] text-white text-xs sm:text-sm font-semibold hover:bg-[#2D7A4A]"
            >
                Belanja Lagi
            </router-link>
        </div>

        <div class="space-y-4">
            <div
                v-for="order in store.orders"
                :key="order.id"
                class="bg-white rounded-2xl border border-[#E6ECE6] p-5 shadow-sm"
            >
                <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-[#F0F4F0]">
                    <div>
                        <span class="font-display font-bold text-sm text-[#202820]">{{ order.id }}</span>
                        <span class="text-xs text-[#69736A] ml-2">• {{ order.createdAt }}</span>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-semibold" :class="statusBadge(order.status)">
                        {{ order.status }}
                    </span>
                </div>

                <div class="py-3 space-y-2.5">
                    <div v-for="item in order.items" :key="item.productId" class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <img :src="item.image" :alt="item.name" class="w-12 h-12 rounded-xl object-cover bg-[#F8FAF7]" />
                            <div>
                                <div class="font-semibold text-sm text-[#202820]">{{ item.name }}</div>
                                <div class="text-xs text-[#69736A]">{{ item.qty }} x {{ formatRupiah(item.price) }}</div>
                            </div>
                        </div>
                        <div class="font-semibold text-sm text-[#202820]">
                            {{ formatRupiah(item.qty * item.price) }}
                        </div>
                    </div>
                </div>

                <div class="pt-3 border-t border-[#F0F4F0] flex flex-wrap items-center justify-between gap-2 text-sm">
                    <span class="text-xs text-[#69736A]">
                        Pembayaran: <strong class="text-[#202820]">{{ order.paymentMethod }}</strong> • Tujuan: {{ order.buyerCity }}
                    </span>
                    <span class="font-display font-bold text-base text-[#164B32]">
                        Total: {{ formatRupiah(order.total) }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { store, formatRupiah } from '../../store/ecosystem';

function statusBadge(status) {
    if (status === 'Selesai') return 'bg-emerald-100 text-emerald-900';
    if (status === 'Dikirim') return 'bg-blue-100 text-blue-900';
    if (status === 'Sedang Dikemas') return 'bg-amber-100 text-amber-900';
    return 'bg-[#E6F0E6] text-[#164B32]';
}
</script>
