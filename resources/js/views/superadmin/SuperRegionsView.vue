<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">
        <SuperShellHeader title="Regional Performance & Perbandingan Wilayah" />

        <!-- Perbandingan Langsung 2 Wilayah -->
        <div class="bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="font-display font-bold text-xl text-[#202820]">Perbandingan Langsung Antarwilayah</h2>
                    <p class="text-xs text-[#69736A]">Pilih dua wilayah untuk membandingkan kinerja UMKM, verifikasi, produk, dan omzet.</p>
                </div>
                <div class="flex flex-wrap items-center gap-2 text-xs">
                    <select v-model="regionA" class="px-3.5 py-2 rounded-xl border border-[#D8E2D8] bg-[#F8FAF7] font-semibold">
                        <option v-for="r in regionalComparison" :key="r.region" :value="r.region">{{ r.region }}</option>
                    </select>
                    <span class="font-bold text-[#69736A]">VS</span>
                    <select v-model="regionB" class="px-3.5 py-2 rounded-xl border border-[#D8E2D8] bg-[#F8FAF7] font-semibold">
                        <option v-for="r in regionalComparison" :key="r.region" :value="r.region">{{ r.region }}</option>
                    </select>
                </div>
            </div>

            <div v-if="statA && statB" class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="p-5 rounded-2xl bg-[#EBF7EE] border border-[#CBE7D2] space-y-3">
                    <div class="flex items-center justify-between">
                        <h3 class="font-display font-bold text-lg text-[#164B32]">Wilayah {{ statA.region }}</h3>
                        <span class="px-2.5 py-0.5 rounded-full bg-white text-[#164B32] text-xs font-bold">{{ statA.count }} UMKM</span>
                    </div>
                    <div class="grid grid-cols-2 gap-3 text-xs">
                        <div class="p-3 rounded-xl bg-white"><div class="text-[#69736A]">Terverifikasi</div><div class="font-bold text-base text-[#202820]">{{ statA.verified }} ({{ statA.verifyPct }}%)</div></div>
                        <div class="p-3 rounded-xl bg-white"><div class="text-[#69736A]">Progres Rata-rata</div><div class="font-bold text-base text-[#164B32]">{{ statA.avgProgress }}%</div></div>
                        <div class="p-3 rounded-xl bg-white"><div class="text-[#69736A]">Produk Aktif</div><div class="font-bold text-base text-[#202820]">{{ statA.products }}</div></div>
                        <div class="p-3 rounded-xl bg-white"><div class="text-[#69736A]">Total Omzet</div><div class="font-bold text-base text-[#164B32]">{{ formatRupiah(statA.gmv) }}</div></div>
                    </div>
                </div>

                <div class="p-5 rounded-2xl bg-[#EBF4FC] border border-[#CBE0F5] space-y-3">
                    <div class="flex items-center justify-between">
                        <h3 class="font-display font-bold text-lg text-sky-950">Wilayah {{ statB.region }}</h3>
                        <span class="px-2.5 py-0.5 rounded-full bg-white text-sky-900 text-xs font-bold">{{ statB.count }} UMKM</span>
                    </div>
                    <div class="grid grid-cols-2 gap-3 text-xs">
                        <div class="p-3 rounded-xl bg-white"><div class="text-[#69736A]">Terverifikasi</div><div class="font-bold text-base text-[#202820]">{{ statB.verified }} ({{ statB.verifyPct }}%)</div></div>
                        <div class="p-3 rounded-xl bg-white"><div class="text-[#69736A]">Progres Rata-rata</div><div class="font-bold text-base text-sky-900">{{ statB.avgProgress }}%</div></div>
                        <div class="p-3 rounded-xl bg-white"><div class="text-[#69736A]">Produk Aktif</div><div class="font-bold text-base text-[#202820]">{{ statB.products }}</div></div>
                        <div class="p-3 rounded-xl bg-white"><div class="text-[#69736A]">Total Omzet</div><div class="font-bold text-base text-sky-900">{{ formatRupiah(statB.gmv) }}</div></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Ranking Seluruh Wilayah -->
        <div class="bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-6">
            <h2 class="font-display font-bold text-xl text-[#202820]">Peringkat Kinerja Seluruh Wilayah</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div v-for="(r, idx) in regionalComparison" :key="r.region" class="p-5 rounded-2xl bg-[#F8FAF7] border border-[#E6ECE6] space-y-2">
                    <div class="flex items-center justify-between">
                        <h3 class="font-display font-bold text-base text-[#202820]">#{{ idx + 1 }} {{ r.region }}</h3>
                        <span class="px-2.5 py-0.5 rounded-full bg-[#E6F0E6] text-[#164B32] text-xs font-bold">{{ r.count }} UMKM</span>
                    </div>
                    <div class="text-xs text-[#69736A]">
                        Terverifikasi: <strong>{{ r.verified }}</strong> ({{ r.verifyPct }}%) • Produk: <strong>{{ r.products }}</strong>
                    </div>
                    <div class="text-xs text-[#2D7A4A] font-semibold">Omzet: {{ formatRupiah(r.gmv) }} • Progres: {{ r.avgProgress }}%</div>
                    <div class="w-full h-2 rounded-full bg-[#E6ECE6] overflow-hidden">
                        <div class="h-full bg-[#164B32]" :style="{ width: r.avgProgress + '%' }"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { store, formatRupiah } from '../../store/ecosystem';
import SuperShellHeader from '../../components/superadmin/SuperShellHeader.vue';

const regionA = ref('Jawa');
const regionB = ref('Sumatera');

const regionalComparison = computed(() => {
    const groups = {};
    for (const u of store.umkms) {
        if (!groups[u.region]) groups[u.region] = { region: u.region, count: 0, verified: 0, progSum: 0, umkmIds: new Set() };
        groups[u.region].count++;
        groups[u.region].umkmIds.add(u.id);
        if (u.status === 'Terverifikasi') groups[u.region].verified++;
        groups[u.region].progSum += u.mentorshipProgress;
    }
    return Object.values(groups)
        .map((g) => {
            const products = store.products.filter((p) => g.umkmIds.has(p.umkmId)).length;
            const gmv = store.orders.filter((o) => g.umkmIds.has(o.umkmId)).reduce((s, o) => s + o.total, 0);
            return {
                region: g.region,
                count: g.count,
                verified: g.verified,
                verifyPct: Math.round((g.verified / Math.max(1, g.count)) * 100),
                avgProgress: Math.round(g.progSum / g.count),
                products,
                gmv,
            };
        })
        .sort((a, b) => b.count - a.count);
});

const statA = computed(() => regionalComparison.value.find((r) => r.region === regionA.value) || regionalComparison.value[0]);
const statB = computed(() => regionalComparison.value.find((r) => r.region === regionB.value) || regionalComparison.value[1] || regionalComparison.value[0]);
</script>
