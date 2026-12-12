<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">
        <SuperShellHeader title="National UMKM Registry & Verifikasi" />

        <div class="bg-white rounded-3xl border border-[#E6ECE6] p-5 sm:p-6 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="font-display font-bold text-xl text-[#202820]">National UMKM Registry ({{ filteredUmkms.length }})</h2>
                <div class="flex flex-wrap gap-2">
                    <input v-model="searchQuery" type="text" placeholder="Cari UMKM, pengelola, kota..." class="px-3.5 py-2 rounded-xl border border-[#D8E2D8] bg-[#F8FAF7] text-sm" />
                    <select v-model="regionFilter" class="px-3.5 py-2 rounded-xl border border-[#D8E2D8] text-sm bg-[#F8FAF7]">
                        <option value="Semua">Semua Wilayah</option>
                        <option value="Sumatera">Sumatera</option>
                        <option value="Jawa">Jawa</option>
                        <option value="Kalimantan">Kalimantan</option>
                        <option value="Sulawesi">Sulawesi</option>
                        <option value="Bali & Nusa Tenggara">Bali & Nusa Tenggara</option>
                        <option value="Maluku & Papua">Maluku & Papua</option>
                    </select>
                    <select v-model="statusFilter" class="px-3.5 py-2 rounded-xl border border-[#D8E2D8] text-sm bg-[#F8FAF7]">
                        <option value="Semua">Semua Status</option>
                        <option value="Menunggu Verifikasi">Menunggu Verifikasi</option>
                        <option value="Terverifikasi">Terverifikasi</option>
                        <option value="Perlu Pendampingan">Perlu Pendampingan</option>
                    </select>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-[#E6ECE6] text-xs uppercase text-[#69736A] bg-[#F8FAF7]">
                        <tr>
                            <th class="py-3 px-3">Nama UMKM</th>
                            <th class="py-3 px-3">Pengelola</th>
                            <th class="py-3 px-3">Kabupaten & Provinsi</th>
                            <th class="py-3 px-3">Mentor</th>
                            <th class="py-3 px-3">Produk</th>
                            <th class="py-3 px-3">Progres</th>
                            <th class="py-3 px-3">Status</th>
                            <th class="py-3 px-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F0F4F0]">
                        <tr v-for="u in visibleUmkms" :key="u.id" class="hover:bg-[#F8FAF7]">
                            <td class="py-3.5 px-3 font-bold text-[#202820]">{{ u.name }}</td>
                            <td class="py-3.5 px-3 text-[#69736A]">{{ u.owner }}</td>
                            <td class="py-3.5 px-3">{{ u.city }}, {{ u.province }}</td>
                            <td class="py-3.5 px-3 text-xs font-medium text-[#2D7A4A]">{{ u.assignedMentorName || '-' }}</td>
                            <td class="py-3.5 px-3 font-semibold">{{ productCountFor(u.id) }}</td>
                            <td class="py-3.5 px-3 font-bold text-[#164B32]">{{ u.mentorshipProgress }}%</td>
                            <td class="py-3.5 px-3">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold" :class="u.status === 'Terverifikasi' ? 'bg-[#E6F0E6] text-[#164B32]' : 'bg-amber-100 text-amber-900'">
                                    {{ u.status }}
                                </span>
                            </td>
                            <td class="py-3.5 px-3 text-right">
                                <button type="button" @click="selectedUmkm = u" class="px-3.5 py-1.5 rounded-xl bg-[#164B32] text-white text-xs font-semibold cursor-pointer">
                                    Detail Lengkap
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <button v-if="filteredUmkms.length > showLimit" type="button" @click="showLimit += 15" class="w-full py-2.5 rounded-xl border border-[#D8E2D8] bg-[#F8FAF7] text-xs font-bold text-[#164B32] cursor-pointer">
                Tampilkan Lebih Banyak ({{ filteredUmkms.length - showLimit }} UMKM lainnya)
            </button>
        </div>

        <SuperUmkmDrawer />
    </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { store } from '../../store/ecosystem';
import { useSuperAdminData } from '../../composables/useSuperAdminData';
import SuperShellHeader from '../../components/superadmin/SuperShellHeader.vue';
import SuperUmkmDrawer from '../../components/superadmin/SuperUmkmDrawer.vue';

const { selectedUmkm, loadSuperAdminData } = useSuperAdminData();

const regionFilter = ref('Semua');
const statusFilter = ref('Semua');
const searchQuery = ref('');
const showLimit = ref(15);

const filteredUmkms = computed(() => {
    return store.umkms.filter((u) => {
        if (regionFilter.value !== 'Semua' && u.region !== regionFilter.value) return false;
        if (statusFilter.value !== 'Semua' && u.status !== statusFilter.value) return false;
        if (searchQuery.value.trim()) {
            const q = searchQuery.value.toLowerCase();
            if (!u.name.toLowerCase().includes(q) && !u.owner.toLowerCase().includes(q) && !u.city.toLowerCase().includes(q) && !u.province.toLowerCase().includes(q)) {
                return false;
            }
        }
        return true;
    });
});
const visibleUmkms = computed(() => filteredUmkms.value.slice(0, showLimit.value));

function productCountFor(umkmId) {
    return store.products.filter((p) => p.umkmId === umkmId).length;
}

onMounted(() => {
    loadSuperAdminData();
});
</script>
