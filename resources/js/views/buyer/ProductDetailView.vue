<template>
    <div v-if="product" class="max-w-6xl mx-auto px-4 sm:px-6 py-8">
        <!-- Back Button (HCD Requirement) -->
        <button
            type="button"
            @click="$router.back()"
            class="inline-flex items-center gap-2 text-sm font-semibold text-[#164B32] hover:text-[#2D7A4A] mb-6 cursor-pointer"
        >
            <ArrowLeft class="w-4 h-4" />
            <span>Kembali</span>
        </button>

        <div class="bg-white rounded-3xl border border-[#E6ECE6] p-6 sm:p-8 grid grid-cols-1 md:grid-cols-12 gap-8">
            <!-- Image -->
            <div class="md:col-span-5">
                <div class="aspect-square rounded-2xl overflow-hidden bg-[#F4F7F4] border border-[#E6ECE6]">
                    <img :src="product.image" :alt="product.name" class="w-full h-full object-cover" />
                </div>
            </div>

            <!-- Info -->
            <div class="md:col-span-7 flex flex-col justify-between space-y-5">
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-2">
                        <span v-if="product.badge" class="px-3 py-1 rounded-full text-xs font-semibold bg-[#E6F0E6] text-[#164B32]">
                            {{ product.badge }}
                        </span>
                        <span class="text-xs text-[#69736A]">Asal: {{ product.region }}</span>
                    </div>

                    <h1 class="font-display font-bold text-2xl sm:text-3xl text-[#202820]">
                        {{ product.name }}
                    </h1>

                    <div class="flex items-center gap-4 mt-3 text-sm text-[#69736A]">
                        <div class="flex items-center gap-1">
                            <Star class="w-4 h-4 fill-amber-400 text-amber-400" />
                            <span class="font-bold text-[#202820]">{{ String(product.rating).replace('.', ',') }}</span>
                            <span>({{ product.reviewsCount }} ulasan)</span>
                        </div>
                        <span>•</span>
                        <span>Terjual {{ product.sold }}</span>
                        <span>•</span>
                        <span :class="product.stock <= 5 ? 'text-amber-700 font-semibold' : 'text-[#2D7A4A] font-semibold'">
                            Stok tersedia: {{ product.stock }}
                        </span>
                    </div>

                    <div class="mt-5 flex items-baseline gap-3">
                        <span class="font-display font-extrabold text-3xl text-[#164B32]">
                            {{ formatRupiah(product.price) }}
                        </span>
                        <span v-if="product.originalPrice" class="text-base text-[#69736A] line-through">
                            {{ formatRupiah(product.originalPrice) }}
                        </span>
                    </div>

                    <p class="mt-5 text-[#202820] text-base leading-relaxed">
                        {{ product.description }}
                    </p>
                </div>

                <!-- Actions -->
                <div class="space-y-4 pt-4 border-t border-[#E6ECE6]">
                    <div class="flex flex-wrap items-center gap-3">
                        <div class="inline-flex items-center border border-[#D8E2D8] rounded-xl bg-[#F8FAF7]">
                            <button type="button" @click="qty = Math.max(1, qty - 1)" class="w-10 h-11 flex items-center justify-center cursor-pointer">
                                <Minus class="w-4 h-4" />
                            </button>
                            <span class="px-4 font-bold">{{ qty }}</span>
                            <button type="button" @click="qty = Math.min(product.stock || 1, qty + 1)" class="w-10 h-11 flex items-center justify-center cursor-pointer">
                                <Plus class="w-4 h-4" />
                            </button>
                        </div>

                        <button
                            type="button"
                            @click="addToCart(product.id, qty)"
                            :disabled="product.stock === 0"
                            class="flex-1 min-w-[180px] py-3 px-6 rounded-xl border-2 border-[#164B32] text-[#164B32] hover:bg-[#E6F0E6] font-semibold text-sm flex items-center justify-center gap-2 cursor-pointer"
                        >
                            <ShoppingCart class="w-4 h-4" />
                            <span>Tambah ke Keranjang</span>
                        </button>

                        <button
                            type="button"
                            @click="buyNow"
                            :disabled="product.stock === 0"
                            class="flex-1 min-w-[160px] py-3 px-6 rounded-xl bg-[#164B32] hover:bg-[#2D7A4A] text-white font-semibold text-sm cursor-pointer"
                        >
                            Beli Langsung
                        </button>
                    </div>

                    <!-- UMKM Store Card -->
                    <div
                        v-if="umkm"
                        class="p-4 rounded-2xl bg-[#F8FAF7] border border-[#E6ECE6] flex flex-col sm:flex-row sm:items-center justify-between gap-4"
                    >
                        <div class="flex items-center gap-3.5">
                            <img :src="umkm.bannerImage" :alt="umkm.name" class="w-12 h-12 rounded-xl object-cover" />
                            <div>
                                <div class="flex items-center gap-1.5">
                                    <span class="font-display font-bold text-[#202820]">{{ umkm.name }}</span>
                                    <ShieldCheck class="w-4 h-4 text-[#2D7A4A]" />
                                </div>
                                <div class="text-xs text-[#69736A]">{{ umkm.city }}, {{ umkm.province }} • {{ umkm.subdomain }}</div>
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <button
                                type="button"
                                @click="contactSeller"
                                class="px-3.5 py-2 rounded-xl border border-[#D8E2D8] bg-white text-xs font-semibold text-[#202820] hover:bg-[#E6F0E6] inline-flex items-center gap-1.5 cursor-pointer"
                            >
                                <MessageCircle class="w-3.5 h-3.5 text-[#2D7A4A]" />
                                <span>Tanya Penjual</span>
                            </button>
                            <button
                                type="button"
                                @click="$router.push(`/toko/${umkm.id}`)"
                                class="px-3.5 py-2 rounded-xl bg-[#164B32] text-white text-xs font-semibold hover:bg-[#2D7A4A] cursor-pointer"
                            >
                                Kunjungi Toko
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { useRoute } from 'vue-router';
import { ArrowLeft, Star, Plus, Minus, ShoppingCart, ShieldCheck, MessageCircle } from 'lucide-vue-next';
import { store, addToCart, formatRupiah, showToast } from '../../store/ecosystem';

const route = useRoute();
const qty = ref(1);

const product = computed(() => store.products.find((p) => p.id === route.params.id));
const umkm = computed(() => product.value && store.umkms.find((u) => u.id === product.value.umkmId));

function buyNow() {
    if (!product.value) return;
    addToCart(product.value.id, qty.value);
    store.cartOpen = true;
}

function contactSeller() {
    if (!umkm.value) return;
    showToast(`Pesan terkirim ke ${umkm.value.name} (${umkm.value.phone}).`);
}
</script>
