<template>
    <div>
        <!-- HERO SECTION (Benchmark Style - Direct Product Branding) -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 pt-4 sm:pt-6">
            <div class="relative rounded-3xl overflow-hidden bg-gradient-to-r from-[#F6F8F4] via-[#EEF4EC] to-[#DCE8D9] border border-[#E0E9DF] shadow-sm">
                <div class="grid grid-cols-1 lg:grid-cols-12 items-center min-h-[380px] sm:min-h-[430px]">
                    <!-- Left Copy -->
                    <div class="lg:col-span-6 p-6 sm:p-10 lg:p-12 z-10">
                        <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-[#E6F0E6] text-[#164B32] text-xs font-semibold mb-4">
                            <Sparkles class="w-3.5 h-3.5" />
                            {{ currentSlide.badge }}
                        </span>

                        <h1 class="font-display font-extrabold text-3xl sm:text-4xl lg:text-[42px] text-[#202820] leading-[1.15] tracking-tight">
                            {{ currentSlide.title }}
                        </h1>

                        <p class="mt-3.5 text-[#69736A] text-base sm:text-[17px] leading-relaxed max-w-lg">
                            {{ currentSlide.subtitle }}
                        </p>

                        <div class="mt-6 flex flex-wrap items-center gap-3">
                            <button
                                type="button"
                                @click="$router.push('/katalog')"
                                class="px-6 py-3 rounded-full bg-[#164B32] hover:bg-[#2D7A4A] text-white font-semibold text-sm flex items-center gap-2 shadow-sm transition-colors cursor-pointer"
                            >
                                <span>Belanja Sekarang</span>
                                <ArrowRight class="w-4 h-4" />
                            </button>
                            <button
                                type="button"
                                @click="scrollToProducts"
                                class="px-6 py-3 rounded-full bg-white hover:bg-[#F8FAF7] text-[#202820] border border-[#D8E2D8] font-semibold text-sm transition-colors cursor-pointer"
                            >
                                Jelajahi Katalog
                            </button>
                        </div>

                        <!-- 3 Trust Badges -->
                        <div class="mt-7 pt-5 border-t border-[#DCE6DC] flex flex-wrap items-center gap-x-6 gap-y-2.5 text-xs font-medium text-[#202820]">
                            <div class="flex items-center gap-2">
                                <Leaf class="w-4 h-4 text-[#2D7A4A]" />
                                <span>Produk Asli Daerah</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <ShieldCheck class="w-4 h-4 text-[#2D7A4A]" />
                                <span>UMKM Terverifikasi</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <Sprout class="w-4 h-4 text-[#2D7A4A]" />
                                <span>Dukung Ekonomi Berkelanjutan</span>
                            </div>
                        </div>
                    </div>

                    <!-- Right Visual Showcase -->
                    <div class="lg:col-span-6 relative h-64 sm:h-80 lg:h-[430px] overflow-hidden">
                        <img
                            :src="currentSlide.bgImage"
                            alt="Produk Unggulan UMKM Indonesia"
                            class="w-full h-full object-cover object-center"
                        />
                        <div class="absolute inset-0 bg-gradient-to-r from-[#EEF4EC] via-[#EEF4EC]/25 to-transparent lg:w-1/3"></div>

                        <!-- Floating Product Preview Chips -->
                        <div class="hidden sm:flex absolute bottom-14 left-6 gap-3">
                            <div
                                v-for="item in currentSlide.highlights"
                                :key="item.name"
                                class="bg-white/95 backdrop-blur-sm rounded-2xl p-2.5 shadow-md border border-white flex items-center gap-2.5 cursor-pointer hover:scale-105 transition-transform"
                                @click="$router.push(`/produk/${item.id}`)"
                            >
                                <img :src="item.image" :alt="item.name" class="w-11 h-11 rounded-xl object-cover" />
                                <div class="pr-1">
                                    <div class="text-xs font-bold text-[#202820] max-w-[110px] truncate">{{ item.name }}</div>
                                    <div class="text-xs font-bold text-[#164B32]">{{ formatRupiah(item.price) }}</div>
                                </div>
                            </div>
                        </div>

                        <!-- Carousel Controls -->
                        <div class="absolute bottom-4 right-4 flex items-center gap-2 bg-white/90 backdrop-blur-sm px-3 py-1.5 rounded-full shadow-sm border border-[#E6ECE6]">
                            <button type="button" @click="prevSlide" class="p-1 text-[#202820] hover:text-[#164B32] cursor-pointer" aria-label="Slide sebelumnya">
                                <ChevronLeft class="w-4 h-4" />
                            </button>
                            <span class="text-xs font-semibold text-[#202820]">{{ slideIndex + 1 }} / {{ heroSlides.length }}</span>
                            <button type="button" @click="nextSlide" class="p-1 text-[#202820] hover:text-[#164B32] cursor-pointer" aria-label="Slide berikutnya">
                                <ChevronRight class="w-4 h-4" />
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- COLORFUL PASTEL CATEGORY CARDS -->
            <div class="relative z-20 -mt-5 mx-2 sm:mx-6 bg-white rounded-3xl shadow-md border border-[#E6ECE6] p-3.5">
                <div class="flex items-center gap-3 overflow-x-auto no-scrollbar">
                    <button
                        v-for="(cat, idx) in CATEGORIES"
                        :key="cat.id"
                        type="button"
                        @click="selectedCategory = cat.id"
                        class="flex flex-col items-center justify-center min-w-[116px] px-3.5 py-3 rounded-2xl text-xs transition-all shrink-0 cursor-pointer border-2"
                        :class="[
                            catPastels[idx % catPastels.length],
                            selectedCategory === cat.id
                                ? 'border-[#164B32] shadow-sm scale-[1.02] font-bold'
                                : 'border-transparent hover:scale-[1.02] font-semibold'
                        ]"
                    >
                        <div class="w-10 h-10 rounded-xl bg-white/85 shadow-xs flex items-center justify-center mb-2">
                            <component :is="categoryIcons[cat.icon]" class="w-5 h-5" :class="catIconColors[idx % catIconColors.length]" />
                        </div>
                        <span class="whitespace-nowrap text-[#202820]">{{ cat.name }}</span>
                        <span class="text-[11px] text-[#69736A] font-normal mt-0.5">{{ categoryCount(cat.id) }} produk</span>
                    </button>
                </div>
            </div>
        </section>

        <!-- 3-COLUMN COLORFUL MINI PROMO BANNERS -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 mt-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div
                    @click="$router.push('/katalog')"
                    class="rounded-3xl bg-[#FBF3E4] border border-[#F2E2C4] p-6 flex items-center justify-between gap-4 cursor-pointer hover:shadow-md transition-all group"
                >
                    <div class="space-y-3">
                        <span class="inline-block px-2.5 py-0.5 rounded-full bg-amber-200/80 text-amber-900 text-[11px] font-bold">
                            Panen Terbaru
                        </span>
                        <h3 class="font-display font-bold text-lg text-[#202820] leading-snug">
                            Kopi & Madu Asli Hutan Indonesia
                        </h3>
                        <span class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#164B32] group-hover:bg-[#2D7A4A] text-white text-xs font-semibold transition-colors">
                            <span>Belanja</span>
                            <ArrowRight class="w-3.5 h-3.5" />
                        </span>
                    </div>
                    <img src="/images/prod-madu.jpg" alt="Madu Hutan" class="w-24 h-24 rounded-2xl object-cover shadow-sm shrink-0 group-hover:scale-105 transition-transform" />
                </div>

                <div
                    @click="$router.push('/katalog')"
                    class="rounded-3xl bg-[#FBEAE9] border border-[#F5D2D0] p-6 flex items-center justify-between gap-4 cursor-pointer hover:shadow-md transition-all group"
                >
                    <div class="space-y-3">
                        <span class="inline-block px-2.5 py-0.5 rounded-full bg-rose-200/80 text-rose-900 text-[11px] font-bold">
                            100% Alami
                        </span>
                        <h3 class="font-display font-bold text-lg text-[#202820] leading-snug">
                            Rempah & Herbal Organik Pilihan
                        </h3>
                        <span class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#164B32] group-hover:bg-[#2D7A4A] text-white text-xs font-semibold transition-colors">
                            <span>Belanja</span>
                            <ArrowRight class="w-3.5 h-3.5" />
                        </span>
                    </div>
                    <img src="/images/prod-kunyit.jpg" alt="Kunyit Organik" class="w-24 h-24 rounded-2xl object-cover shadow-sm shrink-0 group-hover:scale-105 transition-transform" />
                </div>

                <div
                    @click="$router.push('/promo')"
                    class="rounded-3xl bg-[#E8F3FA] border border-[#CDE3F2] p-6 flex items-center justify-between gap-4 cursor-pointer hover:shadow-md transition-all group"
                >
                    <div class="space-y-3">
                        <span class="inline-block px-2.5 py-0.5 rounded-full bg-sky-200/80 text-sky-900 text-[11px] font-bold">
                            Hemat s.d 30%
                        </span>
                        <h3 class="font-display font-bold text-lg text-[#202820] leading-snug">
                            Kriya Bambu & Rotan Ramah Alam
                        </h3>
                        <span class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#164B32] group-hover:bg-[#2D7A4A] text-white text-xs font-semibold transition-colors">
                            <span>Lihat Promo</span>
                            <ArrowRight class="w-3.5 h-3.5" />
                        </span>
                    </div>
                    <img src="/images/prod-bambu.jpg" alt="Anyaman Bambu" class="w-24 h-24 rounded-2xl object-cover shadow-sm shrink-0 group-hover:scale-105 transition-transform" />
                </div>
            </div>
        </section>

        <!-- PRODUK PILIHAN HARI INI -->
        <section ref="productsSection" class="max-w-7xl mx-auto px-4 sm:px-6 mt-12">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-6">
                <div>
                    <h2 class="font-display font-bold text-2xl sm:text-[26px] text-[#202820]">
                        Produk Pilihan Hari Ini
                    </h2>
                    <p class="text-sm text-[#69736A] mt-1">
                        Karya UMKM lokal dengan kualitas terbaik, langsung dari berbagai daerah di Indonesia.
                    </p>
                </div>

                <router-link
                    to="/katalog"
                    class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#164B32] hover:text-[#2D7A4A] shrink-0"
                >
                    <span>Lihat Semua Produk</span>
                    <ArrowRight class="w-4 h-4" />
                </router-link>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-3 sm:gap-4">
                <ProductCard
                    v-for="product in displayedProducts"
                    :key="product.id"
                    :product="product"
                />
            </div>
        </section>

        <!-- PROMO SPLIT BANNERS -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 mt-12">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
                <!-- Left Banner -->
                <div class="lg:col-span-7 relative rounded-3xl overflow-hidden min-h-[190px] flex items-center bg-[#164B32] text-white">
                    <img
                        src="https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1200&q=80"
                        alt="Petani UMKM Hutan Indonesia"
                        class="absolute inset-0 w-full h-full object-cover opacity-55"
                    />
                    <div class="absolute inset-0 bg-gradient-to-r from-[#164B32]/90 via-[#164B32]/65 to-transparent"></div>
                    <div class="relative z-10 p-7 sm:p-8 max-w-md">
                        <div class="inline-flex items-center gap-2 text-sm font-semibold text-[#E6F0E6] mb-1.5">
                            <Leaf class="w-4 h-4" />
                            <span>Dukung UMKM Lokal</span>
                        </div>
                        <h3 class="font-display font-bold text-2xl leading-snug">
                            Pilih Produk Berkelanjutan
                        </h3>
                        <button
                            type="button"
                            @click="$router.push('/katalog')"
                            class="mt-4 px-5 py-2.5 rounded-full bg-white text-[#164B32] font-semibold text-xs sm:text-sm inline-flex items-center gap-1.5 hover:bg-[#E6F0E6] transition-colors cursor-pointer"
                        >
                            <span>Belanja Sekarang</span>
                            <ArrowRight class="w-4 h-4" />
                        </button>
                    </div>
                </div>

                <!-- Right Promo Banner -->
                <div
                    class="lg:col-span-5 relative rounded-3xl overflow-hidden min-h-[190px] bg-gradient-to-br from-[#F3F7F2] to-[#E6F0E6] border border-[#DCE8DC] p-7 flex items-center justify-between gap-4 cursor-pointer hover:shadow-md transition-shadow"
                    @click="$router.push('/promo')"
                >
                    <div class="z-10">
                        <div class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#164B32] mb-1">
                            <Tag class="w-3.5 h-3.5" />
                            <span>Promo Spesial Produk Pilihan UMKM</span>
                        </div>
                        <div class="text-sm text-[#69736A]">Diskon hingga</div>
                        <div class="font-display font-extrabold text-3xl sm:text-4xl text-[#164B32] mt-0.5">
                            30%
                        </div>
                        <div class="mt-3 inline-flex items-center gap-1 text-xs font-semibold text-[#164B32]">
                            <span>Lihat Produk Promo</span>
                            <ChevronRight class="w-4 h-4" />
                        </div>
                    </div>
                    <img
                        src="/images/prod-bambu.jpg"
                        alt="Promo Produk UMKM"
                        class="w-32 h-32 sm:w-36 sm:h-36 rounded-2xl object-cover shadow-sm shrink-0"
                    />
                </div>
            </div>
        </section>

        <!-- VALUE PROPOSITION STRIP -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 mt-8">
            <div class="bg-white rounded-2xl border border-[#E6ECE6] px-6 py-5 grid grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-[#E6F0E6] text-[#164B32] flex items-center justify-center shrink-0">
                        <Truck class="w-5 h-5" />
                    </div>
                    <div class="text-xs sm:text-sm font-semibold text-[#202820]">Pengiriman ke Seluruh Indonesia</div>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-[#E6F0E6] text-[#164B32] flex items-center justify-center shrink-0">
                        <CreditCard class="w-5 h-5" />
                    </div>
                    <div class="text-xs sm:text-sm font-semibold text-[#202820]">Pembayaran Aman & Beragam</div>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-[#E6F0E6] text-[#164B32] flex items-center justify-center shrink-0">
                        <Award class="w-5 h-5" />
                    </div>
                    <div class="text-xs sm:text-sm font-semibold text-[#202820]">Jaminan Kualitas Produk</div>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-[#E6F0E6] text-[#164B32] flex items-center justify-center shrink-0">
                        <Headphones class="w-5 h-5" />
                    </div>
                    <div class="text-xs sm:text-sm font-semibold text-[#202820]">Layanan Pelanggan Responsif</div>
                </div>
            </div>
        </section>

        <!-- REGIONAL EXPLORATION & INTERACTIVE INDONESIA MAP -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 mt-14">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-7">
                    <IndonesiaMap
                        :umkms="store.umkms"
                        @open-explorer="(prov) => $router.push(prov ? { path: '/peta', query: { provinsi: prov } } : '/peta')"
                        @open-umkm="(u) => $router.push(`/toko/${u.id}`)"
                    />
                </div>

                <div class="lg:col-span-5 space-y-4">
                    <div class="w-12 h-1 rounded-full bg-[#2D7A4A]"></div>
                    <h2 class="font-display font-bold text-2xl sm:text-3xl text-[#202820] leading-tight">
                        Jelajahi Produk dari Berbagai Daerah di Indonesia
                    </h2>
                    <p class="text-[#69736A] text-base leading-relaxed">
                        Temukan produk unggulan UMKM dari Sabang sampai Merauke dalam satu marketplace. Klik titik wilayah pada peta untuk melihat karya asli daerahnya.
                    </p>
                    <div class="pt-2 flex flex-wrap gap-3">
                        <button
                            type="button"
                            @click="$router.push('/peta')"
                            class="px-6 py-3 rounded-full bg-[#164B32] hover:bg-[#2D7A4A] text-white font-semibold text-sm inline-flex items-center gap-2 cursor-pointer"
                        >
                            <span>Jelajahi Peta Besar & Heatmap</span>
                            <ArrowRight class="w-4 h-4" />
                        </button>
                        <button
                            type="button"
                            @click="$router.push('/katalog')"
                            class="px-5 py-3 rounded-full bg-white border border-[#D8E2D8] hover:bg-[#F8FAF7] text-[#202820] font-semibold text-sm cursor-pointer"
                        >
                            Lihat Produk per Wilayah
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- UMKM TERKURASI (ETALASE MANDIRI TIAP UMKM) -->
        <section id="umkm-section" ref="umkmSection" class="max-w-7xl mx-auto px-4 sm:px-6 mt-16">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-6">
                <div>
                    <h2 class="font-display font-bold text-2xl text-[#202820]">
                        UMKM Terkurasi Binaan PUSGENRI
                    </h2>
                    <p class="text-sm text-[#69736A] mt-1">
                        Setiap UMKM memiliki etalase toko mandiri dengan identitas dan cerita produk masing-masing.
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                <div
                    v-for="umkm in store.umkms"
                    :key="umkm.id"
                    class="bg-white rounded-2xl border border-[#E6ECE6] overflow-hidden hover:shadow-md transition-shadow flex flex-col cursor-pointer"
                    @click="$router.push(`/toko/${umkm.id}`)"
                >
                    <div
                        class="h-40 relative overflow-hidden p-4 flex flex-col justify-between text-white"
                        :style="{
                            background: `linear-gradient(135deg, ${umkm.brandColor || '#164B32'} 0%, #0F2E1F 100%)`,
                        }"
                    >
                        <div class="absolute -right-6 -bottom-6 w-28 h-28 rounded-full bg-white/10 pointer-events-none"></div>
                        <div class="absolute right-8 -top-8 w-20 h-20 rounded-full bg-white/5 pointer-events-none"></div>

                        <div class="relative z-10 flex items-center justify-between gap-2">
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-white/95 text-[#164B32] shadow-sm">
                                {{ umkm.province }}
                            </span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-black/25 text-white/90 backdrop-blur-sm">
                                {{ umkm.template || 'Official Store' }}
                            </span>
                        </div>

                        <div class="relative z-10 flex items-center gap-3">
                            <div class="w-11 h-11 rounded-xl bg-white/95 text-[#164B32] font-display font-extrabold text-sm flex items-center justify-center shrink-0 shadow-sm">
                                {{ (umkm.name || 'UM').split(' ').slice(0, 2).map((w) => w[0]).join('').toUpperCase() }}
                            </div>
                            <div class="min-w-0">
                                <div class="text-[10px] uppercase tracking-wider text-white/75 font-semibold">Banner Toko Resmi</div>
                                <div class="font-display font-bold text-base leading-tight truncate">{{ umkm.name }}</div>
                                <div class="text-[11px] text-emerald-200 truncate">{{ umkm.subdomain }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <h3 class="font-display font-bold text-lg text-[#202820]">{{ umkm.name }}</h3>
                                <ShieldCheck class="w-4 h-4 text-[#2D7A4A] shrink-0" />
                            </div>
                            <p class="text-xs text-[#2D7A4A] font-medium mt-0.5">{{ umkm.subdomain }}</p>
                            <p class="text-sm text-[#69736A] mt-2 line-clamp-2">{{ umkm.tagline }}</p>
                        </div>

                        <div class="mt-4 pt-3 border-t border-[#F0F4F0] flex items-center justify-between text-xs font-semibold text-[#164B32]">
                            <span>Kunjungi Toko Mandiri</span>
                            <ArrowRight class="w-4 h-4" />
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import {
    Sparkles,
    ArrowRight,
    Leaf,
    ShieldCheck,
    Sprout,
    ChevronLeft,
    ChevronRight,
    LayoutGrid,
    Utensils,
    Coffee,
    ShoppingBag,
    Shirt,
    Trees,
    Tag,
    Truck,
    CreditCard,
    Award,
    Headphones,
} from 'lucide-vue-next';
import { store, CATEGORIES, formatRupiah } from '../../store/ecosystem';
import ProductCard from '../../components/ProductCard.vue';
import IndonesiaMap from '../../components/IndonesiaMap.vue';

const props = defineProps({
    scrollTo: { type: String, default: '' },
});

const productsSection = ref(null);
const umkmSection = ref(null);
const selectedCategory = ref('semua');
const slideIndex = ref(0);

const categoryIcons = {
    LayoutGrid,
    Utensils,
    Coffee,
    Sprout,
    ShoppingBag,
    Shirt,
    Sparkles,
    Trees,
};

const catPastels = [
    'bg-[#EAF6EC]',
    'bg-[#FFF3E0]',
    'bg-[#F3E8FF]',
    'bg-[#E6F7F1]',
    'bg-[#FCE8EC]',
    'bg-[#E8F2FC]',
    'bg-[#FDF6E2]',
    'bg-[#E8F5E9]',
];

const catIconColors = [
    'text-[#164B32]',
    'text-amber-600',
    'text-purple-600',
    'text-teal-600',
    'text-rose-600',
    'text-sky-600',
    'text-yellow-700',
    'text-emerald-700',
];

function categoryCount(catId) {
    if (catId === 'semua') return store.products.filter((p) => p.status === 'published').length;
    return store.products.filter((p) => p.status === 'published' && p.category === catId).length;
}

const heroSlides = [
    {
        badge: 'Produk Lokal Pilihan',
        title: 'Produk Unggulan UMKM Indonesia',
        subtitle: 'Dari potensi lokal, untuk keberlanjutan ekonomi masyarakat dan alam Indonesia.',
        bgImage: '/images/prod-madu.jpg',
        highlights: [
            { id: 'p1', name: 'Kopi Hutan Arabika', price: 85000, image: 'https://images.unsplash.com/photo-1559056199-641a0ac8b55e?auto=format&fit=crop&w=400&q=80' },
            { id: 'p2', name: 'Madu Hutan Murni', price: 72000, image: '/images/prod-madu.jpg' },
        ],
    },
    {
        badge: 'Hasil Hutan Lestari',
        title: 'Madu & Rempah Asli Rimba Nusantara',
        subtitle: 'Dipanen langsung oleh kelompok tani hutan dengan kualitas terjaga dan tanpa bahan pengawet.',
        bgImage: '/images/prod-kunyit.jpg',
        highlights: [
            { id: 'p3', name: 'Kunyit Bubuk Organik', price: 28000, image: '/images/prod-kunyit.jpg' },
            { id: 'p2', name: 'Madu Hutan Murni', price: 72000, image: '/images/prod-madu.jpg' },
        ],
    },
    {
        badge: 'Kriya Ramah Lingkungan',
        title: 'Anyaman Bambu & Rotan Karya Pengrajin',
        subtitle: 'Karya tangan pengrajin daerah yang kuat, estetik, dan menggantikan plastik sekali pakai.',
        bgImage: '/images/prod-bambu.jpg',
        highlights: [
            { id: 'p4', name: 'Kerajinan Bambu', price: 120000, image: '/images/prod-bambu.jpg' },
            { id: 'p6', name: 'Tas Rotan Handmade', price: 185000, image: 'https://images.unsplash.com/photo-1590874103328-eac38a683ce7?auto=format&fit=crop&w=400&q=80' },
        ],
    },
];

const currentSlide = computed(() => heroSlides[slideIndex.value]);

function prevSlide() {
    slideIndex.value = (slideIndex.value - 1 + heroSlides.length) % heroSlides.length;
}
function nextSlide() {
    slideIndex.value = (slideIndex.value + 1) % heroSlides.length;
}

const displayedProducts = computed(() => {
    return store.products
        .filter((p) => p.status === 'published')
        .filter((p) => selectedCategory.value === 'semua' || p.category === selectedCategory.value)
        .slice(0, 5);
});

function scrollToProducts() {
    productsSection.value?.scrollIntoView({ behavior: 'smooth' });
}

onMounted(() => {
    if (props.scrollTo === 'umkm') {
        setTimeout(() => umkmSection.value?.scrollIntoView({ behavior: 'smooth' }), 100);
    }
});
</script>
