<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-8">
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
            <div class="max-w-2xl">
                <span class="px-3 py-1 rounded-full bg-[#E6F0E6] text-[#164B32] text-xs font-semibold">
                    Artikel & Kabar UMKM Binaan
                </span>
                <h1 class="font-display font-bold text-3xl text-[#202820] mt-3">
                    Artikel & Cerita dari Pelaku UMKM Indonesia
                </h1>
                <p class="text-[#69736A] mt-2">
                    Kabar panen raya, proses pengolahan hasil hutan lestari, hingga kisah pemberdayaan yang diunggah langsung oleh UMKM binaan PUSGENRI.
                </p>
            </div>

            <div class="flex flex-wrap gap-2">
                <input
                    v-model="searchQuery"
                    type="text"
                    placeholder="Cari judul artikel atau UMKM..."
                    class="px-4 py-2.5 rounded-xl border border-[#D8E2D8] bg-white text-xs sm:text-sm min-w-[210px]"
                />
                <select v-model="categoryFilter" class="px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] bg-white text-xs sm:text-sm">
                    <option value="Semua">Semua Kategori</option>
                    <option v-for="cat in categories" :key="cat" :value="cat">{{ cat }}</option>
                </select>
            </div>
        </div>

        <div v-if="filteredArticles.length === 0" class="bg-white rounded-3xl border border-[#E6ECE6] p-10 text-center text-sm text-[#69736A]">
            Belum ada artikel yang cocok dengan pencarian Anda.
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <article
                v-for="art in visibleArticles"
                :key="art.id"
                class="bg-white rounded-3xl border border-[#E6ECE6] overflow-hidden shadow-sm hover:shadow-md transition-shadow flex flex-col"
            >
                <div class="h-48 relative bg-[#E6F0E6]">
                    <img :src="art.image" :alt="art.title" class="h-full w-full object-cover" />
                    <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-[11px] font-bold bg-white/95 text-[#164B32] shadow-sm">
                        {{ art.category }}
                    </span>
                </div>
                <div class="p-6 flex-1 flex flex-col justify-between space-y-4">
                    <div>
                        <div class="flex items-center justify-between gap-2 text-xs font-semibold text-[#2D7A4A]">
                            <span class="inline-flex items-center gap-1 truncate">
                                <MapPin class="w-3.5 h-3.5 shrink-0" />
                                <span class="truncate">{{ art.city }}, {{ art.province }}</span>
                            </span>
                            <span class="text-[#69736A] shrink-0">{{ art.date }}</span>
                        </div>
                        <h2 class="font-display font-bold text-lg text-[#202820] mt-2 line-clamp-2">{{ art.title }}</h2>
                        <p class="text-sm text-[#69736A] mt-2 leading-relaxed line-clamp-3">{{ art.body }}</p>
                    </div>

                    <div class="pt-4 border-t border-[#F0F4F0] flex items-center justify-between gap-2">
                        <button
                            type="button"
                            @click="activeArticle = art"
                            class="text-xs font-bold text-[#164B32] hover:underline cursor-pointer"
                        >
                            Baca Selengkapnya
                        </button>
                        <router-link
                            :to="`/toko/${art.umkmId}`"
                            class="text-xs font-bold text-[#2D7A4A] hover:underline inline-flex items-center gap-1 shrink-0"
                        >
                            <span>{{ art.umkmName }}</span>
                            <ArrowRight class="w-3.5 h-3.5" />
                        </router-link>
                    </div>
                </div>
            </article>
        </div>

        <button
            v-if="filteredArticles.length > showLimit"
            type="button"
            @click="showLimit += 9"
            class="w-full py-3 rounded-2xl border border-[#D8E2D8] bg-white text-xs font-bold text-[#164B32] cursor-pointer"
        >
            Muat Lebih Banyak Artikel ({{ filteredArticles.length - showLimit }} lainnya)
        </button>

        <!-- Modal Baca Artikel Lengkap -->
        <Teleport to="body">
            <div v-if="activeArticle" class="fixed inset-0 z-50 flex items-center justify-center p-4">
                <div class="fixed inset-0 bg-black/50" @click="activeArticle = null"></div>
                <div class="relative z-10 w-full max-w-2xl bg-white rounded-3xl shadow-2xl overflow-hidden max-h-[90vh] flex flex-col">
                    <img :src="activeArticle.image" :alt="activeArticle.title" class="w-full h-56 object-cover shrink-0" />
                    <div class="p-6 overflow-y-auto space-y-4">
                        <div class="flex items-center justify-between gap-2">
                            <span class="px-3 py-1 rounded-full bg-[#E6F0E6] text-[#164B32] text-xs font-bold">{{ activeArticle.category }}</span>
                            <span class="text-xs text-[#69736A]">{{ activeArticle.date }}</span>
                        </div>
                        <h3 class="font-display font-bold text-2xl text-[#202820]">{{ activeArticle.title }}</h3>
                        <div class="text-xs font-semibold text-[#2D7A4A]">
                            Ditulis oleh {{ activeArticle.umkmName }} ({{ activeArticle.owner }}) • {{ activeArticle.city }}, {{ activeArticle.province }}
                        </div>
                        <p class="text-sm text-[#202820] leading-relaxed whitespace-pre-line">{{ activeArticle.body }}</p>
                        <div class="pt-4 border-t border-[#E6ECE6] flex flex-wrap gap-3 justify-end">
                            <button type="button" @click="activeArticle = null" class="px-4 py-2 rounded-xl border border-[#D8E2D8] text-xs font-semibold cursor-pointer">
                                Tutup
                            </button>
                            <router-link :to="`/toko/${activeArticle.umkmId}`" class="px-5 py-2 rounded-xl bg-[#164B32] text-white text-xs font-semibold">
                                Kunjungi Toko {{ activeArticle.umkmName }} →
                            </router-link>
                        </div>
                    </div>
                </div>
            </div>
        </Teleport>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { MapPin, ArrowRight } from 'lucide-vue-next';
import { store } from '../../store/ecosystem';

const searchQuery = ref('');
const categoryFilter = ref('Semua');
const showLimit = ref(9);
const activeArticle = ref(null);

const allArticles = computed(() => {
    const list = [];
    const seen = new Set();

    for (const umkm of store.umkms) {
        const wc = umkm.websiteConfig || {};

        // 1. Articles explicitly uploaded by UMKM in articlesList
        if (Array.isArray(wc.articlesList)) {
            for (const a of wc.articlesList) {
                if (!a?.title) continue;
                const key = `${umkm.id}-${a.title}`;
                if (seen.has(key)) continue;
                seen.add(key);
                list.push({
                    id: a.id || key,
                    umkmId: umkm.id,
                    umkmName: umkm.name,
                    owner: umkm.owner,
                    city: umkm.city,
                    province: umkm.province,
                    title: a.title,
                    body: a.body || '',
                    category: a.category || 'Kabar UMKM',
                    date: a.date || 'Baru saja',
                    image: a.cover || umkm.storePhoto || umkm.bannerImage,
                });
            }
        }

        // 2. Main website article configured by UMKM
        if (wc.articleTitle) {
            const key = `${umkm.id}-${wc.articleTitle}`;
            if (!seen.has(key)) {
                seen.add(key);
                list.push({
                    id: key,
                    umkmId: umkm.id,
                    umkmName: umkm.name,
                    owner: umkm.owner,
                    city: umkm.city,
                    province: umkm.province,
                    title: wc.articleTitle,
                    body: wc.articleBody || umkm.story,
                    category: 'Kabar Usaha',
                    date: 'Terbaru',
                    image: umkm.storePhoto || umkm.bannerImage,
                });
            }
        }

        // 3. Seeded UMKM articles array
        if (Array.isArray(umkm.articles)) {
            for (const a of umkm.articles) {
                if (!a?.title) continue;
                const key = `${umkm.id}-${a.title}`;
                if (seen.has(key)) continue;
                seen.add(key);
                list.push({
                    id: key,
                    umkmId: umkm.id,
                    umkmName: umkm.name,
                    owner: umkm.owner,
                    city: umkm.city,
                    province: umkm.province,
                    title: a.title,
                    body: a.summary || a.body || umkm.story,
                    category: 'Cerita Pengrajin',
                    date: a.date || 'Des 2026',
                    image: umkm.storePhoto || umkm.bannerImage,
                });
            }
        }
    }

    return list;
});

const categories = computed(() => [...new Set(allArticles.value.map((a) => a.category))]);

const filteredArticles = computed(() => {
    return allArticles.value.filter((a) => {
        if (categoryFilter.value !== 'Semua' && a.category !== categoryFilter.value) return false;
        if (searchQuery.value.trim()) {
            const q = searchQuery.value.toLowerCase();
            if (!`${a.title} ${a.body} ${a.umkmName} ${a.province}`.toLowerCase().includes(q)) return false;
        }
        return true;
    });
});

const visibleArticles = computed(() => filteredArticles.value.slice(0, showLimit.value));
</script>
