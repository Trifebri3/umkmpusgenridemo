<template>
    <div v-if="umkm" class="min-h-screen flex flex-col bg-white text-[#202820]">
        <!-- PURE WHITE-LABEL BRAND HEADER (ZERO PUSGENRI BRANDING) -->
        <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-sm border-b border-[#E6ECE6]">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
                <!-- Own UMKM Logo + Brand Name -->
                <a href="#beranda" class="flex items-center gap-3 shrink-0">
                    <img
                        v-if="cfg.logoUrl"
                        :src="cfg.logoUrl"
                        :alt="umkm.name"
                        class="w-10 h-10 rounded-xl object-cover border border-[#E6ECE6]"
                    />
                    <div
                        v-else
                        class="w-10 h-10 rounded-xl text-white font-display font-extrabold text-sm flex items-center justify-center shrink-0"
                        :style="{ backgroundColor: umkm.brandColor }"
                    >
                        {{ brandInitials }}
                    </div>
                    <div class="leading-tight">
                        <div class="font-display font-extrabold text-base sm:text-lg text-[#202820]">{{ umkm.name }}</div>
                        <div class="text-[11px] text-[#69736A]">{{ umkm.city }}, {{ umkm.province }}</div>
                    </div>
                </a>

                <!-- Own Website Navigation -->
                <nav class="hidden md:flex items-center gap-5 text-sm font-semibold text-[#69736A]">
                    <a href="#beranda" class="hover:text-[#202820]">Beranda</a>
                    <a v-if="isEnabled('products')" href="#katalog-toko" class="hover:text-[#202820]">Produk</a>
                    <a v-if="isEnabled('story')" href="#tentang-kami" class="hover:text-[#202820]">Tentang Kami</a>
                    <a v-if="isEnabled('testimonials')" href="#galeri-artikel" class="hover:text-[#202820]">Galeri & Artikel</a>
                    <a v-if="isEnabled('contact')" href="#kontak-kami" class="hover:text-[#202820]">Kontak</a>
                </nav>

                <!-- Cart + Direct WhatsApp -->
                <div class="flex items-center gap-2.5">
                    <button
                        type="button"
                        @click="store.cartOpen = true"
                        class="relative w-9 h-9 rounded-full border border-[#E6ECE6] hover:bg-[#F8FAF7] flex items-center justify-center text-[#202820] cursor-pointer"
                        aria-label="Keranjang"
                    >
                        <ShoppingCart class="w-4 h-4" />
                        <span
                            v-if="cartCount > 0"
                            class="absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 rounded-full text-white text-[10px] font-bold flex items-center justify-center"
                            :style="{ backgroundColor: umkm.brandColor }"
                        >
                            {{ cartCount }}
                        </span>
                    </button>
                    <button
                        type="button"
                        @click="contactUmkm"
                        class="px-4 py-2 rounded-xl text-white text-xs font-semibold shadow-xs cursor-pointer hover:opacity-90"
                        :style="{ backgroundColor: umkm.brandColor }"
                    >
                        Hubungi Kami
                    </button>
                </div>
            </div>
        </header>

        <!-- DYNAMICALLY ORDERED & CONFIGURABLE SECTIONS -->
        <main class="flex-1">
            <template v-for="sec in enabledSections" :key="sec.id">
                <!-- 1. HERO / BANNER SECTION -->
                <section
                    v-if="sec.id === 'hero'"
                    id="beranda"
                    class="border-b border-[#E6ECE6]"
                    :class="templateBgClass"
                >
                    <!-- Style B: Full Background Banner -->
                    <div
                        v-if="cfg.heroStyle === 'full'"
                        class="relative min-h-[380px] flex items-center"
                        :style="{ backgroundColor: umkm.brandColor }"
                    >
                        <img :src="umkm.bannerImage" :alt="umkm.name" class="absolute inset-0 w-full h-full object-cover opacity-45" />
                        <div class="absolute inset-0 bg-gradient-to-r from-black/75 via-black/45 to-transparent"></div>
                        <div class="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 py-14 text-white w-full">
                            <div class="max-w-xl space-y-4">
                                <span class="inline-block px-3 py-1 rounded-full bg-white/15 backdrop-blur-xs text-xs font-semibold">
                                    {{ umkm.city }}, {{ umkm.province }}
                                </span>
                                <h1 class="font-display font-extrabold text-3xl sm:text-5xl leading-tight">
                                    {{ cfg.heroTitle || umkm.name }}
                                </h1>
                                <p class="text-base sm:text-lg text-white/90">
                                    {{ cfg.heroSubtitle || umkm.tagline }}
                                </p>
                                <div class="pt-2 flex flex-wrap gap-3">
                                    <a
                                        href="#katalog-toko"
                                        class="px-6 py-3 rounded-xl bg-white font-bold text-sm shadow-sm hover:opacity-90"
                                        :style="{ color: umkm.brandColor }"
                                    >
                                        {{ cfg.heroCtaText || 'Lihat Produk Kami' }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Style C: Minimalist Centered -->
                    <div v-else-if="cfg.heroStyle === 'minimal'" class="max-w-4xl mx-auto px-4 sm:px-6 py-14 text-center space-y-4">
                        <span class="inline-block px-3.5 py-1 rounded-full text-xs font-semibold bg-white border border-[#E0E7E0]">
                            {{ umkm.city }}, {{ umkm.province }}
                        </span>
                        <h1 class="font-display font-extrabold text-3xl sm:text-5xl text-[#202820]">
                            {{ cfg.heroTitle || umkm.name }}
                        </h1>
                        <p class="text-lg text-[#69736A] max-w-2xl mx-auto">
                            {{ cfg.heroSubtitle || umkm.tagline }}
                        </p>
                        <div class="pt-2">
                            <a
                                href="#katalog-toko"
                                class="inline-block px-7 py-3.5 rounded-xl text-white font-semibold text-sm shadow-sm hover:opacity-90"
                                :style="{ backgroundColor: umkm.brandColor }"
                            >
                                {{ cfg.heroCtaText || 'Lihat Produk Kami' }}
                            </a>
                        </div>
                    </div>

                    <!-- Style A (Default): Split Copy + Photo -->
                    <div v-else class="max-w-6xl mx-auto px-4 sm:px-6 py-10 sm:py-14 grid grid-cols-1 md:grid-cols-12 gap-8 items-center">
                        <div class="md:col-span-7 space-y-4">
                            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-white border border-[#E0E7E0] text-[#202820]">
                                <MapPin class="w-3.5 h-3.5" :style="{ color: umkm.brandColor }" />
                                <span>{{ umkm.city }}, {{ umkm.province }}</span>
                            </div>

                            <h1 class="font-display font-extrabold text-3xl sm:text-4xl text-[#202820]">
                                {{ cfg.heroTitle || umkm.name }}
                            </h1>
                            <p class="text-lg font-medium text-[#202820]/85">
                                {{ cfg.heroSubtitle || umkm.tagline }}
                            </p>

                            <div class="pt-2 flex flex-wrap gap-3">
                                <a
                                    href="#katalog-toko"
                                    class="px-6 py-3 rounded-xl text-white font-semibold text-sm shadow-sm transition-opacity hover:opacity-90"
                                    :style="{ backgroundColor: umkm.brandColor }"
                                >
                                    {{ cfg.heroCtaText || `Lihat Produk Kami (${umkmProducts.length})` }}
                                </a>
                                <button
                                    type="button"
                                    @click="contactUmkm"
                                    class="px-5 py-3 rounded-xl bg-white border border-[#D8E2D8] text-[#202820] font-semibold text-sm inline-flex items-center gap-2 cursor-pointer"
                                >
                                    <Phone class="w-4 h-4" :style="{ color: umkm.brandColor }" />
                                    <span>Pesan via WhatsApp</span>
                                </button>
                            </div>
                        </div>

                        <div class="md:col-span-5">
                            <div
                                class="overflow-hidden shadow-lg border-4 border-white"
                                :class="umkm.template === 'modern' ? 'rounded-2xl' : 'rounded-3xl'"
                            >
                                <img :src="umkm.bannerImage" :alt="umkm.name" class="w-full h-72 sm:h-80 object-cover" />
                            </div>
                        </div>
                    </div>
                </section>

                <!-- 2. HIGHLIGHTS / KEUNGGULAN USAHA -->
                <section v-else-if="sec.id === 'highlights'" class="max-w-6xl mx-auto px-4 sm:px-6 pt-10">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div
                            v-for="(item, idx) in cfg.highlights"
                            :key="idx"
                            class="p-5 rounded-2xl border border-[#E6ECE6] bg-[#F8FAF7] flex items-center gap-3.5"
                        >
                            <div
                                class="w-9 h-9 rounded-xl text-white flex items-center justify-center shrink-0 font-bold text-sm"
                                :style="{ backgroundColor: umkm.brandColor }"
                            >
                                <CheckCircle2 class="w-5 h-5" />
                            </div>
                            <span class="font-display font-bold text-sm text-[#202820]">{{ item }}</span>
                        </div>
                    </div>
                </section>

                <!-- 3. PRODUCTS / KATALOG PRODUK -->
                <section v-else-if="sec.id === 'products'" id="katalog-toko" class="max-w-6xl mx-auto px-4 sm:px-6 py-12">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h2 class="font-display font-bold text-2xl text-[#202820]">Produk Unggulan {{ umkm.name }}</h2>
                            <p class="text-sm text-[#69736A] mt-0.5">Klik produk untuk melihat detail atau langsung pesan.</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                        <ProductCard v-for="product in umkmProducts" :key="product.id" :product="product" />
                    </div>
                </section>

                <!-- 4. STORY / TENTANG KAMI -->
                <section v-else-if="sec.id === 'story'" id="tentang-kami" class="max-w-6xl mx-auto px-4 sm:px-6 py-10">
                    <div class="rounded-3xl p-6 sm:p-10 border border-[#E6ECE6]" :class="templateBgClass">
                        <div class="max-w-3xl space-y-3">
                            <span class="text-xs font-bold uppercase tracking-wider" :style="{ color: umkm.brandColor }">Tentang Kami</span>
                            <h2 class="font-display font-bold text-2xl sm:text-3xl text-[#202820]">Cerita di Balik {{ umkm.name }}</h2>
                            <p class="text-base text-[#202820]/85 leading-relaxed">{{ umkm.story }}</p>
                        </div>
                    </div>
                </section>

                <!-- 5. GALERI FOTO & VIDEO + ARTIKEL KEGIATAN + TESTIMONI -->
                <section v-else-if="sec.id === 'testimonials'" id="galeri-artikel" class="max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-8">
                    <div>
                        <h2 class="font-display font-bold text-2xl text-[#202820] mb-4">Galeri Foto & Video Kegiatan</h2>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <img
                                v-for="(img, gIdx) in cfg.gallery"
                                :key="gIdx"
                                :src="img"
                                alt="Galeri Usaha"
                                class="w-full h-48 object-cover rounded-2xl border border-[#E6ECE6]"
                            />
                        </div>
                        <div v-if="embedVideoUrl" class="mt-4 rounded-2xl overflow-hidden border border-[#E6ECE6] aspect-video max-w-2xl">
                            <iframe :src="embedVideoUrl" class="w-full h-full" allowfullscreen title="Video Profil Usaha"></iframe>
                        </div>
                    </div>

                    <div class="p-6 rounded-3xl border border-[#E6ECE6] bg-[#F8FAF7]">
                        <span class="text-xs font-bold uppercase tracking-wider" :style="{ color: umkm.brandColor }">Artikel & Publikasi Kegiatan</span>
                        <h3 class="font-display font-bold text-xl text-[#202820] mt-1">{{ cfg.articleTitle }}</h3>
                        <p class="text-sm text-[#69736A] mt-2 leading-relaxed">{{ cfg.articleBody }}</p>
                    </div>

                    <div v-if="(umkm.testimonials?.length || 0) > 0 || cfg.featuredTestimonial">
                        <h2 class="font-display font-bold text-2xl text-[#202820] mb-4">Kata Pembeli Kami</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div
                                v-if="cfg.featuredTestimonial"
                                class="p-5 rounded-2xl bg-[#F8FAF7] border border-[#E6ECE6]"
                            >
                                <p class="text-sm text-[#202820] italic">"{{ cfg.featuredTestimonial }}"</p>
                                <p class="text-xs font-semibold text-[#69736A] mt-2">— {{ cfg.featuredTestimonialAuthor || 'Pelanggan Setia' }}</p>
                            </div>
                            <div
                                v-for="(t, idx) in umkm.testimonials"
                                :key="idx"
                                class="p-5 rounded-2xl bg-[#F8FAF7] border border-[#E6ECE6]"
                            >
                                <p class="text-sm text-[#202820] italic">"{{ t.text }}"</p>
                                <p class="text-xs font-semibold text-[#69736A] mt-2">— {{ t.author }}, {{ t.city }}</p>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- 6. CONTACT & INSTAGRAM LINK -->
                <section v-else-if="sec.id === 'contact'" id="kontak-kami" class="max-w-6xl mx-auto px-4 sm:px-6 py-10">
                    <div class="bg-white rounded-3xl border border-[#E6ECE6] p-6 sm:p-8 flex flex-col md:flex-row md:items-center justify-between gap-6">
                        <div class="space-y-2">
                            <h2 class="font-display font-bold text-xl text-[#202820]">Hubungi {{ umkm.name }}</h2>
                            <p class="text-sm text-[#69736A]">
                                {{ cfg.storeAddress || umkm.storeAddress || `${umkm.city}, ${umkm.province}` }}
                            </p>
                            <p v-if="cfg.openHours" class="text-xs font-semibold text-[#2D7A4A]">
                                Jam Layanan: {{ cfg.openHours }}
                            </p>
                            <div class="flex flex-wrap items-center gap-4 text-sm font-semibold pt-1">
                                <span class="inline-flex items-center gap-1.5 text-[#202820]">
                                    <Phone class="w-4 h-4" :style="{ color: umkm.brandColor }" />
                                    {{ umkm.phone }}
                                </span>
                                <span v-if="cfg.instagram" class="inline-flex items-center gap-1.5 text-[#202820]">
                                    <Instagram class="w-4 h-4" :style="{ color: umkm.brandColor }" />
                                    {{ cfg.instagram }}
                                </span>
                            </div>
                        </div>
                        <div class="flex flex-wrap gap-2.5 shrink-0">
                            <a
                                v-if="umkm.latitude && umkm.longitude"
                                :href="`https://maps.google.com/?q=${umkm.latitude},${umkm.longitude}`"
                                target="_blank"
                                class="px-5 py-3 rounded-xl border border-[#D8E2D8] text-[#202820] font-semibold text-sm hover:bg-[#F8FAF7]"
                            >
                                Lihat Lokasi di Google Maps
                            </a>
                            <a
                                :href="whatsappLink"
                                target="_blank"
                                class="px-6 py-3 rounded-xl text-white font-semibold text-sm hover:opacity-90"
                                :style="{ backgroundColor: umkm.brandColor }"
                            >
                                Chat WhatsApp Sekarang
                            </a>
                        </div>
                    </div>
                </section>
            </template>
        </main>

        <!-- PURE UMKM FOOTER (Only subtle "Ditenagai oleh PUSGENRI" at very bottom) -->
        <footer class="border-t border-[#E6ECE6] bg-[#F8FAF7] py-6 px-4 text-center text-xs text-[#69736A]">
            <div class="max-w-6xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-2">
                <span>© {{ new Date().getFullYear() }} <strong>{{ umkm.name }}</strong> • {{ umkm.city }}, {{ umkm.province }}</span>
                <router-link to="/" class="hover:text-[#164B32] transition-colors">
                    Ditenagai oleh <strong>PUSGENRI</strong>
                </router-link>
            </div>
        </footer>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import { useRoute } from 'vue-router';
import { MapPin, Phone, ShoppingCart, CheckCircle2, Instagram } from 'lucide-vue-next';
import { store, cartCount, showToast } from '../../store/ecosystem';
import ProductCard from '../../components/ProductCard.vue';

const route = useRoute();
const umkm = computed(() => store.umkms.find((u) => u.id === route.params.id) || store.umkms[0]);
const umkmProducts = computed(() =>
    store.products.filter((p) => p.umkmId === umkm.value.id && p.status === 'published')
);

const defaultSections = [
    { id: 'hero', label: 'Banner Utama', enabled: true },
    { id: 'highlights', label: 'Keunggulan Usaha', enabled: true },
    { id: 'products', label: 'Katalog Produk', enabled: true },
    { id: 'story', label: 'Tentang & Cerita Kami', enabled: true },
    { id: 'testimonials', label: 'Testimoni Pembeli', enabled: true },
    { id: 'contact', label: 'Kontak & Instagram', enabled: true },
];

const cfg = computed(() => {
    const wc = umkm.value.websiteConfig || {};
    return {
        logoUrl: wc.logoUrl || '',
        heroStyle: wc.heroStyle || 'split',
        heroTitle: wc.heroTitle || umkm.value.name,
        heroSubtitle: wc.heroSubtitle || umkm.value.tagline,
        heroCtaText: wc.heroCtaText || 'Lihat Produk Kami',
        instagram: wc.instagram || `@${umkm.value.id.replace(/-/g, '')}.id`,
        openHours: wc.openHours || 'Senin - Sabtu, 08:00 - 17:00 WIB',
        storeAddress: wc.storeAddress || umkm.value.storeAddress || '',
        gallery: wc.gallery?.length ? wc.gallery : [umkm.value.bannerImage, '/images/prod-madu.jpg', '/images/prod-bambu.jpg'],
        videoUrl: wc.videoUrl || '',
        articleTitle: wc.articleTitle || 'Panen Raya & Pengolahan Alami Terbaru',
        articleBody: wc.articleBody || `Kegiatan produksi dan pengemasan produk unggulan ${umkm.value.name} bersama masyarakat lokal.`,
        featuredTestimonial: wc.featuredTestimonial || '',
        featuredTestimonialAuthor: wc.featuredTestimonialAuthor || '',
        highlights: wc.highlights?.length ? wc.highlights : [
            '100% Produk Asli Daerah',
            'Kualitas Terjaga & Higienis',
            'Pengiriman ke Seluruh Indonesia',
        ],
        sections: wc.sections?.length ? wc.sections : defaultSections,
    };
});

const embedVideoUrl = computed(() => {
    const raw = cfg.value.videoUrl || '';
    if (!raw) return '';
    const match = raw.match(/(?:v=|youtu\.be\/)([A-Za-z0-9_-]{11})/);
    return match ? `https://www.youtube.com/embed/${match[1]}` : '';
});

const whatsappLink = computed(() => {
    const digits = String(umkm.value.phone || '').replace(/[^0-9]/g, '');
    const waNum = digits.startsWith('0') ? '62' + digits.slice(1) : digits;
    return `https://wa.me/${waNum}?text=${encodeURIComponent(`Halo ${umkm.value.name}, saya tertarik dengan produk Anda.`)}`;
});

const enabledSections = computed(() => cfg.value.sections.filter((s) => s.enabled));
const isEnabled = (id) => cfg.value.sections.some((s) => s.id === id && s.enabled);

const brandInitials = computed(() =>
    umkm.value.name
        .split(' ')
        .slice(0, 2)
        .map((w) => w[0])
        .join('')
        .toUpperCase()
);

const templateBgClass = computed(() => {
    if (umkm.value.template === 'modern') return 'bg-white';
    if (umkm.value.template === 'artisan') return 'bg-[#FAF5EB]';
    if (umkm.value.template === 'terracotta') return 'bg-[#FDF2EC]';
    if (umkm.value.template === 'royal') return 'bg-[#F3F1FA]';
    if (umkm.value.template === 'fresh') return 'bg-[#ECFDF5]';
    return 'bg-[#F2F6F0]';
});

function contactUmkm() {
    showToast(`Membuka kontak WhatsApp ${umkm.value.name}: ${umkm.value.phone}`);
}
</script>
