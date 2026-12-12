<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">
        <div>
            <span class="px-3 py-1 rounded-full bg-[#E6F0E6] text-[#164B32] text-xs font-bold">Mentorship & Development Center</span>
            <h1 class="font-display font-bold text-2xl text-[#202820] mt-2">Konsultasi Branding & Pemasaran</h1>
            <p class="text-sm text-[#69736A]">Ajukan review logo, desain kemasan, foto produk, dan strategi promosi media sosial.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <form @submit.prevent="submitBranding" class="lg:col-span-7 bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-4">
                <h2 class="font-display font-bold text-lg text-[#164B32]">Formulir Konsultasi Branding & Promosi</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-[#202820] mb-1">Fokus Konsultasi</label>
                        <select v-model="form.fokus" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-sm">
                            <option value="Desain Logo & Kemasan">Desain Logo & Kemasan Produk</option>
                            <option value="Foto Produk Smartphone">Pelatihan Foto Produk pakai HP</option>
                            <option value="Promosi Instagram & TikTok">Strategi Konten Instagram & TikTok</option>
                            <option value="Optimasi Website Toko">Optimasi Layout Website Toko</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#202820] mb-1">Jadwal Diskusi Pilihan</label>
                        <input v-model="form.date" required type="text" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-sm" />
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#202820] mb-1">Link Instagram / Website Usaha (Opsional)</label>
                    <input v-model="form.socialLink" type="text" placeholder="Contoh: @kopilestari.id" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-sm" />
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#202820] mb-1">Hal yang Ingin Ditingkatkan</label>
                    <textarea v-model="form.catatan" required rows="3" placeholder="Ceritakan target pembeli atau kendala promosi Anda..." class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-sm"></textarea>
                </div>

                <button type="submit" class="w-full py-3 rounded-xl bg-[#164B32] hover:bg-[#2D7A4A] text-white text-sm font-semibold cursor-pointer">
                    Kirim Pengajuan Konsultasi Branding
                </button>
            </form>

            <div class="lg:col-span-5 space-y-4">
                <div class="bg-[#F4EEFB] rounded-3xl border border-[#E0D1F5] p-5 space-y-2 text-xs">
                    <div class="font-display font-bold text-base text-purple-950">Pendampingan Desainer & Pemasaran</div>
                    <p class="text-purple-900">Ibu Sari Wulandari akan membantu meninjau kemasan dan materi promosi agar produk Anda lebih dipercaya pembeli.</p>
                </div>

                <div class="bg-white rounded-3xl border border-[#E6ECE6] p-5 space-y-3">
                    <h3 class="font-display font-bold text-sm text-[#202820]">Riwayat Pengajuan Branding</h3>
                    <div v-if="brandingList.length === 0" class="text-xs text-[#69736A]">Belum ada pengajuan konsultasi branding.</div>
                    <div v-for="c in brandingList" :key="c.id" class="p-3.5 rounded-xl bg-[#F8FAF7] border border-[#E6ECE6] text-xs">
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
const brandingList = computed(() =>
    store.consultations.filter((c) => c.umkmId === myUmkm.value.id && c.topic.includes('Branding'))
);

const form = reactive({
    fokus: 'Desain Logo & Kemasan',
    date: 'Senin, 22 Des 2026 • 13:30 WIB',
    socialLink: '',
    catatan: '',
});

async function submitBranding() {
    await createConsultationApi({
        umkmId: myUmkm.value.id,
        mentorName: 'Ibu Sari Wulandari',
        topic: `Branding: ${form.fokus}`,
        date: form.date,
        note: `Akun: ${form.socialLink || '-'} | ${form.catatan}`,
    });
    form.catatan = '';
    showToast('Pengajuan konsultasi branding berhasil dikirim!');
}
</script>
