<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">
        <!-- Header + Shareable Investor Performance Link -->
        <div class="bg-gradient-to-r from-[#164B32] to-[#2D7A4A] text-white rounded-3xl p-6 sm:p-8 flex flex-col lg:flex-row lg:items-center justify-between gap-6 shadow-sm">
            <div class="space-y-2 max-w-xl">
                <span class="px-3 py-1 rounded-full bg-white/15 text-xs font-bold">Mode Bisnis & Kemitraan B2B</span>
                <h1 class="font-display font-bold text-2xl sm:text-3xl">Peluang Investor, Pitch Deck & Event</h1>
                <p class="text-sm text-[#E6F0E6]">
                    Bagikan link profil performa usaha Anda ke calon investor atau mitra distribusi dalam 1 klik.
                </p>
            </div>

            <div class="bg-white/12 backdrop-blur-md border border-white/20 rounded-2xl p-4 space-y-2.5 min-w-[280px]">
                <div class="text-xs font-bold text-emerald-200">Link Performa UMKM untuk Investor</div>
                <div class="px-3 py-2 rounded-xl bg-black/25 text-xs font-mono truncate">
                    {{ shareUrl }}
                </div>
                <div class="flex gap-2">
                    <button
                        type="button"
                        @click="copyInvestorLink"
                        class="flex-1 py-2 px-3 rounded-xl bg-[#D5A85A] text-[#202820] text-xs font-bold cursor-pointer"
                    >
                        Salin Link Investor
                    </button>
                    <a
                        :href="`/profil-bisnis/${myUmkm.id}`"
                        target="_blank"
                        class="py-2 px-3 rounded-xl bg-white text-[#164B32] text-xs font-bold"
                    >
                        Buka ↗
                    </a>
                </div>
            </div>
        </div>

        <!-- Pitch Deck Sederhana + Chat Bisnis -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Pitch Deck Builder -->
            <form @submit.prevent="savePitchDeck" class="lg:col-span-6 bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-4">
                <div>
                    <h2 class="font-display font-bold text-lg text-[#202820]">1. Ringkasan Pitch Deck Usaha</h2>
                    <p class="text-xs text-[#69736A]">Isi dengan bahasa sederhana — otomatis tampil di Link Investor Anda.</p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#202820] mb-1">Target Kebutuhan Modal / Kemitraan</label>
                    <input v-model="pitch.fundingTarget" type="text" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-sm" />
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#202820] mb-1">Rencana Penggunaan Dana</label>
                    <textarea v-model="pitch.useOfFunds" rows="2" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-sm"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#202820] mb-1">Dampak Sosial & Lingkungan</label>
                    <input v-model="pitch.impact" type="text" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-sm" />
                </div>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#164B32] text-white text-xs font-semibold cursor-pointer">
                    Simpan Pitch Deck ke Link Investor
                </button>
            </form>

            <!-- Live Chat Bisnis dengan Mitra / Investor -->
            <div class="lg:col-span-6 bg-white rounded-3xl border border-[#E6ECE6] p-6 flex flex-col justify-between space-y-4">
                <div>
                    <h2 class="font-display font-bold text-lg text-[#202820]">2. Chat Bisnis dengan Mitra & Investor</h2>
                    <p class="text-xs text-[#69736A]">Tanya jawab langsung seputar kerja sama pengadaan & modal.</p>
                </div>

                <div class="flex-1 bg-[#F8FAF7] rounded-2xl border border-[#E6ECE6] p-4 space-y-2.5 max-h-56 overflow-y-auto">
                    <div
                        v-for="msg in chatMessages"
                        :key="msg.id"
                        class="p-3 rounded-xl text-xs max-w-[85%]"
                        :class="msg.from === 'me' ? 'ml-auto bg-[#164B32] text-white' : 'bg-white border border-[#E6ECE6] text-[#202820]'"
                    >
                        <div class="font-bold text-[10px] opacity-80 mb-0.5">{{ msg.sender }}</div>
                        <div>{{ msg.text }}</div>
                    </div>
                </div>

                <form @submit.prevent="sendChat" class="flex gap-2">
                    <input
                        v-model="chatInput"
                        type="text"
                        placeholder="Tulis pesan ke calon mitra / investor..."
                        class="flex-1 px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-sm"
                    />
                    <button type="submit" class="px-4 py-2.5 rounded-xl bg-[#164B32] text-white text-xs font-semibold cursor-pointer">
                        Kirim
                    </button>
                </form>
            </div>
        </div>

        <!-- Informasi Event & Business Matching -->
        <div class="bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-4">
            <div>
                <h2 class="font-display font-bold text-lg text-[#202820]">3. Informasi Event & Business Matching</h2>
                <p class="text-xs text-[#69736A]">Ikuti pameran dan temu bisnis resmi bersama pembeli besar dan investor.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div v-for="ev in events" :key="ev.title" class="p-5 rounded-2xl bg-[#F8FAF7] border border-[#E6ECE6] space-y-2.5">
                    <span class="px-2.5 py-0.5 rounded-full bg-[#E6F0E6] text-[#164B32] text-[11px] font-bold">{{ ev.date }}</span>
                    <h3 class="font-display font-bold text-base text-[#202820]">{{ ev.title }}</h3>
                    <p class="text-xs text-[#69736A]">{{ ev.location }}</p>
                    <button type="button" @click="showToast(`Berhasil mendaftar event: ${ev.title}`)" class="w-full py-2 rounded-xl bg-[#164B32] text-white text-xs font-semibold cursor-pointer">
                        Daftar Event
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, reactive, computed } from 'vue';
import { store, showToast } from '../../../store/ecosystem';

const myUmkm = computed(() => store.umkms.find((u) => u.id === store.currentUser.umkmId) || store.umkms[0]);
const shareUrl = computed(() => `${window.location.origin}/profil-bisnis/${myUmkm.value.id}`);

const saved = JSON.parse(localStorage.getItem('pusgenri_pitch_v1') || '{}');
const pitch = reactive({
    fundingTarget: saved.fundingTarget || 'Rp 50.000.000 (Modal Kerja & Kemasan)',
    useOfFunds: saved.useOfFunds || 'Pengadaan mesin pengemasan modern, stok bahan baku panen, dan sertifikasi ekspor.',
    impact: saved.impact || 'Memberdayakan 45 keluarga petani hutan & menjaga kelestarian agroforestri.',
});

function savePitchDeck() {
    localStorage.setItem('pusgenri_pitch_v1', JSON.stringify(pitch));
    showToast('Pitch Deck berhasil disimpan dan langsung tampil di Link Investor!');
}

function copyInvestorLink() {
    navigator.clipboard?.writeText(shareUrl.value);
    showToast('Link performa investor disalin! Siap dikirim via WhatsApp atau Email.');
}

const chatInput = ref('');
const chatMessages = ref([
    { id: 1, from: 'partner', sender: 'Nusantara Impact Ventures', text: 'Halo! Kami tertarik melihat pertumbuhan penjualan usaha Anda bulan ini. Apakah siap ekspansi kapasitas?' },
]);

function sendChat() {
    if (!chatInput.value.trim()) return;
    chatMessages.value.push({
        id: Date.now(),
        from: 'me',
        sender: myUmkm.value.name,
        text: chatInput.value,
    });
    chatInput.value = '';
    setTimeout(() => {
        chatMessages.value.push({
            id: Date.now() + 1,
            from: 'partner',
            sender: 'Nusantara Impact Ventures',
            text: 'Terima kasih pesannya! Tim kami sudah menerima ringkasan Pitch Deck Anda dan akan segera menjadwalkan diskusi.',
        });
    }, 700);
}

const events = [
    { title: 'Forestry UMKM Investor Summit 2026', date: '22 Des 2026 • Jakarta', location: 'Gedung Manggala Wanabakti & Online' },
    { title: 'Business Matching Pasar Organik B2B', date: '08 Jan 2027 • Bandung', location: 'Temu langsung pembeli grosir & hotel' },
    { title: 'Expo Produk Perhutanan Sosial Nusantara', date: '19 Jan 2027 • Surabaya', location: 'Pameran produk unggulan & kurasi ekspor' },
];
</script>
