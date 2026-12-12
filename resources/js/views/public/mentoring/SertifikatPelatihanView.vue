<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">
        <div>
            <span class="px-3 py-1 rounded-full bg-[#E6F0E6] text-[#164B32] text-xs font-bold">Mentorship & Development Center</span>
            <h1 class="font-display font-bold text-2xl text-[#202820] mt-2">Sertifikat Pelatihan & Kompetensi</h1>
            <p class="text-sm text-[#69736A]">Piagam resmi program pembinaan PUSGENRI lengkap dengan nomor seri & QR verifikasi.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div
                v-for="cert in certificates"
                :key="cert.code"
                class="relative rounded-3xl p-6 sm:p-8 bg-gradient-to-br from-[#FFFDF7] via-[#FAF5E8] to-[#F3E9D2] border-2 border-[#D5A85A] shadow-md overflow-hidden"
            >
                <!-- Subtle Watermark Leaf -->
                <div class="absolute -right-8 -bottom-8 w-40 h-40 rounded-full bg-[#164B32]/5 pointer-events-none"></div>

                <!-- Inner Certificate Frame -->
                <div class="relative border border-[#D5A85A]/60 rounded-2xl p-5 sm:p-6 bg-white/75 backdrop-blur-xs space-y-4">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <div class="text-[10px] font-extrabold uppercase tracking-[0.2em] text-[#8B5A2B]">
                                Sertifikat Resmi • Kementerian Kehutanan
                            </div>
                            <div class="text-[11px] font-semibold text-[#2D7A4A] mt-0.5">
                                No. Seri: {{ cert.code }}
                            </div>
                        </div>

                        <!-- Gold Ribbon Seal -->
                        <div class="w-11 h-11 rounded-full bg-gradient-to-br from-[#D5A85A] to-[#9E7226] text-white flex items-center justify-center shadow-sm shrink-0">
                            <Award class="w-6 h-6" />
                        </div>
                    </div>

                    <div class="py-2 border-y border-[#E6DFCE] space-y-1.5">
                        <div class="text-xs text-[#69736A]">Diberikan dengan bangga kepada:</div>
                        <div class="font-display font-extrabold text-xl text-[#164B32]">
                            {{ store.currentUser.name }}
                        </div>
                        <div class="text-xs font-bold text-[#202820]">
                            Pengelola {{ myUmkm.name }} • {{ myUmkm.province }}
                        </div>
                        <div class="pt-1 text-sm font-display font-bold text-[#202820]">
                            "{{ cert.title }}"
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-4 pt-1">
                        <div class="space-y-0.5">
                            <div class="text-[10px] text-[#69736A]">Diterbitkan: {{ cert.issuedAt }}</div>
                            <div class="text-xs font-bold text-[#202820]">{{ cert.mentor }}</div>
                            <div class="text-[10px] text-[#2D7A4A]">Lead Mentor PUSGENRI</div>
                        </div>

                        <!-- Mini QR Verification SVG -->
                        <div class="flex items-center gap-2 bg-white p-2 rounded-xl border border-[#E6ECE6]">
                            <svg width="38" height="38" viewBox="0 0 24 24" class="text-[#164B32]" fill="currentColor">
                                <path d="M3 3h8v8H3V3zm2 2v4h4V5H5zm8-2h8v8h-8V3zm2 2v4h4V5h-4zM3 13h8v8H3v-8zm2 2v4h4v-4H5zm10-2h2v2h-2v-2zm4 0h2v2h-2v-2zm-4 4h2v2h-2v-2zm2-2h2v2h-2v-2zm2 2h2v2h-2v-2zm-4 2h2v2h-2v-2zm4 0h2v2h-2v-2z"/>
                            </svg>
                            <div class="text-[9px] leading-tight text-[#69736A]">
                                <div class="font-bold text-[#164B32]">Terverifikasi</div>
                                <div>PUSGENRI ID</div>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-2 pt-2">
                        <button
                            type="button"
                            @click="previewCert = cert"
                            class="flex-1 py-2.5 px-4 rounded-xl bg-[#164B32] hover:bg-[#2D7A4A] text-white text-xs font-semibold cursor-pointer"
                        >
                            Lihat & Cetak Sertifikat
                        </button>
                        <button
                            type="button"
                            @click="copyCertCode(cert.code)"
                            class="px-4 py-2.5 rounded-xl border border-[#D5A85A] bg-white hover:bg-[#FAF5E8] text-[#8B5A2B] text-xs font-semibold cursor-pointer"
                        >
                            Salin Nomor Seri
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Full Certificate Print Preview Modal -->
        <Teleport to="body">
            <div v-if="previewCert" class="fixed inset-0 z-50 flex items-center justify-center p-4">
                <div class="fixed inset-0 bg-black/60" @click="previewCert = null"></div>
                <div class="relative z-10 w-full max-w-2xl bg-[#FFFDF7] rounded-3xl border-4 border-[#D5A85A] p-8 shadow-2xl space-y-5 text-center">
                    <div class="text-xs font-extrabold uppercase tracking-[0.25em] text-[#8B5A2B]">
                        PUSGENRI • Kementerian Kehutanan Republik Indonesia
                    </div>
                    <h2 class="font-display font-extrabold text-3xl text-[#164B32]">PIAGAM PENGHARGAAN</h2>
                    <p class="text-sm text-[#69736A]">Dengan bangga diberikan kepada:</p>
                    <div class="font-display font-extrabold text-2xl text-[#202820] underline decoration-[#D5A85A] underline-offset-8">
                        {{ store.currentUser.name }} ({{ myUmkm.name }})
                    </div>
                    <p class="text-sm text-[#202820] max-w-lg mx-auto pt-2">
                        Atas kelulusan dan partisipasi aktif dalam program <strong>{{ previewCert.title }}</strong> sebagai bagian dari ekosistem UMKM binaan PUSGENRI.
                    </p>
                    <div class="text-xs text-[#69736A] pt-2">
                        Nomor Seri: <strong>{{ previewCert.code }}</strong> • Diterbitkan {{ previewCert.issuedAt }}
                    </div>
                    <div class="flex justify-center gap-3 pt-4">
                        <button type="button" @click="printCert" class="px-6 py-2.5 rounded-xl bg-[#164B32] text-white text-xs font-semibold cursor-pointer">
                            Cetak / Simpan PDF
                        </button>
                        <button type="button" @click="previewCert = null" class="px-5 py-2.5 rounded-xl border border-[#D8E2D8] bg-white text-xs font-semibold cursor-pointer">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </Teleport>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Award } from 'lucide-vue-next';
import { store, showToast } from '../../../store/ecosystem';

const myUmkm = computed(() => store.umkms.find((u) => u.id === store.currentUser.umkmId) || store.umkms[0]);
const previewCert = ref(null);

const certificates = [
    {
        code: 'CERT-PSG-2026-0042',
        title: 'Pelatihan Digital Marketing & Kemasan UMKM',
        issuedAt: '25 Nov 2026',
        mentor: 'Dr. Hendra Kusuma',
    },
    {
        code: 'CERT-PSG-2026-0089',
        title: 'Standarisasi Produk & Kesiapan Ekspor Hasil Hutan',
        issuedAt: '08 Des 2026',
        mentor: 'Ibu Sari Wulandari',
    },
];

function copyCertCode(code) {
    navigator.clipboard?.writeText(code);
    showToast(`Nomor seri sertifikat ${code} disalin!`);
}

function printCert() {
    window.print();
}
</script>
