<template>
    <Teleport to="body">
        <div v-if="store.cartOpen" class="fixed inset-0 z-50 flex justify-end">
            <!-- Backdrop -->
            <div class="fixed inset-0 bg-black/40 backdrop-blur-[1px]" @click="store.cartOpen = false"></div>

            <!-- Drawer -->
            <div class="relative z-10 w-full max-w-md bg-white h-full shadow-2xl flex flex-col">
                <!-- Header -->
                <div class="px-5 py-4 border-b border-[#E6ECE6] flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <ShoppingBag class="w-5 h-5 text-[#164B32]" />
                        <h2 class="font-display font-bold text-lg text-[#202820]">
                            {{ checkoutStep ? 'Konfirmasi Pesanan (Demo)' : `Keranjang Belanja (${cartCount})` }}
                        </h2>
                    </div>
                    <button
                        type="button"
                        @click="closeDrawer"
                        class="w-9 h-9 rounded-full hover:bg-[#F8FAF7] flex items-center justify-center text-[#69736A]"
                    >
                        <X class="w-5 h-5" />
                    </button>
                </div>

                <!-- Cart Items List -->
                <div v-if="!checkoutStep" class="flex-1 overflow-y-auto p-5 space-y-4">
                    <div v-if="cartItemsDetailed.length === 0" class="text-center py-16">
                        <div class="w-16 h-16 rounded-full bg-[#E6F0E6] text-[#164B32] flex items-center justify-center mx-auto mb-4">
                            <ShoppingBag class="w-8 h-8" />
                        </div>
                        <p class="font-display font-semibold text-[#202820] text-lg">Keranjang masih kosong</p>
                        <p class="text-sm text-[#69736A] mt-1 mb-5">Yuk temukan produk unggulan UMKM Indonesia.</p>
                        <button
                            type="button"
                            @click="store.cartOpen = false; $router.push('/katalog')"
                            class="px-5 py-2.5 rounded-xl bg-[#164B32] text-white font-semibold text-sm hover:bg-[#2D7A4A]"
                        >
                            Jelajahi Katalog
                        </button>
                    </div>

                    <div
                        v-for="item in cartItemsDetailed"
                        :key="item.productId"
                        class="flex gap-3.5 p-3 rounded-2xl border border-[#E6ECE6] bg-[#F8FAF7]/50"
                    >
                        <img
                            :src="item.product.image"
                            :alt="item.product.name"
                            class="w-20 h-20 rounded-xl object-cover shrink-0 bg-white"
                        />
                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-medium text-[#2D7A4A] truncate">
                                {{ item.umkm?.name }}
                            </p>
                            <h4 class="font-semibold text-sm text-[#202820] line-clamp-1">
                                {{ item.product.name }}
                            </h4>
                            <p class="font-display font-bold text-[#164B32] text-sm mt-1">
                                {{ formatRupiah(item.product.price) }}
                            </p>

                            <div class="flex items-center justify-between mt-2">
                                <div class="inline-flex items-center border border-[#D8E2D8] rounded-lg bg-white">
                                    <button
                                        type="button"
                                        @click="updateCartQty(item.productId, -1)"
                                        class="w-7 h-7 flex items-center justify-center text-[#202820] hover:bg-[#E6F0E6] rounded-l-lg"
                                    >
                                        <Minus class="w-3.5 h-3.5" />
                                    </button>
                                    <span class="px-2.5 text-sm font-semibold">{{ item.qty }}</span>
                                    <button
                                        type="button"
                                        @click="updateCartQty(item.productId, 1)"
                                        class="w-7 h-7 flex items-center justify-center text-[#202820] hover:bg-[#E6F0E6] rounded-r-lg"
                                    >
                                        <Plus class="w-3.5 h-3.5" />
                                    </button>
                                </div>
                                <span class="text-xs font-semibold text-[#69736A]">
                                    {{ formatRupiah(item.subtotal) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Checkout Demo Form -->
                <div v-else class="flex-1 overflow-y-auto p-5 space-y-5">
                    <div class="p-3.5 rounded-xl bg-[#E6F0E6]/70 border border-[#2D7A4A]/20 text-xs text-[#164B32]">
                        Ini adalah simulasi pembayaran untuk demonstrasi. Pesanan akan langsung masuk ke Dasbor UMKM terkait dan mengurangi stok produk.
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-[#202820] mb-1.5">Nama Penerima</label>
                        <input
                            v-model="buyerName"
                            type="text"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] focus:outline-none focus:border-[#164B32]"
                            placeholder="Nama lengkap Anda"
                        />
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-[#202820] mb-1.5">Kota Tujuan Pengiriman</label>
                        <input
                            v-model="buyerCity"
                            type="text"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] focus:outline-none focus:border-[#164B32]"
                            placeholder="Contoh: Jakarta Selatan"
                        />
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-[#202820] mb-2">Pilih Metode Pembayaran (Demo)</label>
                        <div class="space-y-2">
                            <label
                                v-for="method in paymentMethods"
                                :key="method"
                                class="flex items-center gap-3 p-3 rounded-xl border cursor-pointer transition-colors"
                                :class="paymentMethod === method ? 'border-[#164B32] bg-[#E6F0E6]/50' : 'border-[#E6ECE6] hover:bg-[#F8FAF7]'"
                            >
                                <input type="radio" v-model="paymentMethod" :value="method" class="accent-[#164B32]" />
                                <span class="text-sm font-medium text-[#202820]">{{ method }}</span>
                            </label>
                        </div>
                    </div>

                    <div class="border-t border-[#E6ECE6] pt-4 space-y-2 text-sm">
                        <div class="flex justify-between text-[#69736A]">
                            <span>Subtotal ({{ cartCount }} produk)</span>
                            <span>{{ formatRupiah(cartTotal) }}</span>
                        </div>
                        <div class="flex justify-between text-[#69736A]">
                            <span>Ongkos Kirim (Simulasi)</span>
                            <span class="text-[#2D7A4A] font-medium">Gratis</span>
                        </div>
                        <div class="flex justify-between font-display font-bold text-base text-[#202820] pt-2 border-t border-[#E6ECE6]">
                            <span>Total Bayar</span>
                            <span class="text-[#164B32]">{{ formatRupiah(cartTotal) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div v-if="cartItemsDetailed.length > 0" class="p-5 border-t border-[#E6ECE6] bg-white space-y-3">
                    <div v-if="!checkoutStep" class="flex items-center justify-between">
                        <span class="text-sm text-[#69736A]">Total Belanja</span>
                        <span class="font-display font-bold text-xl text-[#164B32]">{{ formatRupiah(cartTotal) }}</span>
                    </div>

                    <div class="flex gap-2.5">
                        <button
                            v-if="checkoutStep"
                            type="button"
                            @click="checkoutStep = false"
                            class="px-4 py-3 rounded-xl border border-[#D8E2D8] font-semibold text-sm text-[#202820] hover:bg-[#F8FAF7]"
                        >
                            Kembali
                        </button>
                        <button
                            type="button"
                            @click="checkoutStep ? submitOrder() : (checkoutStep = true)"
                            class="flex-1 py-3 px-5 rounded-xl bg-[#164B32] hover:bg-[#2D7A4A] text-white font-semibold text-sm shadow-sm transition-colors cursor-pointer"
                        >
                            {{ checkoutStep ? 'Bayar & Buat Pesanan' : 'Lanjut ke Pembayaran' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </Teleport>
</template>

<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import { ShoppingBag, X, Plus, Minus } from 'lucide-vue-next';
import {
    store,
    cartItemsDetailed,
    cartCount,
    cartTotal,
    updateCartQty,
    checkoutDemo,
    formatRupiah,
} from '../store/ecosystem';

const router = useRouter();
const checkoutStep = ref(false);
const buyerName = ref(store.currentUser.name);
const buyerCity = ref('Jakarta Selatan');
const paymentMethod = ref('QRIS (Demo)');
const paymentMethods = ['QRIS (Demo)', 'Transfer Bank BRI / Mandiri (Demo)', 'Bayar di Tempat / COD (Demo)'];

function closeDrawer() {
    checkoutStep.value = false;
    store.cartOpen = false;
}

async function submitOrder() {
    const res = await checkoutDemo({
        buyerName: buyerName.value,
        buyerCity: buyerCity.value,
        paymentMethod: paymentMethod.value,
    });
    if (res) {
        checkoutStep.value = false;
        router.push('/pesanan');
    }
}
</script>
