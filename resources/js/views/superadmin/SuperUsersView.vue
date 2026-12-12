<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">
        <SuperShellHeader title="User, Role & Audit Log" />

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-7 bg-white rounded-3xl border border-[#E6ECE6] p-5 sm:p-6 space-y-4">
                <div>
                    <h2 class="font-display font-bold text-lg text-[#202820]">Manajemen Pengguna, Kontak & Data Form ({{ filteredUsers.length }})</h2>
                    <p class="text-xs text-[#69736A]">Klik pengguna untuk melihat kontak lengkap dan jawaban formulir pendaftaran/verifikasi.</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <input
                        v-model="userSearch"
                        type="text"
                        placeholder="Cari nama, email, no. HP, atau usaha..."
                        class="flex-1 min-w-[200px] px-3.5 py-2 rounded-xl border border-[#D8E2D8] bg-[#F8FAF7] text-xs"
                    />
                    <select v-model="userRoleFilter" class="px-3.5 py-2 rounded-xl border border-[#D8E2D8] bg-[#F8FAF7] text-xs">
                        <option value="Semua">Semua Role</option>
                        <option value="public">UMKM / Public</option>
                        <option value="mentor">Mentor</option>
                        <option value="admin_wilayah">Admin Wilayah</option>
                        <option value="superadmin">Super Admin</option>
                        <option value="mitra">Mitra / Investor</option>
                        <option value="buyer">Pembeli</option>
                    </select>
                </div>
                <div class="space-y-2.5 max-h-[540px] overflow-y-auto pr-1">
                    <div
                        v-for="u in filteredUsers"
                        :key="u.id || u.email"
                        class="p-3.5 rounded-2xl bg-[#F8FAF7] border border-[#E6ECE6] flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs hover:border-[#164B32]/40 transition-colors"
                    >
                        <div class="space-y-0.5 min-w-0">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="font-bold text-[#202820] text-sm">{{ u.name }}</span>
                                <span class="px-2 py-0.5 rounded-full bg-[#E6F0E6] text-[#164B32] text-[10px] font-bold">{{ u.roleLabel }}</span>
                            </div>
                            <div class="text-[#69736A] truncate">{{ u.email }} • {{ u.phone || 'No. HP belum diisi' }}</div>
                            <div class="text-[#2D7A4A] font-medium truncate">
                                {{ u.umkm ? `UMKM: ${u.umkm.name} (${u.umkm.status})` : (u.title || u.region || '-') }}
                            </div>
                        </div>
                        <button
                            type="button"
                            @click="selectedUserDetail = u"
                            class="px-3.5 py-2 rounded-xl bg-[#164B32] hover:bg-[#103825] text-white font-semibold shrink-0 cursor-pointer"
                        >
                            Lihat Kontak & Form
                        </button>
                    </div>
                    <div v-if="filteredUsers.length === 0" class="text-xs text-[#69736A] py-4 text-center">
                        Tidak ada pengguna yang cocok dengan filter.
                    </div>
                </div>
            </div>

            <div class="lg:col-span-5 bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-3 h-fit">
                <h2 class="font-display font-bold text-lg text-[#202820]">Audit Log Aktivitas Penting</h2>
                <div v-for="log in auditLogs" :key="log.id" class="p-3 rounded-xl bg-[#F8FAF7] border border-[#E6ECE6] text-xs space-y-0.5">
                    <div class="font-bold text-[#164B32]">{{ log.action }}</div>
                    <div class="text-[#69736A]">Oleh: {{ log.actor }} • {{ log.time }}</div>
                </div>
            </div>
        </div>

        <!-- USER CONTACT & FORM DETAIL DRAWER -->
        <Teleport to="body">
            <div v-if="selectedUserDetail" class="fixed inset-0 z-50 flex justify-end">
                <div class="fixed inset-0 bg-black/45" @click="selectedUserDetail = null"></div>
                <div class="relative z-10 w-full max-w-xl bg-white h-full shadow-2xl p-6 overflow-y-auto space-y-5">
                    <div class="flex items-center justify-between pb-4 border-b border-[#E6ECE6]">
                        <div>
                            <span class="px-2.5 py-0.5 rounded-full bg-[#E6F0E6] text-[#164B32] text-[11px] font-bold">{{ selectedUserDetail.roleLabel }}</span>
                            <h3 class="font-display font-bold text-xl text-[#202820] mt-1">{{ selectedUserDetail.name }}</h3>
                        </div>
                        <button type="button" @click="selectedUserDetail = null" class="p-2 rounded-full hover:bg-[#F8FAF7] cursor-pointer">
                            <X class="w-5 h-5" />
                        </button>
                    </div>

                    <div class="p-4 rounded-2xl bg-[#F8FAF7] border border-[#E6ECE6] space-y-3 text-xs">
                        <h4 class="font-display font-bold text-sm text-[#202820]">Informasi Akun & Kontak Pengguna</h4>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <div class="text-[#69736A]">Email Akun</div>
                                <a :href="`mailto:${selectedUserDetail.email}`" class="font-bold text-[#164B32] hover:underline break-all">{{ selectedUserDetail.email }}</a>
                            </div>
                            <div>
                                <div class="text-[#69736A]">No. HP / WhatsApp</div>
                                <a
                                    v-if="selectedUserDetail.phone"
                                    :href="`https://wa.me/${String(selectedUserDetail.phone).replace(/[^0-9]/g, '')}`"
                                    target="_blank"
                                    class="font-bold text-[#2D7A4A] hover:underline"
                                >
                                    {{ selectedUserDetail.phone }} ↗
                                </a>
                                <div v-else class="font-semibold text-[#69736A]">Belum tersedia</div>
                            </div>
                            <div>
                                <div class="text-[#69736A]">Wilayah</div>
                                <div class="font-bold text-[#202820]">{{ selectedUserDetail.region || '-' }}</div>
                            </div>
                            <div>
                                <div class="text-[#69736A]">Terdaftar Sejak</div>
                                <div class="font-bold text-[#202820]">{{ selectedUserDetail.createdAt || '-' }}</div>
                            </div>
                            <div class="sm:col-span-2">
                                <div class="text-[#69736A]">Jabatan / Keterangan</div>
                                <div class="font-semibold text-[#202820]">{{ selectedUserDetail.title || '-' }}</div>
                            </div>
                        </div>
                    </div>

                    <div v-if="selectedUserDetail.umkm" class="space-y-4">
                        <img
                            v-if="selectedUserDetail.umkm.storePhoto"
                            :src="selectedUserDetail.umkm.storePhoto"
                            alt="Foto Toko UMKM"
                            class="w-full h-44 object-cover rounded-2xl border border-[#E6ECE6]"
                        />

                        <div class="p-4 rounded-2xl bg-[#F8FAF7] border border-[#E6ECE6] space-y-3 text-xs">
                            <div class="flex items-center justify-between gap-2">
                                <h4 class="font-display font-bold text-sm text-[#202820]">Data Formulir Pendaftaran & Verifikasi</h4>
                                <span class="px-2.5 py-0.5 rounded-full font-bold text-[10px]" :class="selectedUserDetail.umkm.status === 'Terverifikasi' ? 'bg-[#E6F0E6] text-[#164B32]' : 'bg-amber-100 text-amber-900'">
                                    {{ selectedUserDetail.umkm.status }}
                                </span>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <div class="text-[#69736A]">Nama Usaha</div>
                                    <div class="font-bold text-[#202820]">{{ selectedUserDetail.umkm.name }}</div>
                                </div>
                                <div>
                                    <div class="text-[#69736A]">Pemilik / Pengelola</div>
                                    <div class="font-bold text-[#202820]">{{ selectedUserDetail.umkm.owner }}</div>
                                </div>
                                <div>
                                    <div class="text-[#69736A]">Kabupaten/Kota & Provinsi</div>
                                    <div class="font-semibold text-[#202820]">{{ selectedUserDetail.umkm.city }}, {{ selectedUserDetail.umkm.province }}</div>
                                </div>
                                <div>
                                    <div class="text-[#69736A]">Kategori Produk</div>
                                    <div class="font-semibold text-[#202820]">{{ selectedUserDetail.umkm.category }}</div>
                                </div>
                                <div class="sm:col-span-2">
                                    <div class="text-[#69736A]">Alamat Lengkap Toko</div>
                                    <div class="font-semibold text-[#202820]">{{ selectedUserDetail.umkm.storeAddress }}</div>
                                    <div v-if="selectedUserDetail.umkm.latitude" class="text-[#2D7A4A] mt-0.5">
                                        GPS: {{ selectedUserDetail.umkm.latitude }}, {{ selectedUserDetail.umkm.longitude }}
                                    </div>
                                </div>
                                <div class="sm:col-span-2">
                                    <div class="text-[#69736A]">Tagline Usaha</div>
                                    <div class="font-semibold text-[#202820]">{{ selectedUserDetail.umkm.tagline || '-' }}</div>
                                </div>
                                <div class="sm:col-span-2">
                                    <div class="text-[#69736A]">Cerita Usaha</div>
                                    <div class="text-[#202820] leading-relaxed">{{ selectedUserDetail.umkm.story || '-' }}</div>
                                </div>
                            </div>

                            <div class="pt-3 border-t border-[#E6ECE6] space-y-2">
                                <div class="font-bold text-[#164B32]">Isian Formulir Kustom (Google Form PUSGENRI)</div>
                                <div v-if="selectedUserDetail.umkm.customFormAnswers && Object.keys(selectedUserDetail.umkm.customFormAnswers).length > 0" class="space-y-2">
                                    <div v-for="(ans, key) in selectedUserDetail.umkm.customFormAnswers" :key="key" class="p-3 rounded-xl bg-white border border-[#E6ECE6]">
                                        <div class="text-[#69736A] text-[11px]">{{ resolveFieldLabel(key) }}</div>
                                        <div class="font-semibold text-[#202820] mt-0.5">{{ ans || '-' }}</div>
                                    </div>
                                </div>
                                <div v-else class="text-[#69736A] italic">User belum mengisi pertanyaan formulir kustom tambahan.</div>
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-2.5">
                            <a :href="`/toko/${selectedUserDetail.umkm.id}`" target="_blank" class="flex-1 py-2.5 rounded-xl bg-[#164B32] text-white text-center text-xs font-semibold">
                                Buka Website UMKM ↗
                            </a>
                        </div>
                    </div>
                    <div v-else class="p-4 rounded-2xl bg-[#F8FAF7] border border-[#E6ECE6] text-xs text-[#69736A]">
                        Pengguna ini memiliki role <strong>{{ selectedUserDetail.roleLabel }}</strong> (bukan akun pelaku UMKM sehingga tidak memiliki formulir verifikasi toko).
                    </div>
                </div>
            </div>
        </Teleport>
    </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { X } from 'lucide-vue-next';
import { useSuperAdminData } from '../../composables/useSuperAdminData';
import SuperShellHeader from '../../components/superadmin/SuperShellHeader.vue';

const { systemUsers, loadSuperAdminData, resolveFieldLabel } = useSuperAdminData();

const userSearch = ref('');
const userRoleFilter = ref('Semua');
const selectedUserDetail = ref(null);

const auditLogs = [
    { id: 1, action: 'Verifikasi UMKM & Aktivasi Akun', actor: 'Ratna Dewi (Super Admin)', time: 'Hari ini, 14:15 WIB' },
    { id: 2, action: 'Penugasan Mentor Wilayah Jawa', actor: 'Bapak Arif Hidayat (Admin Wilayah)', time: 'Hari ini, 11:30 WIB' },
    { id: 3, action: 'Pembaruan Formulir Verifikasi Nasional', actor: 'Ratna Dewi (Super Admin)', time: 'Kemarin, 16:05 WIB' },
];

const filteredUsers = computed(() => {
    return systemUsers.value.filter((u) => {
        if (userRoleFilter.value !== 'Semua' && u.role !== userRoleFilter.value) return false;
        if (userSearch.value.trim()) {
            const q = userSearch.value.toLowerCase();
            const hay = `${u.name || ''} ${u.email || ''} ${u.phone || ''} ${u.title || ''} ${u.umkm?.name || ''}`.toLowerCase();
            if (!hay.includes(q)) return false;
        }
        return true;
    });
});

onMounted(() => {
    loadSuperAdminData();
});
</script>
