<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">
        <div>
            <span class="px-3 py-1 rounded-full bg-[#FEF5E7] text-amber-900 text-xs font-semibold">Evaluasi & Rekam Jejak</span>
            <h1 class="font-display font-bold text-2xl sm:text-3xl text-[#202820] mt-2">
                Evaluasi Perkembangan & Catatan Pendampingan
            </h1>
            <p class="text-sm text-[#69736A] mt-0.5">Rekam setiap tahapan pendampingan agar seluruh proses perkembangan UMKM terdokumentasi rapi.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Form Catat Log Pendampingan -->
            <form @submit.prevent="submitLog" class="lg:col-span-5 bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-4 h-fit">
                <h2 class="font-display font-bold text-lg text-[#164B32]">Catat Evaluasi / Log Tahapan</h2>
                <div>
                    <label class="block text-xs font-semibold mb-1">UMKM Binaan</label>
                    <select v-model="logForm.umkmId" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-sm">
                        <option v-for="u in myAssignedUmkms.slice(0, 60)" :key="u.id" :value="u.id">{{ u.name }} ({{ u.city }})</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Tahapan / Aspek Evaluasi</label>
                    <select v-model="logForm.stage" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-sm">
                        <option value="Pengemasan & Foto Produk">Pengemasan & Foto Produk</option>
                        <option value="Legalitas PIRT & Halal">Legalitas PIRT & Halal</option>
                        <option value="Pemasaran Digital & Website">Pemasaran Digital & Website</option>
                        <option value="Keuangan & Penentuan Harga">Keuangan & Penentuan Harga</option>
                        <option value="Kesiapan Ekspor & B2B">Kesiapan Ekspor & B2B</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Catatan & Rekomendasi Mentor</label>
                    <textarea v-model="logForm.note" required rows="3" placeholder="Tuliskan progres nyata, kendala, dan langkah selanjutnya..." class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-sm"></textarea>
                </div>
                <button type="submit" class="w-full py-3 rounded-xl bg-[#164B32] hover:bg-[#2D7A4A] text-white text-sm font-semibold cursor-pointer">
                    Simpan Catatan & Tambah Progres
                </button>
            </form>

            <!-- Timeline Log Pendampingan -->
            <div class="lg:col-span-7 bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-4">
                <h2 class="font-display font-bold text-lg text-[#202820]">Riwayat Log Pendampingan ({{ mentoringLogs.length }})</h2>
                <div class="space-y-3">
                    <div v-for="log in mentoringLogs" :key="log.id" class="p-4 rounded-2xl bg-[#F8FAF7] border border-[#E6ECE6] space-y-1.5">
                        <div class="flex items-center justify-between gap-2 text-xs">
                            <span class="px-2.5 py-0.5 rounded-full bg-[#E6F0E6] text-[#164B32] font-bold">{{ log.stage }}</span>
                            <span class="text-[#69736A]">{{ log.date }}</span>
                        </div>
                        <div class="font-display font-bold text-sm text-[#202820]">{{ log.umkmName }}</div>
                        <p class="text-xs text-[#69736A] leading-relaxed">{{ log.note }}</p>
                        <div class="text-[11px] font-semibold text-[#2D7A4A]">Dicatat oleh: {{ log.mentorName }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { reactive } from 'vue';
import { useMentorData } from '../../composables/useMentorData';

const { myAssignedUmkms, mentoringLogs, addMentoringLog, advanceProgress } = useMentorData();

const logForm = reactive({
    umkmId: myAssignedUmkms.value[0]?.id || 'kopi-lestari',
    stage: 'Pengemasan & Foto Produk',
    note: '',
});

async function submitLog() {
    addMentoringLog({ ...logForm });
    const target = myAssignedUmkms.value.find((u) => u.id === logForm.umkmId);
    if (target) await advanceProgress(target);
    logForm.note = '';
}
</script>
