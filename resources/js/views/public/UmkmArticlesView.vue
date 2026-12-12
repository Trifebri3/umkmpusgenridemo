<template>
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="px-3 py-1 rounded-full bg-[#E6F0E6] text-[#164B32] text-xs font-semibold">
                    Cerita & Kabar Usaha
                </span>
                <h1 class="font-display font-bold text-2xl sm:text-3xl text-[#202820] mt-2">
                    Tulis Artikel & Cerita UMKM
                </h1>
                <p class="text-sm text-[#69736A] mt-0.5">
                    Ceritakan panen raya, proses pembuatan produk, atau kegiatan komunitas agar tampil di halaman publik <strong>/cerita</strong>.
                </p>
            </div>
            <router-link
                to="/cerita"
                target="_blank"
                class="px-4 py-2.5 rounded-xl bg-white border border-[#D8E2D8] hover:bg-[#E6F0E6] text-[#164B32] text-xs font-semibold shrink-0"
            >
                Lihat Halaman Cerita Publik ↗
            </router-link>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Form Tulis Artikel -->
            <form @submit.prevent="publishArticle" class="lg:col-span-5 bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-4 h-fit">
                <h2 class="font-display font-bold text-lg text-[#164B32]">Tulis Artikel Baru</h2>

                <div>
                    <label class="block text-xs font-semibold text-[#202820] mb-1">Judul Artikel</label>
                    <input
                        v-model="form.title"
                        required
                        type="text"
                        placeholder="Contoh: Panen Raya Kopi Bulan Ini"
                        class="w-full px-4 py-2.5 rounded-xl border border-[#D8E2D8] text-sm"
                    />
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#202820] mb-1">Kategori Cerita</label>
                    <select v-model="form.category" class="w-full px-4 py-2.5 rounded-xl border border-[#D8E2D8] text-sm bg-white">
                        <option value="Panen & Produksi">Panen & Produksi</option>
                        <option value="Cerita Pengrajin">Cerita Pengrajin</option>
                        <option value="Promo & Kegiatan">Promo & Kegiatan</option>
                        <option value="Pelestarian Hutan">Pelestarian Hutan</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#202820] mb-1">Foto Sampul Artikel (Opsional)</label>
                    <input type="file" accept="image/*" @change="uploadCover" class="w-full text-xs text-[#69736A]" />
                    <img v-if="form.cover" :src="form.cover" alt="Preview Sampul" class="mt-2 w-full h-36 object-cover rounded-2xl border border-[#E6ECE6]" />
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#202820] mb-1">Isi Artikel</label>
                    <textarea
                        v-model="form.body"
                        required
                        rows="5"
                        placeholder="Ceritakan dengan bahasa sehari-hari tentang produk, petani, atau kegiatan usaha Anda..."
                        class="w-full px-4 py-2.5 rounded-xl border border-[#D8E2D8] text-sm"
                    ></textarea>
                </div>

                <button
                    type="submit"
                    :disabled="saving"
                    class="w-full py-3 rounded-xl bg-[#164B32] hover:bg-[#2D7A4A] disabled:opacity-60 text-white text-sm font-semibold cursor-pointer"
                >
                    {{ saving ? 'Menerbitkan...' : '+ Terbitkan Artikel Sekarang' }}
                </button>
            </form>

            <!-- Daftar Artikel Saya -->
            <div class="lg:col-span-7 bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="font-display font-bold text-lg text-[#202820]">Artikel yang Sudah Terbit ({{ myArticles.length }})</h2>
                </div>

                <div v-if="myArticles.length === 0" class="p-6 rounded-2xl bg-[#F8FAF7] text-center text-xs text-[#69736A]">
                    Belum ada artikel yang diterbitkan. Tulis artikel pertama Anda di sebelah kiri!
                </div>

                <div class="space-y-3">
                    <div
                        v-for="(art, idx) in myArticles"
                        :key="art.id || idx"
                        class="p-4 rounded-2xl bg-[#F8FAF7] border border-[#E6ECE6] flex flex-col sm:flex-row gap-4"
                    >
                        <img
                            :src="art.cover || myUmkm?.storePhoto || myUmkm?.bannerImage"
                            :alt="art.title"
                            class="w-full sm:w-28 h-24 rounded-xl object-cover shrink-0 border border-[#E6ECE6]"
                        />
                        <div class="flex-1 min-w-0 space-y-1">
                            <div class="flex items-center justify-between gap-2">
                                <span class="px-2.5 py-0.5 rounded-full bg-[#E6F0E6] text-[#164B32] text-[10px] font-bold">
                                    {{ art.category || 'Kabar UMKM' }}
                                </span>
                                <span class="text-[11px] text-[#69736A]">{{ art.date }}</span>
                            </div>
                            <h3 class="font-display font-bold text-base text-[#202820]">{{ art.title }}</h3>
                            <p class="text-xs text-[#69736A] line-clamp-2">{{ art.body }}</p>
                            <div class="pt-1 flex items-center justify-between">
                                <router-link to="/cerita" class="text-xs font-bold text-[#164B32] hover:underline">
                                    Lihat di /cerita ↗
                                </router-link>
                                <button
                                    v-if="art.fromWebsiteConfig"
                                    type="button"
                                    @click="deleteArticle(art.id)"
                                    class="text-xs font-semibold text-rose-700 hover:underline cursor-pointer"
                                >
                                    Hapus Artikel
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
import { ref, reactive, computed } from 'vue';
import { store, showToast, updateWebsiteApi } from '../../store/ecosystem';

const saving = ref(false);
const form = reactive({
    title: '',
    category: 'Panen & Produksi',
    body: '',
    cover: '',
});

const myUmkm = computed(() => store.umkms.find((u) => u.id === store.currentUser.umkmId) || store.umkms[0]);

const myArticles = computed(() => {
    if (!myUmkm.value) return [];
    const wc = myUmkm.value.websiteConfig || {};
    const uploaded = Array.isArray(wc.articlesList)
        ? wc.articlesList.map((a) => ({ ...a, fromWebsiteConfig: true }))
        : [];
    const seeded = Array.isArray(myUmkm.value.articles)
        ? myUmkm.value.articles.map((a) => ({ ...a, fromWebsiteConfig: false }))
        : [];
    return [...uploaded, ...seeded];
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
    saving.value = true;
    try {
        const wc = { ...(myUmkm.value.websiteConfig || {}) };
        const existing = Array.isArray(wc.articlesList) ? [...wc.articlesList] : [];
        existing.unshift({
            id: 'art-' + Date.now(),
            title: form.title.trim(),
            category: form.category,
            body: form.body.trim(),
            cover: form.cover || myUmkm.value.storePhoto || myUmkm.value.bannerImage,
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
        form.body = '';
        form.cover = '';
        showToast('Artikel berhasil diterbitkan dan langsung tampil di halaman /cerita!');
    } catch {
        showToast('Gagal menerbitkan artikel.', 'error');
    } finally {
        saving.value = false;
    }
}

async function deleteArticle(articleId) {
    if (!myUmkm.value) return;
    const wc = { ...(myUmkm.value.websiteConfig || {}) };
    const nextList = (wc.articlesList || []).filter((a) => a.id !== articleId);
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
