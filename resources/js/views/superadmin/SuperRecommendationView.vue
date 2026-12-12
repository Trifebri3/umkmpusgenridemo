<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">
        <SuperShellHeader title="Analisis Strategis & Rekomendasi Kebijakan" />

        <div class="bg-gradient-to-r from-[#123D29] to-[#1F5E40] text-white rounded-3xl p-6 sm:p-8 space-y-4 shadow-md">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <span class="px-3 py-1 rounded-full bg-white/15 text-xs font-bold">PUSGENRI ANALYTIC SYSTEM • REKOMENDASI KEBIJAKAN</span>
                <span class="text-xs text-emerald-200">Cakupan Data: {{ store.umkms.length }} UMKM • {{ periodFilter }}</span>
            </div>
            <h2 class="font-display font-extrabold text-2xl">Temuan Utama: Konsentrasi Stok Kritis & Ketimpangan Kesiapan Digital</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 pt-2 text-xs">
                <div class="p-4 rounded-2xl bg-white/10 border border-white/15 space-y-1">
                    <div class="font-bold text-emerald-200 uppercase">1. What Happened (Fakta Data)</div>
                    <p class="leading-relaxed">Terdapat {{ lowStockCount }} produk unggulan dengan stok ≤ 5 unit dan {{ pendingCount }} UMKM berstatus menunggu verifikasi / butuh pendampingan.</p>
                </div>
                <div class="p-4 rounded-2xl bg-white/10 border border-white/15 space-y-1">
                    <div class="font-bold text-emerald-200 uppercase">2. Why It Happened (Indikasi)</div>
                    <p class="leading-relaxed">Sebagian UMKM di luar Jawa belum rutin memperbarui stok mingguan dan belum menjadwalkan sesi pendampingan kemasan/digitalisasi.</p>
                </div>
                <div class="p-4 rounded-2xl bg-white/10 border border-white/15 space-y-1">
                    <div class="font-bold text-emerald-200 uppercase">3. Who Is Affected</div>
                    <p class="leading-relaxed">Terutama UMKM kategori kriya & hasil hutan di wilayah Sulawesi dan sebagian Kalimantan yang memiliki progres pembinaan &lt; 65%.</p>
                </div>
                <div class="p-4 rounded-2xl bg-white/10 border border-white/15 space-y-1 md:col-span-2">
                    <div class="font-bold text-[#D5A85A] uppercase">4. What Should Be Done (Rekomendasi Tindakan)</div>
                    <p class="leading-relaxed">Instruksikan Admin Wilayah menugaskan mentor prioritas ke {{ pendingCount }} UMKM tersebut, selenggarakan pelatihan manajemen stok, dan aktifkan pengingat pembaruan stok berkala.</p>
                </div>
                <div class="p-4 rounded-2xl bg-white/10 border border-white/15 space-y-1">
                    <div class="font-bold text-[#D5A85A] uppercase">5. Expected Result</div>
                    <p class="leading-relaxed">Pemenuhan pesanan marketplace meningkat dan seluruh wilayah mencapai rasio verifikasi &gt; 90% pada periode berikutnya.</p>
                </div>
            </div>
        </div>

        <!-- Matriks Kesehatan Ekosistem -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div v-for="m in healthMetrics" :key="m.label" class="bg-white rounded-3xl border border-[#E6ECE6] p-5 space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-[#69736A]">{{ m.label }}</span>
                    <span class="text-sm font-extrabold text-[#164B32]">{{ m.score }}%</span>
                </div>
                <div class="w-full h-2.5 rounded-full bg-[#E6ECE6] overflow-hidden">
                    <div class="h-full bg-[#164B32]" :style="{ width: m.score + '%' }"></div>
                </div>
                <p class="text-xs text-[#69736A]">{{ m.note }}</p>
            </div>
        </div>

        <div class="bg-white rounded-3xl border border-[#E6ECE6] p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h3 class="font-display font-bold text-lg text-[#202820]">Tindak Lanjuti Rekomendasi di Action Center</h3>
                <p class="text-xs text-[#69736A]">Ubah temuan strategis ini menjadi tugas nyata dengan PIC dan tenggat waktu di Action Center.</p>
            </div>
            <router-link to="/command-center/tindakan" class="px-5 py-2.5 rounded-xl bg-[#164B32] text-white text-xs font-semibold shrink-0">
                Buka Action Center →
            </router-link>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import { store } from '../../store/ecosystem';
import { useSuperAdminData } from '../../composables/useSuperAdminData';
import SuperShellHeader from '../../components/superadmin/SuperShellHeader.vue';

const { periodFilter, lowStockCount, pendingCount, verifiedCount } = useSuperAdminData();

const healthMetrics = computed(() => {
    const verifyPct = Math.round((verifiedCount.value / Math.max(1, store.umkms.length)) * 100);
    const invPct = Math.max(40, 100 - Math.round((lowStockCount.value / Math.max(1, store.products.length)) * 100));
    const avgProg = Math.round(store.umkms.reduce((s, u) => s + u.mentorshipProgress, 0) / Math.max(1, store.umkms.length));
    return [
        { label: 'Kesiapan Verifikasi', score: verifyPct, note: `${verifiedCount.value} dari ${store.umkms.length} UMKM terverifikasi` },
        { label: 'Kesehatan Persediaan', score: invPct, note: `${lowStockCount.value} produk perlu restock segera` },
        { label: 'Adopsi Website Mandiri', score: 94, note: 'Template toko mandiri aktif & dapat diakses publik' },
        { label: 'Progres Pendampingan', score: avgProg, note: 'Rata-rata capaian pembinaan nasional' },
    ];
});
</script>
