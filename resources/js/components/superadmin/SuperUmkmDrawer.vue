<template>
    <Teleport to="body">
        <div v-if="selectedUmkm" class="fixed inset-0 z-50 flex justify-end">
            <div class="fixed inset-0 bg-black/45" @click="selectedUmkm = null"></div>
            <div class="relative z-10 w-full max-w-xl bg-white h-full shadow-2xl p-6 overflow-y-auto space-y-5">
                <div class="flex items-center justify-between pb-4 border-b border-[#E6ECE6]">
                    <div>
                        <span class="text-xs font-semibold text-[#2D7A4A]">{{ selectedUmkm.city }}, {{ selectedUmkm.province }}</span>
                        <h3 class="font-display font-bold text-xl text-[#202820]">{{ selectedUmkm.name }}</h3>
                    </div>
                    <button type="button" @click="selectedUmkm = null" class="p-2 rounded-full hover:bg-[#F8FAF7] cursor-pointer">
                        <X class="w-5 h-5" />
                    </button>
                </div>

                <img :src="selectedUmkm.storePhoto || selectedUmkm.bannerImage" alt="Foto Toko" class="w-full h-44 object-cover rounded-2xl border border-[#E6ECE6]" />

                <div class="grid grid-cols-2 gap-3 text-xs">
                    <div class="p-3 rounded-xl bg-[#F8FAF7]">
                        <div class="text-[#69736A]">Pengelola & Kontak</div>
                        <div class="font-bold text-[#202820]">{{ selectedUmkm.owner }}</div>
                        <div class="text-[#2D7A4A]">{{ selectedUmkm.phone }}</div>
                        <div v-if="selectedUmkmUserEmail" class="text-[#69736A] mt-0.5 truncate">{{ selectedUmkmUserEmail }}</div>
                    </div>
                    <div class="p-3 rounded-xl bg-[#F8FAF7]">
                        <div class="text-[#69736A]">Mentor & Tahap</div>
                        <div class="font-bold text-[#164B32]">{{ selectedUmkm.assignedMentorName || 'Belum ditugaskan' }}</div>
                        <div>{{ selectedUmkm.mentorshipStage }} ({{ selectedUmkm.mentorshipProgress }}%)</div>
                    </div>
                    <div class="col-span-2 p-3 rounded-xl bg-[#F8FAF7]">
                        <div class="text-[#69736A]">Alamat & GPS Toko</div>
                        <div class="font-bold text-[#202820]">{{ selectedUmkm.storeAddress }}</div>
                        <div class="text-[#2D7A4A]">{{ selectedUmkm.latitude }}, {{ selectedUmkm.longitude }}</div>
                    </div>
                </div>

                <div class="p-4 rounded-2xl bg-[#F8FAF7] border border-[#E6ECE6] space-y-2.5 text-xs">
                    <h4 class="font-display font-bold text-sm text-[#202820]">Data Formulir Pendaftaran & Verifikasi</h4>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                        <div><span class="text-[#69736A]">Tagline:</span> <span class="font-semibold text-[#202820]">{{ selectedUmkm.tagline || '-' }}</span></div>
                        <div><span class="text-[#69736A]">Kategori:</span> <span class="font-semibold text-[#202820]">{{ selectedUmkm.category || '-' }}</span></div>
                    </div>
                    <div>
                        <div class="text-[#69736A]">Cerita / Deskripsi Usaha:</div>
                        <div class="text-[#202820] mt-0.5 leading-relaxed">{{ selectedUmkm.story || '-' }}</div>
                    </div>
                    <div v-if="selectedUmkm.customFormAnswers && Object.keys(selectedUmkm.customFormAnswers).length > 0" class="pt-2 border-t border-[#E6ECE6] space-y-1.5">
                        <div class="font-semibold text-[#164B32]">Jawaban Pertanyaan Kustom PUSGENRI:</div>
                        <div v-for="(ans, key) in selectedUmkm.customFormAnswers" :key="key" class="p-2.5 rounded-xl bg-white border border-[#E6ECE6]">
                            <div class="text-[#69736A] text-[11px]">{{ resolveFieldLabel(key) }}</div>
                            <div class="font-semibold text-[#202820] mt-0.5">{{ ans || '-' }}</div>
                        </div>
                    </div>
                    <div v-else class="text-[#69736A] italic">Belum ada jawaban formulir kustom tambahan.</div>
                </div>

                <div>
                    <h4 class="font-display font-bold text-sm mb-2">Produk & Stok Terkini ({{ selectedUmkmProducts.length }})</h4>
                    <div v-if="selectedUmkmProducts.length === 0" class="text-xs text-[#69736A]">Belum ada produk diunggah.</div>
                    <div class="space-y-2">
                        <div v-for="p in selectedUmkmProducts" :key="p.id" class="p-3 rounded-xl border border-[#E6ECE6] flex items-center justify-between text-xs">
                            <div>
                                <div class="font-semibold text-[#202820]">{{ p.name }}</div>
                                <div class="text-[#69736A]">{{ formatRupiah(p.price) }} • Terjual {{ p.sold }}</div>
                            </div>
                            <span class="px-2.5 py-1 rounded-full font-bold" :class="p.stock <= 5 ? 'bg-amber-100 text-amber-900' : 'bg-[#E6F0E6] text-[#164B32]'">
                                Stok: {{ p.stock }}
                            </span>
                        </div>
                    </div>
                </div>

                <div>
                    <h4 class="font-display font-bold text-sm mb-2">Riwayat Transaksi ({{ selectedUmkmOrders.length }})</h4>
                    <div v-if="selectedUmkmOrders.length === 0" class="text-xs text-[#69736A]">Belum ada transaksi tercatat.</div>
                    <div class="space-y-2">
                        <div v-for="o in selectedUmkmOrders" :key="o.id" class="p-3 rounded-xl bg-[#F8FAF7] border border-[#E6ECE6] flex items-center justify-between text-xs">
                            <div>
                                <div class="font-bold text-[#202820]">{{ o.id }} • {{ o.buyerName }}</div>
                                <div class="text-[#69736A]">{{ o.createdAt }} • {{ o.status }}</div>
                            </div>
                            <span class="font-bold text-[#164B32]">{{ formatRupiah(o.total) }}</span>
                        </div>
                    </div>
                </div>

                <div class="pt-3 flex flex-wrap gap-2.5">
                    <button
                        v-if="selectedUmkm.verificationStatus !== 'verified'"
                        type="button"
                        @click="verifyUmkm(selectedUmkm)"
                        class="flex-1 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-center text-xs font-semibold cursor-pointer"
                    >
                        Setujui & Verifikasi UMKM
                    </button>
                    <a :href="`/toko/${selectedUmkm.id}`" target="_blank" class="flex-1 py-2.5 rounded-xl bg-[#164B32] text-white text-center text-xs font-semibold">
                        Buka Website UMKM ↗
                    </a>
                </div>
            </div>
        </div>
    </Teleport>
</template>

<script setup>
import { computed } from 'vue';
import { X } from 'lucide-vue-next';
import { store, formatRupiah } from '../../store/ecosystem';
import { useSuperAdminData } from '../../composables/useSuperAdminData';

const { selectedUmkm, systemUsers, resolveFieldLabel, verifyUmkm } = useSuperAdminData();

const selectedUmkmProducts = computed(() => (selectedUmkm.value ? store.products.filter((p) => p.umkmId === selectedUmkm.value.id) : []));
const selectedUmkmOrders = computed(() => (selectedUmkm.value ? store.orders.filter((o) => o.umkmId === selectedUmkm.value.id) : []));
const selectedUmkmUserEmail = computed(() => {
    if (!selectedUmkm.value) return null;
    const match = systemUsers.value.find((u) => u.umkmId === selectedUmkm.value.id || u.umkm?.id === selectedUmkm.value.id);
    return match?.email || null;
});
</script>
