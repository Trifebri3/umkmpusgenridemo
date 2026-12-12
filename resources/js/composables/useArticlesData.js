import { ref, computed } from 'vue';
import { store, showToast } from '../store/ecosystem';

const ENGAGEMENT_KEY = 'pusgenri_article_engagement_v1';

function loadSavedEngagement() {
    try {
        const raw = localStorage.getItem(ENGAGEMENT_KEY);
        return raw ? JSON.parse(raw) : {};
    } catch {
        return {};
    }
}

const engagementMap = ref(loadSavedEngagement());

function persistEngagement() {
    try {
        localStorage.setItem(ENGAGEMENT_KEY, JSON.stringify(engagementMap.value));
    } catch {
        // Ignore storage errors
    }
}

function defaultStatsFor(id, seedViews = 1240, seedLikes = 86, seedShares = 24, seedComments = []) {
    if (!engagementMap.value[id]) {
        engagementMap.value[id] = {
            views: seedViews,
            likes: seedLikes,
            shares: seedShares,
            likedByMe: false,
            comments: seedComments,
        };
    }
    return engagementMap.value[id];
}

function stripHtml(html) {
    return String(html || '')
        .replace(/<[^>]+>/g, ' ')
        .replace(/\s+/g, ' ')
        .trim();
}

function estimateReadTime(htmlOrText) {
    const words = stripHtml(htmlOrText).split(' ').filter(Boolean).length;
    return `${Math.max(2, Math.ceil(words / 160))} menit baca`;
}

function formatEditorialHtml(body) {
    const raw = String(body || '').trim();
    if (!raw) return '<p>Belum ada isi artikel.</p>';
    if (/<[a-z][\s\S]*>/i.test(raw)) return raw;
    return raw
        .split(/\n\n+/)
        .map((p) => `<p>${p.replace(/\n/g, '<br />')}</p>`)
        .join('');
}

export function useArticlesData() {
    const allArticles = computed(() => {
        const list = [];
        const seen = new Set();

        for (const umkm of store.umkms) {
            const wc = umkm.websiteConfig || {};

            if (Array.isArray(wc.articlesList)) {
                for (const a of wc.articlesList) {
                    if (!a?.title) continue;
                    const id = String(a.id || `${umkm.id}-${a.title}`).replace(/[^a-zA-Z0-9_-]/g, '-').toLowerCase();
                    if (seen.has(id)) continue;
                    seen.add(id);
                    const htmlBody = formatEditorialHtml(a.body || '');
                    const stats = defaultStatsFor(
                        id,
                        a.views || 320,
                        a.likes || 28,
                        a.shares || 9,
                        a.comments || []
                    );
                    list.push({
                        id,
                        umkmId: umkm.id,
                        umkmName: umkm.name,
                        umkmSubdomain: umkm.subdomain,
                        brandColor: umkm.brandColor || '#164B32',
                        owner: umkm.owner,
                        city: umkm.city,
                        province: umkm.province,
                        title: a.title,
                        excerpt: stripHtml(htmlBody).slice(0, 175) + '...',
                        htmlBody,
                        category: a.category || 'Liputan UMKM',
                        date: a.date || 'Des 2026',
                        readTime: estimateReadTime(htmlBody),
                        image: a.cover || '/images/promo-petani.jpg',
                        stats,
                    });
                }
            }

            if (Array.isArray(umkm.articles)) {
                for (const a of umkm.articles) {
                    if (!a?.title) continue;
                    const id = String(a.id || `${umkm.id}-${a.title}`).replace(/[^a-zA-Z0-9_-]/g, '-').toLowerCase();
                    if (seen.has(id)) continue;
                    seen.add(id);
                    const htmlBody = formatEditorialHtml(a.body || a.summary || umkm.story);
                    const stats = defaultStatsFor(
                        id,
                        a.views || 1480,
                        a.likes || 112,
                        a.shares || 34,
                        a.comments || [
                            {
                                id: 'c-init-' + id,
                                author: 'Siti Rahma',
                                role: 'Pembaca',
                                time: '2 jam lalu',
                                text: 'Sangat menginspirasi! Senang melihat produk hutan Indonesia dikelola dengan cara yang menjaga alam.',
                            },
                        ]
                    );
                    list.push({
                        id,
                        umkmId: umkm.id,
                        umkmName: umkm.name,
                        umkmSubdomain: umkm.subdomain,
                        brandColor: umkm.brandColor || '#164B32',
                        owner: umkm.owner,
                        city: umkm.city,
                        province: umkm.province,
                        title: a.title,
                        excerpt: stripHtml(htmlBody).slice(0, 175) + '...',
                        htmlBody,
                        category: a.category || 'Cerita Pengrajin',
                        date: a.date || 'Des 2026',
                        readTime: estimateReadTime(htmlBody),
                        image: a.cover || '/images/promo-petani.jpg',
                        stats,
                    });
                }
            }
        }

        return list;
    });

    function recordView(articleId) {
        const art = allArticles.value.find((a) => a.id === articleId);
        if (!art) return;
        art.stats.views += 1;
        persistEngagement();
    }

    function toggleLike(articleId) {
        const art = allArticles.value.find((a) => a.id === articleId);
        if (!art) return;
        art.stats.likedByMe = !art.stats.likedByMe;
        art.stats.likes += art.stats.likedByMe ? 1 : -1;
        persistEngagement();
        showToast(art.stats.likedByMe ? 'Anda menyukai artikel ini!' : 'Suka dibatalkan.');
    }

    function addComment(articleId, authorName, text) {
        const art = allArticles.value.find((a) => a.id === articleId);
        if (!art || !text.trim()) return;
        art.stats.comments.unshift({
            id: 'c-' + Date.now(),
            author: authorName.trim() || 'Pembaca PUSGENRI',
            role: 'Pembaca',
            time: 'Baru saja',
            text: text.trim(),
        });
        persistEngagement();
        showToast('Komentar Anda berhasil dikirim!');
    }

    function shareArticle(article, platform) {
        const url = `${window.location.origin}/cerita/${article.id}`;
        const text = `${article.title} — Kisah dari ${article.umkmName} di PUSGENRI`;
        article.stats.shares += 1;
        persistEngagement();

        if (platform === 'whatsapp') {
            window.open(`https://wa.me/?text=${encodeURIComponent(text + ' ' + url)}`, '_blank');
        } else if (platform === 'facebook') {
            window.open(`https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(url)}`, '_blank');
        } else if (platform === 'x') {
            window.open(`https://twitter.com/intent/tweet?text=${encodeURIComponent(text)}&url=${encodeURIComponent(url)}`, '_blank');
        } else if (platform === 'linkedin') {
            window.open(`https://www.linkedin.com/sharing/share-offsite/?url=${encodeURIComponent(url)}`, '_blank');
        } else {
            navigator.clipboard?.writeText(url);
            showToast('Tautan artikel berhasil disalin!');
        }
    }

    return {
        allArticles,
        recordView,
        toggleLike,
        addComment,
        shareArticle,
    };
}
