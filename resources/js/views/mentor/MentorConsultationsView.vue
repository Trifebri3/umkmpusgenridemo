<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">
        <div>
            <span class="px-3 py-1 rounded-full bg-[#EBF4FC] text-sky-900 text-xs font-semibold">Konsultasi & Pendampingan</span>
            <h1 class="font-display font-bold text-2xl sm:text-3xl text-[#202820] mt-2">
                Jadwal & Permintaan Konsultasi
            </h1>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <form @submit.prevent="submitConsultation" class="lg:col-span-5 bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-4 h-fit">
                <h2 class="font-display font-bold text-lg text-[#164B32]">Buat Jadwal Konsultasi Baru</h2>

                <div>
                    <label class="block text-xs font-semibold text-[#202820] mb-1">Pilih UMKM Binaan Saya</label>
                    <select v-model="form.umkmId" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-sm">
                        <option v-for="u in myAssignedUmkms.slice(0, 60)" :key="u.id" :value="u.id">
                            {{ u.name }} ({{ u.city }})
                        </option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#202820] mb-1">Topik Pendampingan</label>
                    <input v-model="form.topic" required type="text" placeholder="Contoh: Foto Produk & Penentuan Harga" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-sm" />
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#202820] mb-1">Waktu Pertemuan</label>
                    <input v-model="form.date" required type="text" placeholder="Contoh: Kamis, 19 Des 2026 • 10:00 WIB" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-sm" />
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#202820] mb-1">Catatan Singkat untuk UMKM</label>
                    <textarea v-model="form.note" rows="2" placeholder="Pesan persiapan untuk pelaku UMKM..." class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-sm"></textarea>
                </div>

                <button type="submit" class="w-full py-3 rounded-xl bg-[#164B32] hover:bg-[#2D7A4A] text-white font-semibold text-sm cursor-pointer">
                    Simpan Jadwal Konsultasi
                </button>
            </form>

            <div class="lg:col-span-7 bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 class="font-display font-bold text-lg text-[#202820]">Daftar Jadwal & Pengajuan ({{ filteredConsultations.length }})</h2>
                    <div class="flex gap-1.5">
                        <button
                            v-for="s in ['Semua', 'Terjadwal', 'Selesai']"
                            :key="s"
                            type="button"
                            @click="statusFilter = s"
                            class="px-3 py-1.5 rounded-xl text-xs font-bold cursor-pointer"
                            :class="statusFilter === s ? 'bg-[#164B32] text-white' : 'bg-[#F8FAF7] border border-[#D8E2D8]'"
                        >
                            {{ s }}
                        </button>
                    </div>
                </div>

                <div class="space-y-3">
                    <div v-for="c in filteredConsultations" :key="c.id" class="p-4 rounded-2xl bg-[#F8FAF7] border border-[#E6ECE6] space-y-2">
                        <div class="flex items-center justify-between gap-2 text-xs font-bold">
                            <span class="text-[#164B32]">{{ c.topic }}</span>
                            <span class="px-2.5 py-0.5 rounded-full bg-[#E6F0E6] text-[#164B32]">{{ c.status }}</span>
                        </div>
                        <div class="text-[11px] text-[#2D7A4A]">{{ c.date }} • {{ umkmName(c.umkmId) }}</div>
                        <p class="text-xs text-[#69736A]">{{ c.note }}</p>
                        <div class="pt-1 flex gap-2">
                            <button
                                v-if="c.status !== 'Selesai'"
                                type="button"
                                @click="c.status = 'Selesai'; showToast('Sesi konsultasi ditandai selesai!')"
                                class="px-3 py-1.5 rounded-xl bg-[#164B32] text-white text-[11px] font-semibold cursor-pointer"
                            >
                                Tandai Selesai
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, reactive, computed } from 'vue';
import { useRoute } from 'vue-router';
import { store, showToast, createConsultationApi } from '../../store/ecosystem';
import { useMentorData } from '../../composables/useMentorData';

const route = useRoute();
const { myAssignedUmkms } = useMentorData();
const statusFilter = ref('Semua');

const form = reactive({
    umkmId: String(route.query.umkm || myAssignedUmkms.value[0]?.id || 'kopi-lestari'),
    topic: '',
    date: 'Jumat, 20 Des 2026 • 10:00 WIB',
    note: '',
});

const filteredConsultations = computed(() => {
    if (statusFilter.value === 'Semua') return store.consultations;
    return store.consultations.filter((c) => c.status === statusFilter.value);
});

function umkmName(umkmId) {
    return store.umkms.find((u) => u.id === umkmId)?.name || umkmId || 'UMKM Binaan';
}

async function submitConsultation() {
    if (!form.topic.trim()) {
        showToast('Mohon isi topik pendampingan terlebih dahulu.', 'error');
        return;
    }
    try {
        await createConsultationApi({
            umkmId: form.umkmId,
            mentorName: store.currentUser.name,
            topic: form.topic,
            date: form.date,
            note: form.note || 'Silakan bergabung tepat waktu.',
        });
        form.topic = '';
        form.note = '';
        showToast('Jadwal konsultasi berhasil disimpan dan dikirim ke Dasbor UMKM.');
    } catch {
        showToast('Gagal membuat jadwal konsultasi.', 'error');
    }
}
</script>
