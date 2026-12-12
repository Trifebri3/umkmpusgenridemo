<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">
        <div>
            <span class="px-3 py-1 rounded-full bg-[#E6F0E6] text-[#164B32] text-xs font-bold">Mentorship & Development Center</span>
            <h1 class="font-display font-bold text-2xl text-[#202820] mt-2">Konsultasi Legalitas Usaha</h1>
            <p class="text-sm text-[#69736A]">Ajukan pendampingan pengurusan NIB, PIRT, BPOM, dan sertifikat Halal langsung dari formulir ini.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Direct Legalitas Form -->
            <form @submit.prevent="submitLegalitas" class="lg:col-span-7 bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-4">
                <h2 class="font-display font-bold text-lg text-[#164B32]">Formulir Pengajuan Pendampingan Legalitas</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-[#202820] mb-1">Jenis Izin yang Dibutuhkan</label>
                        <select v-model="form.jenisIzin" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-sm">
                            <option value="NIB & OSS">1. NIB & OSS (Nomor Induk Berusaha)</option>
                            <option value="Izin Edar PIRT">2. Izin Edar PIRT (Pangan Industri Rumah Tangga)</option>
                            <option value="Sertifikasi Halal SEHATI">3. Sertifikasi Halal Gratis (SEHATI)</option>
                            <option value="Izin Edar BPOM">4. Izin Edar BPOM</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#202820] mb-1">Status Dokumen Saat Ini</label>
                        <select v-model="form.statusDokumen" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-sm">
                            <option value="Belum memiliki izin">Belum memiliki izin sama sekali</option>
                            <option value="Sudah punya NIB">Sudah punya NIB, lanjut PIRT/Halal</option>
                            <option value="Perlu perpanjangan">Perlu perpanjangan / pembaruan</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-[#202820] mb-1">Nama Produk yang Didaftarkan</label>
                        <input v-model="form.namaProduk" required type="text" placeholder="Contoh: Kopi Hutan Arabika 250g" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-sm" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#202820] mb-1">Jadwal Diskusi Pilihan</label>
                        <input v-model="form.date" required type="text" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-sm" />
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#202820] mb-1">Alamat Rumah Produksi / Usaha</label>
                    <input v-model="form.alamat" required type="text" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-sm" />
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#202820] mb-1">Kendala atau Pertanyaan Khusus</label>
                    <textarea v-model="form.catatan" rows="2" placeholder="Ceritakan kendala pengurusan izin..." class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-sm"></textarea>
                </div>

                <button type="submit" class="w-full py-3 rounded-xl bg-[#164B32] hover:bg-[#2D7A4A] text-white text-sm font-semibold cursor-pointer">
                    Kirim Pengajuan Konsultasi Legalitas
                </button>
            </form>

            <!-- Info + Submitted Requests -->
            <div class="lg:col-span-5 space-y-4">
                <div class="bg-[#EBF7EE] rounded-3xl border border-[#CBE7D2] p-5 space-y-2.5 text-xs">
                    <div class="font-display font-bold text-base text-[#164B32]">Layanan Pendampingan Gratis</div>
                    <p class="text-[#202820]">Pendamping ahli (Bapak Dimas Prasetyo) akan meninjau pengajuan Anda dan memandu langkah demi langkah hingga izin terbit.</p>
                </div>

                <div class="bg-white rounded-3xl border border-[#E6ECE6] p-5 space-y-3">
                    <h3 class="font-display font-bold text-sm text-[#202820]">Riwayat Pengajuan Legalitas Anda</h3>
                    <div v-if="legalitasList.length === 0" class="text-xs text-[#69736A]">Belum ada pengajuan legalitas.</div>
                    <div v-for="c in legalitasList" :key="c.id" class="p-3.5 rounded-xl bg-[#F8FAF7] border border-[#E6ECE6] text-xs">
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
const legalitasList = computed(() =>
    store.consultations.filter((c) => c.umkmId === myUmkm.value.id && c.topic.includes('Legalitas'))
);

const form = reactive({
    jenisIzin: 'NIB & OSS',
    statusDokumen: 'Belum memiliki izin',
    namaProduk: '',
    date: 'Jumat, 20 Des 2026 • 10:00 WIB',
    alamat: myUmkm.value.storeAddress || `${myUmkm.value.city}, ${myUmkm.value.province}`,
    catatan: '',
});

async function submitLegalitas() {
    await createConsultationApi({
        umkmId: myUmkm.value.id,
        mentorName: 'Bapak Dimas Prasetyo',
        topic: `Legalitas: ${form.jenisIzin} (${form.namaProduk})`,
        date: form.date,
        note: `Status: ${form.statusDokumen} | Alamat: ${form.alamat} | ${form.catatan}`,
    });
    form.namaProduk = '';
    form.catatan = '';
    showToast('Pengajuan konsultasi legalitas berhasil dikirim!');
}
</script>
