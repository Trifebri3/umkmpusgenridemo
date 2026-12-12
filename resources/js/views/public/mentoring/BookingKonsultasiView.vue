<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">
        <div>
            <span class="px-3 py-1 rounded-full bg-[#E6F0E6] text-[#164B32] text-xs font-bold">Mentorship & Development Center</span>
            <h1 class="font-display font-bold text-2xl text-[#202820] mt-2">Booking Konsultasi</h1>
            <p class="text-sm text-[#69736A]">Atur jadwal tatap muka online bersama pendamping PUSGENRI.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <form @submit.prevent="submitBooking" class="lg:col-span-6 bg-white rounded-2xl border border-[#E6ECE6] p-6 space-y-4">
                <h2 class="font-display font-bold text-base text-[#164B32]">Buat Jadwal Konsultasi Baru</h2>
                <div>
                    <label class="block text-xs font-semibold mb-1">Pilih Mentor Ahli</label>
                    <select v-model="form.mentorName" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-sm">
                        <option value="Dr. Hendra Kusuma">Dr. Hendra Kusuma — Agroforestri & Ekspor</option>
                        <option value="Ibu Sari Wulandari">Ibu Sari Wulandari — Branding & Kemasan</option>
                        <option value="Bapak Dimas Prasetyo">Bapak Dimas Prasetyo — Legalitas, PIRT & Halal</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Topik Konsultasi</label>
                    <input v-model="form.topic" required type="text" placeholder="Contoh: Perizinan PIRT & Desain Kemasan" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-sm" />
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Jadwal Pilihan</label>
                    <input v-model="form.date" required type="text" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-sm" />
                </div>
                <button type="submit" class="w-full py-3 rounded-xl bg-[#164B32] hover:bg-[#2D7A4A] text-white text-sm font-semibold cursor-pointer">
                    Konfirmasi Booking Konsultasi
                </button>
            </form>

            <div class="lg:col-span-6 bg-white rounded-2xl border border-[#E6ECE6] p-6 space-y-3">
                <h2 class="font-display font-bold text-base text-[#202820]">Jadwal Konsultasi Anda</h2>
                <div v-for="c in myConsultations" :key="c.id" class="p-4 rounded-xl bg-[#F8FAF7] border border-[#E6ECE6]">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-bold text-sm text-[#202820]">{{ c.topic }}</span>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#E6F0E6] text-[#164B32]">{{ c.status }}</span>
                    </div>
                    <div class="text-xs text-[#2D7A4A] mt-1">{{ c.date }} • {{ c.mentorName }}</div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { reactive, computed } from 'vue';
import { useRoute } from 'vue-router';
import { store, createConsultationApi, showToast } from '../../../store/ecosystem';

const route = useRoute();
const myUmkm = computed(() => store.umkms.find((u) => u.id === store.currentUser.umkmId) || store.umkms[0]);
const myConsultations = computed(() => store.consultations.filter((c) => c.umkmId === myUmkm.value.id));

const form = reactive({
    mentorName: String(route.query.mentor || 'Dr. Hendra Kusuma'),
    topic: '',
    date: 'Kamis, 19 Des 2026 • 10:00 WIB',
});

async function submitBooking() {
    if (!form.topic.trim()) return;
    await createConsultationApi({
        umkmId: myUmkm.value.id,
        mentorName: form.mentorName,
        topic: form.topic,
        date: form.date,
        note: 'Diajukan oleh pelaku UMKM melalui menu Booking Konsultasi.',
    });
    form.topic = '';
    showToast('Jadwal konsultasi berhasil disimpan ke MySQL!');
}
</script>
