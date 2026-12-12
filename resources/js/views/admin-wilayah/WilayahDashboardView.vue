<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">
        <!-- Regional Command Header -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <span class="px-3 py-1 rounded-full bg-[#EBF4FC] text-sky-900 text-xs font-bold">
                    Regional Command • Koordinator Wilayah PUSGENRI
                </span>
                <h1 class="font-display font-bold text-2xl sm:text-3xl text-[#202820] mt-2">
                    Wilayah {{ selectedRegion }} — {{ pageSubtitle }}
                </h1>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <select
                    v-model="selectedRegion"
                    class="px-4 py-2.5 rounded-xl bg-white border border-[#D8E2D8] text-sm font-semibold text-[#202820]"
                >
                    <option value="Jawa">Wilayah Jawa</option>
                    <option value="Sumatera">Wilayah Sumatera</option>
                    <option value="Kalimantan">Wilayah Kalimantan</option>
                    <option value="Sulawesi">Wilayah Sulawesi</option>
                    <option value="Bali & Nusa Tenggara">Bali & Nusa Tenggara</option>
                    <option value="Maluku & Papua">Maluku & Papua</option>
                </select>
                <button
                    type="button"
                    @click="exportRegionalCsv"
                    class="px-4 py-2.5 rounded-xl bg-[#164B32] hover:bg-[#2D7A4A] text-white text-xs sm:text-sm font-semibold cursor-pointer"
                >
                    Ekspor Laporan Wilayah (CSV)
                </button>
            </div>
        </div>

        <!-- TAB 1: DASHBOARD WILAYAH (OVERVIEW) -->
        <div v-if="activeTab === 'overview'" class="space-y-6">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-[#EBF7EE] rounded-2xl border border-[#CBE7D2] p-4">
                    <div class="text-xs font-semibold text-[#164B32]">Total UMKM Binaan</div>
                    <div class="font-display font-extrabold text-3xl text-[#164B32] mt-1">{{ regionUmkms.length }}</div>
                    <div class="text-[11px] text-[#2D7A4A] mt-1">{{ provincesInRegion.length }} provinsi aktif</div>
                </div>
                <div class="bg-[#EBF4FC] rounded-2xl border border-[#CBE0F5] p-4">
                    <div class="text-xs font-semibold text-sky-900">UMKM Aktif & Terverifikasi</div>
                    <div class="font-display font-extrabold text-3xl text-sky-950 mt-1">{{ verifiedInRegion }}</div>
                    <div class="text-[11px] text-sky-800 mt-1">{{ Math.round((verifiedInRegion / Math.max(1, regionUmkms.length)) * 100) }}% terverifikasi</div>
                </div>
                <div class="bg-[#FEF5E7] rounded-2xl border border-[#F9DFB8] p-4">
                    <div class="text-xs font-semibold text-amber-900">Perlu Perhatian / Verifikasi</div>
                    <div class="font-display font-extrabold text-3xl text-amber-950 mt-1">{{ attentionCount }}</div>
                    <div class="text-[11px] text-amber-800 mt-1">Butuh verifikasi / pendampingan</div>
                </div>
                <div class="bg-[#F4EEFB] rounded-2xl border border-[#E0D1F5] p-4">
                    <div class="text-xs font-semibold text-purple-900">UMKM Berkembang Pesat</div>
                    <div class="font-display font-extrabold text-3xl text-purple-950 mt-1">{{ fastGrowingCount }}</div>
                    <div class="text-[11px] text-purple-800 mt-1">Skor pertumbuhan ≥ 80%</div>
                </div>
                <div class="bg-white rounded-2xl border border-[#E6ECE6] p-4">
                    <div class="text-xs font-semibold text-[#69736A]">Total Produk Wilayah</div>
                    <div class="font-display font-extrabold text-2xl text-[#202820] mt-1">{{ regionProducts.length }}</div>
                </div>
                <div class="bg-white rounded-2xl border border-[#E6ECE6] p-4">
                    <div class="text-xs font-semibold text-[#69736A]">Total Transaksi Wilayah</div>
                    <div class="font-display font-extrabold text-2xl text-[#202820] mt-1">{{ regionOrders.length }}</div>
                </div>
                <div class="bg-white rounded-2xl border border-[#E6ECE6] p-4">
                    <div class="text-xs font-semibold text-[#69736A]">Total Omzet (Simulasi)</div>
                    <div class="font-display font-extrabold text-xl text-[#164B32] mt-1">{{ formatRupiah(regionGmv) }}</div>
                </div>
                <div class="bg-white rounded-2xl border border-[#E6ECE6] p-4">
                    <div class="text-xs font-semibold text-[#69736A]">Mentor Bertugas</div>
                    <div class="font-display font-extrabold text-2xl text-[#202820] mt-1">{{ mentorStats.length }}</div>
                </div>
            </div>

            <!-- Regional Growth Chart + Map Preview -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <div class="lg:col-span-5 bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-4">
                    <div>
                        <h2 class="font-display font-bold text-lg text-[#202820]">Grafik Pertumbuhan Bulanan</h2>
                        <p class="text-xs text-[#69736A]">Perkembangan omzet & keaktifan wilayah {{ selectedRegion }} (Simulasi)</p>
                    </div>
                    <div class="h-48 flex items-end gap-3 pt-4">
                        <div v-for="b in regionalTrend" :key="b.label" class="flex-1 flex flex-col items-center gap-1.5">
                            <span class="text-[10px] font-bold text-[#164B32]">{{ b.val }}</span>
                            <div class="w-full rounded-t-xl bg-gradient-to-t from-[#164B32] to-[#3B945E]" :style="{ height: b.pct + '%' }"></div>
                            <span class="text-[11px] text-[#69736A]">{{ b.label }}</span>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-7">
                    <IndonesiaMap
                        :umkms="regionUmkms"
                        @open-explorer="() => $router.push('/peta')"
                        @open-umkm="(u) => (inspectUmkm = u)"
                    />
                </div>
            </div>
        </div>

        <!-- TAB 2: MANAJEMEN & VERIFIKASI UMKM -->
        <div v-if="activeTab === 'umkm'" class="bg-white rounded-3xl border border-[#E6ECE6] p-5 sm:p-6 space-y-4">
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

        <!-- TAB 3: MONITORING PERTUMBUHAN & REKOMENDASI TINDAKAN -->
        <div v-if="activeTab === 'growth'" class="space-y-6">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-[#EBF7EE] rounded-2xl border border-[#CBE7D2] p-4">
                    <div class="text-xs font-semibold text-[#164B32]">Tumbuh Pesat (≥80%)</div>
                    <div class="font-display font-extrabold text-2xl text-[#164B32] mt-1">{{ fastGrowingCount }}</div>
                </div>
                <div class="bg-[#EBF4FC] rounded-2xl border border-[#CBE0F5] p-4">
                    <div class="text-xs font-semibold text-sky-900">Tumbuh Stabil (60–79%)</div>
                    <div class="font-display font-extrabold text-2xl text-sky-950 mt-1">{{ stableGrowingCount }}</div>
                </div>
                <div class="bg-[#FEF5E7] rounded-2xl border border-[#F9DFB8] p-4">
                    <div class="text-xs font-semibold text-amber-900">Belum Berkembang (&lt;60%)</div>
                    <div class="font-display font-extrabold text-2xl text-amber-950 mt-1">{{ slowGrowingCount }}</div>
                </div>
                <div class="bg-[#FBEAE9] rounded-2xl border border-[#F5D2D0] p-4">
                    <div class="text-xs font-semibold text-rose-900">Butuh Intervensi Khusus</div>
                    <div class="font-display font-extrabold text-2xl text-rose-950 mt-1">{{ attentionCount }}</div>
                </div>
            </div>

            <!-- Rekomendasi Tindakan Wilayah -->
            <div class="bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h2 class="font-display font-bold text-lg text-[#202820]">Daftar Rekomendasi & Tugas Tindak Lanjut Wilayah</h2>
                        <p class="text-xs text-[#69736A]">Temuan otomatis beserta tindakan, penanggung jawab (PIC), tenggat waktu, dan status.</p>
                    </div>
                </div>

                <div class="space-y-3">
                    <div
                        v-for="task in actionTasks"
                        :key="task.id"
                        class="p-4 rounded-2xl border border-[#E6ECE6] bg-[#F8FAF7] flex flex-col md:flex-row md:items-center justify-between gap-4"
                    >
                        <div class="space-y-1">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 text-amber-900">
                                    Temuan: {{ task.finding }}
                                </span>
                                <span class="text-xs text-[#69736A]">Tenggat: {{ task.deadline }}</span>
                            </div>
                            <div class="font-display font-bold text-sm text-[#202820]">Tindakan: {{ task.action }}</div>
                            <div class="text-xs text-[#2D7A4A]">PIC: {{ task.pic }}</div>
                        </div>

                        <button
                            type="button"
                            @click="task.done = !task.done; showToast(task.done ? 'Tindak lanjut ditandai selesai.' : 'Status dikembalikan ke proses.')"
                            class="px-4 py-2 rounded-xl text-xs font-bold shrink-0 cursor-pointer transition-colors"
                            :class="task.done ? 'bg-[#164B32] text-white' : 'bg-white border border-[#D8E2D8] text-[#202820]'"
                        >
                            {{ task.done ? 'Selesai ✓' : 'Tandai Selesai' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 4: MANAJEMEN MENTOR WILAYAH (+ BUAT AKUN MENTOR BARU) -->
        <div v-if="activeTab === 'mentors'" class="grid grid-cols-1 lg:grid-cols-12 gap-6">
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

        <!-- TAB 5: PROGRAM & KEGIATAN WILAYAH -->
        <div v-if="activeTab === 'programs'" class="grid grid-cols-1 lg:grid-cols-12 gap-6">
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

        <!-- TAB 6: STOK & PELAPORAN WILAYAH -->
        <div v-if="activeTab === 'reports'" class="bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="font-display font-bold text-lg text-[#202820]">Monitoring Stok & Produk Wilayah {{ selectedRegion }}</h2>
                <button type="button" @click="exportRegionalCsv" class="px-4 py-2 rounded-xl bg-[#164B32] text-white text-xs font-semibold cursor-pointer">
                    Unduh Laporan CSV
                </button>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div v-for="p in regionProducts" :key="p.id" class="p-4 rounded-2xl border border-[#E6ECE6] bg-[#F8FAF7] flex items-center gap-3.5">
                    <img :src="p.image" :alt="p.name" class="w-16 h-16 rounded-xl object-cover shrink-0" />
                    <div class="min-w-0 flex-1">
                        <div class="font-bold text-sm text-[#202820] truncate">{{ p.name }}</div>
                        <div class="text-xs text-[#69736A]">{{ p.region }} • Terjual {{ p.sold }}</div>
                        <div class="mt-1 inline-block px-2 py-0.5 rounded-full text-[11px] font-bold" :class="p.stock <= 5 ? 'bg-rose-100 text-rose-800' : 'bg-[#E6F0E6] text-[#164B32]'">
                            Stok: {{ p.stock }} unit
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- VERIFICATION & LOCATION INSPECTION DRAWER -->
        <Teleport to="body">
            <div v-if="inspectUmkm" class="fixed inset-0 z-50 flex justify-end">
                <div class="fixed inset-0 bg-black/45" @click="inspectUmkm = null"></div>
                <div class="relative z-10 w-full max-w-lg bg-white h-full shadow-2xl p-6 overflow-y-auto space-y-5">
                    <div class="flex items-center justify-between pb-4 border-b border-[#E6ECE6]">
                        <div>
                            <span class="text-xs font-bold text-[#2D7A4A]">Profil Lengkap & Validasi Wilayah</span>
                            <h3 class="font-display font-bold text-xl text-[#202820]">{{ inspectUmkm.name }}</h3>
                        </div>
                        <button type="button" @click="inspectUmkm = null" class="p-2 rounded-full hover:bg-[#F8FAF7] cursor-pointer">
                            <X class="w-5 h-5" />
                        </button>
                    </div>

                    <img :src="inspectUmkm.storePhoto || inspectUmkm.bannerImage" alt="Foto Toko" class="w-full h-48 object-cover rounded-2xl border border-[#E6ECE6]" />

                    <div class="grid grid-cols-2 gap-3 text-xs">
                        <div class="p-3 rounded-xl bg-[#F8FAF7]">
                            <div class="text-[#69736A]">Pengelola</div>
                            <div class="font-bold text-[#202820] mt-0.5">{{ inspectUmkm.owner }}</div>
                        </div>
                        <div class="p-3 rounded-xl bg-[#F8FAF7]">
                            <div class="text-[#69736A]">WhatsApp</div>
                            <div class="font-bold text-[#202820] mt-0.5">{{ inspectUmkm.phone }}</div>
                        </div>
                        <div class="col-span-2 p-3 rounded-xl bg-[#F8FAF7]">
                            <div class="text-[#69736A]">Alamat & Titik Koordinat Toko</div>
                            <div class="font-bold text-[#202820] mt-0.5">{{ inspectUmkm.storeAddress }}</div>
                            <div class="text-[#2D7A4A] mt-0.5">GPS: {{ inspectUmkm.latitude }}, {{ inspectUmkm.longitude }}</div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#202820] mb-1">Catatan Evaluasi / Verifikasi Wilayah</label>
                        <textarea v-model="evalNote" rows="2" placeholder="Tulis catatan hasil validasi atau permintaan perbaikan..." class="w-full px-3.5 py-2 rounded-xl border border-[#D8E2D8] text-xs"></textarea>
                    </div>

                    <div class="pt-3 flex flex-wrap gap-2.5">
                        <button
                            v-if="inspectUmkm.status !== 'Terverifikasi'"
                            type="button"
                            @click="setVerification(inspectUmkm, 'Terverifikasi'); inspectUmkm = null"
                            class="flex-1 py-3 rounded-xl bg-[#164B32] text-white text-xs font-bold cursor-pointer"
                        >
                            Setujui & Verifikasi
                        </button>
                        <button
                            type="button"
                            @click="setVerification(inspectUmkm, 'Perlu Pendampingan'); inspectUmkm = null"
                            class="flex-1 py-3 rounded-xl border border-amber-300 bg-amber-50 text-amber-900 text-xs font-bold cursor-pointer"
                        >
                            Minta Perbaikan / Dampingi
                        </button>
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
import { store, formatRupiah, showToast, persistState } from '../../store/ecosystem';
import IndonesiaMap from '../../components/IndonesiaMap.vue';

const route = useRoute();
const activeTab = computed(() => String(route.query.tab || 'overview'));
const selectedRegion = ref(store.currentUser.region || 'Jawa');
const searchQuery = ref('');
const provinceFilter = ref('Semua');
const statusFilter = ref('Semua');
const showLimit = ref(12);
const inspectUmkm = ref(null);
const evalNote = ref('');

const pageTitles = {
    overview: 'Dashboard Wilayah',
    umkm: 'Manajemen & Verifikasi UMKM',
    growth: 'Monitoring Pertumbuhan & Tindakan',
    mentors: 'Manajemen Mentor Wilayah',
    programs: 'Program & Kegiatan Wilayah',
    reports: 'Stok & Pelaporan Wilayah',
};
const pageSubtitle = computed(() => pageTitles[activeTab.value] || 'Dashboard Wilayah');

const mentorOptions = ref([
    { email: 'mentor@pusgenri.id', name: 'Dr. Hendra Kusuma' },
    { email: 'sari.mentor@pusgenri.id', name: 'Ibu Sari Wulandari' },
    { email: 'dimas.mentor@pusgenri.id', name: 'Bapak Dimas Prasetyo' },
]);

const creatingMentor = ref(false);
const mentorForm = reactive({
    name: '',
    email: '',
    password: '',
    specialty: 'Pendampingan Bisnis & Pemasaran',
});

async function loadMentors() {
    try {
        const res = await fetch('/api/admin-wilayah/mentors');
        if (!res.ok) return;
        const data = await res.json();
        const dbMentors = data.mentors || [];
        const merged = [...dbMentors];
        for (const fallback of mentorOptions.value) {
            if (!merged.some((m) => m.email === fallback.email)) merged.push(fallback);
        }
        mentorOptions.value = merged;
    } catch {
        // Ignore
    }
}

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
    loadMentors();
});

const regionUmkms = computed(() => store.umkms.filter((u) => u.region === selectedRegion.value));
const provincesInRegion = computed(() => [...new Set(regionUmkms.value.map((u) => u.province))]);
const verifiedInRegion = computed(() => regionUmkms.value.filter((u) => u.status === 'Terverifikasi').length);
const attentionCount = computed(() => regionUmkms.value.length - verifiedInRegion.value);
const fastGrowingCount = computed(() => regionUmkms.value.filter((u) => u.mentorshipProgress >= 80).length);
const stableGrowingCount = computed(() => regionUmkms.value.filter((u) => u.mentorshipProgress >= 60 && u.mentorshipProgress < 80).length);
const slowGrowingCount = computed(() => regionUmkms.value.filter((u) => u.mentorshipProgress < 60).length);

const regionUmkmIds = computed(() => new Set(regionUmkms.value.map((u) => u.id)));
const regionProducts = computed(() => store.products.filter((p) => regionUmkmIds.value.has(p.umkmId)));
const regionOrders = computed(() => store.orders.filter((o) => regionUmkmIds.value.has(o.umkmId)));
const regionGmv = computed(() => regionOrders.value.reduce((s, o) => s + o.total, 0));

const regionalTrend = [
    { label: 'Jul', val: '12jt', pct: 40 },
    { label: 'Agu', val: '15jt', pct: 52 },
    { label: 'Sep', val: '18jt', pct: 64 },
    { label: 'Okt', val: '21jt', pct: 75 },
    { label: 'Nov', val: '25jt', pct: 88 },
    { label: 'Des', val: '29jt', pct: 100 },
];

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

const mentorStats = computed(() =>
    mentorOptions.value.map((m) => {
        const list = regionUmkms.value.filter((u) => u.assignedMentorEmail === m.email);
        const avg = list.length ? Math.round(list.reduce((s, u) => s + u.mentorshipProgress, 0) / list.length) : 0;
        return { ...m, count: list.length, avgProgress: avg };
    })
);

const actionTasks = ref([
    { id: 't1', finding: 'Stok produk unggulan menipis (< 5 unit)', action: 'Pendampingan manajemen persediaan & jadwal produksi', pic: 'Dr. Hendra Kusuma', deadline: '20 Des 2026', done: false },
    { id: 't2', finding: 'Beberapa UMKM belum melengkapi legalitas PIRT', action: 'Workshop pendampingan OSS & PIRT gratis', pic: 'Bapak Dimas Prasetyo', deadline: '24 Des 2026', done: false },
    { id: 't3', finding: 'Foto produk perlu ditingkatkan kualitasnya', action: 'Pelatihan fotografi produk menggunakan smartphone', pic: 'Ibu Sari Wulandari', deadline: '28 Des 2026', done: true },
]);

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

async function assignMentor(umkm, mentorEmail) {
    const m = mentorOptions.value.find((x) => x.email === mentorEmail);
    if (!m) return;
    try {
        const res = await fetch(`/api/admin-wilayah/umkms/${umkm.id}/assign-mentor`, {
            method: 'PATCH',
            headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
            body: JSON.stringify({ mentorEmail: m.email, mentorName: m.name }),
        });
        if (!res.ok) throw new Error();
        umkm.assignedMentorEmail = m.email;
        umkm.assignedMentorName = m.name;
        persistState();
        showToast(`${m.name} ditugaskan mendampingi ${umkm.name}.`);
    } catch {
        showToast('Gagal menugaskan mentor.', 'error');
    }
}

async function setVerification(umkm, status) {
    try {
        const res = await fetch(`/api/admin-wilayah/umkms/${umkm.id}/verify`, {
            method: 'PATCH',
            headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
            body: JSON.stringify({ status }),
        });
        if (!res.ok) throw new Error();
        umkm.status = status;
        umkm.verificationStatus = status === 'Terverifikasi' ? 'verified' : 'pending_verification';
        persistState();
        showToast(`Status ${umkm.name} diperbarui menjadi "${status}".`);
    } catch {
        showToast('Gagal memperbarui status verifikasi.', 'error');
    }
}

function exportRegionalCsv() {
    const rows = [
        ['Nama UMKM', 'Pengelola', 'Kota', 'Provinsi', 'Status', 'Mentor', 'Progres'],
        ...regionUmkms.value.map((u) => [u.name, u.owner, u.city, u.province, u.status, u.assignedMentorName || '-', u.mentorshipProgress + '%']),
    ];
    const csv = rows.map((r) => r.join(',')).join('\n');
    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `laporan-wilayah-${selectedRegion.value.toLowerCase()}.csv`;
    a.click();
    URL.revokeObjectURL(url);
    showToast(`Laporan Wilayah ${selectedRegion.value} berhasil diunduh!`);
}
</script>
