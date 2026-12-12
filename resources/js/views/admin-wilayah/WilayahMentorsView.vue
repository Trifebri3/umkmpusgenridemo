<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">
        <WilayahShellHeader title="Manajemen Mentor Wilayah" />

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <form @submit.prevent="createMentorAccount" class="lg:col-span-5 bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-4 h-fit">
                <div>
                    <h2 class="font-display font-bold text-lg text-[#164B32]">Buat Akun Mentor Baru</h2>
                    <p class="text-xs text-[#69736A] mt-0.5">Akun langsung tersimpan di database dan dapat login ke Portal Mentor.</p>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#202820] mb-1">Nama Lengkap Mentor</label>
                    <input v-model="mentorForm.name" required type="text" placeholder="Contoh: Ibu Rina Kartika" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-sm" />
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#202820] mb-1">Email Login</label>
                    <input v-model="mentorForm.email" required type="email" placeholder="mentor.baru@pusgenri.id" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-sm" />
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#202820] mb-1">Kata Sandi (min. 8 karakter)</label>
                    <input v-model="mentorForm.password" required minlength="8" type="password" placeholder="Minimal 8 karakter" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-sm" />
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#202820] mb-1">Bidang Keahlian</label>
                    <input v-model="mentorForm.specialty" required type="text" placeholder="Contoh: Pengemasan & Pemasaran Digital" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-sm" />
                </div>

                <button
                    type="submit"
                    :disabled="creatingMentor"
                    class="w-full py-3 rounded-xl bg-[#164B32] hover:bg-[#2D7A4A] disabled:opacity-60 text-white text-sm font-semibold cursor-pointer"
                >
                    {{ creatingMentor ? 'Membuat Akun...' : '+ Buat Akun Mentor' }}
                </button>
            </form>

            <div class="lg:col-span-7 grid grid-cols-1 md:grid-cols-2 gap-4 h-fit">
                <div v-for="m in mentorStats" :key="m.email" class="bg-white rounded-3xl border border-[#E6ECE6] p-5 space-y-3">
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-full bg-[#164B32] text-white font-display font-bold flex items-center justify-center shrink-0">
                            {{ m.name.slice(0, 2).toUpperCase() }}
                        </div>
                        <div class="min-w-0">
                            <h3 class="font-display font-bold text-base text-[#202820] truncate">{{ m.name }}</h3>
                            <p class="text-xs text-[#69736A] truncate">{{ m.email }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-2.5 text-xs">
                        <div class="p-3 rounded-xl bg-[#EBF7EE]">
                            <div class="text-[#164B32]">UMKM Wilayah</div>
                            <div class="font-display font-extrabold text-xl text-[#164B32]">{{ m.count }}</div>
                        </div>
                        <div class="p-3 rounded-xl bg-[#EBF4FC]">
                            <div class="text-sky-900">Progres Binaan</div>
                            <div class="font-display font-extrabold text-xl text-sky-950">{{ m.avgProgress }}%</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue';
import { showToast } from '../../store/ecosystem';
import { useWilayahData } from '../../composables/useWilayahData';
import WilayahShellHeader from '../../components/admin-wilayah/WilayahShellHeader.vue';

const { selectedRegion, mentorOptions, mentorStats, loadWilayahMentors } = useWilayahData();

const creatingMentor = ref(false);
const mentorForm = reactive({
    name: '',
    email: '',
    password: '',
    specialty: 'Pendampingan Bisnis & Pemasaran',
});

async function createMentorAccount() {
    creatingMentor.value = true;
    try {
        const res = await fetch('/api/admin-wilayah/mentors', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
            body: JSON.stringify({
                ...mentorForm,
                region: selectedRegion.value,
            }),
        });
        const data = await res.json();
        if (!res.ok) {
            const firstErr = data.errors ? Object.values(data.errors).flat()[0] : null;
            throw new Error(firstErr || data.message || 'Gagal membuat akun mentor.');
        }
        mentorOptions.value.unshift(data.mentor);
        mentorForm.name = '';
        mentorForm.email = '';
        mentorForm.password = '';
        showToast(`Akun mentor ${data.mentor.name} berhasil dibuat dan siap ditugaskan!`);
    } catch (err) {
        showToast(err.message || 'Gagal membuat akun mentor.', 'error');
    } finally {
        creatingMentor.value = false;
    }
}

onMounted(() => {
    loadWilayahMentors();
});
</script>
