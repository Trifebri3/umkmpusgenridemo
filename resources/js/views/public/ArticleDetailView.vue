<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8">
        <div v-if="!article" class="bg-white rounded-3xl border border-[#E6ECE6] p-10 text-center space-y-4">
            <h1 class="font-display font-bold text-2xl text-[#202820]">Artikel Tidak Ditemukan</h1>
            <p class="text-sm text-[#69736A]">Artikel yang Anda cari mungkin telah dipindahkan atau dihapus oleh penulis.</p>
            <router-link to="/cerita" class="inline-block px-5 py-2.5 rounded-xl bg-[#164B32] text-white text-xs font-semibold">
                ← Kembali ke Halaman Cerita & Media
            </router-link>
        </div>

        <div v-else class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Main Editorial Article Column -->
            <article class="lg:col-span-8 space-y-6">
                <!-- Breadcrumb -->
                <nav class="flex items-center gap-2 text-xs text-[#69736A] flex-wrap">
                    <router-link to="/" class="hover:text-[#164B32]">Beranda</router-link>
                    <span>/</span>
                    <router-link to="/cerita" class="hover:text-[#164B32]">Cerita & Media UMKM</router-link>
                    <span>/</span>
                    <span class="text-[#164B32] font-semibold">{{ article.category }}</span>
                </nav>

                <!-- Headline & Meta -->
                <header class="space-y-4">
                    <span class="inline-block px-3 py-1 rounded-full bg-[#E6F0E6] text-[#164B32] text-xs font-bold">
                        {{ article.category }}
                    </span>
                    <h1 class="font-display font-extrabold text-3xl sm:text-4xl text-[#202820] leading-tight">
                        {{ article.title }}
                    </h1>

                    <div class="flex flex-wrap items-center justify-between gap-4 py-3 border-y border-[#E6ECE6]">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-11 h-11 rounded-full text-white font-display font-bold text-sm flex items-center justify-center shrink-0"
                                :style="{ backgroundColor: article.brandColor }"
                            >
                                {{ article.umkmName.slice(0, 2).toUpperCase() }}
                            </div>
                            <div>
                                <router-link :to="`/toko/${article.umkmId}`" class="font-bold text-sm text-[#202820] hover:text-[#164B32]">
                                    {{ article.umkmName }}
                                </router-link>
                                <div class="text-xs text-[#69736A]">
                                    Oleh {{ article.owner }} • {{ article.city }}, {{ article.province }} • {{ article.date }} • {{ article.readTime }}
                                </div>
                            </div>
                        </div>

                        <!-- Live Media Statistics -->
                        <div class="flex items-center gap-4 text-xs font-semibold text-[#69736A]">
                            <span class="inline-flex items-center gap-1" title="Jumlah Dibaca">
                                <Eye class="w-4 h-4 text-[#164B32]" />
                                {{ article.stats.views.toLocaleString('id-ID') }}
                            </span>
                            <span class="inline-flex items-center gap-1" title="Disukai">
                                <Heart class="w-4 h-4 text-rose-600" />
                                {{ article.stats.likes }}
                            </span>
                            <span class="inline-flex items-center gap-1" title="Komentar">
                                <MessageCircle class="w-4 h-4 text-sky-700" />
                                {{ article.stats.comments.length }}
                            </span>
                            <span class="inline-flex items-center gap-1" title="Dibagikan">
                                <Share2 class="w-4 h-4 text-[#2D7A4A]" />
                                {{ article.stats.shares }}
                            </span>
                        </div>
                    </div>
                </header>

                <!-- Hero Cover Image -->
                <figure class="space-y-2">
                    <img
                        :src="article.image"
                        :alt="article.title"
                        class="w-full max-h-[440px] object-cover rounded-3xl border border-[#E6ECE6] shadow-sm"
                    />
                    <figcaption class="text-xs text-[#69736A] italic">
                        Dokumentasi kegiatan {{ article.umkmName }} di {{ article.city }}, {{ article.province }}.
                    </figcaption>
                </figure>

                <!-- Proper Rich Editorial Body -->
                <div class="bg-white rounded-3xl border border-[#E6ECE6] p-6 sm:p-8">
                    <div class="article-prose text-[#202820] text-base sm:text-[17px] leading-relaxed space-y-4" v-html="article.htmlBody"></div>
                </div>

                <!-- Interactive Like & Social Media Share Bar -->
                <div class="bg-white rounded-3xl border border-[#E6ECE6] p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <button
                            type="button"
                            @click="toggleLike(article.id)"
                            class="px-4 py-2.5 rounded-xl text-xs font-bold inline-flex items-center gap-2 cursor-pointer transition-colors"
                            :class="article.stats.likedByMe ? 'bg-rose-600 text-white' : 'bg-[#F8FAF7] border border-[#D8E2D8] text-[#202820] hover:bg-rose-50'"
                        >
                            <Heart class="w-4 h-4" />
                            <span>{{ article.stats.likedByMe ? 'Disukai' : 'Suka Artikel' }} ({{ article.stats.likes }})</span>
                        </button>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-xs font-semibold text-[#69736A] mr-1">Bagikan ke:</span>
                        <button type="button" @click="shareArticle(article, 'whatsapp')" class="px-3 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold cursor-pointer">
                            WhatsApp
                        </button>
                        <button type="button" @click="shareArticle(article, 'facebook')" class="px-3 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold cursor-pointer">
                            Facebook
                        </button>
                        <button type="button" @click="shareArticle(article, 'x')" class="px-3 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold cursor-pointer">
                            X / Twitter
                        </button>
                        <button type="button" @click="shareArticle(article, 'linkedin')" class="px-3 py-2 rounded-xl bg-sky-700 hover:bg-sky-800 text-white text-xs font-semibold cursor-pointer">
                            LinkedIn
                        </button>
                        <button type="button" @click="shareArticle(article, 'copy')" class="px-3 py-2 rounded-xl bg-[#F8FAF7] border border-[#D8E2D8] text-[#202820] text-xs font-semibold cursor-pointer">
                            Salin Link
                        </button>
                    </div>
                </div>

                <!-- Comments Section -->
                <section class="bg-white rounded-3xl border border-[#E6ECE6] p-6 sm:p-8 space-y-5">
                    <h2 class="font-display font-bold text-xl text-[#202820]">
                        Komentar Pembaca ({{ article.stats.comments.length }})
                    </h2>

                    <form @submit.prevent="submitComment" class="p-4 rounded-2xl bg-[#F8FAF7] border border-[#E6ECE6] space-y-3">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <input
                                v-model="commentForm.author"
                                type="text"
                                placeholder="Nama Anda (contoh: Budi)"
                                class="px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] bg-white text-xs"
                            />
                        </div>
                        <textarea
                            v-model="commentForm.text"
                            required
                            rows="2"
                            placeholder="Tulis tanggapan, pertanyaan, atau dukungan Anda untuk UMKM ini..."
                            class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] bg-white text-xs"
                        ></textarea>
                        <div class="flex justify-end">
                            <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#164B32] hover:bg-[#2D7A4A] text-white text-xs font-semibold cursor-pointer">
                                Kirim Komentar
                            </button>
                        </div>
                    </form>

                    <div class="space-y-3">
                        <div v-for="c in article.stats.comments" :key="c.id" class="p-4 rounded-2xl bg-[#F8FAF7] border border-[#E6ECE6] space-y-1">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-bold text-[#202820]">{{ c.author }}</span>
                                <span class="text-[#69736A]">{{ c.time }}</span>
                            </div>
                            <p class="text-xs sm:text-sm text-[#202820] leading-relaxed">{{ c.text }}</p>
                        </div>
                    </div>
                </section>
            </article>

            <!-- Sidebar: Author Store & Related Articles -->
            <aside class="lg:col-span-4 space-y-6">
                <div class="bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-4">
                    <span class="px-2.5 py-1 rounded-full bg-[#E6F0E6] text-[#164B32] text-[11px] font-bold">Profil Penulis UMKM</span>
                    <div>
                        <h3 class="font-display font-bold text-lg text-[#202820]">{{ article.umkmName }}</h3>
                        <p class="text-xs text-[#2D7A4A] font-medium">{{ article.umkmSubdomain }}</p>
                        <p class="text-xs text-[#69736A] mt-1">Pengelola: {{ article.owner }} • {{ article.city }}, {{ article.province }}</p>
                    </div>
                    <router-link
                        :to="`/toko/${article.umkmId}`"
                        class="block w-full py-2.5 rounded-xl bg-[#164B32] hover:bg-[#2D7A4A] text-white text-center text-xs font-semibold"
                    >
                        Kunjungi Toko & Beli Produk →
                    </router-link>
                </div>

                <div class="bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-4">
                    <h3 class="font-display font-bold text-lg text-[#202820]">Artikel Lainnya</h3>
                    <div class="space-y-3">
                        <router-link
                            v-for="rel in relatedArticles"
                            :key="rel.id"
                            :to="`/cerita/${rel.id}`"
                            class="flex gap-3 p-2.5 rounded-2xl hover:bg-[#F8FAF7] border border-transparent hover:border-[#E6ECE6] transition-colors"
                        >
                            <img :src="rel.image" :alt="rel.title" class="w-16 h-16 rounded-xl object-cover shrink-0" />
                            <div class="min-w-0">
                                <div class="text-[10px] font-bold text-[#2D7A4A]">{{ rel.category }}</div>
                                <div class="font-bold text-xs text-[#202820] line-clamp-2 mt-0.5">{{ rel.title }}</div>
                                <div class="text-[10px] text-[#69736A] mt-1">{{ rel.stats.views }} dibaca • {{ rel.date }}</div>
                            </div>
                        </router-link>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</template>

<script setup>
import { reactive, computed, onMounted, watch } from 'vue';
import { useRoute } from 'vue-router';
import { Eye, Heart, MessageCircle, Share2 } from 'lucide-vue-next';
import { store } from '../../store/ecosystem';
import { useArticlesData } from '../../composables/useArticlesData';

const route = useRoute();
const { allArticles, recordView, toggleLike, addComment, shareArticle } = useArticlesData();

const article = computed(() => allArticles.value.find((a) => a.id === String(route.params.id)));
const relatedArticles = computed(() => allArticles.value.filter((a) => a.id !== article.value?.id).slice(0, 5));

const commentForm = reactive({
    author: store.currentUser?.name && store.isAuthenticated ? store.currentUser.name : '',
    text: '',
});

function submitComment() {
    if (!article.value) return;
    addComment(article.value.id, commentForm.author, commentForm.text);
    commentForm.text = '';
}

onMounted(() => {
    if (article.value) recordView(article.value.id);
});

watch(
    () => route.params.id,
    (newId) => {
        if (newId) recordView(String(newId));
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
);
</script>

<style scoped>
.article-prose :deep(h2),
.article-prose :deep(h3) {
    font-weight: 700;
    color: #164b32;
    font-size: 1.25rem;
    margin-top: 1.25rem;
    margin-bottom: 0.5rem;
}
.article-prose :deep(p) {
    margin-bottom: 1rem;
    line-height: 1.75;
}
.article-prose :deep(blockquote) {
    border-left: 4px solid #164b32;
    background: #f8faf7;
    padding: 0.85rem 1.1rem;
    border-radius: 0.75rem;
    font-style: italic;
    color: #202820;
    margin: 1rem 0;
}
.article-prose :deep(ul) {
    list-style-type: disc;
    padding-left: 1.5rem;
    margin-bottom: 1rem;
}
.article-prose :deep(ol) {
    list-style-type: decimal;
    padding-left: 1.5rem;
    margin-bottom: 1rem;
}
</style>
