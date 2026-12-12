<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-8">
        <!-- Editorial Media Header -->
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
            <div class="max-w-2xl">
                <span class="px-3 py-1 rounded-full bg-[#E6F0E6] text-[#164B32] text-xs font-semibold">
                    Portal Media & Liputan UMKM PUSGENRI
                </span>
                <h1 class="font-display font-bold text-3xl text-[#202820] mt-3">
                    Cerita, Liputan & Kabar dari Hutan Indonesia
                </h1>
                <p class="text-[#69736A] mt-2">
                    Artikel berita, kisah pemberdayaan masyarakat, dan dokumentasi kegiatan yang ditulis langsung oleh pelaku UMKM binaan.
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

        <!-- Featured Headline Article (Top Media Spotlight) -->
        <div
            v-if="featuredArticle && !searchQuery.trim() && categoryFilter === 'Semua'"
            class="bg-white rounded-3xl border border-[#E6ECE6] overflow-hidden shadow-sm grid grid-cols-1 lg:grid-cols-12"
        >
            <router-link :to="`/cerita/${featuredArticle.id}`" class="lg:col-span-7 relative min-h-[260px] bg-[#E6F0E6] block">
                <img :src="featuredArticle.image" :alt="featuredArticle.title" class="w-full h-full object-cover" />
                <span class="absolute top-4 left-4 px-3 py-1 rounded-full bg-[#164B32] text-white text-xs font-bold shadow">
                    Liputan Utama • {{ featuredArticle.category }}
                </span>
            </router-link>
            <div class="lg:col-span-5 p-6 sm:p-8 flex flex-col justify-between space-y-5">
                <div class="space-y-3">
                    <div class="flex items-center gap-2 text-xs font-semibold text-[#2D7A4A]">
                        <span>{{ featuredArticle.umkmName }}</span>
                        <span>•</span>
                        <span>{{ featuredArticle.date }}</span>
                        <span>•</span>
                        <span>{{ featuredArticle.readTime }}</span>
                    </div>
                    <router-link :to="`/cerita/${featuredArticle.id}`" class="block">
                        <h2 class="font-display font-extrabold text-2xl text-[#202820] hover:text-[#164B32] leading-snug">
                            {{ featuredArticle.title }}
                        </h2>
                    </router-link>
                    <p class="text-sm text-[#69736A] leading-relaxed">{{ featuredArticle.excerpt }}</p>
                </div>

                <div class="space-y-4">
                    <div class="flex items-center gap-4 text-xs font-semibold text-[#69736A]">
                        <span class="inline-flex items-center gap-1"><Eye class="w-4 h-4 text-[#164B32]" /> {{ featuredArticle.stats.views.toLocaleString('id-ID') }}</span>
                        <span class="inline-flex items-center gap-1"><Heart class="w-4 h-4 text-rose-600" /> {{ featuredArticle.stats.likes }}</span>
                        <span class="inline-flex items-center gap-1"><MessageCircle class="w-4 h-4 text-sky-700" /> {{ featuredArticle.stats.comments.length }}</span>
                        <span class="inline-flex items-center gap-1"><Share2 class="w-4 h-4 text-[#2D7A4A]" /> {{ featuredArticle.stats.shares }}</span>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-2 pt-3 border-t border-[#F0F4F0]">
                        <router-link
                            :to="`/cerita/${featuredArticle.id}`"
                            class="px-5 py-2.5 rounded-xl bg-[#164B32] hover:bg-[#2D7A4A] text-white text-xs font-semibold inline-flex items-center gap-1.5"
                        >
                            <span>Baca Artikel Lengkap</span>
                            <ArrowRight class="w-3.5 h-3.5" />
                        </router-link>
                        <button
                            type="button"
                            @click="shareArticle(featuredArticle, 'whatsapp')"
                            class="px-3.5 py-2.5 rounded-xl bg-[#F8FAF7] border border-[#D8E2D8] text-[#164B32] text-xs font-semibold cursor-pointer inline-flex items-center gap-1.5"
                        >
                            <Share2 class="w-3.5 h-3.5" />
                            <span>Bagikan</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div v-if="filteredArticles.length === 0" class="bg-white rounded-3xl border border-[#E6ECE6] p-10 text-center text-sm text-[#69736A]">
            Belum ada artikel yang cocok dengan pencarian Anda.
        </div>

        <!-- Editorial Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <article
                v-for="art in visibleArticles"
                :key="art.id"
                class="bg-white rounded-3xl border border-[#E6ECE6] overflow-hidden shadow-sm hover:shadow-md transition-shadow flex flex-col"
            >
                <router-link :to="`/cerita/${art.id}`" class="h-48 relative bg-[#E6F0E6] block">
                    <img :src="art.image" :alt="art.title" class="h-full w-full object-cover" />
                    <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-[11px] font-bold bg-white/95 text-[#164B32] shadow-sm">
                        {{ art.category }}
                    </span>
                </router-link>
                <div class="p-6 flex-1 flex flex-col justify-between space-y-4">
                    <div>
                        <div class="flex items-center justify-between gap-2 text-xs font-semibold text-[#2D7A4A]">
                            <span class="inline-flex items-center gap-1 truncate">
                                <MapPin class="w-3.5 h-3.5 shrink-0" />
                                <span class="truncate">{{ art.city }}, {{ art.province }}</span>
                            </span>
                            <span class="text-[#69736A] shrink-0">{{ art.date }}</span>
                        </div>
                        <router-link :to="`/cerita/${art.id}`" class="block mt-2">
                            <h2 class="font-display font-bold text-lg text-[#202820] hover:text-[#164B32] line-clamp-2">{{ art.title }}</h2>
                        </router-link>
                        <p class="text-sm text-[#69736A] mt-2 leading-relaxed line-clamp-3">{{ art.excerpt }}</p>
                    </div>

                    <div class="space-y-3 pt-3 border-t border-[#F0F4F0]">
                        <!-- Media Stats Row -->
                        <div class="flex items-center justify-between text-[11px] font-semibold text-[#69736A]">
                            <div class="flex items-center gap-3">
                                <span class="inline-flex items-center gap-1"><Eye class="w-3.5 h-3.5 text-[#164B32]" /> {{ art.stats.views }}</span>
                                <span class="inline-flex items-center gap-1"><Heart class="w-3.5 h-3.5 text-rose-600" /> {{ art.stats.likes }}</span>
                                <span class="inline-flex items-center gap-1"><MessageCircle class="w-3.5 h-3.5 text-sky-700" /> {{ art.stats.comments.length }}</span>
                            </div>
                            <button
                                type="button"
                                @click="shareArticle(art, 'copy')"
                                class="inline-flex items-center gap-1 text-[#164B32] hover:underline cursor-pointer"
                            >
                                <Share2 class="w-3.5 h-3.5" />
                                <span>Share ({{ art.stats.shares }})</span>
                            </button>
                        </div>

                        <div class="flex items-center justify-between gap-2">
                            <router-link :to="`/cerita/${art.id}`" class="text-xs font-bold text-[#164B32] hover:underline">
                                Baca Artikel →
                            </router-link>
                            <router-link :to="`/toko/${art.umkmId}`" class="text-xs font-semibold text-[#2D7A4A] hover:underline truncate">
                                {{ art.umkmName }}
                            </router-link>
                        </div>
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
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { MapPin, ArrowRight, Eye, Heart, MessageCircle, Share2 } from 'lucide-vue-next';
import { useArticlesData } from '../../composables/useArticlesData';

const { allArticles, shareArticle } = useArticlesData();

const searchQuery = ref('');
const categoryFilter = ref('Semua');
const showLimit = ref(9);

const categories = computed(() => [...new Set(allArticles.value.map((a) => a.category))]);
const featuredArticle = computed(() => allArticles.value[0] || null);

const filteredArticles = computed(() => {
    const base = !searchQuery.value.trim() && categoryFilter.value === 'Semua'
        ? allArticles.value.slice(1)
        : allArticles.value;
    return base.filter((a) => {
        if (categoryFilter.value !== 'Semua' && a.category !== categoryFilter.value) return false;
        if (searchQuery.value.trim()) {
            const q = searchQuery.value.toLowerCase();
            if (!`${a.title} ${a.excerpt} ${a.umkmName} ${a.province}`.toLowerCase().includes(q)) return false;
        }
        return true;
    });
});

const visibleArticles = computed(() => filteredArticles.value.slice(0, showLimit.value));
</script>
