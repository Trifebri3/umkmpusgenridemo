<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">
        <WilayahShellHeader title="Program & Kegiatan Wilayah" />

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <form @submit.prevent="addRegionalProgram" class="lg:col-span-5 bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-4 h-fit">
                <div>
                    <h2 class="font-display font-bold text-lg text-[#164B32]">Buat Program / Pelatihan Wilayah</h2>
                    <p class="text-xs text-[#69736A] mt-0.5">Kelola pelatihan, workshop digitalisasi, business matching, dan asesmen lapangan.</p>
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Nama Kegiatan</label>
                    <input v-model="progForm.title" required type="text" placeholder="Contoh: Workshop Foto Produk & Digitalisasi" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-sm" />
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Jenis Program</label>
                    <select v-model="progForm.type" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-sm">
                        <option value="Pelatihan UMKM">Pelatihan UMKM</option>
                        <option value="Workshop Digitalisasi">Workshop Digitalisasi</option>
                        <option value="Business Matching Daerah">Business Matching Daerah</option>
                        <option value="Asesmen Lapangan">Asesmen Lapangan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Jadwal & Lokasi</label>
                    <input v-model="progForm.schedule" required type="text" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-sm" />
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Target Peserta (UMKM)</label>
                    <input v-model.number="progForm.target" required min="5" type="number" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-sm" />
                </div>
                <button type="submit" class="w-full py-3 rounded-xl bg-[#164B32] text-white text-sm font-semibold cursor-pointer">
                    Terbitkan Program Wilayah
                </button>
            </form>

            <div class="lg:col-span-7 space-y-3">
                <div v-for="p in regionalPrograms" :key="p.id" class="bg-white rounded-3xl border border-[#E6ECE6] p-5 space-y-3">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <span class="px-2.5 py-0.5 rounded-full bg-[#E6F0E6] text-[#164B32] text-[11px] font-bold">{{ p.type }}</span>
                            <h3 class="font-display font-bold text-base text-[#202820] mt-1.5">{{ p.title }}</h3>
                            <p class="text-xs text-[#69736A] mt-0.5">{{ p.schedule }} • {{ p.participants }} / {{ p.target }} UMKM terdaftar</p>
                        </div>
                        <span
                            class="px-3 py-1 rounded-full text-xs font-bold shrink-0"
                            :class="p.status === 'Aktif' ? 'bg-[#EBF7EE] text-[#164B32]' : 'bg-sky-100 text-sky-900'"
                        >
                            {{ p.status }}
                        </span>
                    </div>

                    <div class="flex flex-wrap gap-2 pt-1">
                        <button
                            type="button"
                            @click="p.participants += 1; showToast('Peserta UMKM ditambahkan ke kegiatan.')"
                            class="px-3.5 py-1.5 rounded-xl bg-[#F8FAF7] hover:bg-[#E6F0E6] border border-[#D8E2D8] text-[#164B32] text-xs font-semibold cursor-pointer"
                        >
                            + Catat Kehadiran UMKM
                        </button>
                        <button
                            type="button"
                            @click="p.status = p.status === 'Aktif' ? 'Selesai' : 'Aktif'; showToast(`Status kegiatan diubah menjadi ${p.status}.`)"
                            class="px-3.5 py-1.5 rounded-xl bg-[#164B32] text-white text-xs font-semibold cursor-pointer"
                        >
                            {{ p.status === 'Aktif' ? 'Tandai Selesai' : 'Aktifkan Kembali' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, reactive } from 'vue';
import { showToast } from '../../store/ecosystem';
import WilayahShellHeader from '../../components/admin-wilayah/WilayahShellHeader.vue';

const progForm = reactive({ title: '', type: 'Pelatihan UMKM', schedule: 'Sabtu, 27 Des 2026 • Aula Wilayah', target: 30 });
const regionalPrograms = ref([
    { id: 'pr1', title: 'Workshop Digitalisasi & Website Toko Mandiri', type: 'Workshop Digitalisasi', schedule: '21 Des 2026 • Online & Offline', participants: 34, target: 40, status: 'Aktif' },
    { id: 'pr2', title: 'Temu Bisnis Produk Agroforestri Wilayah', type: 'Business Matching Daerah', schedule: '05 Jan 2027 • Gedung Dinas', participants: 18, target: 25, status: 'Aktif' },
]);

function addRegionalProgram() {
    regionalPrograms.value.unshift({
        id: 'pr-' + Date.now(),
        title: progForm.title,
        type: progForm.type,
        schedule: progForm.schedule,
        participants: 0,
        target: progForm.target,
        status: 'Aktif',
    });
    progForm.title = '';
    showToast('Program wilayah berhasil diterbitkan!');
}
</script>
