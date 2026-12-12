<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">
        <!-- National Command Center Header -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <span class="px-3 py-1 rounded-full bg-[#E6F0E6] text-[#164B32] text-xs font-bold">
                    PUSGENRI COMMAND CENTER • ONE COMMAND • ONE DATA • ONE ANALYTIC SYSTEM
                </span>
                <h1 class="font-display font-bold text-2xl sm:text-3xl text-[#202820] mt-2">
                    {{ currentSectionTitle }}
                </h1>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <select v-model="periodFilter" class="px-3.5 py-2.5 rounded-xl bg-white border border-[#D8E2D8] text-xs font-semibold">
                    <option value="Harian">Periode: Harian</option>
                    <option value="Mingguan">Periode: Mingguan</option>
                    <option value="Bulanan">Periode: Bulanan</option>
                    <option value="Triwulanan">Periode: Triwulanan</option>
                    <option value="Tahunan">Periode: Tahunan</option>
                </select>
                <router-link
                    to="/peta"
                    class="px-4 py-2.5 rounded-xl border border-[#D8E2D8] bg-white hover:bg-[#E6F0E6] text-[#164B32] text-xs font-semibold"
                >
                    Peta Geospasial Besar
                </router-link>
                <button
                    type="button"
                    @click="exportNationalCsv"
                    class="px-4 py-2.5 rounded-xl bg-[#164B32] hover:bg-[#2D7A4A] text-white text-xs font-semibold cursor-pointer"
                >
                    Ekspor Laporan Nasional (CSV)
                </button>
            </div>
        </div>

        <!-- TAB 1: NATIONAL OVERVIEW -->
        <div v-if="activeTab === 'overview'" class="space-y-6">
            <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
                <div class="bg-[#EBF7EE] rounded-2xl border border-[#CBE7D2] p-4">
                    <div class="text-xs font-semibold text-[#164B32]">Total UMKM Nasional</div>
                    <div class="font-display font-extrabold text-3xl text-[#164B32] mt-1">{{ store.umkms.length }}</div>
                    <div class="text-xs text-[#2D7A4A] mt-1">{{ provinceCount }} provinsi terjangkau</div>
                </div>
                <div class="bg-[#EBF4FC] rounded-2xl border border-[#CBE0F5] p-4">
                    <div class="text-xs font-semibold text-sky-900">UMKM Aktif & Terverifikasi</div>
                    <div class="font-display font-extrabold text-3xl text-sky-950 mt-1">{{ verifiedCount }}</div>
                    <div class="text-xs text-sky-800 mt-1">{{ Math.round((verifiedCount / Math.max(1, store.umkms.length)) * 100) }}% dari total binaan</div>
                </div>
                <div class="bg-[#F4EEFB] rounded-2xl border border-[#E0D1F5] p-4">
                    <div class="text-xs font-semibold text-purple-900">Total Produk & Kategori</div>
                    <div class="font-display font-extrabold text-3xl text-purple-950 mt-1">{{ store.products.length }}</div>
                    <div class="text-xs text-purple-800 mt-1">{{ lowStockCount }} stok menipis</div>
                </div>
                <div class="bg-[#FEF5E7] rounded-2xl border border-[#F9DFB8] p-4">
                    <div class="text-xs font-semibold text-amber-900">Butuh Intervensi</div>
                    <div class="font-display font-extrabold text-3xl text-amber-950 mt-1">{{ pendingCount }}</div>
                    <div class="text-xs text-amber-800 mt-1">Antrean verifikasi / dampingan</div>
                </div>
                <div class="col-span-2 lg:col-span-1 bg-[#FBEAE9] rounded-2xl border border-[#F5D2D0] p-4">
                    <div class="text-xs font-semibold text-rose-900">Total Omzet ({{ periodFilter }})</div>
                    <div class="font-display font-extrabold text-2xl text-rose-950 mt-1">{{ formatRupiah(nationalGmv) }}</div>
                    <div class="text-xs text-rose-800 mt-1">Data simulasi nasional</div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <div class="lg:col-span-7">
                    <IndonesiaMap
                        :umkms="store.umkms"
                        @open-explorer="(prov) => $router.push(prov ? { path: '/peta', query: { provinsi: prov } } : '/peta')"
                        @open-umkm="(u) => (selectedUmkm = u)"
                    />
                </div>
                <div class="lg:col-span-5 bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-4">
                    <h2 class="font-display font-bold text-lg text-[#202820]">National Growth Trend ({{ periodFilter }})</h2>
                    <div class="h-44 flex items-end gap-3 pt-2">
                        <div v-for="b in nationalTrend" :key="b.label" class="flex-1 flex flex-col items-center gap-1.5">
                            <span class="text-[10px] font-bold text-[#164B32]">{{ b.val }}</span>
                            <div class="w-full rounded-t-xl bg-gradient-to-t from-[#164B32] to-[#3B945E]" :style="{ height: b.pct + '%' }"></div>
                            <span class="text-[11px] text-[#69736A]">{{ b.label }}</span>
                        </div>
                    </div>
                    <div class="pt-3 border-t border-[#F0F4F0] text-xs text-[#69736A]">
                        Seluruh angka dan grafik merupakan data simulasi terhubung dari MySQL ekosistem PUSGENRI.
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 2: ANALISIS PERTUMBUHAN UMKM -->
        <div v-if="activeTab === 'intelligence'" class="space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-3">
                    <div class="flex items-center justify-between">
                        <h2 class="font-display font-bold text-lg text-[#164B32]">Top Growing UMKM (Pertumbuhan Terbaik)</h2>
                        <span class="text-xs font-bold text-[#2D7A4A]">Skor Kesehatan ≥ 85%</span>
                    </div>
                    <div v-for="u in topGrowingUmkms" :key="u.id" class="p-3.5 rounded-2xl bg-[#EBF7EE] border border-[#CBE7D2] flex items-center justify-between gap-3">
                        <div>
                            <div class="font-bold text-sm text-[#202820]">{{ u.name }}</div>
                            <div class="text-xs text-[#69736A]">{{ u.city }}, {{ u.province }} • {{ u.mentorshipStage }}</div>
                        </div>
                        <button type="button" @click="selectedUmkm = u" class="px-3 py-1.5 rounded-xl bg-[#164B32] text-white text-xs font-bold cursor-pointer">
                            Skor {{ u.mentorshipProgress }}%
                        </button>
                    </div>
                </div>

                <div class="bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-3">
                    <div class="flex items-center justify-between">
                        <h2 class="font-display font-bold text-lg text-rose-800">UMKM Perlu Intervensi / Penurunan</h2>
                        <span class="text-xs font-bold text-rose-700">Skor &lt; 65% atau Stok Kritis</span>
                    </div>
                    <div v-for="u in attentionList.slice(0, 5)" :key="u.umkm.id" class="p-3.5 rounded-2xl bg-[#FBEAE9] border border-[#F5D2D0] flex items-center justify-between gap-3">
                        <div>
                            <div class="font-bold text-sm text-[#202820]">{{ u.umkm.name }}</div>
                            <div class="text-xs text-rose-900">{{ u.reason }} • {{ u.umkm.province }}</div>
                        </div>
                        <button type="button" @click="selectedUmkm = u.umkm" class="px-3 py-1.5 rounded-xl bg-white border border-rose-300 text-rose-900 text-xs font-bold cursor-pointer">
                            Tinjau
                        </button>
                    </div>
                </div>
            </div>

            <!-- Product Intelligence -->
            <div class="bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-4">
                <h2 class="font-display font-bold text-lg text-[#202820]">Analisis Produk Terlaris Nasional</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div v-for="p in topProducts" :key="p.id" class="p-4 rounded-2xl bg-[#F8FAF7] border border-[#E6ECE6] flex items-center gap-3">
                        <img :src="p.image" :alt="p.name" class="w-14 h-14 rounded-xl object-cover shrink-0" />
                        <div class="min-w-0">
                            <div class="font-bold text-xs text-[#202820] truncate">{{ p.name }}</div>
                            <div class="text-xs text-[#164B32] font-bold mt-0.5">Terjual {{ p.sold }}</div>
                            <div class="text-[11px] text-[#69736A]">Stok: {{ p.stock }} unit</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 3: ANALISIS STRATEGIS & REKOMENDASI KEBIJAKAN -->
        <div v-if="activeTab === 'ai'" class="space-y-6">
            <div class="bg-gradient-to-r from-[#123D29] to-[#1F5E40] text-white rounded-3xl p-6 sm:p-8 space-y-4 shadow-md">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="px-3 py-1 rounded-full bg-white/15 text-xs font-bold">PUSGENRI ANALYTIC SYSTEM • REKOMENDASI KEBIJAKAN</span>
                    <span class="text-xs text-emerald-200">Cakupan Data: {{ store.umkms.length }} UMKM • {{ periodFilter }}</span>
                </div>
                <h2 class="font-display font-extrabold text-2xl">Temuan Utama: Konsentrasi Stok Kritis & Ketimpangan Kesiapan Digital</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 pt-2 text-xs">
                    <div class="p-4 rounded-2xl bg-white/10 border border-white/15 space-y-1">
                        <div class="font-bold text-emerald-200 uppercase">1. What Happened (Fakta Data)</div>
                        <p class="leading-relaxed">Terdapat {{ lowStockCount }} produk unggulan dengan stok ≤ 5 unit dan {{ pendingCount }} UMKM berstatus menunggu verifikasi / butuh pendampingan.</p>
                    </div>
                    <div class="p-4 rounded-2xl bg-white/10 border border-white/15 space-y-1">
                        <div class="font-bold text-emerald-200 uppercase">2. Why It Happened (Indikasi)</div>
                        <p class="leading-relaxed">Sebagian UMKM di luar Jawa belum rutin memperbarui stok mingguan dan belum menjadwalkan sesi pendampingan kemasan/digitalisasi.</p>
                    </div>
                    <div class="p-4 rounded-2xl bg-white/10 border border-white/15 space-y-1">
                        <div class="font-bold text-emerald-200 uppercase">3. Who Is Affected</div>
                        <p class="leading-relaxed">Terutama UMKM kategori kriya & hasil hutan di wilayah Sulawesi dan sebagian Kalimantan yang memiliki progres pembinaan &lt; 65%.</p>
                    </div>
                    <div class="p-4 rounded-2xl bg-white/10 border border-white/15 space-y-1 md:col-span-2">
                        <div class="font-bold text-[#D5A85A] uppercase">4. What Should Be Done (Rekomendasi Tindakan)</div>
                        <p class="leading-relaxed">Instruksikan Admin Wilayah menugaskan mentor prioritas ke {{ pendingCount }} UMKM tersebut, selenggarakan pelatihan manajemen stok, dan aktifkan pengingat pembaruan stok berkala.</p>
                    </div>
                    <div class="p-4 rounded-2xl bg-white/10 border border-white/15 space-y-1">
                        <div class="font-bold text-[#D5A85A] uppercase">5. Expected Result</div>
                        <p class="leading-relaxed">Pemenuhan pesanan marketplace meningkat dan seluruh wilayah mencapai rasio verifikasi &gt; 90% pada periode berikutnya.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 4: ACTION CENTER (PUSAT TINDAKAN NASIONAL) -->
        <div v-if="activeTab === 'actions'" class="bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-4">
            <div>
                <h2 class="font-display font-bold text-xl text-[#202820]">Action Center — Pusat Keputusan & Tindak Lanjut</h2>
                <p class="text-sm text-[#69736A]">Daftar temuan nasional yang membutuhkan keputusan PIC, prioritas, dan tenggat penyelesaian.</p>
            </div>
            <div class="space-y-3">
                <div v-for="act in nationalActions" :key="act.id" class="p-4 rounded-2xl border border-[#E6ECE6] bg-[#F8FAF7] flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold" :class="act.priority === 'Tinggi' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-900'">
                                Prioritas {{ act.priority }}
                            </span>
                            <span class="text-xs font-semibold text-[#69736A]">{{ act.finding }}</span>
                        </div>
                        <div class="font-display font-bold text-sm text-[#202820]">Tindakan: {{ act.action }}</div>
                        <div class="text-xs text-[#2D7A4A]">PIC: {{ act.pic }} • Tenggat: {{ act.deadline }}</div>
                    </div>
                    <button
                        type="button"
                        @click="act.done = !act.done; showToast(act.done ? 'Keputusan ditandai selesai.' : 'Dikembalikan ke antrean.')"
                        class="px-4 py-2 rounded-xl text-xs font-bold shrink-0 cursor-pointer"
                        :class="act.done ? 'bg-[#164B32] text-white' : 'bg-white border border-[#D8E2D8] text-[#202820]'"
                    >
                        {{ act.done ? 'Selesai ✓' : 'Eksekusi Tindakan' }}
                    </button>
                </div>
            </div>
        </div>

        <!-- TAB 5: NATIONAL UMKM REGISTRY -->
        <div v-if="activeTab === 'monitoring'" class="bg-white rounded-3xl border border-[#E6ECE6] p-5 sm:p-6 space-y-4">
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

        <!-- TAB 6: REGIONAL COMPARISON -->
        <div v-if="activeTab === 'regions'" class="bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-6">
            <h2 class="font-display font-bold text-xl text-[#202820]">Regional Performance & Perbandingan Wilayah</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div v-for="r in regionalComparison" :key="r.region" class="p-5 rounded-2xl bg-[#F8FAF7] border border-[#E6ECE6] space-y-2">
                    <div class="flex items-center justify-between">
                        <h3 class="font-display font-bold text-base text-[#202820]">{{ r.region }}</h3>
                        <span class="px-2.5 py-0.5 rounded-full bg-[#E6F0E6] text-[#164B32] text-xs font-bold">{{ r.count }} UMKM</span>
                    </div>
                    <div class="text-xs text-[#69736A]">Terverifikasi: <strong>{{ r.verified }}</strong> • Rata-rata Progres: <strong class="text-[#164B32]">{{ r.avgProgress }}%</strong></div>
                    <div class="w-full h-2 rounded-full bg-[#E6ECE6] overflow-hidden">
                        <div class="h-full bg-[#164B32]" :style="{ width: r.avgProgress + '%' }"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 7: MENTOR PERFORMANCE -->
        <div v-if="activeTab === 'mentors'" class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div v-for="(m, idx) in mentorPerformance" :key="m.name" class="bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-3">
                <div class="flex items-center justify-between">
                    <span class="px-2.5 py-0.5 rounded-full bg-[#FEF5E7] text-amber-900 text-xs font-bold">Peringkat #{{ idx + 1 }}</span>
                    <span class="text-xs font-bold text-[#164B32]">Skor Kinerja {{ m.score }}%</span>
                </div>
                <h3 class="font-display font-bold text-lg text-[#202820]">{{ m.name }}</h3>
                <div class="text-xs text-[#69736A]">UMKM Didampingi: <strong>{{ m.count }}</strong> • Rata-rata Progres Binaan: <strong>{{ m.avgProgress }}%</strong></div>
            </div>
        </div>

        <!-- TAB 8: NATIONAL PROGRAMS -->
        <div v-if="activeTab === 'programs'" class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div v-for="prog in nationalPrograms" :key="prog.name" class="bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-3">
                <div class="flex items-center justify-between">
                    <span class="px-2.5 py-0.5 rounded-full bg-[#E6F0E6] text-[#164B32] text-xs font-bold">{{ prog.status }}</span>
                    <span class="text-xs text-[#69736A]">{{ prog.timeline }}</span>
                </div>
                <h3 class="font-display font-bold text-lg text-[#202820]">{{ prog.name }}</h3>
                <p class="text-xs text-[#69736A]">Sasaran: {{ prog.target }} • PIC: {{ prog.pic }}</p>
            </div>
        </div>

        <!-- TAB 9: COMMERCE & DIGITAL PRESENCE MONITORING -->
        <div v-if="activeTab === 'commerce'" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-[#EBF7EE] rounded-2xl border border-[#CBE7D2] p-5">
                <div class="text-xs font-semibold text-[#164B32]">Website UMKM Aktif</div>
                <div class="font-display font-extrabold text-3xl text-[#164B32] mt-1">{{ verifiedCount }}</div>
            </div>
            <div class="bg-[#EBF4FC] rounded-2xl border border-[#CBE0F5] p-5">
                <div class="text-xs font-semibold text-sky-900">Produk Dipublikasikan</div>
                <div class="font-display font-extrabold text-3xl text-sky-950 mt-1">{{ store.products.length }}</div>
            </div>
            <div class="bg-[#FEF5E7] rounded-2xl border border-[#F9DFB8] p-5">
                <div class="text-xs font-semibold text-amber-900">Transaksi Marketplace</div>
                <div class="font-display font-extrabold text-3xl text-amber-950 mt-1">{{ store.orders.length }}</div>
            </div>
            <div class="bg-[#F4EEFB] rounded-2xl border border-[#E0D1F5] p-5">
                <div class="text-xs font-semibold text-purple-900">Kustomisasi Tema Aktif</div>
                <div class="font-display font-extrabold text-3xl text-purple-950 mt-1">100%</div>
            </div>
        </div>

        <!-- TAB 10: USER, ROLE & AUDIT LOG -->
        <div v-if="activeTab === 'users'" class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-7 bg-white rounded-3xl border border-[#E6ECE6] p-5 sm:p-6 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="font-display font-bold text-lg text-[#202820]">Manajemen Pengguna, Kontak & Data Form ({{ filteredUsers.length }})</h2>
                        <p class="text-xs text-[#69736A]">Klik pengguna untuk melihat kontak lengkap dan jawaban formulir pendaftaran/verifikasi.</p>
                    </div>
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

            <div class="lg:col-span-5 bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-3">
                <h2 class="font-display font-bold text-lg text-[#202820]">Audit Log Aktivitas Penting</h2>
                <div v-for="log in auditLogs" :key="log.id" class="p-3 rounded-xl bg-[#F8FAF7] border border-[#E6ECE6] text-xs space-y-0.5">
                    <div class="font-bold text-[#164B32]">{{ log.action }}</div>
                    <div class="text-[#69736A]">Oleh: {{ log.actor }} • {{ log.time }}</div>
                </div>
            </div>
        </div>

        <!-- TAB 11: CUSTOM GOOGLE FORM BUILDER -->
        <div v-if="activeTab === 'form'" class="bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-5">
            <div>
                <h2 class="font-display font-bold text-xl text-[#202820]">Kustomisasi Formulir Verifikasi UMKM (Ala Google Form)</h2>
                <p class="text-sm text-[#69736A] mt-0.5">Pertanyaan di bawah ini wajib diisi oleh setiap UMKM baru sebelum akunnya dapat diaktifkan.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <div class="lg:col-span-7 space-y-2.5">
                    <div v-for="(f, idx) in formFields" :key="f.id" class="p-4 rounded-2xl bg-[#F8FAF7] border border-[#E6ECE6] flex items-center justify-between gap-3">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-bold text-[#164B32]">#{{ idx + 1 }}</span>
                                <span class="font-semibold text-sm text-[#202820]">{{ f.label }}</span>
                                <span v-if="f.required" class="px-2 py-0.5 rounded-full bg-rose-100 text-rose-800 text-[10px] font-bold">Wajib</span>
                            </div>
                            <div class="text-xs text-[#69736A] mt-0.5">Tipe isian: {{ f.type }}</div>
                        </div>
                        <button type="button" @click="removeField(f.id)" class="px-3 py-1.5 rounded-xl border border-rose-200 bg-rose-50 text-rose-700 text-xs font-semibold cursor-pointer">
                            Hapus
                        </button>
                    </div>
                </div>

                <form @submit.prevent="addField" class="lg:col-span-5 p-5 rounded-2xl bg-[#EBF7EE] border border-[#CBE7D2] space-y-3 h-fit">
                    <h3 class="font-display font-bold text-base text-[#164B32]">Tambah Pertanyaan Baru</h3>
                    <div>
                        <label class="block text-xs font-semibold text-[#202820] mb-1">Label Pertanyaan</label>
                        <input v-model="newField.label" required type="text" placeholder="Contoh: Nomor NPWP / NIB (Jika Ada)" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] bg-white text-sm" />
                    </div>
                    <div class="grid grid-cols-2 gap-2.5">
                        <div>
                            <label class="block text-xs font-semibold text-[#202820] mb-1">Tipe Jawaban</label>
                            <select v-model="newField.type" class="w-full px-3 py-2.5 rounded-xl border border-[#D8E2D8] bg-white text-sm">
                                <option value="text">Teks Singkat</option>
                                <option value="textarea">Paragraf</option>
                                <option value="select">Pilihan Dropdown</option>
                            </select>
                        </div>
                        <div class="flex items-end pb-2">
                            <label class="flex items-center gap-2 text-xs font-semibold text-[#202820] cursor-pointer">
                                <input type="checkbox" v-model="newField.required" class="accent-[#164B32]" />
                                <span>Wajib diisi</span>
                            </label>
                        </div>
                    </div>
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-[#164B32] text-white text-xs font-semibold cursor-pointer">
                        + Tambahkan ke Formulir
                    </button>
                </form>
            </div>
        </div>

        <!-- COMPREHENSIVE UMKM MONITORING DETAIL DRAWER -->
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
import { ref, reactive, computed, onMounted } from 'vue';
import { useRoute } from 'vue-router';
import { X } from 'lucide-vue-next';
import { store, DEMO_USERS, formatRupiah, showToast, loadEcosystem } from '../../store/ecosystem';
import IndonesiaMap from '../../components/IndonesiaMap.vue';

const route = useRoute();
const activeTab = computed(() => String(route.query.tab || 'overview'));
const periodFilter = ref('Bulanan');
const searchQuery = ref('');
const regionFilter = ref('Semua');
const statusFilter = ref('Semua');
const showLimit = ref(15);
const selectedUmkm = ref(null);
const formFields = ref([]);
const fieldLabels = ref({});
const systemUsers = ref(DEMO_USERS);
const userSearch = ref('');
const userRoleFilter = ref('Semua');
const selectedUserDetail = ref(null);
const newField = reactive({ label: '', type: 'text', required: true });

const sectionTitles = {
    overview: 'National Overview & Geospasial',
    intelligence: 'Analisis Pertumbuhan UMKM',
    ai: 'Analisis Strategis & Rekomendasi Kebijakan',
    actions: 'Action Center — Pusat Tindakan Nasional',
    monitoring: 'National UMKM Registry & Verifikasi',
    regions: 'Regional Performance Management',
    mentors: 'Mentor Performance & Evaluation',
    programs: 'National Program Management',
    commerce: 'Commerce & Digital Presence Monitoring',
    users: 'User, Role & Audit Log',
    form: 'Dynamic Form Builder (Verifikasi)',
};
const currentSectionTitle = computed(() => sectionTitles[activeTab.value] || 'National Command Center');

onMounted(async () => {
    try {
        const [fRes, uRes] = await Promise.all([fetch('/api/verification/fields'), fetch('/api/superadmin/users')]);
        if (fRes.ok) formFields.value = (await fRes.json()).fields || [];
        if (uRes.ok) {
            const uData = await uRes.json();
            if (uData.users?.length) systemUsers.value = uData.users;
            if (uData.fieldLabels) fieldLabels.value = uData.fieldLabels;
        }
    } catch {
        // Ignore
    }
});

const provinceCount = computed(() => new Set(store.umkms.map((u) => u.province)).size);
const verifiedCount = computed(() => store.umkms.filter((u) => u.status === 'Terverifikasi').length);
const pendingCount = computed(() => store.umkms.length - verifiedCount.value);
const lowStockCount = computed(() => store.products.filter((p) => p.stock <= 5).length);
const nationalGmv = computed(() => store.orders.reduce((s, o) => s + o.total, 0));

const nationalTrend = [
    { label: 'Jul', val: '42jt', pct: 38 },
    { label: 'Agu', val: '58jt', pct: 50 },
    { label: 'Sep', val: '74jt', pct: 64 },
    { label: 'Okt', val: '91jt', pct: 76 },
    { label: 'Nov', val: '112jt', pct: 89 },
    { label: 'Des', val: '136jt', pct: 100 },
];

const topGrowingUmkms = computed(() =>
    [...store.umkms].sort((a, b) => b.mentorshipProgress - a.mentorshipProgress).slice(0, 5)
);
const topProducts = computed(() => [...store.products].sort((a, b) => b.sold - a.sold).slice(0, 4));

const regionalComparison = computed(() => {
    const groups = {};
    for (const u of store.umkms) {
        if (!groups[u.region]) groups[u.region] = { region: u.region, count: 0, verified: 0, progSum: 0 };
        groups[u.region].count++;
        if (u.status === 'Terverifikasi') groups[u.region].verified++;
        groups[u.region].progSum += u.mentorshipProgress;
    }
    return Object.values(groups)
        .map((g) => ({ ...g, avgProgress: Math.round(g.progSum / g.count) }))
        .sort((a, b) => b.count - a.count);
});

const mentorPerformance = computed(() => {
    const names = ['Dr. Hendra Kusuma', 'Ibu Sari Wulandari', 'Bapak Dimas Prasetyo'];
    return names
        .map((name) => {
            const list = store.umkms.filter((u) => u.assignedMentorName === name);
            const avg = list.length ? Math.round(list.reduce((s, u) => s + u.mentorshipProgress, 0) / list.length) : 75;
            return { name, count: list.length, avgProgress: avg, score: Math.min(98, avg + 8) };
        })
        .sort((a, b) => b.score - a.score);
});

const nationalPrograms = [
    { name: 'Program Digitalisasi & Website Mandiri UMKM', status: 'Berjalan', timeline: 'Q4 2026', target: '250+ UMKM', pic: 'Direktorat Bina Usaha' },
    { name: 'Program Sertifikasi PIRT & Halal Gratis', status: 'Berjalan', timeline: 'Q1 2027', target: '150 UMKM Pangan', pic: 'Tim Legalitas Pusat' },
    { name: 'Program Akselerasi Ekspor Hasil Hutan', status: 'Persiapan', timeline: 'Q1 2027', target: '50 UMKM Unggulan', pic: 'Pokja Ekspor' },
    { name: 'Program Kemitraan & Akses Pembiayaan', status: 'Berjalan', timeline: 'Q4 2026', target: '100 UMKM Siap Modal', pic: 'Pokja Investasi' },
];

const nationalActions = ref([
    { id: 'a1', priority: 'Tinggi', finding: 'UMKM menunggu verifikasi / butuh pendampingan aktif', action: 'Distribusikan antrean verifikasi ke Admin Wilayah terkait', pic: 'Koordinator Verifikasi', deadline: '20 Des 2026', done: false },
    { id: 'a2', priority: 'Tinggi', finding: 'Stok produk unggulan menipis (< 5 unit)', action: 'Kirim notifikasi ke pelaku UMKM & tugaskan pendampingan stok', pic: 'Tim Commerce & Stok', deadline: '22 Des 2026', done: false },
    { id: 'a3', priority: 'Sedang', finding: 'Sebagian UMKM luar Jawa memerlukan pelatihan digitalisasi', action: 'Jadwalkan webinar nasional & distribusi modul video', pic: 'Tim Mentorship Pusat', deadline: '28 Des 2026', done: true },
]);

const auditLogs = [
    { id: 1, action: 'Verifikasi UMKM & Aktivasi Akun', actor: 'Ratna Dewi (Super Admin)', time: 'Hari ini, 14:15 WIB' },
    { id: 2, action: 'Penugasan Mentor Wilayah Jawa', actor: 'Bapak Arif Hidayat (Admin Wilayah)', time: 'Hari ini, 11:30 WIB' },
    { id: 3, action: 'Pembaruan Formulir Verifikasi Nasional', actor: 'Ratna Dewi (Super Admin)', time: 'Kemarin, 16:05 WIB' },
];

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
const selectedUmkmProducts = computed(() => (selectedUmkm.value ? store.products.filter((p) => p.umkmId === selectedUmkm.value.id) : []));
const selectedUmkmOrders = computed(() => (selectedUmkm.value ? store.orders.filter((o) => o.umkmId === selectedUmkm.value.id) : []));
const selectedUmkmUserEmail = computed(() => {
    if (!selectedUmkm.value) return null;
    const match = systemUsers.value.find((u) => u.umkmId === selectedUmkm.value.id || u.umkm?.id === selectedUmkm.value.id);
    return match?.email || null;
});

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

function resolveFieldLabel(key) {
    if (fieldLabels.value[key]) return fieldLabels.value[key];
    const match = formFields.value.find((f) => f.field_key === key);
    return match ? match.label : key;
}

const attentionList = computed(() => {
    const list = [];
    for (const u of store.umkms) {
        const low = store.products.find((p) => p.umkmId === u.id && p.stock <= 5);
        if (u.status !== 'Terverifikasi') list.push({ umkm: u, reason: u.status });
        else if (low) list.push({ umkm: u, reason: `Stok ${low.name} tersisa ${low.stock} unit` });
    }
    return list;
});

function productCountFor(umkmId) {
    return store.products.filter((p) => p.umkmId === umkmId).length;
}

async function verifyUmkm(umkm) {
    try {
        const res = await fetch(`/api/admin-wilayah/umkms/${umkm.id}/verify`, {
            method: 'PATCH',
            headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
            body: JSON.stringify({ status: 'Terverifikasi' }),
        });
        if (!res.ok) throw new Error();
        await loadEcosystem();
        selectedUmkm.value = store.umkms.find((u) => u.id === umkm.id) || null;
        showToast(`${umkm.name} berhasil diverifikasi! Akun UMKM kini aktif.`);
    } catch {
        showToast('Gagal memverifikasi UMKM.', 'error');
    }
}

async function addField() {
    try {
        const res = await fetch('/api/verification/fields', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
            body: JSON.stringify({
                label: newField.label,
                type: newField.type,
                required: newField.required,
                options: newField.type === 'select' ? ['Ya', 'Tidak'] : null,
            }),
        });
        if (!res.ok) throw new Error();
        const data = await res.json();
        formFields.value.push(data.field);
        newField.label = '';
        showToast('Pertanyaan baru ditambahkan ke formulir verifikasi.');
    } catch {
        showToast('Gagal menambah pertanyaan.', 'error');
    }
}

async function removeField(id) {
    try {
        await fetch(`/api/verification/fields/${id}`, { method: 'DELETE' });
        formFields.value = formFields.value.filter((f) => f.id !== id);
        showToast('Pertanyaan dihapus dari formulir.');
    } catch {
        showToast('Gagal menghapus pertanyaan.', 'error');
    }
}

function exportNationalCsv() {
    const rows = [
        ['Nama UMKM', 'Pengelola', 'Kabupaten/Kota', 'Provinsi', 'Wilayah', 'Mentor', 'Progres', 'Status'],
        ...store.umkms.map((u) => [u.name, u.owner, u.city, u.province, u.region, u.assignedMentorName || '-', u.mentorshipProgress + '%', u.status]),
    ];
    const csv = rows.map((r) => r.join(',')).join('\n');
    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'laporan-nasional-umkm-pusgenri.csv';
    a.click();
    URL.revokeObjectURL(url);
    showToast('Laporan Nasional UMKM (CSV) berhasil diunduh!');
}
</script>
