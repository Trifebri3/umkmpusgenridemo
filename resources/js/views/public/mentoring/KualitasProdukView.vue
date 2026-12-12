<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">
        <div>
            <span class="px-3 py-1 rounded-full bg-[#E6F0E6] text-[#164B32] text-xs font-bold">Mentorship & Development Center</span>
            <h1 class="font-display font-bold text-2xl text-[#202820] mt-2">Pengembangan Kualitas Produk</h1>
            <p class="text-sm text-[#69736A]">Ajukan pemeriksaan mutu, kemasan pengiriman jarak jauh, atau standar kurasi ekspor.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <form @submit.prevent="submitKualitas" class="lg:col-span-7 bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-4">
                <h2 class="font-display font-bold text-lg text-[#164B32]">Formulir Pengujian & Peningkatan Kualitas</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-[#202820] mb-1">Pilih Produk Anda</label>
                        <select v-model="form.produk" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-sm">
                            <option v-for="p in myProducts" :key="p.id" :value="p.name">{{ p.name }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#202820] mb-1">Fokus Peningkatan</label>
                        <select v-model="form.fokus" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-sm">
                            <option value="Kemasan Anti-Bocor / Pengiriman Jauh">Kemasan Pengiriman Jauh</option>
                            <option value="Masa Simpan & Pengawetan Alami">Ketahanan & Masa Simpan</option>
                            <option value="Uji Lab & Informasi Nilai Gizi">Uji Lab & Informasi Nilai Gizi</option>
                            <option value="Standar Kurasi Ekspor">Standar Kurasi Ekspor</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-[#202820] mb-1">Target Pasar</label>
                        <select v-model="form.target" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-sm">
                            <option value="Pasar Nasional">Pasar Nasional (Antar Pulau)</option>
                            <option value="Ritel Modern / Supermarket">Ritel Modern / Supermarket</option>
                            <option value="Ekspor Luar Negeri">Ekspor Luar Negeri</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#202820] mb-1">Jadwal Review Pilihan</label>
                        <input v-model="form.date" required type="text" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-sm" />
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#202820] mb-1">Catatan Kondisi Produk Saat Ini</label>
                    <textarea v-model="form.catatan" required rows="2" placeholder="Contoh: Kemasan saat ini masih plastik biasa..." class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-sm"></textarea>
                </div>

                <button type="submit" class="w-full py-3 rounded-xl bg-[#164B32] hover:bg-[#2D7A4A] text-white text-sm font-semibold cursor-pointer">
                    Kirim Pengajuan Review Kualitas
                </button>
            </form>

            <div class="lg:col-span-5 space-y-4">
                <div class="bg-[#FEF5E7] rounded-3xl border border-[#F9DFB8] p-5 space-y-2 text-xs">
                    <div class="font-display font-bold text-base text-amber-950">Standarisasi Mutu PUSGENRI</div>
                    <p class="text-amber-900">Tim kurator kualitas akan memeriksa ketahanan kemasan dan kelayakan produk untuk menjangkau pasar yang lebih luas.</p>
                </div>

                <div class="bg-white rounded-3xl border border-[#E6ECE6] p-5 space-y-3">
                    <h3 class="font-display font-bold text-sm text-[#202820]">Riwayat Review Kualitas</h3>
                    <div v-if="kualitasList.length === 0" class="text-xs text-[#69736A]">Belum ada pengajuan review kualitas.</div>
                    <div v-for="c in kualitasList" :key="c.id" class="p-3.5 rounded-xl bg-[#F8FAF7] border border-[#E6ECE6] text-xs">
                        <div class="flex justify-between font-bold text-[#202820]">
                            <span>{{ c.topic }}</span>
                            <span class="text-[#164B32]">{{ c.status }}</span>
                        </div>
                        <div class="text-[#69736A] mt-1">{{ c.date }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { reactive, computed } from 'vue';
import { store, createConsultationApi, showToast } from '../../../store/ecosystem';

const myUmkm = computed(() => store.umkms.find((u) => u.id === store.currentUser.umkmId) || store.umkms[0]);
const myProducts = computed(() => store.products.filter((p) => p.umkmId === myUmkm.value.id));
const kualitasList = computed(() =>
    store.consultations.filter((c) => c.umkmId === myUmkm.value.id && c.topic.includes('Kualitas'))
);

const form = reactive({
    produk: myProducts.value[0]?.name || 'Produk Utama',
    fokus: 'Kemasan Anti-Bocor / Pengiriman Jauh',
    target: 'Pasar Nasional',
    date: 'Selasa, 23 Des 2026 • 10:00 WIB',
    catatan: '',
});

async function submitKualitas() {
    await createConsultationApi({
        umkmId: myUmkm.value.id,
        mentorName: 'Dr. Hendra Kusuma',
        topic: `Kualitas: ${form.produk} (${form.fokus})`,
        date: form.date,
        note: `Target: ${form.target} | ${form.catatan}`,
    });
    form.catatan = '';
    showToast('Pengajuan review kualitas produk berhasil dikirim!');
}
</script>
