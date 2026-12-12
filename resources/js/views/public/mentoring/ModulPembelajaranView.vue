<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">
        <!-- Hero Banner + Learning Progress Tracker -->
        <div class="relative rounded-3xl overflow-hidden bg-[#164B32] text-white shadow-sm">
            <img
                src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1200&q=80"
                alt="Modul Pembelajaran UMKM"
                class="absolute inset-0 w-full h-full object-cover opacity-35"
            />
            <div class="absolute inset-0 bg-gradient-to-r from-[#123D29]/95 via-[#123D29]/80 to-[#123D29]/45"></div>

            <div class="relative z-10 p-6 sm:p-8 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div class="max-w-xl space-y-2">
                    <span class="inline-block px-3 py-1 rounded-full bg-white/15 text-xs font-bold">
                        Mentorship & Development Center
                    </span>
                    <h1 class="font-display font-extrabold text-2xl sm:text-3xl leading-tight">
                        Modul Pembelajaran Terpadu
                    </h1>
                    <p class="text-sm text-[#E6F0E6]">
                        Belajar lewat video YouTube, panduan PDF, dan tautan praktis. Progres belajar Anda tercatat otomatis.
                    </p>
                </div>

                <!-- Progress Tracker Card -->
                <div class="bg-white/12 backdrop-blur-md border border-white/20 rounded-2xl p-4 sm:p-5 min-w-[260px] space-y-2">
                    <div class="flex items-center justify-between text-xs font-bold">
                        <span class="text-emerald-200">Progres Belajar Anda</span>
                        <span class="text-white">{{ completedCount }} / {{ enrichedModules.length }} Modul ({{ progressPct }}%)</span>
                    </div>
                    <div class="w-full h-2.5 rounded-full bg-white/20 overflow-hidden">
                        <div class="h-full rounded-full bg-[#D5A85A] transition-all duration-300" :style="{ width: progressPct + '%' }"></div>
                    </div>
                    <div class="text-[11px] text-emerald-100">
                        {{ progressPct === 100 ? 'Selamat! Semua modul telah selesai dipelajari.' : 'Selesaikan semua modul untuk membuka sertifikat.' }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Format Filter Pills -->
        <div class="flex flex-wrap items-center gap-2">
            <button
                v-for="f in formatFilters"
                :key="f.id"
                type="button"
                @click="selectedFormat = f.id"
                class="px-4 py-2 rounded-full text-xs font-semibold transition-colors cursor-pointer"
                :class="selectedFormat === f.id ? 'bg-[#164B32] text-white' : 'bg-white border border-[#E6ECE6] text-[#69736A] hover:text-[#202820]'"
            >
                {{ f.label }}
            </button>
        </div>

        <!-- Module Cards with Covers & Tracking -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            <div
                v-for="m in filteredModules"
                :key="m.id"
                class="bg-white rounded-2xl border border-[#E6ECE6] overflow-hidden shadow-xs hover:shadow-md transition-all flex flex-col"
            >
                <!-- Cover Image -->
                <div class="relative h-44 bg-[#E6F0E6]">
                    <img :src="m.cover" :alt="m.title" class="w-full h-full object-cover" />
                    <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-[11px] font-bold shadow-xs inline-flex items-center gap-1" :class="typeBadgeClass(m.format)">
                        <component :is="typeIcon(m.format)" class="w-3 h-3" />
                        <span>{{ m.formatLabel }}</span>
                    </span>
                    <span
                        v-if="isCompleted(m.id)"
                        class="absolute top-3 right-3 px-2.5 py-1 rounded-full bg-emerald-600 text-white text-[11px] font-bold shadow-xs inline-flex items-center gap-1"
                    >
                        <CheckCircle2 class="w-3 h-3" />
                        <span>Selesai</span>
                    </span>
                </div>

                <!-- Body -->
                <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                    <div>
                        <div class="text-xs font-bold text-[#2D7A4A]">{{ m.category }} • {{ m.duration }}</div>
                        <h2 class="font-display font-bold text-base text-[#202820] mt-1">{{ m.title }}</h2>
                        <p class="text-xs text-[#69736A] mt-1.5 leading-relaxed line-clamp-2">{{ m.summary }}</p>
                    </div>

                    <div class="flex items-center gap-2 pt-2 border-t border-[#F0F4F0]">
                        <button
                            type="button"
                            @click="activeModule = m"
                            class="flex-1 py-2.5 rounded-xl bg-[#164B32] hover:bg-[#2D7A4A] text-white text-xs font-semibold cursor-pointer transition-colors"
                        >
                            Buka Materi
                        </button>
                        <button
                            type="button"
                            @click="toggleComplete(m.id)"
                            class="px-3 py-2.5 rounded-xl border text-xs font-semibold cursor-pointer transition-colors"
                            :class="isCompleted(m.id) ? 'border-emerald-300 bg-emerald-50 text-emerald-800' : 'border-[#D8E2D8] text-[#202820] hover:bg-[#F8FAF7]'"
                        >
                            {{ isCompleted(m.id) ? '✓ Selesai' : 'Tandai Selesai' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- INTERACTIVE MODULE VIEWER MODAL (YouTube / Video / PDF / Link) -->
        <Teleport to="body">
            <div v-if="activeModule" class="fixed inset-0 z-50 flex items-center justify-center p-4">
                <div class="fixed inset-0 bg-black/55" @click="activeModule = null"></div>

                <div class="relative z-10 w-full max-w-2xl bg-white rounded-3xl shadow-2xl overflow-hidden border border-[#E6ECE6]">
                    <div class="px-6 py-4 bg-[#164B32] text-white flex items-center justify-between">
                        <div>
                            <div class="text-[11px] text-emerald-200 font-semibold">{{ activeModule.formatLabel }} • {{ activeModule.category }}</div>
                            <h3 class="font-display font-bold text-lg">{{ activeModule.title }}</h3>
                        </div>
                        <button type="button" @click="activeModule = null" class="p-1.5 rounded-full hover:bg-white/15 cursor-pointer">
                            <X class="w-5 h-5" />
                        </button>
                    </div>

                    <div class="p-6 space-y-4 max-h-[75vh] overflow-y-auto">
                        <!-- Video / YouTube Embed -->
                        <div v-if="activeModule.format === 'youtube' || activeModule.format === 'video'" class="aspect-video rounded-2xl overflow-hidden bg-black border border-[#E6ECE6]">
                            <iframe
                                :src="activeModule.url"
                                class="w-full h-full"
                                allowfullscreen
                                title="Video Pembelajaran UMKM"
                            ></iframe>
                        </div>

                        <!-- PDF Viewer Box -->
                        <div v-else-if="activeModule.format === 'pdf'" class="p-5 rounded-2xl bg-[#F8FAF7] border border-[#E6ECE6] space-y-3">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center shrink-0">
                                    <FileText class="w-6 h-6" />
                                </div>
                                <div>
                                    <div class="font-bold text-sm text-[#202820]">Dokumen Panduan PDF</div>
                                    <div class="text-xs text-[#69736A]">Siap dibaca atau diunduh untuk dipelajari offline.</div>
                                </div>
                            </div>
                            <a
                                :href="activeModule.url"
                                target="_blank"
                                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold"
                            >
                                <ExternalLink class="w-3.5 h-3.5" />
                                <span>Buka / Unduh Dokumen PDF</span>
                            </a>
                        </div>

                        <!-- External Link Box -->
                        <div v-else class="p-5 rounded-2xl bg-[#F8FAF7] border border-[#E6ECE6] space-y-3">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-xl bg-sky-100 text-sky-700 flex items-center justify-center shrink-0">
                                    <Link2 class="w-6 h-6" />
                                </div>
                                <div>
                                    <div class="font-bold text-sm text-[#202820]">Tautan Referensi Resmi</div>
                                    <div class="text-xs text-[#69736A] break-all">{{ activeModule.url }}</div>
                                </div>
                            </div>
                            <a
                                :href="activeModule.url"
                                target="_blank"
                                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#164B32] hover:bg-[#2D7A4A] text-white text-xs font-semibold"
                            >
                                <ExternalLink class="w-3.5 h-3.5" />
                                <span>Buka Tautan Materi</span>
                            </a>
                        </div>

                        <p class="text-sm text-[#202820] leading-relaxed">{{ activeModule.summary }}</p>
                    </div>

                    <div class="px-6 py-4 bg-[#F8FAF7] border-t border-[#E6ECE6] flex items-center justify-between">
                        <button
                            type="button"
                            @click="activeModule = null"
                            class="px-4 py-2 rounded-xl border border-[#D8E2D8] bg-white text-xs font-semibold cursor-pointer"
                        >
                            Tutup
                        </button>
                        <button
                            type="button"
                            @click="markDoneAndClose(activeModule.id)"
                            class="px-5 py-2.5 rounded-xl bg-[#164B32] text-white text-xs font-semibold cursor-pointer"
                        >
                            {{ isCompleted(activeModule.id) ? 'Sudah Selesai Dipelajari ✓' : 'Tandai Sudah Selesai Dipelajari' }}
                        </button>
                    </div>
                </div>
            </div>
        </Teleport>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Video, FileText, Link2, CheckCircle2, X, ExternalLink } from 'lucide-vue-next';
import { store, showToast } from '../../../store/ecosystem';

const TRACK_KEY = 'pusgenri_module_progress_v1';
const completedIds = ref(JSON.parse(localStorage.getItem(TRACK_KEY) || '["m1"]'));
const selectedFormat = ref('semua');
const activeModule = ref(null);

const formatFilters = [
    { id: 'semua', label: 'Semua Format' },
    { id: 'youtube', label: 'Video & YouTube' },
    { id: 'pdf', label: 'Dokumen PDF' },
    { id: 'link', label: 'Link Panduan' },
];

const richCatalog = [
    {
        id: 'm1',
        title: 'Panduan Foto Produk Pakai HP di Rumah',
        category: 'Pemasaran',
        duration: '5 menit video',
        format: 'youtube',
        formatLabel: 'Video YouTube',
        cover: 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=700&q=80',
        url: 'https://www.youtube.com/embed/ysz5S6PUM-U',
        summary: 'Cukup pakai cahaya jendela pagi hari dan alas kayu atau kain polos agar produk terlihat bersih dan menarik.',
    },
    {
        id: 'm2',
        title: 'Cara Menentukan Harga Jual yang Menguntungkan (PDF)',
        category: 'Keuangan Usaha',
        duration: '12 halaman PDF',
        format: 'pdf',
        formatLabel: 'Dokumen PDF',
        cover: 'https://images.unsplash.com/photo-1554224155-6726b3ff858f?auto=format&fit=crop&w=700&q=80',
        url: 'https://www.w3.org/WAI/ER/tests/xhtml/testfiles/resources/pdf/dummy.pdf',
        summary: 'Hitung biaya bahan, kemasan, dan ongkos kirim agar usaha tetap untung tanpa memberatkan pembeli.',
    },
    {
        id: 'm3',
        title: 'Mengemas Madu & Minuman Agar Aman Dikirim Jauh',
        category: 'Pengemasan',
        duration: '4 menit video',
        format: 'video',
        formatLabel: 'Video Materi',
        cover: '/images/prod-madu.jpg',
        url: 'https://www.youtube.com/embed/aqz-KE-bpKQ',
        summary: 'Langkah sederhana membungkus botol kaca supaya tidak pecah saat dikirim ke luar pulau.',
    },
    {
        id: 'm4',
        title: 'Panduan Pendaftaran NIB & Perizinan OSS Resmi',
        category: 'Legalitas',
        duration: 'Link Resmi',
        format: 'link',
        formatLabel: 'Link Panduan',
        cover: 'https://images.unsplash.com/photo-1450101499163-c8848c66ca85?auto=format&fit=crop&w=700&q=80',
        url: 'https://oss.go.id',
        summary: 'Akses langsung portal resmi OSS untuk mengurus Nomor Induk Berusaha (NIB) gratis bagi UMKM.',
    },
    {
        id: 'm5',
        title: 'Standar Kemasan Ekspor Produk Hasil Hutan (PDF)',
        category: 'Ekspor & Kualitas',
        duration: '18 halaman PDF',
        format: 'pdf',
        formatLabel: 'Dokumen PDF',
        cover: '/images/prod-bambu.jpg',
        url: 'https://www.w3.org/WAI/ER/tests/xhtml/testfiles/resources/pdf/dummy.pdf',
        summary: 'Checklist pelabelan, barcode, dan standar higienitas agar produk siap masuk pasar ritel modern.',
    },
    {
        id: 'm6',
        title: 'Cara Pasang Link Website Toko di Bio Instagram',
        category: 'Digital Marketing',
        duration: '6 menit video',
        format: 'youtube',
        formatLabel: 'Video YouTube',
        cover: 'https://images.unsplash.com/photo-1611162617474-5b21e879e113?auto=format&fit=crop&w=700&q=80',
        url: 'https://www.youtube.com/embed/ysz5S6PUM-U',
        summary: 'Langkah mudah menghubungkan website toko mandiri Anda ke profil Instagram dan WhatsApp Business.',
    },
];

const enrichedModules = computed(() => {
    const extraFromStore = store.materials
        .filter((sm) => !richCatalog.some((rc) => rc.id === sm.id))
        .map((sm) => ({
            ...sm,
            format: 'link',
            formatLabel: 'Link Materi',
            cover: '/images/prod-kunyit.jpg',
            url: 'https://pusgenri.id',
        }));
    return [...richCatalog, ...extraFromStore];
});

const filteredModules = computed(() => {
    if (selectedFormat.value === 'semua') return enrichedModules.value;
    if (selectedFormat.value === 'youtube') return enrichedModules.value.filter((m) => m.format === 'youtube' || m.format === 'video');
    return enrichedModules.value.filter((m) => m.format === selectedFormat.value);
});

const completedCount = computed(() => enrichedModules.value.filter((m) => completedIds.value.includes(m.id)).length);
const progressPct = computed(() =>
    enrichedModules.value.length ? Math.round((completedCount.value / enrichedModules.value.length) * 100) : 0
);

function isCompleted(id) {
    return completedIds.value.includes(id);
}

function toggleComplete(id) {
    if (isCompleted(id)) {
        completedIds.value = completedIds.value.filter((x) => x !== id);
        showToast('Status modul diubah menjadi belum selesai.');
    } else {
        completedIds.value.push(id);
        showToast('Modul ditandai selesai dipelajari! Progres Anda diperbarui.');
    }
    localStorage.setItem(TRACK_KEY, JSON.stringify(completedIds.value));
}

function markDoneAndClose(id) {
    if (!isCompleted(id)) toggleComplete(id);
    activeModule.value = null;
}

function typeIcon(format) {
    if (format === 'pdf') return FileText;
    if (format === 'link') return Link2;
    return Video;
}

function typeBadgeClass(format) {
    if (format === 'pdf') return 'bg-rose-600 text-white';
    if (format === 'link') return 'bg-sky-600 text-white';
    return 'bg-[#164B32] text-white';
}
</script>
