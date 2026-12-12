<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">
        <WilayahShellHeader title="Manajemen & Verifikasi UMKM" />

        <div class="bg-white rounded-3xl border border-[#E6ECE6] p-5 sm:p-6 space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <input
                    v-model="searchQuery"
                    type="text"
                    placeholder="Cari nama UMKM, pemilik, atau kabupaten..."
                    class="px-4 py-2.5 rounded-xl border border-[#D8E2D8] bg-[#F8FAF7] text-sm"
                />
                <select v-model="provinceFilter" class="px-4 py-2.5 rounded-xl border border-[#D8E2D8] bg-[#F8FAF7] text-sm">
                    <option value="Semua">Semua Provinsi di {{ selectedRegion }}</option>
                    <option v-for="p in provincesInRegion" :key="p" :value="p">{{ p }}</option>
                </select>
                <select v-model="statusFilter" class="px-4 py-2.5 rounded-xl border border-[#D8E2D8] bg-[#F8FAF7] text-sm">
                    <option value="Semua">Semua Status</option>
                    <option value="Menunggu Verifikasi">Menunggu Verifikasi</option>
                    <option value="Terverifikasi">Terverifikasi</option>
                    <option value="Perlu Pendampingan">Perlu Pendampingan</option>
                </select>
            </div>

            <div class="space-y-3">
                <div
                    v-for="u in visibleUmkms"
                    :key="u.id"
                    class="p-4 rounded-2xl border border-[#E6ECE6] flex flex-col lg:flex-row lg:items-center justify-between gap-4 hover:bg-[#F8FAF7]"
                >
                    <div class="flex items-center gap-4">
                        <img :src="u.storePhoto || u.bannerImage" :alt="u.name" class="w-16 h-16 rounded-xl object-cover shrink-0 border border-[#E6ECE6]" />
                        <div>
                            <div class="flex items-center gap-2 flex-wrap">
                                <h3 class="font-display font-bold text-base text-[#202820]">{{ u.name }}</h3>
                                <span
                                    class="px-2.5 py-0.5 rounded-full text-xs font-semibold"
                                    :class="u.status === 'Terverifikasi' ? 'bg-[#E6F0E6] text-[#164B32]' : 'bg-amber-100 text-amber-900'"
                                >
                                    {{ u.status }}
                                </span>
                            </div>
                            <p class="text-xs text-[#69736A] mt-0.5">{{ u.owner }} • {{ u.city }}, {{ u.province }}</p>
                            <p class="text-xs text-[#2D7A4A] mt-1">
                                Tahap: {{ u.mentorshipStage }} ({{ u.mentorshipProgress }}%) • Mentor: <strong>{{ u.assignedMentorName || 'Belum ditugaskan' }}</strong>
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <button
                            type="button"
                            @click="inspectUmkm = u"
                            class="px-3.5 py-2 rounded-xl border border-[#D8E2D8] bg-white hover:bg-[#E6F0E6] text-xs font-semibold text-[#202820] cursor-pointer"
                        >
                            Detail & Validasi
                        </button>

                        <select
                            :value="u.assignedMentorEmail || ''"
                            @change="(e) => assignMentor(u, e.target.value)"
                            class="px-3 py-2 rounded-xl border border-[#D8E2D8] bg-[#F8FAF7] text-xs font-semibold text-[#202820]"
                        >
                            <option value="" disabled>Tugaskan Mentor...</option>
                            <option v-for="m in mentorOptions" :key="m.email" :value="m.email">{{ m.name }}</option>
                        </select>

                        <button
                            v-if="u.status !== 'Terverifikasi'"
                            type="button"
                            @click="setVerification(u, 'Terverifikasi')"
                            class="px-4 py-2 rounded-xl bg-[#164B32] text-white text-xs font-semibold cursor-pointer"
                        >
                            Verifikasi
                        </button>
                        <button
                            v-else
                            type="button"
                            @click="setVerification(u, 'Perlu Pendampingan')"
                            class="px-4 py-2 rounded-xl border border-amber-300 bg-amber-50 text-amber-900 text-xs font-semibold cursor-pointer"
                        >
                            Tandai Pendampingan
                        </button>
                    </div>
                </div>
            </div>

            <button
                v-if="filteredUmkms.length > showLimit"
                type="button"
                @click="showLimit += 12"
                class="w-full py-2.5 rounded-xl border border-[#D8E2D8] bg-[#F8FAF7] text-xs font-bold text-[#164B32] cursor-pointer"
            >
                Tampilkan Lebih Banyak ({{ filteredUmkms.length - showLimit }} lainnya)
            </button>
        </div>

        <WilayahUmkmDrawer />
    </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { useWilayahData } from '../../composables/useWilayahData';
import WilayahShellHeader from '../../components/admin-wilayah/WilayahShellHeader.vue';
import WilayahUmkmDrawer from '../../components/admin-wilayah/WilayahUmkmDrawer.vue';

const searchQuery = ref('');
const provinceFilter = ref('Semua');
const statusFilter = ref('Semua');
const showLimit = ref(12);

const {
    selectedRegion,
    inspectUmkm,
    mentorOptions,
    regionUmkms,
    provincesInRegion,
    loadWilayahMentors,
    assignMentor,
    setVerification,
} = useWilayahData();

const filteredUmkms = computed(() => {
    return regionUmkms.value.filter((u) => {
        if (provinceFilter.value !== 'Semua' && u.province !== provinceFilter.value) return false;
        if (statusFilter.value !== 'Semua' && u.status !== statusFilter.value) return false;
        if (searchQuery.value.trim()) {
            const q = searchQuery.value.toLowerCase();
            if (!u.name.toLowerCase().includes(q) && !u.owner.toLowerCase().includes(q) && !u.city.toLowerCase().includes(q)) return false;
        }
        return true;
    });
});
const visibleUmkms = computed(() => filteredUmkms.value.slice(0, showLimit.value));

onMounted(() => {
    loadWilayahMentors();
});
</script>
