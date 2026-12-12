<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">
        <div>
            <span class="px-3 py-1 rounded-full bg-[#E6F0E6] text-[#164B32] text-xs font-semibold">Kurikulum & Modul Belajar</span>
            <h1 class="font-display font-bold text-2xl sm:text-3xl text-[#202820] mt-2">
                Materi Pembelajaran & Sumber Belajar UMKM
            </h1>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <form @submit.prevent="publishMaterial" class="lg:col-span-4 bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-4 h-fit">
                <div>
                    <h2 class="font-display font-bold text-lg text-[#164B32]">Bagikan Materi Baru</h2>
                    <p class="text-xs text-[#69736A] mt-0.5">Tambahkan panduan video YouTube, PDF, atau artikel praktis untuk UMKM binaan.</p>
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Judul Materi</label>
                    <input v-model="matForm.title" required type="text" placeholder="Contoh: Strategi Kemasan Ekspor Kopi" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-sm" />
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold mb-1">Kategori</label>
                        <select v-model="matForm.category" class="w-full px-3 py-2.5 rounded-xl border border-[#D8E2D8] text-xs bg-white">
                            <option value="Pemasaran">Pemasaran</option>
                            <option value="Keuangan Usaha">Keuangan Usaha</option>
                            <option value="Pengemasan">Pengemasan</option>
                            <option value="Legalitas">Legalitas</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Format & Durasi</label>
                        <input v-model="matForm.duration" required type="text" placeholder="5 menit video" class="w-full px-3 py-2.5 rounded-xl border border-[#D8E2D8] text-xs" />
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Tautan Video / PDF (Opsional)</label>
                    <input v-model="matForm.url" type="url" placeholder="https://youtube.com/... atau link PDF" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-xs" />
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Ringkasan Materi</label>
                    <textarea v-model="matForm.summary" required rows="3" placeholder="Poin penting yang dipelajari UMKM..." class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-xs"></textarea>
                </div>
                <button type="submit" class="w-full py-3 rounded-xl bg-[#164B32] hover:bg-[#2D7A4A] text-white text-sm font-semibold cursor-pointer">
                    + Publikasikan Materi
                </button>
            </form>

            <div class="lg:col-span-8 grid grid-cols-1 md:grid-cols-2 gap-4 h-fit">
                <div v-for="m in store.materials" :key="m.id" class="bg-white rounded-3xl border border-[#E6ECE6] p-5 space-y-2.5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="px-2.5 py-0.5 rounded-full bg-[#E6F0E6] text-[#164B32] text-[11px] font-bold">{{ m.category }}</span>
                        <span class="text-xs text-[#69736A]">{{ m.duration }}</span>
                    </div>
                    <h3 class="font-display font-bold text-base text-[#202820]">{{ m.title }}</h3>
                    <p class="text-xs text-[#69736A] leading-relaxed">{{ m.summary }}</p>
                    <div class="pt-1">
                        <a
                            v-if="m.url"
                            :href="m.url"
                            target="_blank"
                            class="inline-block text-xs font-bold text-[#164B32] hover:underline"
                        >
                            Buka Tautan Materi ↗
                        </a>
                        <span v-else class="text-[11px] font-semibold text-[#2D7A4A]">Tersedia di Modul Belajar UMKM</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { reactive } from 'vue';
import { store, showToast } from '../../store/ecosystem';

const matForm = reactive({
    title: '',
    category: 'Pemasaran',
    duration: '6 menit video',
    url: '',
    summary: '',
});

function publishMaterial() {
    store.materials.unshift({
        id: 'mat-' + Date.now(),
        title: matForm.title,
        category: matForm.category,
        duration: matForm.duration,
        url: matForm.url,
        summary: matForm.summary,
    });
    matForm.title = '';
    matForm.url = '';
    matForm.summary = '';
    showToast('Materi pembelajaran baru berhasil dibagikan ke UMKM binaan!');
}
</script>
