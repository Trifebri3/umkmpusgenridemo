<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">
        <WilayahShellHeader title="Program & Kegiatan Wilayah" />

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <form @submit.prevent="addRegionalProgram" class="lg:col-span-5 bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-4 h-fit">
                <h2 class="font-display font-bold text-lg text-[#164B32]">Buat Program / Pelatihan Wilayah</h2>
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
                <button type="submit" class="w-full py-3 rounded-xl bg-[#164B32] text-white text-sm font-semibold cursor-pointer">
                    Terbitkan Program Wilayah
                </button>
            </form>

            <div class="lg:col-span-7 space-y-3">
                <div v-for="p in regionalPrograms" :key="p.id" class="bg-white rounded-2xl border border-[#E6ECE6] p-5 flex items-center justify-between gap-4">
                    <div>
                        <span class="px-2.5 py-0.5 rounded-full bg-[#E6F0E6] text-[#164B32] text-[11px] font-bold">{{ p.type }}</span>
                        <h3 class="font-display font-bold text-base text-[#202820] mt-1.5">{{ p.title }}</h3>
                        <p class="text-xs text-[#69736A] mt-0.5">{{ p.schedule }} • {{ p.participants }} UMKM terdaftar</p>
                    </div>
                    <span class="px-3 py-1 rounded-full bg-[#EBF7EE] text-[#164B32] text-xs font-bold shrink-0">Aktif</span>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, reactive } from 'vue';
import { showToast } from '../../store/ecosystem';
import WilayahShellHeader from '../../components/admin-wilayah/WilayahShellHeader.vue';

const progForm = reactive({ title: '', type: 'Pelatihan UMKM', schedule: 'Sabtu, 27 Des 2026 • Aula Wilayah' });
const regionalPrograms = ref([
    { id: 'pr1', title: 'Workshop Digitalisasi & Website Toko Mandiri', type: 'Workshop Digitalisasi', schedule: '21 Des 2026 • Online & Offline', participants: 34 },
    { id: 'pr2', title: 'Temu Bisnis Produk Agroforestri Wilayah', type: 'Business Matching Daerah', schedule: '05 Jan 2027 • Gedung Dinas', participants: 18 },
]);

function addRegionalProgram() {
    regionalPrograms.value.unshift({
        id: 'pr-' + Date.now(),
        title: progForm.title,
        type: progForm.type,
        schedule: progForm.schedule,
        participants: 0,
    });
    progForm.title = '';
    showToast('Program wilayah berhasil diterbitkan!');
}
</script>
