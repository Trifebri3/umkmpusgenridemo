<template>
    <div
        class="group bg-white rounded-2xl border border-[#E6ECE6] hover:border-[#2D7A4A]/40 shadow-sm hover:shadow-md transition-all duration-200 overflow-hidden flex flex-col cursor-pointer"
        @click="$router.push(`/produk/${product.id}`)"
    >
        <!-- Image Container -->
        <div class="relative aspect-square bg-[#F4F7F4] overflow-hidden">
            <img
                :src="product.image"
                :alt="product.name"
                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
            />

            <!-- Top-left badge -->
            <span
                v-if="product.badge"
                class="absolute top-2.5 left-2.5 px-2.5 py-1 rounded-full text-xs font-semibold shadow-sm"
                :class="badgeClass"
            >
                {{ product.badge }}
            </span>

            <!-- Stock warning if low -->
            <span
                v-if="product.stock <= 5 && product.stock > 0"
                class="absolute bottom-2.5 left-2.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-100 text-amber-900 border border-amber-200"
            >
                Sisa {{ product.stock }}
            </span>
            <span
                v-else-if="product.stock === 0"
                class="absolute inset-0 bg-black/45 flex items-center justify-center text-white font-bold text-sm"
            >
                Stok Habis
            </span>

            <!-- Wishlist button -->
            <button
                type="button"
                @click.stop="toggleWishlist(product.id)"
                :aria-label="`Simpan ${product.name} ke daftar suka`"
                class="absolute top-2.5 right-2.5 w-8 h-8 rounded-full bg-white/95 hover:bg-white shadow-sm flex items-center justify-center transition-colors"
            >
                <Heart
                    class="w-4 h-4 transition-colors"
                    :class="isWishlisted ? 'fill-rose-500 text-rose-500' : 'text-[#69736A]'"
                />
            </button>
        </div>

        <!-- Card Body -->
        <div class="p-2.5 sm:p-3.5 flex-1 flex flex-col justify-between gap-2">
            <div>
                <p v-if="showUmkm && umkm" class="text-[11px] sm:text-xs font-medium text-[#2D7A4A] truncate mb-0.5">
                    {{ umkm.name }} • {{ umkm.province }}
                </p>
                <h3 class="font-display font-semibold text-[#202820] text-[13px] sm:text-[15px] leading-snug line-clamp-2 min-h-[2.25rem] sm:min-h-[2.5rem]">
                    {{ product.name }}
                </h3>
                <div class="flex items-center gap-1 mt-1.5 text-xs text-[#69736A]">
                    <Star class="w-3.5 h-3.5 fill-amber-400 text-amber-400 shrink-0" />
                    <span class="font-semibold text-[#202820]">{{ String(product.rating).replace('.', ',') }}</span>
                    <span>({{ product.reviewsCount }})</span>
                </div>
            </div>

            <div class="flex items-end justify-between gap-1.5 sm:gap-2 pt-1">
                <div class="min-w-0">
                    <div v-if="product.originalPrice" class="text-[11px] sm:text-xs text-[#69736A] line-through">
                        {{ formatRupiah(product.originalPrice) }}
                    </div>
                    <div class="font-display font-bold text-[#202820] text-sm sm:text-[17px] truncate">
                        {{ formatRupiah(product.price) }}
                    </div>
                </div>

                <button
                    type="button"
                    @click.stop="addToCart(product.id, 1)"
                    :disabled="product.stock === 0"
                    :aria-label="`Tambah ${product.name} ke keranjang`"
                    class="px-2.5 sm:px-3 h-8 sm:h-9 rounded-xl bg-[#E6F0E6] hover:bg-[#164B32] text-[#164B32] hover:text-white disabled:bg-gray-200 disabled:text-gray-400 font-semibold text-[11px] sm:text-xs flex items-center gap-1 sm:gap-1.5 shadow-xs transition-colors shrink-0 cursor-pointer"
                >
                    <ShoppingCart class="w-3.5 h-3.5" />
                    <span class="hidden sm:inline">Beli</span>
                </button>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import { Heart, Star, ShoppingCart } from 'lucide-vue-next';
import { store, addToCart, toggleWishlist, formatRupiah } from '../store/ecosystem';

const props = defineProps({
    product: { type: Object, required: true },
    showUmkm: { type: Boolean, default: false },
});

const isWishlisted = computed(() => store.wishlist.includes(props.product.id));
const umkm = computed(() => store.umkms.find((u) => u.id === props.product.umkmId));

const badgeClass = computed(() => {
    switch (props.product.badge) {
        case 'Bestseller':
            return 'bg-[#164B32] text-white';
        case 'Terlaris':
            return 'bg-rose-500 text-white';
        case 'Produk Baru':
            return 'bg-emerald-500 text-white';
        case 'Ramah Lingkungan':
            return 'bg-teal-600 text-white';
        default:
            return 'bg-amber-500 text-white';
    }
});
</script>
