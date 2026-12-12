<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="px-3 py-1 rounded-full bg-[#E6F0E6] text-[#164B32] text-xs font-semibold">
                    Media & Cerita Usaha
                </span>
                <h1 class="font-display font-bold text-2xl sm:text-3xl text-[#202820] mt-2">
                    Tulis Artikel & Cerita UMKM
                </h1>
                <p class="text-sm text-[#69736A] mt-0.5">
                    Gunakan editor teks di bawah untuk menulis artikel yang rapi, lengkap dengan subjudul, kutipan, dan foto liputan kegiatan.
                </p>
            </div>
            <router-link
                to="/cerita"
                target="_blank"
                class="px-4 py-2.5 rounded-xl bg-white border border-[#D8E2D8] hover:bg-[#E6F0E6] text-[#164B32] text-xs font-semibold shrink-0"
            >
                Lihat Portal Media /cerita ↗
            </router-link>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Form Tulis Artikel dengan Rich Text Editor -->
            <form @submit.prevent="publishArticle" class="lg:col-span-7 bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-4 h-fit">
                <div class="flex items-center justify-between">
                    <h2 class="font-display font-bold text-lg text-[#164B32]">Editor Artikel Baru</h2>
                    <span class="text-[11px] font-semibold text-[#69736A]">{{ wordCount }} kata</span>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#202820] mb-1">Judul Artikel / Berita</label>
                    <input
                        v-model="form.title"
                        required
                        type="text"
                        placeholder="Contoh: Panen Raya Kopi Arabika Bersama Kelompok Tani Hutan"
                        class="w-full px-4 py-2.5 rounded-xl border border-[#D8E2D8] text-sm font-semibold"
                    />
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-[#202820] mb-1">Kategori Liputan</label>
                        <select v-model="form.category" class="w-full px-4 py-2.5 rounded-xl border border-[#D8E2D8] text-sm bg-white">
                            <option value="Panen & Produksi">Panen & Produksi</option>
                            <option value="Cerita Pengrajin">Cerita Pengrajin</option>
                            <option value="Promo & Kegiatan">Promo & Kegiatan</option>
                            <option value="Pelestarian Hutan">Pelestarian Hutan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#202820] mb-1">Foto Sampul Liputan (Bukan Foto Produk)</label>
                        <input type="file" accept="image/*" @change="uploadCover" class="w-full text-xs text-[#69736A] pt-1.5" />
                    </div>
                </div>

                <img v-if="form.cover" :src="form.cover" alt="Preview Sampul" class="w-full h-44 object-cover rounded-2xl border border-[#E6ECE6]" />

                <!-- Rich Text Editor Toolbar & Area -->
                <div>
                    <label class="block text-xs font-semibold text-[#202820] mb-1.5">Isi Artikel Lengkap (Rich Text Editor)</label>
                    <div class="rounded-2xl border border-[#D8E2D8] overflow-hidden">
                        <div class="bg-[#F8FAF7] border-b border-[#E6ECE6] p-2 flex flex-wrap items-center gap-1.5">
                            <button type="button" @click="execCmd('bold')" class="px-2.5 py-1 rounded-lg bg-white border border-[#D8E2D8] text-xs font-bold hover:bg-[#E6F0E6] cursor-pointer" title="Tebal">B</button>
                            <button type="button" @click="execCmd('italic')" class="px-2.5 py-1 rounded-lg bg-white border border-[#D8E2D8] text-xs italic hover:bg-[#E6F0E6] cursor-pointer" title="Miring">I</button>
                            <button type="button" @click="execCmd('underline')" class="px-2.5 py-1 rounded-lg bg-white border border-[#D8E2D8] text-xs underline hover:bg-[#E6F0E6] cursor-pointer" title="Garis Bawah">U</button>
                            <span class="w-px h-5 bg-[#D8E2D8] mx-0.5"></span>
                            <button type="button" @click="execBlock('h3')" class="px-2.5 py-1 rounded-lg bg-white border border-[#D8E2D8] text-xs font-bold hover:bg-[#E6F0E6] cursor-pointer">Subjudul</button>
                            <button type="button" @click="execBlock('p')" class="px-2.5 py-1 rounded-lg bg-white border border-[#D8E2D8] text-xs hover:bg-[#E6F0E6] cursor-pointer">Paragraf</button>
                            <button type="button" @click="execBlock('blockquote')" class="px-2.5 py-1 rounded-lg bg-white border border-[#D8E2D8] text-xs hover:bg-[#E6F0E6] cursor-pointer">Kutipan</button>
                            <span class="w-px h-5 bg-[#D8E2D8] mx-0.5"></span>
                            <button type="button" @click="execCmd('insertUnorderedList')" class="px-2.5 py-1 rounded-lg bg-white border border-[#D8E2D8] text-xs hover:bg-[#E6F0E6] cursor-pointer">• Daftar</button>
                            <button type="button" @click="execCmd('insertOrderedList')" class="px-2.5 py-1 rounded-lg bg-white border border-[#D8E2D8] text-xs hover:bg-[#E6F0E6] cursor-pointer">1. Daftar</button>
                        </div>
                        <div
                            ref="editorRef"
                            contenteditable="true"
                            @input="syncEditorHtml"
                            class="editor-area min-h-[240px] p-4 bg-white text-sm text-[#202820] focus:outline-none leading-relaxed"
                        ></div>
                    </div>
                    <p class="text-[11px] text-[#69736A] mt-1">Tips: Gunakan Subjudul, Kutipan, dan Daftar agar artikel nyaman dibaca pengunjung seperti media berita.</p>
                </div>

                <button
                    type="submit"
                    :disabled="saving"
                    class="w-full py-3 rounded-xl bg-[#164B32] hover:bg-[#2D7A4A] disabled:opacity-60 text-white text-sm font-semibold cursor-pointer"
                >
                    {{ saving ? 'Menerbitkan...' : '+ Terbitkan Artikel ke Media /cerita' }}
                </button>
            </form>

            <!-- Daftar Artikel Saya + Statistik -->
            <div class="lg:col-span-5 bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-4 h-fit">
                <h2 class="font-display font-bold text-lg text-[#202820]">Artikel Saya ({{ myArticles.length }})</h2>

                <div v-if="myArticles.length === 0" class="p-6 rounded-2xl bg-[#F8FAF7] text-center text-xs text-[#69736A]">
                    Belum ada artikel yang diterbitkan. Tulis artikel pertama Anda di editor!
                </div>

                <div class="space-y-3">
                    <div
                        v-for="art in myArticles"
                        :key="art.id"
                        class="p-4 rounded-2xl bg-[#F8FAF7] border border-[#E6ECE6] space-y-2.5"
                    >
                        <div class="flex items-start gap-3">
                            <img :src="art.image" :alt="art.title" class="w-20 h-16 rounded-xl object-cover shrink-0 border border-[#E6ECE6]" />
                            <div class="min-w-0 flex-1">
                                <span class="px-2 py-0.5 rounded-full bg-[#E6F0E6] text-[#164B32] text-[10px] font-bold">{{ art.category }}</span>
                                <h3 class="font-display font-bold text-sm text-[#202820] line-clamp-2 mt-1">{{ art.title }}</h3>
                                <div class="text-[11px] text-[#69736A] mt-0.5">{{ art.date }} • {{ art.readTime }}</div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between pt-2 border-t border-[#E6ECE6] text-[11px] text-[#69736A]">
                            <span>{{ art.stats.views }} dibaca • {{ art.stats.likes }} suka • {{ art.stats.comments.length }} komentar</span>
                            <div class="flex items-center gap-3">
                                <router-link :to="`/cerita/${art.id}`" class="font-bold text-[#164B32] hover:underline">
                                    Buka Artikel ↗
                                </router-link>
                                <button
                                    v-if="art.fromWebsiteConfig"
                                    type="button"
                                    @click="deleteArticle(art.rawId)"
                                    class="font-semibold text-rose-700 hover:underline cursor-pointer"
                                >
                                    Hapus
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted } from 'vue';
import { store, showToast, updateWebsiteApi } from '../../store/ecosystem';
import { useArticlesData } from '../../composables/useArticlesData';

const { allArticles } = useArticlesData();

const editorRef = ref(null);
const saving = ref(false);
const form = reactive({
    title: '',
    category: 'Panen & Produksi',
    bodyHtml: '<p>Ceritakan kisah di balik usaha atau kegiatan terbaru Anda di sini...</p>',
    cover: '',
});

const myUmkm = computed(() => store.umkms.find((u) => u.id === store.currentUser.umkmId) || store.umkms[0]);

const myArticles = computed(() => {
    if (!myUmkm.value) return [];
    const wcIds = new Set((myUmkm.value.websiteConfig?.articlesList || []).map((a) => String(a.id).toLowerCase()));
    return allArticles.value
        .filter((a) => a.umkmId === myUmkm.value.id)
        .map((a) => ({
            ...a,
            rawId: a.id,
            fromWebsiteConfig: wcIds.has(a.id),
        }));
});

const wordCount = computed(() => {
    const plain = form.bodyHtml.replace(/<[^>]+>/g, ' ').replace(/\s+/g, ' ').trim();
    return plain ? plain.split(' ').length : 0;
});

function syncEditorHtml() {
    if (editorRef.value) form.bodyHtml = editorRef.value.innerHTML;
}

function execCmd(cmd) {
    editorRef.value?.focus();
    document.execCommand(cmd, false, null);
    syncEditorHtml();
}

function execBlock(tag) {
    editorRef.value?.focus();
    document.execCommand('formatBlock', false, `<${tag}>`);
    syncEditorHtml();
}

onMounted(() => {
    if (editorRef.value) editorRef.value.innerHTML = form.bodyHtml;
});

async function uploadCover(e) {
    const file = e.target.files?.[0];
    if (!file) return;
    const fd = new FormData();
    fd.append('image', file);
    try {
        const res = await fetch('/api/upload', { method: 'POST', body: fd });
        if (!res.ok) throw new Error();
        const data = await res.json();
        form.cover = data.url;
        showToast('Foto sampul artikel berhasil diunggah.');
    } catch {
        showToast('Gagal mengunggah foto sampul.', 'error');
    }
}

async function publishArticle() {
    if (!myUmkm.value) return;
    syncEditorHtml();
    if (!form.title.trim() || wordCount.value < 5) {
        showToast('Mohon lengkapi judul dan isi artikel minimal beberapa kalimat.', 'error');
        return;
    }
    saving.value = true;
    try {
        const wc = { ...(myUmkm.value.websiteConfig || {}) };
        const existing = Array.isArray(wc.articlesList) ? [...wc.articlesList] : [];
        existing.unshift({
            id: 'art-' + Date.now(),
            title: form.title.trim(),
            category: form.category,
            body: form.bodyHtml,
            cover: form.cover || 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1000&q=80',
            date: new Date().toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' }),
        });

        await updateWebsiteApi(myUmkm.value.id, {
            template: myUmkm.value.template,
            brandColor: myUmkm.value.brandColor,
            tagline: myUmkm.value.tagline,
            story: myUmkm.value.story,
            bannerImage: myUmkm.value.bannerImage,
            websiteConfig: {
                ...wc,
                articlesList: existing,
            },
        });

        form.title = '';
        form.cover = '';
        form.bodyHtml = '<p>Tulis artikel berikutnya di sini...</p>';
        if (editorRef.value) editorRef.value.innerHTML = form.bodyHtml;
        showToast('Artikel berhasil diterbitkan dan langsung tampil di /cerita!');
    } catch {
        showToast('Gagal menerbitkan artikel.', 'error');
    } finally {
        saving.value = false;
    }
}

async function deleteArticle(articleId) {
    if (!myUmkm.value) return;
    const wc = { ...(myUmkm.value.websiteConfig || {}) };
    const nextList = (wc.articlesList || []).filter((a) => String(a.id).toLowerCase() !== String(articleId).toLowerCase());
    try {
        await updateWebsiteApi(myUmkm.value.id, {
            template: myUmkm.value.template,
            brandColor: myUmkm.value.brandColor,
            tagline: myUmkm.value.tagline,
            story: myUmkm.value.story,
            bannerImage: myUmkm.value.bannerImage,
            websiteConfig: {
                ...wc,
                articlesList: nextList,
            },
        });
        showToast('Artikel dihapus.');
    } catch {
        showToast('Gagal menghapus artikel.', 'error');
    }
}
</script>

<style scoped>
.editor-area :deep(h3) {
    font-weight: 700;
    color: #164b32;
    font-size: 1.15rem;
    margin: 0.75rem 0 0.35rem;
}
.editor-area :deep(blockquote) {
    border-left: 3px solid #164b32;
    background: #f8faf7;
    padding: 0.5rem 0.75rem;
    margin: 0.5rem 0;
    font-style: italic;
}
.editor-area :deep(ul) {
    list-style-type: disc;
    padding-left: 1.4rem;
}
.editor-area :deep(ol) {
    list-style-type: decimal;
    padding-left: 1.4rem;
}
</style>
