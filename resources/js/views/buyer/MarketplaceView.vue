<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8">
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-6">
            <div>
                <h1 class="font-display font-bold text-2xl sm:text-3xl text-[#202820]">
                    {{ promoOnly ? 'Promo Spesial UMKM' : 'Katalog Produk Nusantara' }}
                </h1>
                <p class="text-sm text-[#69736A] mt-1">
                    {{
                        promoOnly
                            ? 'Produk pilihan dengan potongan harga spesial langsung dari UMKM binaan.'
                            : 'Temukan produk kopi, madu hutan, rempah, dan kerajinan asli daerah.'
                    }}
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <select
                    v-model="selectedRegion"
                    class="px-3.5 py-2 rounded-xl bg-white border border-[#D8E2D8] text-sm text-[#202820] focus:outline-none focus:border-[#164B32]"
                >
                    <option value="Semua Wilayah">Semua Wilayah</option>
                    <option v-for="reg in regions" :key="reg" :value="reg">{{ reg }}</option>
                </select>

                <select
                    v-model="sortBy"
                    class="px-3.5 py-2 rounded-xl bg-white border border-[#D8E2D8] text-sm text-[#202820] focus:outline-none focus:border-[#164B32]"
                >
                    <option value="terlaris">Terlaris</option>
                    <option value="termurah">Harga Terendah</option>
                    <option value="termahal">Harga Tertinggi</option>
                </select>
            </div>
        </div>

        <!-- Category Pills -->
        <div class="flex items-center gap-2 overflow-x-auto no-scrollbar pb-3 mb-6">
            <button
                v-for="cat in CATEGORIES"
                :key="cat.id"
                type="button"
                @click="selectedCategory = cat.id"
                class="px-4 py-2 rounded-full text-xs sm:text-sm font-semibold whitespace-nowrap transition-colors cursor-pointer"
                :class="
                    selectedCategory === cat.id
                        ? 'bg-[#164B32] text-white'
                        : 'bg-white border border-[#E6ECE6] text-[#69736A] hover:text-[#202820]'
                "
            >
                {{ cat.name }}
            </button>
        </div>

        <!-- Active Search Filter Notice -->
        <div
            v-if="store.searchQuery || $route.query.favorit"
            class="mb-5 flex items-center justify-between bg-[#E6F0E6]/70 px-4 py-2.5 rounded-xl text-sm text-[#164B32]"
        >
            <span>
                Menampilkan hasil untuk
                <strong v-if="$route.query.favorit">Produk Disukai</strong>
                <strong v-else>"{{ store.searchQuery }}"</strong>
                ({{ filteredProducts.length }} produk)
            </span>
            <button
                type="button"
                @click="clearFilters"
                class="text-xs font-bold underline cursor-pointer"
            >
                Tampilkan Semua
            </button>
        </div>

        <!-- Product Grid -->
        <div v-if="filteredProducts.length > 0" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
            <ProductCard
                v-for="product in filteredProducts"
                :key="product.id"
                :product="product"
                :show-umkm="true"
            />
        </div>

        <!-- Empty State -->
        <div v-else class="bg-white rounded-3xl border border-[#E6ECE6] p-12 text-center">
            <SearchX class="w-12 h-12 text-[#69736A] mx-auto mb-3" />
            <h3 class="font-display font-bold text-lg text-[#202820]">Produk tidak ditemukan</h3>
            <p class="text-sm text-[#69736A] mt-1 mb-5">Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
            <button
                type="button"
                @click="clearFilters"
                class="px-5 py-2.5 rounded-xl bg-[#164B32] text-white text-sm font-semibold cursor-pointer"
            >
                Reset Pencarian
            </button>
        </div>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { SearchX } from 'lucide-vue-next';
import { store, CATEGORIES } from '../../store/ecosystem';
import ProductCard from '../../components/ProductCard.vue';

const props = defineProps({
    promoOnly: { type: Boolean, default: false },
});

const route = useRoute();
const router = useRouter();
const selectedCategory = ref('semua');
const selectedRegion = ref('Semua Wilayah');
const sortBy = ref('terlaris');

const regions = computed(() => [...new Set(store.products.map((p) => p.region))]);

const filteredProducts = computed(() => {
    let list = store.products.filter((p) => p.status === 'published');

    if (props.promoOnly) {
        list = list.filter((p) => p.originalPrice && p.originalPrice > p.price);
    }
    if (route.query.favorit) {
        list = list.filter((p) => store.wishlist.includes(p.id));
    }
    if (selectedCategory.value !== 'semua') {
        list = list.filter((p) => p.category === selectedCategory.value);
    }
    if (selectedRegion.value !== 'Semua Wilayah') {
        list = list.filter((p) => p.region === selectedRegion.value);
    }
    if (store.searchQuery.trim()) {
        const q = store.searchQuery.toLowerCase();
        list = list.filter((p) => {
            const umkm = store.umkms.find((u) => u.id === p.umkmId);
            return (
                p.name.toLowerCase().includes(q) ||
                p.region.toLowerCase().includes(q) ||
                (umkm && umkm.name.toLowerCase().includes(q))
            );
        });
    }

    if (sortBy.value === 'termurah') return [...list].sort((a, b) => a.price - b.price);
    if (sortBy.value === 'termahal') return [...list].sort((a, b) => b.price - a.price);
    return [...list].sort((a, b) => b.sold - a.sold);
});

function clearFilters() {
    store.searchQuery = '';
    selectedCategory.value = 'semua';
    selectedRegion.value = 'Semua Wilayah';
    if (route.query.favorit) router.replace('/katalog');
}
</script>
