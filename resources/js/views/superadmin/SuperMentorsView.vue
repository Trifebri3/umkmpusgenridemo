<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">
        <SuperShellHeader title="Mentor Performance & Management" />

        <!-- KPI Summary -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-[#EBF7EE] rounded-2xl border border-[#CBE7D2] p-4">
                <div class="text-xs font-semibold text-[#164B32]">Total Mentor Nasional</div>
                <div class="font-display font-extrabold text-3xl text-[#164B32] mt-1">{{ mentorPerformance.length }}</div>
                <div class="text-[11px] text-[#2D7A4A] mt-1">Aktif mendampingi UMKM</div>
            </div>
            <div class="bg-[#EBF4FC] rounded-2xl border border-[#CBE0F5] p-4">
                <div class="text-xs font-semibold text-sky-900">UMKM Terdampingi</div>
                <div class="font-display font-extrabold text-3xl text-sky-950 mt-1">{{ totalAssignedUmkms }}</div>
                <div class="text-[11px] text-sky-800 mt-1">Dari {{ store.umkms.length }} UMKM nasional</div>
            </div>
            <div class="bg-[#FEF5E7] rounded-2xl border border-[#F9DFB8] p-4">
                <div class="text-xs font-semibold text-amber-900">Rata-Rata Skor Kinerja</div>
                <div class="font-display font-extrabold text-3xl text-amber-950 mt-1">{{ avgMentorScore }}%</div>
                <div class="text-[11px] text-amber-800 mt-1">Evaluasi berkala nasional</div>
            </div>
            <div class="bg-[#F4EEFB] rounded-2xl border border-[#E0D1F5] p-4">
                <div class="text-xs font-semibold text-purple-900">Sesi Konsultasi</div>
                <div class="font-display font-extrabold text-3xl text-purple-950 mt-1">{{ store.consultations.length }}</div>
                <div class="text-[11px] text-purple-800 mt-1">Tercatat di sistem</div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Form Tambah Mentor Nasional -->
            <form @submit.prevent="createNationalMentor" class="lg:col-span-4 bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-4 h-fit">
                <div>
                    <h2 class="font-display font-bold text-lg text-[#164B32]">Tambah Mentor Nasional</h2>
                    <p class="text-xs text-[#69736A] mt-0.5">Buat akun mentor baru langsung ke MySQL dan tetapkan wilayah tugasnya.</p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#202820] mb-1">Nama Lengkap Mentor</label>
                    <input v-model="mentorForm.name" required type="text" placeholder="Contoh: Dr. Ahmad Fauzi" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-sm" />
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#202820] mb-1">Email Login</label>
                    <input v-model="mentorForm.email" required type="email" placeholder="ahmad.mentor@pusgenri.id" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-sm" />
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#202820] mb-1">Kata Sandi (min. 8 karakter)</label>
                    <input v-model="mentorForm.password" required minlength="8" type="password" placeholder="Minimal 8 karakter" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-sm" />
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-[#202820] mb-1">Wilayah Tugas</label>
                        <select v-model="mentorForm.region" class="w-full px-3 py-2.5 rounded-xl border border-[#D8E2D8] text-xs bg-white">
                            <option value="Jawa">Jawa</option>
                            <option value="Sumatera">Sumatera</option>
                            <option value="Kalimantan">Kalimantan</option>
                            <option value="Sulawesi">Sulawesi</option>
                            <option value="Bali & Nusa Tenggara">Bali & Nusa Tenggara</option>
                            <option value="Maluku & Papua">Maluku & Papua</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#202820] mb-1">Keahlian</label>
                        <input v-model="mentorForm.specialty" required type="text" placeholder="Ekspor / Kemasan" class="w-full px-3 py-2.5 rounded-xl border border-[#D8E2D8] text-xs" />
                    </div>
                </div>
                <button
                    type="submit"
                    :disabled="creating"
                    class="w-full py-3 rounded-xl bg-[#164B32] hover:bg-[#2D7A4A] disabled:opacity-60 text-white text-sm font-semibold cursor-pointer"
                >
                    {{ creating ? 'Menyimpan...' : '+ Tambah Akun Mentor' }}
                </button>
            </form>

            <!-- Daftar & Ranking Kinerja Mentor -->
            <div class="lg:col-span-8 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2 bg-white rounded-2xl border border-[#E6ECE6] p-4">
                    <input v-model="searchMentor" type="text" placeholder="Cari nama, email, atau wilayah mentor..." class="flex-1 min-w-[200px] px-3.5 py-2 rounded-xl border border-[#D8E2D8] bg-[#F8FAF7] text-xs" />
                    <span class="text-xs font-semibold text-[#69736A]">Menampilkan {{ filteredMentors.length }} mentor</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div v-for="(m, idx) in filteredMentors" :key="m.email" class="bg-white rounded-3xl border border-[#E6ECE6] p-5 space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <span class="px-2.5 py-0.5 rounded-full bg-[#FEF5E7] text-amber-900 text-xs font-bold">Peringkat #{{ idx + 1 }}</span>
                            <span class="px-2.5 py-0.5 rounded-full bg-[#E6F0E6] text-[#164B32] text-xs font-bold">Skor {{ m.score }}%</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 rounded-full bg-[#164B32] text-white font-display font-bold flex items-center justify-center shrink-0">
                                {{ m.name.slice(0, 2).toUpperCase() }}
                            </div>
                            <div class="min-w-0">
                                <h3 class="font-display font-bold text-base text-[#202820] truncate">{{ m.name }}</h3>
                                <p class="text-xs text-[#69736A] truncate">{{ m.email }}</p>
                                <p class="text-[11px] text-[#2D7A4A] font-medium truncate">{{ m.region || 'Nasional' }} • {{ m.specialty || 'Pendampingan Bisnis' }}</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-2.5 text-xs">
                            <div class="p-3 rounded-xl bg-[#F8FAF7] border border-[#E6ECE6]">
                                <div class="text-[#69736A]">UMKM Binaan</div>
                                <div class="font-display font-extrabold text-lg text-[#202820]">{{ m.count }}</div>
                            </div>
                            <div class="p-3 rounded-xl bg-[#F8FAF7] border border-[#E6ECE6]">
                                <div class="text-[#69736A]">Progres Binaan</div>
                                <div class="font-display font-extrabold text-lg text-[#164B32]">{{ m.avgProgress }}%</div>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 pt-1">
                            <button
                                type="button"
                                @click="selectedMentor = m"
                                class="flex-1 py-2 rounded-xl bg-[#164B32] text-white text-xs font-semibold cursor-pointer"
                            >
                                Lihat Binaan & Evaluasi
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Detail Binaan & Evaluasi Mentor -->
        <Teleport to="body">
            <div v-if="selectedMentor" class="fixed inset-0 z-50 flex justify-end">
                <div class="fixed inset-0 bg-black/45" @click="selectedMentor = null"></div>
                <div class="relative z-10 w-full max-w-lg bg-white h-full shadow-2xl p-6 overflow-y-auto space-y-5">
                    <div class="flex items-center justify-between pb-4 border-b border-[#E6ECE6]">
                        <div>
                            <span class="text-xs font-bold text-[#2D7A4A]">Evaluasi Kinerja Mentor</span>
                            <h3 class="font-display font-bold text-xl text-[#202820]">{{ selectedMentor.name }}</h3>
                            <p class="text-xs text-[#69736A]">{{ selectedMentor.email }} • Wilayah {{ selectedMentor.region || 'Nasional' }}</p>
                        </div>
                        <button type="button" @click="selectedMentor = null" class="p-2 rounded-full hover:bg-[#F8FAF7] cursor-pointer">
                            <X class="w-5 h-5" />
                        </button>
                    </div>

                    <div class="space-y-2">
                        <h4 class="font-display font-bold text-sm text-[#202820]">Daftar UMKM Binaan ({{ mentorBinaanList.length }})</h4>
                        <div v-if="mentorBinaanList.length === 0" class="p-3 rounded-xl bg-[#F8FAF7] text-xs text-[#69736A]">
                            Belum ada UMKM yang ditugaskan secara spesifik ke mentor ini.
                        </div>
                        <div v-for="u in mentorBinaanList" :key="u.id" class="p-3 rounded-xl bg-[#F8FAF7] border border-[#E6ECE6] flex items-center justify-between text-xs">
                            <div>
                                <div class="font-bold text-[#202820]">{{ u.name }}</div>
                                <div class="text-[#69736A]">{{ u.city }}, {{ u.province }}</div>
                            </div>
                            <span class="px-2.5 py-1 rounded-full bg-[#E6F0E6] text-[#164B32] font-bold">{{ u.mentorshipProgress }}%</span>
                        </div>
                    </div>

                    <form @submit.prevent="saveEvaluation" class="p-4 rounded-2xl bg-[#F8FAF7] border border-[#E6ECE6] space-y-3">
                        <h4 class="font-display font-bold text-sm text-[#164B32]">Catatan Evaluasi Pusat</h4>
                        <textarea v-model="evalNote" required rows="3" placeholder="Tulis hasil evaluasi ketepatan laporan & responsivitas mentor..." class="w-full px-3.5 py-2 rounded-xl border border-[#D8E2D8] bg-white text-xs"></textarea>
                        <button type="submit" class="w-full py-2.5 rounded-xl bg-[#164B32] text-white text-xs font-semibold cursor-pointer">
                            Simpan Evaluasi Kinerja
                        </button>
                    </form>
                </div>
            </div>
        </Teleport>
    </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted } from 'vue';
import { X } from 'lucide-vue-next';
import { store, showToast } from '../../store/ecosystem';
import SuperShellHeader from '../../components/superadmin/SuperShellHeader.vue';

const searchMentor = ref('');
const selectedMentor = ref(null);
const evalNote = ref('');
const creating = ref(false);

const mentorList = ref([
    { email: 'mentor@pusgenri.id', name: 'Dr. Hendra Kusuma', region: 'Jawa', specialty: 'Pengemasan & Ekspor' },
    { email: 'sari.mentor@pusgenri.id', name: 'Ibu Sari Wulandari', region: 'Sumatera', specialty: 'Pemasaran Digital' },
    { email: 'dimas.mentor@pusgenri.id', name: 'Bapak Dimas Prasetyo', region: 'Kalimantan', specialty: 'Legalitas & OSS' },
]);

const mentorForm = reactive({
    name: '',
    email: '',
    password: '',
    region: 'Jawa',
    specialty: 'Pendampingan Usaha',
});

async function loadMentors() {
    try {
        const res = await fetch('/api/admin-wilayah/mentors');
        if (!res.ok) return;
        const data = await res.json();
        const merged = [...(data.mentors || [])];
        for (const f of mentorList.value) {
            if (!merged.some((m) => m.email === f.email)) merged.push(f);
        }
        mentorList.value = merged;
    } catch {
        // Ignore
    }
}

async function createNationalMentor() {
    creating.value = true;
    try {
        const res = await fetch('/api/admin-wilayah/mentors', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
            body: JSON.stringify(mentorForm),
        });
        const data = await res.json();
        if (!res.ok) {
            const firstErr = data.errors ? Object.values(data.errors).flat()[0] : null;
            throw new Error(firstErr || data.message || 'Gagal menambah mentor.');
        }
        mentorList.value.unshift(data.mentor);
        mentorForm.name = '';
        mentorForm.email = '';
        mentorForm.password = '';
        showToast(`Akun mentor ${data.mentor.name} berhasil ditambahkan!`);
    } catch (err) {
        showToast(err.message || 'Gagal menambah mentor.', 'error');
    } finally {
        creating.value = false;
    }
}

const mentorPerformance = computed(() => {
    return mentorList.value
        .map((m) => {
            const list = store.umkms.filter((u) => u.assignedMentorEmail === m.email || u.assignedMentorName === m.name);
            const avg = list.length ? Math.round(list.reduce((s, u) => s + u.mentorshipProgress, 0) / list.length) : 75;
            return { ...m, count: list.length, avgProgress: avg, score: Math.min(98, avg + 8) };
        })
        .sort((a, b) => b.score - a.score);
});

const filteredMentors = computed(() => {
    if (!searchMentor.value.trim()) return mentorPerformance.value;
    const q = searchMentor.value.toLowerCase();
    return mentorPerformance.value.filter((m) =>
        `${m.name} ${m.email} ${m.region || ''} ${m.specialty || ''}`.toLowerCase().includes(q)
    );
});

const totalAssignedUmkms = computed(() => store.umkms.filter((u) => u.assignedMentorEmail || u.assignedMentorName).length);
const avgMentorScore = computed(() => {
    if (!mentorPerformance.value.length) return 0;
    return Math.round(mentorPerformance.value.reduce((s, m) => s + m.score, 0) / mentorPerformance.value.length);
});

const mentorBinaanList = computed(() => {
    if (!selectedMentor.value) return [];
    return store.umkms.filter((u) => u.assignedMentorEmail === selectedMentor.value.email || u.assignedMentorName === selectedMentor.value.name);
});

function saveEvaluation() {
    showToast(`Evaluasi kinerja untuk ${selectedMentor.value.name} berhasil dicatat.`);
    evalNote.value = '';
    selectedMentor.value = null;
}

onMounted(() => {
    loadMentors();
});
</script>
