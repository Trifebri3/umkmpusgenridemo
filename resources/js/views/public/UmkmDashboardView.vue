<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-6 sm:py-8">
        <!-- Top Welcome & Elderly Mode Banner -->
        <div class="bg-white rounded-3xl border border-[#E6ECE6] p-5 sm:p-6 mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 text-xs font-semibold text-[#2D7A4A]">
                    <Store class="w-4 h-4" />
                    <span>Dasbor Usaha • {{ myUmkm.name }}</span>
                </div>
                <h1 class="font-display font-bold text-2xl sm:text-3xl text-[#202820] mt-1">
                    Selamat datang, {{ store.currentUser.name }}
                </h1>
                <p class="text-sm text-[#69736A] mt-0.5">
                    Kelola produk, stok, pesanan, dan website toko Anda dengan mudah.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <router-link
                    :to="`/toko/${myUmkm.id}`"
                    class="px-4 py-2.5 rounded-xl border border-[#D8E2D8] bg-[#F8FAF7] hover:bg-[#E6F0E6] text-[#164B32] font-semibold text-sm inline-flex items-center gap-2"
                >
                    <ExternalLink class="w-4 h-4" />
                    <span>Lihat Website Saya</span>
                </router-link>
                <button
                    type="button"
                    @click="openWizard()"
                    class="px-5 py-2.5 rounded-xl bg-[#164B32] hover:bg-[#2D7A4A] text-white font-semibold text-sm inline-flex items-center gap-2 shadow-sm cursor-pointer"
                >
                    <PlusCircle class="w-4 h-4" />
                    <span>Tambah Produk</span>
                </button>
            </div>
        </div>

        <!-- TAB 1: BERANDA -->
        <div v-if="activeTab === 'beranda'" class="space-y-6">
            <!-- Summary Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-[#EBF7EE] rounded-2xl border border-[#CBE7D2] p-5">
                    <div class="text-xs font-semibold text-[#164B32]">Pesanan Baru</div>
                    <div class="font-display font-extrabold text-3xl text-[#164B32] mt-1">{{ newOrdersCount }}</div>
                    <button type="button" @click="activeTab = 'pesanan'" class="text-xs font-semibold text-[#2D7A4A] mt-2 hover:underline cursor-pointer">
                        Lihat Pesanan →
                    </button>
                </div>

                <div class="bg-[#EBF4FC] rounded-2xl border border-[#CBE0F5] p-5">
                    <div class="text-xs font-semibold text-sky-900">Total Penjualan (Simulasi)</div>
                    <div class="font-display font-extrabold text-2xl sm:text-3xl text-sky-950 mt-1">{{ formatRupiah(totalSales) }}</div>
                    <div class="text-xs text-sky-800 mt-2">{{ myOrders.length }} transaksi tercatat</div>
                </div>

                <div class="bg-[#F4EEFB] rounded-2xl border border-[#E0D1F5] p-5">
                    <div class="text-xs font-semibold text-purple-900">Jumlah Produk</div>
                    <div class="font-display font-extrabold text-3xl text-purple-950 mt-1">{{ myProducts.length }}</div>
                    <button type="button" @click="activeTab = 'produk'" class="text-xs font-semibold text-purple-800 mt-2 hover:underline cursor-pointer">
                        Kelola Produk →
                    </button>
                </div>

                <div class="bg-[#FEF5E7] rounded-2xl border border-[#F9DFB8] p-5">
                    <div class="text-xs font-semibold text-amber-900">Stok Hampir Habis</div>
                    <div class="font-display font-extrabold text-3xl mt-1" :class="lowStockProducts.length > 0 ? 'text-rose-600' : 'text-[#2D7A4A]'">
                        {{ lowStockProducts.length }}
                    </div>
                    <button type="button" @click="activeTab = 'stok'" class="text-xs font-semibold text-amber-900 mt-2 hover:underline cursor-pointer">
                        Perbarui Stok →
                    </button>
                </div>
            </div>

            <!-- Tren Penjualan & Penjualan per Kategori (Business Management Charts) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <div class="lg:col-span-7 bg-white rounded-2xl border border-[#E6ECE6] p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="font-display font-bold text-lg text-[#202820]">Tren Penjualan</h3>
                            <p class="text-xs text-[#69736A]">Perkembangan omzet 6 bulan terakhir (Data Simulasi)</p>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-[#E6F0E6] text-[#164B32] text-xs font-bold">
                            +24% Bulan Ini
                        </span>
                    </div>
                    <div class="h-44 flex items-end gap-3 pt-4">
                        <div v-for="bar in salesTrend" :key="bar.label" class="flex-1 flex flex-col items-center gap-1.5">
                            <span class="text-[10px] font-bold text-[#164B32]">{{ bar.short }}</span>
                            <div
                                class="w-full rounded-t-xl bg-gradient-to-t from-[#164B32] to-[#4CA66B] transition-all"
                                :style="{ height: bar.pct + '%' }"
                            ></div>
                            <span class="text-[11px] font-medium text-[#69736A]">{{ bar.label }}</span>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-5 bg-white rounded-2xl border border-[#E6ECE6] p-6 flex flex-col justify-between">
                    <div>
                        <h3 class="font-display font-bold text-lg text-[#202820]">Penjualan per Kategori</h3>
                        <p class="text-xs text-[#69736A] mt-0.5">Kontribusi produk terlaris Anda</p>
                    </div>
                    <div class="space-y-3 my-4">
                        <div v-for="cat in categorySales" :key="cat.name" class="space-y-1">
                            <div class="flex justify-between text-xs font-semibold">
                                <span class="text-[#202820]">{{ cat.name }}</span>
                                <span class="text-[#164B32]">{{ cat.pct }}%</span>
                            </div>
                            <div class="w-full h-2.5 rounded-full bg-[#F0F4F0] overflow-hidden">
                                <div class="h-full rounded-full" :class="cat.color" :style="{ width: cat.pct + '%' }"></div>
                            </div>
                        </div>
                    </div>
                    <button type="button" @click="activeTab = 'laporan'" class="text-xs font-bold text-[#164B32] hover:underline text-left cursor-pointer">
                        Lihat Laporan Lengkap →
                    </button>
                </div>
            </div>

            <!-- Mentor Message & Recent Activity -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white rounded-2xl border border-[#E6ECE6] p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-display font-bold text-lg text-[#202820]">Pesan & Jadwal dari Mentor</h3>
                        <router-link to="/mentorship" class="text-xs font-semibold text-[#164B32] hover:underline">Lihat Semua</router-link>
                    </div>
                    <div v-if="myConsultations.length > 0" class="space-y-3">
                        <div
                            v-for="c in myConsultations"
                            :key="c.id"
                            class="p-4 rounded-2xl bg-[#F8FAF7] border border-[#E6ECE6]"
                        >
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-semibold text-sm text-[#202820]">{{ c.topic }}</span>
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#E6F0E6] text-[#164B32]">{{ c.status }}</span>
                            </div>
                            <p class="text-xs text-[#2D7A4A] font-medium mt-1">{{ c.date }} • {{ c.mentorName }}</p>
                            <p class="text-sm text-[#69736A] mt-1.5">{{ c.note }}</p>
                        </div>
                    </div>
                    <p v-else class="text-sm text-[#69736A]">Belum ada jadwal pendampingan terbaru.</p>
                </div>

                <div class="bg-white rounded-2xl border border-[#E6ECE6] p-6">
                    <h3 class="font-display font-bold text-lg text-[#202820] mb-4">Langkah Cepat Hari Ini</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <button
                            type="button"
                            @click="openWizard()"
                            class="p-4 rounded-2xl border border-[#E6ECE6] hover:border-[#164B32] hover:bg-[#E6F0E6]/40 text-left transition-colors cursor-pointer"
                        >
                            <PlusCircle class="w-6 h-6 text-[#164B32] mb-2" />
                            <div class="font-bold text-sm text-[#202820]">Tambah Produk Baru</div>
                            <div class="text-xs text-[#69736A] mt-0.5">Langsung tampil di toko & pasar</div>
                        </button>
                        <button
                            type="button"
                            @click="activeTab = 'stok'"
                            class="p-4 rounded-2xl border border-[#E6ECE6] hover:border-[#164B32] hover:bg-[#E6F0E6]/40 text-left transition-colors cursor-pointer"
                        >
                            <Boxes class="w-6 h-6 text-[#164B32] mb-2" />
                            <div class="font-bold text-sm text-[#202820]">Ubah Jumlah Stok</div>
                            <div class="text-xs text-[#69736A] mt-0.5">Cukup tekan tombol + atau -</div>
                        </button>
                        <button
                            type="button"
                            @click="activeTab = 'website'"
                            class="p-4 rounded-2xl border border-[#E6ECE6] hover:border-[#164B32] hover:bg-[#E6F0E6]/40 text-left transition-colors cursor-pointer"
                        >
                            <Palette class="w-6 h-6 text-[#164B32] mb-2" />
                            <div class="font-bold text-sm text-[#202820]">Atur Tampilan Website</div>
                            <div class="text-xs text-[#69736A] mt-0.5">Pilih tema & warna merek</div>
                        </button>
                        <button
                            type="button"
                            @click="activeTab = 'bantuan'"
                            class="p-4 rounded-2xl border border-[#E6ECE6] hover:border-[#164B32] hover:bg-[#E6F0E6]/40 text-left transition-colors cursor-pointer"
                        >
                            <HelpCircle class="w-6 h-6 text-[#164B32] mb-2" />
                            <div class="font-bold text-sm text-[#202820]">Pusat Bantuan</div>
                            <div class="text-xs text-[#69736A] mt-0.5">Panduan mudah & kontak admin</div>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 2: PRODUK SAYA -->
        <div v-if="activeTab === 'produk'" class="space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="font-display font-bold text-xl text-[#202820]">Daftar Produk Saya ({{ myProducts.length }})</h2>
                <button
                    type="button"
                    @click="openWizard()"
                    class="px-5 py-2.5 rounded-xl bg-[#164B32] text-white font-semibold text-sm inline-flex items-center gap-2 cursor-pointer"
                >
                    <PlusCircle class="w-4 h-4" />
                    <span>Tambah Produk</span>
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div
                    v-for="prod in myProducts"
                    :key="prod.id"
                    class="bg-white rounded-2xl border border-[#E6ECE6] p-4 flex flex-col justify-between gap-4"
                >
                    <div class="flex gap-3.5">
                        <img :src="prod.image" :alt="prod.name" class="w-20 h-20 rounded-xl object-cover shrink-0 bg-[#F8FAF7]" />
                        <div class="min-w-0 flex-1">
                            <span
                                class="inline-block px-2 py-0.5 rounded-full text-[11px] font-semibold mb-1"
                                :class="prod.status === 'published' ? 'bg-[#E6F0E6] text-[#164B32]' : 'bg-gray-100 text-gray-700'"
                            >
                                {{ prod.status === 'published' ? 'Tayang di Toko & Pasar' : 'Disimpan sebagai Draft' }}
                            </span>
                            <h3 class="font-display font-bold text-base text-[#202820] line-clamp-2">{{ prod.name }}</h3>
                            <p class="font-bold text-[#164B32] mt-1">{{ formatRupiah(prod.price) }}</p>
                            <p class="text-xs text-[#69736A] mt-0.5">Stok: <strong>{{ prod.stock }}</strong> • Terjual: {{ prod.sold }}</p>
                        </div>
                    </div>

                    <!-- Elderly-friendly Clear Text Buttons (Never icon-only delete!) -->
                    <div class="flex items-center gap-2 pt-3 border-t border-[#F0F4F0]">
                        <button
                            type="button"
                            @click="$router.push(`/produk/${prod.id}`)"
                            class="flex-1 py-2 px-3 rounded-xl border border-[#D8E2D8] text-xs font-semibold text-[#202820] hover:bg-[#F8FAF7] cursor-pointer"
                        >
                            Lihat Produk
                        </button>
                        <button
                            type="button"
                            @click="confirmDeleteProduct(prod)"
                            class="py-2 px-3 rounded-xl border border-rose-200 bg-rose-50 text-rose-700 hover:bg-rose-100 text-xs font-semibold cursor-pointer"
                        >
                            Hapus Produk
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 3: PESANAN -->
        <div v-if="activeTab === 'pesanan'" class="space-y-4">
            <h2 class="font-display font-bold text-xl text-[#202820]">Pesanan Masuk ({{ myOrders.length }})</h2>

            <div v-if="myOrders.length === 0" class="bg-white rounded-2xl border border-[#E6ECE6] p-10 text-center text-[#69736A]">
                Belum ada pesanan masuk saat ini.
            </div>

            <div
                v-for="order in myOrders"
                :key="order.id"
                class="bg-white rounded-2xl border border-[#E6ECE6] p-5 space-y-3"
            >
                <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-[#F0F4F0]">
                    <div>
                        <span class="font-display font-bold text-[#202820]">{{ order.id }}</span>
                        <span class="text-xs text-[#69736A] ml-2">Pembeli: <strong>{{ order.buyerName }}</strong> ({{ order.buyerCity }})</span>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-[#E6F0E6] text-[#164B32]">
                        {{ order.status }}
                    </span>
                </div>

                <div v-for="item in order.items" :key="item.productId" class="flex items-center justify-between text-sm">
                    <span>{{ item.name }} × {{ item.qty }}</span>
                    <span class="font-semibold">{{ formatRupiah(item.price * item.qty) }}</span>
                </div>

                <div class="pt-3 border-t border-[#F0F4F0] flex flex-wrap items-center justify-between gap-3">
                    <span class="font-display font-bold text-[#164B32]">Total: {{ formatRupiah(order.total) }}</span>
                    <div class="flex flex-wrap gap-2">
                        <button
                            v-if="order.status === 'Pesanan Baru'"
                            type="button"
                            @click="updateOrderStatus(order, 'Sedang Dikemas')"
                            class="px-4 py-2 rounded-xl bg-[#164B32] text-white text-xs font-semibold cursor-pointer"
                        >
                            Proses & Kemas Pesanan
                        </button>
                        <button
                            v-if="order.status === 'Sedang Dikemas'"
                            type="button"
                            @click="updateOrderStatus(order, 'Dikirim')"
                            class="px-4 py-2 rounded-xl bg-[#2D7A4A] text-white text-xs font-semibold cursor-pointer"
                        >
                            Kirim Pesanan
                        </button>
                        <button
                            v-if="order.status === 'Dikirim'"
                            type="button"
                            @click="updateOrderStatus(order, 'Selesai')"
                            class="px-4 py-2 rounded-xl bg-emerald-700 text-white text-xs font-semibold cursor-pointer"
                        >
                            Tandai Selesai
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 4: STOK -->
        <div v-if="activeTab === 'stok'" class="space-y-4">
            <h2 class="font-display font-bold text-xl text-[#202820]">Kelola Jumlah Stok</h2>
            <p class="text-sm text-[#69736A]">Perubahan stok langsung terlihat di Website Toko Anda dan Marketplace Nasional.</p>

            <div class="bg-white rounded-2xl border border-[#E6ECE6] divide-y divide-[#F0F4F0]">
                <div
                    v-for="prod in myProducts"
                    :key="prod.id"
                    class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4"
                >
                    <div class="flex items-center gap-3.5">
                        <img :src="prod.image" :alt="prod.name" class="w-14 h-14 rounded-xl object-cover" />
                        <div>
                            <h3 class="font-semibold text-[#202820]">{{ prod.name }}</h3>
                            <span
                                class="text-xs font-semibold"
                                :class="prod.stock <= 5 ? 'text-amber-700' : 'text-[#2D7A4A]'"
                            >
                                {{ prod.stock <= 5 ? 'Stok Hampir Habis!' : 'Stok Aman' }}
                            </span>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <button
                            type="button"
                            @click="changeStock(prod, -1)"
                            class="w-11 h-11 rounded-xl border border-[#D8E2D8] bg-[#F8FAF7] hover:bg-[#E6F0E6] font-bold text-lg flex items-center justify-center cursor-pointer"
                            aria-label="Kurangi stok"
                        >
                            -
                        </button>
                        <span class="w-12 text-center font-display font-bold text-lg">{{ prod.stock }}</span>
                        <button
                            type="button"
                            @click="changeStock(prod, 1)"
                            class="w-11 h-11 rounded-xl bg-[#164B32] hover:bg-[#2D7A4A] text-white font-bold text-lg flex items-center justify-center cursor-pointer"
                            aria-label="Tambah stok"
                        >
                            +
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB: MODE MENTORING (10 LAYANAN MENTORSHIP CENTER) -->
        <div v-if="activeTab === 'mentoring'" class="space-y-6">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <span class="px-3 py-1 rounded-full bg-[#E6F0E6] text-[#164B32] text-xs font-bold">
                        Mentorship & Development Center
                    </span>
                    <h2 class="font-display font-bold text-2xl text-[#202820] mt-2">{{ mentoringTitle }}</h2>
                    <p class="text-sm text-[#69736A]">{{ mentoringSubtitle }}</p>
                </div>
            </div>

            <!-- 1. Direktori Mentor -->
            <div v-if="currentMTab === 'direktori'" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div v-for="m in mentorDirectory" :key="m.name" class="bg-white rounded-2xl border border-[#E6ECE6] p-5 space-y-3">
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-full bg-[#164B32] text-white font-display font-bold flex items-center justify-center">{{ m.avatar }}</div>
                        <div>
                            <div class="font-display font-bold text-base text-[#202820]">{{ m.name }}</div>
                            <div class="text-xs font-semibold text-[#2D7A4A]">{{ m.specialty }}</div>
                        </div>
                    </div>
                    <p class="text-xs text-[#69736A]">{{ m.bio }}</p>
                    <button type="button" @click="goBooking(m)" class="w-full py-2.5 rounded-xl bg-[#164B32] text-white text-xs font-semibold cursor-pointer">
                        Booking Konsultasi
                    </button>
                </div>
            </div>

            <!-- 2. Booking Konsultasi -->
            <div v-else-if="currentMTab === 'booking'" class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <form @submit.prevent="submitMentorBooking" class="lg:col-span-6 bg-white rounded-2xl border border-[#E6ECE6] p-6 space-y-4">
                    <h3 class="font-display font-bold text-base text-[#164B32]">Buat Jadwal Konsultasi Baru</h3>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Pilih Mentor Ahli</label>
                        <select v-model="mentorBooking.mentorName" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-sm">
                            <option v-for="m in mentorDirectory" :key="m.name" :value="m.name">{{ m.name }} — {{ m.specialty }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Topik Konsultasi</label>
                        <input v-model="mentorBooking.topic" required type="text" placeholder="Contoh: Perizinan PIRT & Desain Kemasan" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-sm" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Jadwal Pilihan</label>
                        <input v-model="mentorBooking.date" required type="text" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-sm" />
                    </div>
                    <button type="submit" class="w-full py-3 rounded-xl bg-[#164B32] text-white text-sm font-semibold cursor-pointer">
                        Konfirmasi Booking Konsultasi
                    </button>
                </form>

                <div class="lg:col-span-6 bg-white rounded-2xl border border-[#E6ECE6] p-6 space-y-3">
                    <h3 class="font-display font-bold text-base text-[#202820]">Jadwal Konsultasi Anda</h3>
                    <div v-for="c in myConsultations" :key="c.id" class="p-4 rounded-xl bg-[#F8FAF7] border border-[#E6ECE6]">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-bold text-sm text-[#202820]">{{ c.topic }}</span>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#E6F0E6] text-[#164B32]">{{ c.status }}</span>
                        </div>
                        <div class="text-xs text-[#2D7A4A] mt-1">{{ c.date }} • {{ c.mentorName }}</div>
                    </div>
                </div>
            </div>

            <!-- 3. Mentoring Online -->
            <div v-else-if="currentMTab === 'online'" class="bg-white rounded-2xl border border-[#E6ECE6] p-6 space-y-4">
                <h3 class="font-display font-bold text-lg text-[#202820]">Sesi Mentoring Online (Video Call)</h3>
                <div v-for="c in myConsultations" :key="c.id" class="p-4 rounded-2xl bg-[#F8FAF7] border border-[#E6ECE6] flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <div class="font-bold text-sm text-[#202820]">{{ c.topic }}</div>
                        <div class="text-xs text-[#69736A] mt-0.5">{{ c.date }} • {{ c.mentorName }}</div>
                    </div>
                    <button type="button" @click="showToast('Membuka ruang video mentoring online...')" class="px-4 py-2 rounded-xl bg-[#164B32] text-white text-xs font-semibold cursor-pointer">
                        Gabung Sesi Video →
                    </button>
                </div>
            </div>

            <!-- 4. Kelas & Webinar -->
            <div v-else-if="currentMTab === 'kelas'" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div v-for="w in webinars" :key="w.title" class="bg-white rounded-2xl border border-[#E6ECE6] p-5 space-y-3">
                    <span class="px-2.5 py-0.5 rounded-full bg-[#EBF7EE] text-[#164B32] text-[11px] font-bold">{{ w.date }}</span>
                    <h3 class="font-display font-bold text-base text-[#202820]">{{ w.title }}</h3>
                    <p class="text-xs text-[#69736A]">Pemateri: {{ w.speaker }}</p>
                    <button type="button" @click="showToast(`Berhasil mendaftar kelas: ${w.title}`)" class="w-full py-2 rounded-xl bg-[#164B32] text-white text-xs font-semibold cursor-pointer">
                        Daftar Kelas Gratis
                    </button>
                </div>
            </div>

            <!-- 5. Modul Pembelajaran -->
            <div v-else-if="currentMTab === 'modul'" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div v-for="m in store.materials" :key="m.id" class="bg-white rounded-2xl border border-[#E6ECE6] p-5 space-y-2">
                    <div class="text-xs font-bold text-[#2D7A4A]">{{ m.category }} • {{ m.duration }}</div>
                    <h3 class="font-display font-bold text-base text-[#202820]">{{ m.title }}</h3>
                    <p class="text-xs text-[#69736A]">{{ m.summary }}</p>
                </div>
            </div>

            <!-- 6, 7, 8. Konsultasi Spesialis (Legalitas / Branding / Kualitas) -->
            <div v-else-if="['legalitas', 'branding', 'kualitas'].includes(currentMTab)" class="bg-white rounded-2xl border border-[#E6ECE6] p-6 space-y-4">
                <h3 class="font-display font-bold text-lg text-[#202820]">{{ mentoringTitle }}</h3>
                <p class="text-sm text-[#69736A]">{{ mentoringSubtitle }}</p>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div class="p-4 rounded-xl bg-[#F8FAF7] border border-[#E6ECE6] text-xs">
                        <div class="font-bold text-[#164B32]">1. Cek Kesiapan</div>
                        <p class="text-[#69736A] mt-1">Isi checklist dokumen atau contoh kemasan yang sudah dimiliki.</p>
                    </div>
                    <div class="p-4 rounded-xl bg-[#F8FAF7] border border-[#E6ECE6] text-xs">
                        <div class="font-bold text-[#164B32]">2. Review Mentor</div>
                        <p class="text-[#69736A] mt-1">Mentor PUSGENRI memberikan masukan langsung yang mudah diikuti.</p>
                    </div>
                    <div class="p-4 rounded-xl bg-[#F8FAF7] border border-[#E6ECE6] text-xs">
                        <div class="font-bold text-[#164B32]">3. Pendampingan Terbit</div>
                        <p class="text-[#69736A] mt-1">Dipandu sampai izin / kemasan / standar kualitas selesai.</p>
                    </div>
                </div>
                <button type="button" @click="router.push('/dasbor-umkm?tab=mentoring&mTab=booking')" class="px-5 py-2.5 rounded-xl bg-[#164B32] text-white text-xs font-semibold cursor-pointer">
                    Jadwalkan Konsultasi Sekarang →
                </button>
            </div>

            <!-- 9. Evaluasi Perkembangan UMKM -->
            <div v-else-if="currentMTab === 'evaluasi'" class="bg-white rounded-2xl border border-[#E6ECE6] p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="font-display font-bold text-lg text-[#202820]">Evaluasi Perkembangan {{ myUmkm.name }}</h3>
                        <p class="text-xs text-[#69736A]">Tahap saat ini: <strong>{{ myUmkm.mentorshipStage }}</strong></p>
                    </div>
                    <span class="font-display font-extrabold text-2xl text-[#164B32]">{{ myUmkm.mentorshipProgress }}%</span>
                </div>
                <div class="w-full h-3 rounded-full bg-[#E6F0E6] overflow-hidden">
                    <div class="h-full bg-[#164B32] rounded-full" :style="{ width: myUmkm.mentorshipProgress + '%' }"></div>
                </div>
            </div>

            <!-- 10. Sertifikat Pelatihan -->
            <div v-else-if="currentMTab === 'sertifikat'" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="bg-[#FBF8F1] rounded-2xl border-2 border-[#D5A85A] p-6 space-y-2">
                    <div class="text-xs font-bold text-[#8B5A2B] uppercase tracking-wider">Sertifikat Resmi PUSGENRI</div>
                    <h3 class="font-display font-bold text-lg text-[#202820]">Pelatihan Digital Marketing & Kemasan UMKM</h3>
                    <p class="text-xs text-[#69736A]">Diberikan kepada: <strong>{{ store.currentUser.name }}</strong> ({{ myUmkm.name }})</p>
                    <button type="button" @click="showToast('Mengunduh sertifikat PDF (Simulasi)...')" class="mt-2 px-4 py-2 rounded-xl bg-[#164B32] text-white text-xs font-semibold cursor-pointer">
                        Unduh Sertifikat
                    </button>
                </div>
            </div>
        </div>

        <!-- TAB: MODE BISNIS (INVESTOR & KOMUNIKASI BISNIS) -->
        <div v-if="activeTab === 'bisnis'" class="space-y-6">
            <div>
                <h2 class="font-display font-bold text-xl text-[#202820]">Mode Bisnis — Investor & Kemitraan B2B</h2>
                <p class="text-sm text-[#69736A]">Hubungkan usaha Anda dengan mitra distribusi, pembeli grosir, dan investor dampak.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-[#EBF7EE] rounded-2xl border border-[#CBE7D2] p-5">
                    <div class="text-xs font-semibold text-[#164B32]">Skor Kesiapan Bisnis</div>
                    <div class="font-display font-extrabold text-3xl text-[#164B32] mt-1">{{ myUmkm.mentorshipProgress }}%</div>
                    <div class="text-xs text-[#2D7A4A] mt-1">{{ myUmkm.mentorshipStage }}</div>
                </div>
                <div class="bg-[#EBF4FC] rounded-2xl border border-[#CBE0F5] p-5">
                    <div class="text-xs font-semibold text-sky-900">Minat Mitra / Investor</div>
                    <div class="font-display font-extrabold text-3xl text-sky-950 mt-1">3</div>
                    <div class="text-xs text-sky-800 mt-1">Peluang kolaborasi aktif</div>
                </div>
                <div class="bg-[#FEF5E7] rounded-2xl border border-[#F9DFB8] p-5">
                    <div class="text-xs font-semibold text-amber-900">Status Kurasi B2B</div>
                    <div class="font-display font-extrabold text-xl text-amber-950 mt-1">{{ myUmkm.status }}</div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div v-for="partner in businessPartners" :key="partner.name" class="bg-white rounded-2xl border border-[#E6ECE6] p-5 space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="px-2.5 py-0.5 rounded-full bg-[#E6F0E6] text-[#164B32] text-xs font-bold">{{ partner.type }}</span>
                        <span class="text-xs text-[#69736A]">{{ partner.city }}</span>
                    </div>
                    <h3 class="font-display font-bold text-lg text-[#202820]">{{ partner.name }}</h3>
                    <p class="text-sm text-[#69736A]">{{ partner.desc }}</p>
                    <button
                        type="button"
                        @click="showToast(`Proposal & pesan bisnis terkirim ke ${partner.name}.`)"
                        class="px-4 py-2.5 rounded-xl bg-[#164B32] text-white text-xs font-semibold cursor-pointer"
                    >
                        Kirim Profil Usaha & Pesan Bisnis
                    </button>
                </div>
            </div>
        </div>

        <!-- TAB: FITUR KECERDASAN (AI) -->
        <div v-if="activeTab === 'ai'" class="space-y-6">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="font-display font-bold text-xl text-[#202820]">Fitur Kecerdasan (AI) Usaha</h2>
                    <p class="text-sm text-[#69736A]">Otomatiskan layanan pelanggan, pengelolaan sistem, dan laporan usaha dengan mudah.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <!-- 1. Set Up WA Chatbot -->
                <div class="bg-white rounded-3xl border p-6 space-y-4" :class="currentAiTool === 'wa' ? 'border-[#164B32] ring-2 ring-[#164B32]/20' : 'border-[#E6ECE6]'">
                    <div class="flex items-center justify-between">
                        <span class="px-3 py-1 rounded-full bg-[#EBF7EE] text-[#164B32] text-xs font-bold">1. Set Up WA Chatbot</span>
                        <label class="flex items-center gap-2 text-xs font-bold cursor-pointer">
                            <input type="checkbox" v-model="aiConfig.waEnabled" class="accent-[#164B32]" />
                            <span>{{ aiConfig.waEnabled ? 'Aktif' : 'Nonaktif' }}</span>
                        </label>
                    </div>
                    <p class="text-xs text-[#69736A]">Balas pesan pembeli di WhatsApp secara otomatis saat Anda sedang sibuk.</p>
                    <div>
                        <label class="block text-xs font-semibold text-[#202820] mb-1">Pesan Sapaan Otomatis</label>
                        <textarea v-model="aiConfig.waGreeting" rows="2" class="w-full px-3.5 py-2 rounded-xl border border-[#D8E2D8] text-xs"></textarea>
                    </div>
                    <button type="button" @click="showToast('Pengaturan WA Chatbot disimpan!')" class="px-4 py-2 rounded-xl bg-[#164B32] text-white text-xs font-semibold cursor-pointer">
                        Simpan WA Chatbot
                    </button>
                </div>

                <!-- 2. Set Up Chatbot AI -->
                <div class="bg-white rounded-3xl border p-6 space-y-4" :class="currentAiTool === 'chatbot' ? 'border-[#164B32] ring-2 ring-[#164B32]/20' : 'border-[#E6ECE6]'">
                    <div class="flex items-center justify-between">
                        <span class="px-3 py-1 rounded-full bg-[#EBF4FC] text-sky-900 text-xs font-bold">2. Set Up Chatbot AI</span>
                        <label class="flex items-center gap-2 text-xs font-bold cursor-pointer">
                            <input type="checkbox" v-model="aiConfig.webBotEnabled" class="accent-[#164B32]" />
                            <span>{{ aiConfig.webBotEnabled ? 'Aktif' : 'Nonaktif' }}</span>
                        </label>
                    </div>
                    <p class="text-xs text-[#69736A]">Asisten AI di website toko yang menjawab pertanyaan harga, stok, dan ongkir 24 jam.</p>
                    <div>
                        <label class="block text-xs font-semibold text-[#202820] mb-1">Gaya Bahasa Asisten</label>
                        <select v-model="aiConfig.botTone" class="w-full px-3.5 py-2 rounded-xl border border-[#D8E2D8] text-xs">
                            <option value="ramah">Ramah & Sopan (Bahasa Sehari-hari)</option>
                            <option value="profesional">Profesional & Ringkas</option>
                        </select>
                    </div>
                    <button type="button" @click="showToast('Chatbot AI website toko aktif!')" class="px-4 py-2 rounded-xl bg-[#164B32] text-white text-xs font-semibold cursor-pointer">
                        Aktifkan Chatbot AI
                    </button>
                </div>

                <!-- 3. Set Up Buddy AI (Manajemen Sistem) -->
                <div class="bg-white rounded-3xl border p-6 space-y-4" :class="currentAiTool === 'buddy' ? 'border-[#164B32] ring-2 ring-[#164B32]/20' : 'border-[#E6ECE6]'">
                    <div class="flex items-center justify-between">
                        <span class="px-3 py-1 rounded-full bg-[#F4EEFB] text-purple-900 text-xs font-bold">3. Set Up Buddy AI</span>
                        <label class="flex items-center gap-2 text-xs font-bold cursor-pointer">
                            <input type="checkbox" v-model="aiConfig.buddyEnabled" class="accent-[#164B32]" />
                            <span>{{ aiConfig.buddyEnabled ? 'Aktif' : 'Nonaktif' }}</span>
                        </label>
                    </div>
                    <p class="text-xs text-[#69736A]">Asisten pintar yang membantu mengelola sistem: pengingat stok, saran harga, & buat deskripsi produk.</p>
                    <div class="p-3 rounded-xl bg-[#F8FAF7] border border-[#E6ECE6] text-xs text-[#202820]">
                        <strong>Saran Buddy AI hari ini:</strong>
                        {{ lowStockProducts.length > 0 ? `Ada ${lowStockProducts.length} produk stok hampir habis, segera tambah produksi.` : 'Semua stok produk dalam kondisi aman!' }}
                    </div>
                    <button type="button" @click="showToast('Buddy AI siap membantu pengelolaan usaha Anda!')" class="px-4 py-2 rounded-xl bg-[#164B32] text-white text-xs font-semibold cursor-pointer">
                        Simpan Pengaturan Buddy
                    </button>
                </div>

                <!-- 4. Set Up AI Laporan Smart & Auto -->
                <div class="bg-white rounded-3xl border p-6 space-y-4" :class="currentAiTool === 'laporan' ? 'border-[#164B32] ring-2 ring-[#164B32]/20' : 'border-[#E6ECE6]'">
                    <div class="flex items-center justify-between">
                        <span class="px-3 py-1 rounded-full bg-[#FEF5E7] text-amber-900 text-xs font-bold">4. AI Laporan Smart & Auto</span>
                        <label class="flex items-center gap-2 text-xs font-bold cursor-pointer">
                            <input type="checkbox" v-model="aiConfig.autoReportEnabled" class="accent-[#164B32]" />
                            <span>{{ aiConfig.autoReportEnabled ? 'Aktif' : 'Nonaktif' }}</span>
                        </label>
                    </div>
                    <p class="text-xs text-[#69736A]">Buat ringkasan laporan penjualan otomatis dan kirim rutin ke WhatsApp Anda.</p>
                    <div>
                        <label class="block text-xs font-semibold text-[#202820] mb-1">Jadwal Kirim Laporan Otomatis</label>
                        <select v-model="aiConfig.reportSchedule" class="w-full px-3.5 py-2 rounded-xl border border-[#D8E2D8] text-xs">
                            <option value="mingguan">Setiap Minggu (Minggu Malam)</option>
                            <option value="bulanan">Setiap Akhir Bulan</option>
                            <option value="harian">Setiap Hari (20:00 WIB)</option>
                        </select>
                    </div>
                    <button type="button" @click="showToast('Laporan Smart & Auto dijadwalkan!')" class="px-4 py-2 rounded-xl bg-[#164B32] text-white text-xs font-semibold cursor-pointer">
                        Simpan Jadwal Laporan AI
                    </button>
                </div>
            </div>
        </div>

        <!-- TAB: PRODUKSI (CAPACITY & BATCH) -->
        <div v-if="activeTab === 'produksi'" class="space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="font-display font-bold text-xl text-[#202820]">Kapasitas & Catatan Produksi</h2>
                    <p class="text-sm text-[#69736A]">Catat hasil panen atau produksi baru — stok produk otomatis bertambah.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <form @submit.prevent="recordProduction" class="lg:col-span-5 bg-white rounded-2xl border border-[#E6ECE6] p-6 space-y-4">
                    <h3 class="font-display font-bold text-base text-[#164B32]">Catat Hasil Produksi Baru</h3>
                    <div>
                        <label class="block text-xs font-semibold text-[#202820] mb-1">Pilih Produk</label>
                        <select v-model="prodBatch.productId" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-sm">
                            <option v-for="p in myProducts" :key="p.id" :value="p.id">{{ p.name }} (Stok: {{ p.stock }})</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#202820] mb-1">Jumlah Diproduksi (Unit)</label>
                        <input v-model.number="prodBatch.qty" type="number" min="1" required class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-sm font-bold" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#202820] mb-1">Catatan Batch</label>
                        <input v-model="prodBatch.note" type="text" placeholder="Contoh: Panen minggu ke-2 Desember" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-sm" />
                    </div>
                    <button type="submit" class="w-full py-3 rounded-xl bg-[#164B32] text-white text-sm font-semibold cursor-pointer">
                        Simpan & Tambah ke Stok
                    </button>
                </form>

                <div class="lg:col-span-7 bg-white rounded-2xl border border-[#E6ECE6] p-6 space-y-3">
                    <h3 class="font-display font-bold text-base text-[#202820]">Riwayat Produksi Terbaru</h3>
                    <div v-for="b in productionBatches" :key="b.id" class="p-4 rounded-xl bg-[#F8FAF7] border border-[#E6ECE6] flex items-center justify-between">
                        <div>
                            <div class="font-bold text-sm text-[#202820]">{{ b.productName }}</div>
                            <div class="text-xs text-[#69736A]">{{ b.date }} • {{ b.note }}</div>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-[#E6F0E6] text-[#164B32] text-xs font-bold">+{{ b.qty }} unit</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB: PELANGGAN (CUSTOMER MANAGEMENT) -->
        <div v-if="activeTab === 'pelanggan'" class="space-y-4">
            <div>
                <h2 class="font-display font-bold text-xl text-[#202820]">Data Pelanggan ({{ customerList.length }})</h2>
                <p class="text-sm text-[#69736A]">Daftar pembeli yang pernah bertransaksi di toko dan marketplace.</p>
            </div>
            <div class="bg-white rounded-2xl border border-[#E6ECE6] overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-[#E6ECE6] text-xs uppercase text-[#69736A] bg-[#F8FAF7]">
                        <tr>
                            <th class="py-3 px-4">Nama Pelanggan</th>
                            <th class="py-3 px-4">Kota</th>
                            <th class="py-3 px-4">Jumlah Pesanan</th>
                            <th class="py-3 px-4 text-right">Total Belanja</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F0F4F0]">
                        <tr v-for="c in customerList" :key="c.name">
                            <td class="py-3.5 px-4 font-bold text-[#202820]">{{ c.name }}</td>
                            <td class="py-3.5 px-4 text-[#69736A]">{{ c.city }}</td>
                            <td class="py-3.5 px-4">{{ c.orderCount }}x pesanan</td>
                            <td class="py-3.5 px-4 text-right font-bold text-[#164B32]">{{ formatRupiah(c.totalSpend) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- TAB: KEUANGAN (FINANCIAL RECORDS) -->
        <div v-if="activeTab === 'keuangan'" class="space-y-5">
            <h2 class="font-display font-bold text-xl text-[#202820]">Catatan Keuangan Usaha</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-[#EBF7EE] rounded-2xl border border-[#CBE7D2] p-5">
                    <div class="text-xs font-semibold text-[#164B32]">Total Pemasukan</div>
                    <div class="font-display font-extrabold text-2xl text-[#164B32] mt-1">{{ formatRupiah(totalSales) }}</div>
                </div>
                <div class="bg-[#FBEAE9] rounded-2xl border border-[#F5D2D0] p-5">
                    <div class="text-xs font-semibold text-rose-900">Total Pengeluaran</div>
                    <div class="font-display font-extrabold text-2xl text-rose-900 mt-1">{{ formatRupiah(totalExpense) }}</div>
                </div>
                <div class="bg-[#EBF4FC] rounded-2xl border border-[#CBE0F5] p-5">
                    <div class="text-xs font-semibold text-sky-900">Saldo Bersih (Simulasi)</div>
                    <div class="font-display font-extrabold text-2xl text-sky-950 mt-1">{{ formatRupiah(totalSales - totalExpense) }}</div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <form @submit.prevent="addExpense" class="lg:col-span-5 bg-white rounded-2xl border border-[#E6ECE6] p-5 space-y-3">
                    <h3 class="font-display font-bold text-base text-[#202820]">Catat Pengeluaran Baru</h3>
                    <input v-model="expenseForm.label" required type="text" placeholder="Contoh: Beli botol kemasan 100 pcs" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-sm" />
                    <input v-model.number="expenseForm.amount" required min="1000" type="number" placeholder="Nominal (Rp)" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] text-sm font-bold" />
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-[#164B32] text-white text-sm font-semibold cursor-pointer">
                        Simpan Catatan Pengeluaran
                    </button>
                </form>

                <div class="lg:col-span-7 bg-white rounded-2xl border border-[#E6ECE6] p-5 space-y-2.5">
                    <h3 class="font-display font-bold text-base text-[#202820]">Riwayat Transaksi Keuangan</h3>
                    <div v-for="tx in financeLedger" :key="tx.id" class="p-3 rounded-xl bg-[#F8FAF7] border border-[#E6ECE6] flex items-center justify-between text-sm">
                        <div>
                            <div class="font-semibold text-[#202820]">{{ tx.label }}</div>
                            <div class="text-xs text-[#69736A]">{{ tx.date }}</div>
                        </div>
                        <span class="font-bold" :class="tx.type === 'in' ? 'text-[#164B32]' : 'text-rose-600'">
                            {{ tx.type === 'in' ? '+' : '-' }}{{ formatRupiah(tx.amount) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB: LAPORAN (REPORTING) -->
        <div v-if="activeTab === 'laporan'" class="space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="font-display font-bold text-xl text-[#202820]">Laporan Usaha</h2>
                    <p class="text-sm text-[#69736A]">Ringkasan performa produk, stok, dan penjualan siap cetak atau unduh.</p>
                </div>
                <button
                    type="button"
                    @click="downloadCsvReport"
                    class="px-5 py-2.5 rounded-xl bg-[#164B32] text-white text-sm font-semibold cursor-pointer"
                >
                    Unduh Laporan (CSV)
                </button>
            </div>

            <div class="bg-white rounded-2xl border border-[#E6ECE6] p-6 space-y-4">
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-sm">
                    <div>
                        <div class="text-xs text-[#69736A]">Nama Usaha</div>
                        <div class="font-bold text-[#202820]">{{ myUmkm.name }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-[#69736A]">Produk Aktif</div>
                        <div class="font-bold text-[#202820]">{{ myProducts.length }} produk</div>
                    </div>
                    <div>
                        <div class="text-xs text-[#69736A]">Total Unit Terjual</div>
                        <div class="font-bold text-[#164B32]">{{ myProducts.reduce((s, p) => s + p.sold, 0) }} unit</div>
                    </div>
                    <div>
                        <div class="text-xs text-[#69736A]">Total Omzet</div>
                        <div class="font-bold text-[#164B32]">{{ formatRupiah(totalSales) }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 5: LAYOUT WEBSITE SAYA (CANVA / WORDPRESS PLUG & PLAY BUILDER) -->
        <div v-if="activeTab === 'website'" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <div class="lg:col-span-7 bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-6">
                <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-[#F0F4F0]">
                    <div>
                        <h2 class="font-display font-bold text-xl text-[#202820]">Layout Website Saya</h2>
                        <p class="text-xs text-[#69736A] mt-0.5">
                            Atur tampilan website mandiri Anda seperti Canva/WordPress. Bisa langsung dipasang di bio Instagram!
                        </p>
                    </div>
                    <button
                        type="button"
                        @click="copyStoreLink"
                        class="px-3.5 py-2 rounded-xl bg-[#E6F0E6] hover:bg-[#D5E8D5] text-[#164B32] text-xs font-bold cursor-pointer"
                    >
                        Salin Link Website
                    </button>
                </div>

                <!-- 1. Template Siap Pakai -->
                <div>
                    <label class="block text-sm font-bold text-[#202820] mb-2">1. Pilih Template Siap Pakai</label>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <button
                            v-for="tpl in templates"
                            :key="tpl.id"
                            type="button"
                            @click="siteDraft.template = tpl.id"
                            class="p-3.5 rounded-2xl border text-left transition-all cursor-pointer"
                            :class="siteDraft.template === tpl.id ? 'border-[#164B32] bg-[#E6F0E6]/60 ring-2 ring-[#164B32]/20' : 'border-[#E6ECE6]'"
                        >
                            <div class="font-bold text-sm text-[#202820]">{{ tpl.name }}</div>
                            <div class="text-xs text-[#69736A] mt-0.5">{{ tpl.desc }}</div>
                        </button>
                    </div>
                </div>

                <!-- 2. Logo Brand Sendiri & Warna -->
                <div class="p-4 rounded-2xl bg-[#F8FAF7] border border-[#E6ECE6] space-y-4">
                    <label class="block text-sm font-bold text-[#202820]">2. Logo & Warna Merek Anda (Tanpa Branding PUSGENRI di Header)</label>
                    <div class="flex flex-wrap items-center gap-4">
                        <img
                            v-if="siteDraft.logoUrl"
                            :src="siteDraft.logoUrl"
                            alt="Logo Usaha"
                            class="w-14 h-14 rounded-xl object-cover border border-[#D8E2D8] bg-white"
                        />
                        <div
                            v-else
                            class="w-14 h-14 rounded-xl text-white font-display font-bold flex items-center justify-center"
                            :style="{ backgroundColor: siteDraft.brandColor }"
                        >
                            {{ myUmkm.name.slice(0, 2).toUpperCase() }}
                        </div>
                        <div class="space-y-1.5">
                            <input
                                type="file"
                                accept="image/*"
                                @change="uploadBrandLogo"
                                class="block text-xs text-[#69736A] file:mr-3 file:py-1.5 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#164B32] file:text-white cursor-pointer"
                            />
                            <p class="text-[11px] text-[#69736A]">Unggah logo toko Anda sendiri untuk tampil di bagian atas website.</p>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 pt-1">
                        <button
                            v-for="color in brandColors"
                            :key="color.hex"
                            type="button"
                            @click="siteDraft.brandColor = color.hex"
                            class="flex items-center gap-2 px-3 py-1.5 rounded-xl border text-xs font-semibold cursor-pointer bg-white"
                            :class="siteDraft.brandColor === color.hex ? 'border-[#202820] ring-1 ring-[#202820]' : 'border-[#E6ECE6]'"
                        >
                            <span class="w-4 h-4 rounded-full" :style="{ backgroundColor: color.hex }"></span>
                            <span>{{ color.label }}</span>
                        </button>
                        <label class="flex items-center gap-2 px-3 py-1.5 rounded-xl border border-[#E6ECE6] bg-white text-xs font-semibold cursor-pointer">
                            <input type="color" v-model="siteDraft.brandColor" class="w-4 h-4 rounded cursor-pointer border-0 p-0" />
                            <span>Warna Bebas</span>
                        </label>
                    </div>
                </div>

                <!-- 3. Bentuk & Isi Banner -->
                <div class="p-4 rounded-2xl bg-[#F8FAF7] border border-[#E6ECE6] space-y-3.5">
                    <label class="block text-sm font-bold text-[#202820]">3. Bentuk Banner & Foto Utama</label>
                    <div class="grid grid-cols-3 gap-2.5">
                        <button
                            v-for="hs in heroStyles"
                            :key="hs.id"
                            type="button"
                            @click="siteDraft.heroStyle = hs.id"
                            class="p-2.5 rounded-xl border text-center text-xs font-semibold cursor-pointer bg-white"
                            :class="siteDraft.heroStyle === hs.id ? 'border-[#164B32] text-[#164B32] ring-2 ring-[#164B32]/20' : 'border-[#E6ECE6] text-[#69736A]'"
                        >
                            {{ hs.label }}
                        </button>
                    </div>

                    <div class="flex items-center gap-3 pt-1">
                        <img :src="siteDraft.bannerImage" alt="Banner" class="w-16 h-12 rounded-lg object-cover border border-[#D8E2D8]" />
                        <input
                            type="file"
                            accept="image/*"
                            @change="uploadBannerPhoto"
                            class="block text-xs text-[#69736A] file:mr-3 file:py-1.5 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#164B32] file:text-white cursor-pointer"
                        />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-[#202820] mb-1">Judul Utama Banner</label>
                            <input v-model="siteDraft.heroTitle" type="text" class="w-full px-3.5 py-2 rounded-xl border border-[#D8E2D8] bg-white text-sm" />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#202820] mb-1">Teks Tombol Utama</label>
                            <input v-model="siteDraft.heroCtaText" type="text" class="w-full px-3.5 py-2 rounded-xl border border-[#D8E2D8] bg-white text-sm" />
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-[#202820] mb-1">Subjudul / Slogan Usaha</label>
                        <input v-model="siteDraft.tagline" type="text" class="w-full px-3.5 py-2 rounded-xl border border-[#D8E2D8] bg-white text-sm" />
                    </div>
                </div>

                <!-- 4. Susun Layout Bagian Website (Plug & Play Order + Toggle) -->
                <div class="p-4 rounded-2xl bg-[#F8FAF7] border border-[#E6ECE6] space-y-2.5">
                    <label class="block text-sm font-bold text-[#202820]">4. Susun Urutan & Bagian Website (Plug & Play)</label>
                    <p class="text-xs text-[#69736A]">Atur urutan tampilan dengan tombol naik/turun atau sembunyikan bagian yang tidak diperlukan.</p>

                    <div
                        v-for="(sec, idx) in siteDraft.sections"
                        :key="sec.id"
                        class="p-3 rounded-xl bg-white border border-[#E6ECE6] flex items-center justify-between gap-2"
                    >
                        <div class="flex items-center gap-3">
                            <input type="checkbox" v-model="sec.enabled" class="w-4 h-4 accent-[#164B32] cursor-pointer" />
                            <span class="text-sm font-semibold" :class="sec.enabled ? 'text-[#202820]' : 'text-[#69736A] line-through'">
                                {{ sec.label }}
                            </span>
                        </div>
                        <div class="flex items-center gap-1">
                            <button
                                type="button"
                                @click="moveSection(idx, -1)"
                                :disabled="idx === 0"
                                class="px-2 py-1 rounded-lg border border-[#E6ECE6] text-xs font-bold disabled:opacity-30 cursor-pointer"
                            >
                                ↑
                            </button>
                            <button
                                type="button"
                                @click="moveSection(idx, 1)"
                                :disabled="idx === siteDraft.sections.length - 1"
                                class="px-2 py-1 rounded-lg border border-[#E6ECE6] text-xs font-bold disabled:opacity-30 cursor-pointer"
                            >
                                ↓
                            </button>
                        </div>
                    </div>
                </div>

                <!-- 5. Isi Konten Lengkap: Keunggulan, Cerita, Kabar Terbaru, Testimoni & Kontak -->
                <div class="p-4 rounded-2xl bg-[#F8FAF7] border border-[#E6ECE6] space-y-4">
                    <label class="block text-sm font-bold text-[#202820]">5. Isi Konten Website (Keunggulan, Cerita, Kabar & Kontak)</label>

                    <div class="space-y-2">
                        <div class="text-xs font-semibold text-[#202820]">3 Poin Keunggulan Usaha</div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                            <input v-model="siteDraft.highlights[0]" type="text" placeholder="Keunggulan 1" class="px-3 py-2 rounded-xl border border-[#D8E2D8] bg-white text-xs" />
                            <input v-model="siteDraft.highlights[1]" type="text" placeholder="Keunggulan 2" class="px-3 py-2 rounded-xl border border-[#D8E2D8] bg-white text-xs" />
                            <input v-model="siteDraft.highlights[2]" type="text" placeholder="Keunggulan 3" class="px-3 py-2 rounded-xl border border-[#D8E2D8] bg-white text-xs" />
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-[#202820] mb-1">Cerita Singkat Usaha</label>
                        <textarea
                            v-model="siteDraft.story"
                            rows="3"
                            class="w-full px-4 py-2.5 rounded-xl border border-[#D8E2D8] bg-white text-sm focus:outline-none focus:border-[#164B32]"
                        ></textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-[#202820] mb-1">Judul Kabar / Artikel Utama</label>
                            <input v-model="siteDraft.articleTitle" type="text" placeholder="Contoh: Panen Raya Bulan Ini" class="w-full px-3.5 py-2 rounded-xl border border-[#D8E2D8] bg-white text-sm" />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#202820] mb-1">Isi Singkat Artikel Utama</label>
                            <input v-model="siteDraft.articleBody" type="text" placeholder="Ceritakan promo atau kegiatan terbaru..." class="w-full px-3.5 py-2 rounded-xl border border-[#D8E2D8] bg-white text-sm" />
                        </div>
                    </div>

                    <!-- Unggah Artikel Baru ke Halaman Cerita Publik (/cerita) -->
                    <div class="p-4 rounded-2xl bg-[#F8FAF7] border border-[#D8E2D8] space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <div class="text-xs font-bold text-[#164B32]">Artikel & Kabar Usaha (Tampil di Halaman /cerita)</div>
                                <p class="text-[11px] text-[#69736A]">Unggah cerita panen, proses produksi, atau kegiatan komunitas agar dibaca pembeli.</p>
                            </div>
                            <span class="px-2.5 py-0.5 rounded-full bg-[#E6F0E6] text-[#164B32] text-[10px] font-bold">
                                {{ siteDraft.articlesList.length }} Artikel
                            </span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            <input v-model="newArticle.title" type="text" placeholder="Judul Artikel Baru..." class="px-3.5 py-2 rounded-xl border border-[#D8E2D8] bg-white text-xs" />
                            <select v-model="newArticle.category" class="px-3.5 py-2 rounded-xl border border-[#D8E2D8] bg-white text-xs">
                                <option value="Panen & Produksi">Panen & Produksi</option>
                                <option value="Cerita Pengrajin">Cerita Pengrajin</option>
                                <option value="Promo & Kegiatan">Promo & Kegiatan</option>
                                <option value="Pelestarian Hutan">Pelestarian Hutan</option>
                            </select>
                        </div>
                        <textarea v-model="newArticle.body" rows="2" placeholder="Tulis isi artikel atau cerita kegiatan usaha Anda..." class="w-full px-3.5 py-2 rounded-xl border border-[#D8E2D8] bg-white text-xs"></textarea>
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <input type="file" accept="image/*" @change="uploadArticleCover" class="text-[11px] text-[#69736A]" />
                            <button
                                type="button"
                                @click="publishNewArticle"
                                class="px-4 py-2 rounded-xl bg-[#164B32] hover:bg-[#2D7A4A] text-white text-xs font-semibold cursor-pointer"
                            >
                                + Terbitkan Artikel
                            </button>
                        </div>
                        <div v-if="siteDraft.articlesList.length > 0" class="space-y-1.5 pt-1">
                            <div v-for="(art, idx) in siteDraft.articlesList" :key="art.id || idx" class="p-2.5 rounded-xl bg-white border border-[#E6ECE6] flex items-center justify-between gap-2 text-xs">
                                <div class="min-w-0">
                                    <div class="font-bold text-[#202820] truncate">{{ art.title }}</div>
                                    <div class="text-[10px] text-[#69736A]">{{ art.category }} • {{ art.date }}</div>
                                </div>
                                <button type="button" @click="removeArticle(idx)" class="text-rose-700 font-semibold text-[11px] shrink-0 cursor-pointer">Hapus</button>
                            </div>
                        </div>
                    </div>

                    <!-- Galeri Foto & Video -->
                    <div class="p-3.5 rounded-xl bg-white border border-[#D8E2D8] space-y-2.5">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="text-xs font-bold text-[#202820]">Galeri Foto & Video Usaha</span>
                            <input
                                type="file"
                                accept="image/*"
                                @change="uploadGalleryPhoto"
                                class="text-[11px] text-[#69736A] file:mr-2 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-[11px] file:font-semibold file:bg-[#164B32] file:text-white cursor-pointer"
                            />
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <div v-for="(gUrl, gIdx) in siteDraft.gallery" :key="gIdx" class="relative w-16 h-16 rounded-lg overflow-hidden border border-[#E6ECE6]">
                                <img :src="gUrl" class="w-full h-full object-cover" />
                                <button
                                    type="button"
                                    @click="siteDraft.gallery.splice(gIdx, 1)"
                                    class="absolute top-0.5 right-0.5 w-4 h-4 rounded-full bg-black/65 text-white text-[10px] flex items-center justify-center cursor-pointer"
                                >
                                    ×
                                </button>
                            </div>
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-[#202820] mb-1">Link Video YouTube / Profil Usaha (Opsional)</label>
                            <input v-model="siteDraft.videoUrl" type="url" placeholder="https://www.youtube.com/watch?v=..." class="w-full px-3 py-1.5 rounded-lg border border-[#D8E2D8] text-xs" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-[#202820] mb-1">Testimoni Pilihan Pembeli</label>
                            <input v-model="siteDraft.featuredTestimonial" type="text" placeholder="Contoh: Produknya sangat segar dan rapi!" class="w-full px-3.5 py-2 rounded-xl border border-[#D8E2D8] bg-white text-sm" />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#202820] mb-1">Nama Pemberi Testimoni</label>
                            <input v-model="siteDraft.featuredTestimonialAuthor" type="text" placeholder="Contoh: Ibu Rina, Jakarta" class="w-full px-3.5 py-2 rounded-xl border border-[#D8E2D8] bg-white text-sm" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-[#202820] mb-1">Username Instagram</label>
                            <input v-model="siteDraft.instagram" type="text" placeholder="@usahakita.id" class="w-full px-3.5 py-2 rounded-xl border border-[#D8E2D8] bg-white text-sm" />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#202820] mb-1">Jam Buka Layanan</label>
                            <input v-model="siteDraft.openHours" type="text" placeholder="Senin - Sabtu, 08:00 - 17:00" class="w-full px-3.5 py-2 rounded-xl border border-[#D8E2D8] bg-white text-sm" />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#202820] mb-1">Alamat Toko di Website</label>
                            <input v-model="siteDraft.storeAddress" type="text" placeholder="Alamat lengkap toko" class="w-full px-3.5 py-2 rounded-xl border border-[#D8E2D8] bg-white text-sm" />
                        </div>
                    </div>
                </div>

                <div class="flex flex-wrap gap-3 pt-2">
                    <button
                        type="button"
                        @click="saveWebsiteSettings"
                        class="px-6 py-3 rounded-xl bg-[#164B32] hover:bg-[#2D7A4A] text-white font-semibold text-sm cursor-pointer shadow-sm"
                    >
                        Simpan & Terbitkan Website
                    </button>
                    <a
                        :href="`/toko/${myUmkm.id}`"
                        target="_blank"
                        class="px-5 py-3 rounded-xl border border-[#D8E2D8] text-[#202820] font-semibold text-sm hover:bg-[#F8FAF7]"
                    >
                        Buka Website Asli ↗
                    </a>
                </div>
            </div>

            <!-- Live Preview Card (Pure White-Label Preview) -->
            <div class="lg:col-span-5 bg-white rounded-3xl border border-[#E6ECE6] p-5 space-y-3 lg:sticky lg:top-20">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-[#164B32]">Pratinjau Website Mandiri Anda</span>
                    <span class="text-[11px] text-[#69736A]">{{ myUmkm.subdomain }}</span>
                </div>

                <div class="rounded-2xl overflow-hidden border border-[#DCE6DC] shadow-sm bg-white">
                    <!-- Pure Brand Header Preview -->
                    <div class="px-4 py-2.5 border-b border-[#E6ECE6] flex items-center justify-between bg-white">
                        <div class="flex items-center gap-2">
                            <img v-if="siteDraft.logoUrl" :src="siteDraft.logoUrl" alt="Logo" class="w-6 h-6 rounded-md object-cover" />
                            <span
                                v-else
                                class="w-6 h-6 rounded-md text-white text-[10px] font-bold flex items-center justify-center"
                                :style="{ backgroundColor: siteDraft.brandColor }"
                            >
                                {{ myUmkm.name.slice(0, 2).toUpperCase() }}
                            </span>
                            <span class="font-display font-bold text-xs text-[#202820]">{{ myUmkm.name }}</span>
                        </div>
                        <div class="flex gap-2 text-[10px] text-[#69736A]">
                            <span>Beranda</span>
                            <span>Produk</span>
                            <span>Kontak</span>
                        </div>
                    </div>

                    <!-- Preview Sections -->
                    <div class="divide-y divide-[#F0F4F0] max-h-[460px] overflow-y-auto">
                        <template v-for="sec in siteDraft.sections.filter(s => s.enabled)" :key="'prev-' + sec.id">
                            <div
                                v-if="sec.id === 'hero'"
                                class="p-4"
                                :class="{
                                    'bg-[#F2F6F0]': siteDraft.template === 'natural',
                                    'bg-white': siteDraft.template === 'modern',
                                    'bg-[#FAF5EB]': siteDraft.template === 'artisan',
                                    'bg-[#FDF2EC]': siteDraft.template === 'terracotta',
                                    'bg-[#F3F1FA]': siteDraft.template === 'royal',
                                    'bg-[#ECFDF5]': siteDraft.template === 'fresh',
                                }"
                            >
                                <div v-if="siteDraft.heroStyle === 'full'" class="relative rounded-xl overflow-hidden p-4 text-white" :style="{ backgroundColor: siteDraft.brandColor }">
                                    <img :src="siteDraft.bannerImage" class="absolute inset-0 w-full h-full object-cover opacity-40" />
                                    <div class="relative z-10">
                                        <div class="font-display font-bold text-base">{{ siteDraft.heroTitle }}</div>
                                        <div class="text-[11px] opacity-90 mt-0.5">{{ siteDraft.tagline }}</div>
                                        <span class="inline-block mt-2.5 px-3 py-1 rounded-lg bg-white text-[10px] font-bold" :style="{ color: siteDraft.brandColor }">
                                            {{ siteDraft.heroCtaText }}
                                        </span>
                                    </div>
                                </div>
                                <div v-else class="flex items-center gap-3">
                                    <div class="flex-1">
                                        <div class="font-display font-bold text-sm text-[#202820]">{{ siteDraft.heroTitle }}</div>
                                        <div class="text-[11px] text-[#69736A] mt-0.5">{{ siteDraft.tagline }}</div>
                                        <span class="inline-block mt-2.5 px-3 py-1 rounded-lg text-white text-[10px] font-bold" :style="{ backgroundColor: siteDraft.brandColor }">
                                            {{ siteDraft.heroCtaText }}
                                        </span>
                                    </div>
                                    <img v-if="siteDraft.heroStyle === 'split'" :src="siteDraft.bannerImage" class="w-20 h-16 rounded-xl object-cover shrink-0" />
                                </div>
                            </div>

                            <div v-else-if="sec.id === 'products'" class="p-3.5">
                                <div class="text-xs font-bold text-[#202820] mb-2">Katalog Produk ({{ myProducts.length }})</div>
                                <div class="grid grid-cols-2 gap-2">
                                    <div v-for="p in myProducts.slice(0, 2)" :key="p.id" class="p-2 rounded-xl border border-[#E6ECE6] bg-[#F8FAF7] text-[10px]">
                                        <img :src="p.image" class="w-full h-12 object-cover rounded-lg mb-1" />
                                        <div class="font-bold truncate">{{ p.name }}</div>
                                    </div>
                                </div>
                            </div>

                            <div v-else class="px-4 py-2.5 text-[11px] text-[#69736A] flex items-center justify-between">
                                <span class="font-semibold text-[#202820]">{{ sec.label }}</span>
                                <span>Aktif</span>
                            </div>
                        </template>
                    </div>

                    <!-- White-label Footer -->
                    <div class="px-4 py-2 bg-[#F8FAF7] border-t border-[#E6ECE6] flex items-center justify-between text-[10px] text-[#69736A]">
                        <span>© {{ myUmkm.name }}</span>
                        <span>Ditenagai oleh PUSGENRI</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 6: BANTUAN -->
        <div v-if="activeTab === 'bantuan'" class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-4">
                <h2 class="font-display font-bold text-xl text-[#202820]">Pertanyaan yang Sering Diajukan</h2>
                <div class="space-y-3 text-sm">
                    <div class="p-4 rounded-2xl bg-[#F8FAF7]">
                        <div class="font-bold text-[#202820]">Bagaimana cara menambah produk baru?</div>
                        <p class="text-[#69736A] mt-1">Tekan tombol hijau "Tambah Produk", lalu ikuti 5 langkah mudah satu per satu.</p>
                    </div>
                    <div class="p-4 rounded-2xl bg-[#F8FAF7]">
                        <div class="font-bold text-[#202820]">Apakah produk saya langsung muncul di Marketplace?</div>
                        <p class="text-[#69736A] mt-1">Ya. Begitu Anda terbitkan, produk langsung tampil di website toko Anda dan Marketplace Nasional.</p>
                    </div>
                </div>
            </div>

            <div class="bg-[#E6F0E6]/70 rounded-3xl border border-[#D3E3D3] p-6 flex flex-col justify-between">
                <div>
                    <h2 class="font-display font-bold text-xl text-[#164B32]">Butuh Bantuan Pendamping?</h2>
                    <p class="text-sm text-[#202820] mt-2 leading-relaxed">
                        Tim PUSGENRI dan Mentor siap membantu Anda melalui WhatsApp jika mengalami kesulitan mengunggah foto atau mengatur harga.
                    </p>
                </div>
                <button
                    type="button"
                    @click="showToast('Menghubungkan ke WhatsApp Bantuan PUSGENRI (Simulasi)...')"
                    class="mt-6 w-full py-3.5 px-5 rounded-xl bg-[#164B32] hover:bg-[#2D7A4A] text-white font-semibold text-sm inline-flex items-center justify-center gap-2 cursor-pointer"
                >
                    <MessageCircle class="w-5 h-5" />
                    <span>Hubungi Bantuan WhatsApp</span>
                </button>
            </div>
        </div>

        <!-- STEP-BY-STEP ADD PRODUCT WIZARD MODAL (HCD Requirement 7.2) -->
        <Teleport to="body">
            <div v-if="wizardOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4">
                <div class="fixed inset-0 bg-black/50" @click="wizardOpen = false"></div>
                <div class="relative z-10 w-full max-w-lg bg-white rounded-3xl shadow-2xl overflow-hidden border border-[#E6ECE6]">
                    <div class="px-6 py-4 bg-[#164B32] text-white flex items-center justify-between">
                        <div>
                            <div class="text-xs opacity-80">Langkah {{ wizardStep }} dari 6</div>
                            <h3 class="font-display font-bold text-lg">Tambah Produk Baru</h3>
                        </div>
                        <button type="button" @click="wizardOpen = false" class="p-1.5 rounded-full hover:bg-white/15 cursor-pointer">
                            <X class="w-5 h-5" />
                        </button>
                    </div>

                    <div class="p-6 space-y-4">
                        <div v-if="wizardStep === 1">
                            <label class="block font-display font-bold text-base text-[#202820] mb-1">1. Apa nama produk Anda?</label>
                            <p class="text-xs text-[#69736A] mb-3">Tulis nama yang jelas agar mudah dicari pembeli.</p>
                            <input
                                v-model="newProd.name"
                                type="text"
                                placeholder="Contoh: Kopi Hutan Robusta 250g"
                                class="w-full px-4 py-3 rounded-xl border border-[#D8E2D8] text-base focus:outline-none focus:border-[#164B32]"
                            />
                        </div>

                        <div v-if="wizardStep === 2">
                            <label class="block font-display font-bold text-base text-[#202820] mb-1">2. Pilih atau unggah foto produk</label>
                            <p class="text-xs text-[#69736A] mb-3">Unggah foto dari HP/komputer Anda atau pilih foto contoh di bawah.</p>
                            <input
                                type="file"
                                accept="image/*"
                                @change="uploadProductPhoto"
                                class="mb-3 block w-full text-xs text-[#69736A] file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#164B32] file:text-white cursor-pointer"
                            />
                            <div class="grid grid-cols-4 gap-2">
                                <button
                                    v-for="img in samplePhotos"
                                    :key="img.url"
                                    type="button"
                                    @click="newProd.image = img.url"
                                    class="rounded-xl overflow-hidden border-2 p-1 cursor-pointer"
                                    :class="newProd.image === img.url ? 'border-[#164B32]' : 'border-transparent'"
                                >
                                    <img :src="img.url" :alt="img.label" class="w-full aspect-square object-cover rounded-lg" />
                                </button>
                            </div>
                        </div>

                        <div v-if="wizardStep === 3">
                            <label class="block font-display font-bold text-base text-[#202820] mb-1">3. Berapa harga jualnya?</label>
                            <p class="text-xs text-[#69736A] mb-3">Masukkan angka saja dalam Rupiah.</p>
                            <input
                                v-model.number="newProd.price"
                                type="number"
                                min="1000"
                                step="1000"
                                class="w-full px-4 py-3 rounded-xl border border-[#D8E2D8] text-base font-bold focus:outline-none focus:border-[#164B32]"
                            />
                        </div>

                        <div v-if="wizardStep === 4">
                            <label class="block font-display font-bold text-base text-[#202820] mb-1">4. Berapa jumlah stok tersedia?</label>
                            <p class="text-xs text-[#69736A] mb-3">Jumlah barang yang siap dikirim hari ini.</p>
                            <input
                                v-model.number="newProd.stock"
                                type="number"
                                min="1"
                                class="w-full px-4 py-3 rounded-xl border border-[#D8E2D8] text-base font-bold focus:outline-none focus:border-[#164B32]"
                            />
                        </div>

                        <div v-if="wizardStep === 5">
                            <label class="block font-display font-bold text-base text-[#202820] mb-1">5. Ceritakan singkat tentang produk ini</label>
                            <p class="text-xs text-[#69736A] mb-3">Jelaskan bahan, berat, atau kelebihannya.</p>
                            <textarea
                                v-model="newProd.description"
                                rows="3"
                                placeholder="Contoh: Dipanen langsung dari kebun rakyat tanpa pengawet..."
                                class="w-full px-4 py-3 rounded-xl border border-[#D8E2D8] text-sm focus:outline-none focus:border-[#164B32]"
                            ></textarea>
                        </div>

                        <div v-if="wizardStep === 6" class="space-y-3">
                            <div class="font-display font-bold text-base text-[#202820]">6. Periksa sebelum diterbitkan</div>
                            <div class="p-4 rounded-2xl bg-[#F8FAF7] border border-[#E6ECE6] flex gap-3.5">
                                <img :src="newProd.image" alt="Preview" class="w-20 h-20 rounded-xl object-cover shrink-0" />
                                <div>
                                    <div class="font-bold text-[#202820]">{{ newProd.name || 'Produk Baru' }}</div>
                                    <div class="font-bold text-[#164B32] mt-0.5">{{ formatRupiah(newProd.price) }}</div>
                                    <div class="text-xs text-[#69736A] mt-0.5">Stok: {{ newProd.stock }} unit</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="px-6 py-4 bg-[#F8FAF7] border-t border-[#E6ECE6] flex items-center justify-between gap-2">
                        <button
                            v-if="wizardStep > 1"
                            type="button"
                            @click="wizardStep--"
                            class="px-4 py-2.5 rounded-xl border border-[#D8E2D8] bg-white font-semibold text-sm cursor-pointer"
                        >
                            Kembali
                        </button>
                        <div v-else></div>

                        <div class="flex gap-2">
                            <button
                                v-if="wizardStep === 6"
                                type="button"
                                @click="saveNewProduct('draft')"
                                class="px-4 py-2.5 rounded-xl border border-[#D8E2D8] bg-white font-semibold text-sm cursor-pointer"
                            >
                                Simpan Draft
                            </button>
                            <button
                                v-if="wizardStep < 6"
                                type="button"
                                @click="nextWizardStep"
                                class="px-6 py-2.5 rounded-xl bg-[#164B32] text-white font-semibold text-sm cursor-pointer"
                            >
                                Lanjut
                            </button>
                            <button
                                v-else
                                type="button"
                                @click="saveNewProduct('published')"
                                class="px-6 py-2.5 rounded-xl bg-[#164B32] text-white font-semibold text-sm cursor-pointer"
                            >
                                Terbitkan Produk
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </Teleport>
    </div>
</template>

<script setup>
import { ref, computed, reactive } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import {
    Store,
    ExternalLink,
    PlusCircle,
    Boxes,
    Palette,
    HelpCircle,
    MessageCircle,
    X,
} from 'lucide-vue-next';
import {
    store,
    formatRupiah,
    showToast,
    askConfirm,
    createProductApi,
    deleteProductApi,
    updateStockApi,
    updateOrderStatusApi,
    updateWebsiteApi,
    createConsultationApi,
} from '../../store/ecosystem';

const route = useRoute();
const router = useRouter();

const activeTab = computed({
    get: () => String(route.query.tab || 'beranda'),
    set: (val) => router.replace({ path: '/dasbor-umkm', query: { tab: val } }),
});
const myUmkm = computed(() => store.umkms.find((u) => u.id === store.currentUser.umkmId) || store.umkms[0]);
const myProducts = computed(() => store.products.filter((p) => p.umkmId === myUmkm.value.id));
const myOrders = computed(() => store.orders.filter((o) => o.umkmId === myUmkm.value.id));
const myConsultations = computed(() => store.consultations.filter((c) => c.umkmId === myUmkm.value.id));

const currentAiTool = computed(() => String(route.query.aiTool || 'wa'));
const currentMTab = computed(() => String(route.query.mTab || 'direktori'));

const mentorDirectory = [
    { name: 'Dr. Hendra Kusuma', avatar: 'HK', specialty: 'Agroforestri & Ekspor', bio: 'Mendampingi 30+ KUPS kopi dan hasil hutan bukan kayu menembus pasar ekspor.' },
    { name: 'Ibu Sari Wulandari', avatar: 'SW', specialty: 'Branding & Kemasan', bio: 'Desainer kemasan ramah lingkungan dan strategi foto produk pakai smartphone.' },
    { name: 'Bapak Dimas Prasetyo', avatar: 'DP', specialty: 'Legalitas, PIRT & Halal', bio: 'Membantu pengurusan NIB, PIRT, dan sertifikasi halal gratis untuk UMKM.' },
];
const webinars = [
    { title: 'Digital Marketing untuk UMKM', date: '12 Nov 2026 • Online', speaker: 'Dr. Hendra Kusuma' },
    { title: 'Manajemen Keuangan UMKM', date: '15 Nov 2026 • Online', speaker: 'Ibu Sari Wulandari' },
    { title: 'Standarisasi Produk Unggulan', date: '18 Nov 2026 • Offline', speaker: 'Bapak Dimas Prasetyo' },
];
const mentorBooking = reactive({
    mentorName: 'Dr. Hendra Kusuma',
    topic: '',
    date: 'Kamis, 19 Des 2026 • 10:00 WIB',
});
const mentoringMeta = {
    direktori: ['Direktori Mentor', 'Pilih mentor ahli sesuai bidang kebutuhan usaha Anda.'],
    booking: ['Booking Konsultasi', 'Atur jadwal tatap muka online bersama pendamping PUSGENRI.'],
    online: ['Mentoring Online', 'Masuk ke ruang konsultasi video dengan mentor Anda.'],
    kelas: ['Kelas & Webinar', 'Ikuti pelatihan langsung untuk meningkatkan omzet dan kualitas produk.'],
    modul: ['Modul Pembelajaran', 'Materi ringkas yang mudah dipelajari kapan saja.'],
    legalitas: ['Konsultasi Legalitas Usaha', 'Bantuan pengurusan NIB, PIRT, BPOM, dan sertifikat Halal.'],
    branding: ['Konsultasi Branding & Pemasaran', 'Tingkatkan daya tarik merek, kemasan, dan promosi media sosial.'],
    kualitas: ['Pengembangan Kualitas Produk', 'Standarisasi mutu, keawetan, dan pengemasan pengiriman jarak jauh.'],
    evaluasi: ['Evaluasi Perkembangan UMKM', 'Pantau skor kemajuan pembinaan usaha Anda bersama mentor.'],
    sertifikat: ['Sertifikat Pelatihan', 'Unduh sertifikat resmi program pembinaan PUSGENRI.'],
};
const mentoringTitle = computed(() => mentoringMeta[currentMTab.value]?.[0] || 'Mentorship & Development Center');
const mentoringSubtitle = computed(() => mentoringMeta[currentMTab.value]?.[1] || '');

function goBooking(m) {
    mentorBooking.mentorName = m.name;
    router.push('/dasbor-umkm?tab=mentoring&mTab=booking');
}

async function submitMentorBooking() {
    if (!mentorBooking.topic.trim()) return;
    await createConsultationApi({
        umkmId: myUmkm.value.id,
        mentorName: mentorBooking.mentorName,
        topic: mentorBooking.topic,
        date: mentorBooking.date,
        note: 'Diajukan oleh pelaku UMKM melalui Mode Mentoring.',
    });
    mentorBooking.topic = '';
    showToast('Jadwal konsultasi berhasil dibooking!');
}

const businessPartners = [
    { name: 'Nusantara Impact Ventures', type: 'Investor Dampak', city: 'Jakarta', desc: 'Pendanaan modal kerja & perluasan kapasitas produksi KUPS.' },
    { name: 'Pasar Organik Indonesia', type: 'Mitra Distribusi B2B', city: 'Bandung & Surabaya', desc: 'Menyerap pasokan kopi, madu hutan, dan rempah secara rutin bulanan.' },
];

const aiConfig = reactive({
    waEnabled: true,
    waGreeting: `Halo! Terima kasih sudah menghubungi ${myUmkm.value.name}. Produk kami ready stok, silakan ketik nama produk yang ingin dipesan.`,
    webBotEnabled: true,
    botTone: 'ramah',
    buddyEnabled: true,
    autoReportEnabled: true,
    reportSchedule: 'mingguan',
});

const newOrdersCount = computed(() => myOrders.value.filter((o) => o.status === 'Pesanan Baru').length);
const lowStockProducts = computed(() => myProducts.value.filter((p) => p.stock <= 5));
const totalSales = computed(() => myOrders.value.reduce((s, o) => s + o.total, 0));

const salesTrend = [
    { label: 'Jul', short: '1,8jt', pct: 35 },
    { label: 'Agu', short: '2,4jt', pct: 48 },
    { label: 'Sep', short: '3,1jt', pct: 60 },
    { label: 'Okt', short: '3,9jt', pct: 74 },
    { label: 'Nov', short: '4,6jt', pct: 86 },
    { label: 'Des', short: '5,4jt', pct: 100 },
];

const categorySales = [
    { name: 'Produk Utama', pct: 58, color: 'bg-[#164B32]' },
    { name: 'Produk Turunan / Olahan', pct: 27, color: 'bg-[#2D7A4A]' },
    { name: 'Paket Hampers / Bundling', pct: 15, color: 'bg-[#D5A85A]' },
];

// Produksi state
const prodBatch = reactive({
    productId: myProducts.value[0]?.id || '',
    qty: 15,
    note: 'Panen & pengemasan batch baru',
});
const productionBatches = ref([
    { id: 'b1', productName: myProducts.value[0]?.name || 'Produk Utama', qty: 25, date: '2 hari lalu', note: 'Batch awal Desember' },
]);

async function recordProduction() {
    const target = myProducts.value.find((p) => p.id === prodBatch.productId);
    if (!target) return;
    const nextStock = target.stock + Number(prodBatch.qty || 0);
    await updateStockApi(target.id, nextStock);
    productionBatches.value.unshift({
        id: 'b-' + Date.now(),
        productName: target.name,
        qty: prodBatch.qty,
        date: 'Baru saja',
        note: prodBatch.note || 'Produksi baru',
    });
    showToast(`Produksi +${prodBatch.qty} unit dicatat. Stok ${target.name} kini ${nextStock}.`);
}

// Pelanggan list derived from orders
const customerList = computed(() => {
    const map = {};
    for (const o of myOrders.value) {
        if (!map[o.buyerName]) {
            map[o.buyerName] = { name: o.buyerName, city: o.buyerCity, orderCount: 0, totalSpend: 0 };
        }
        map[o.buyerName].orderCount++;
        map[o.buyerName].totalSpend += o.total;
    }
    return Object.values(map);
});

// Keuangan state
const expenses = ref([
    { id: 'e1', label: 'Kemasan & Label Produk', amount: 125000, date: 'Kemarin' },
    { id: 'e2', label: 'Biaya Kirim Bahan Baku', amount: 65000, date: '4 hari lalu' },
]);
const expenseForm = reactive({ label: '', amount: 50000 });
const totalExpense = computed(() => expenses.value.reduce((s, e) => s + e.amount, 0));
const financeLedger = computed(() => [
    ...myOrders.value.map((o) => ({ id: o.id, label: `Penjualan ${o.id} (${o.buyerName})`, amount: o.total, date: o.createdAt, type: 'in' })),
    ...expenses.value.map((e) => ({ ...e, type: 'out' })),
]);

function addExpense() {
    expenses.value.unshift({
        id: 'e-' + Date.now(),
        label: expenseForm.label,
        amount: Number(expenseForm.amount),
        date: 'Baru saja',
    });
    expenseForm.label = '';
    showToast('Catatan pengeluaran disimpan.');
}

function downloadCsvReport() {
    const rows = [
        ['Produk', 'Harga', 'Stok', 'Terjual'],
        ...myProducts.value.map((p) => [p.name, p.price, p.stock, p.sold]),
    ];
    const csv = rows.map((r) => r.join(',')).join('\n');
    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `laporan-${myUmkm.value.id}.csv`;
    a.click();
    URL.revokeObjectURL(url);
    showToast('Laporan CSV berhasil diunduh.');
}

// Website customizer
const templates = [
    { id: 'natural', name: 'Natural & Organic', desc: 'Nuansa hijau hutan lembut' },
    { id: 'modern', name: 'Modern & Minimal', desc: 'Bersih dan kontemporer' },
    { id: 'artisan', name: 'Artisan & Heritage', desc: 'Hangat dan bernuansa tradisi' },
    { id: 'terracotta', name: 'Earthy Terracotta', desc: 'Hangat bernuansa tanah liat' },
    { id: 'royal', name: 'Royal Nusantara', desc: 'Elegan dengan aksen indigo' },
    { id: 'fresh', name: 'Fresh Market', desc: 'Cerah, segar & penuh energi' },
];
const brandColors = [
    { hex: '#164B32', label: 'Hijau Hutan' },
    { hex: '#2D7A4A', label: 'Hijau Daun' },
    { hex: '#8B5A2B', label: 'Cokelat Kayu' },
    { hex: '#5C4033', label: 'Kopi Tua' },
    { hex: '#B45309', label: 'Emas Nusantara' },
    { hex: '#C2410C', label: 'Terracotta' },
    { hex: '#0369A1', label: 'Biru Laut' },
    { hex: '#6D28D9', label: 'Ungu Anggrek' },
];
const heroStyles = [
    { id: 'split', label: 'Foto di Kanan' },
    { id: 'full', label: 'Banner Penuh' },
    { id: 'minimal', label: 'Minimalis' },
];
const defaultSections = [
    { id: 'hero', label: 'Banner Utama', enabled: true },
    { id: 'highlights', label: 'Keunggulan Usaha', enabled: true },
    { id: 'products', label: 'Katalog Produk', enabled: true },
    { id: 'story', label: 'Tentang & Cerita Kami', enabled: true },
    { id: 'testimonials', label: 'Testimoni Pembeli', enabled: true },
    { id: 'contact', label: 'Kontak & Instagram', enabled: true },
];
const existingWc = myUmkm.value.websiteConfig || {};
const siteDraft = reactive({
    template: myUmkm.value.template,
    brandColor: myUmkm.value.brandColor,
    tagline: myUmkm.value.tagline,
    story: myUmkm.value.story,
    bannerImage: myUmkm.value.bannerImage,
    logoUrl: existingWc.logoUrl || '',
    heroStyle: existingWc.heroStyle || 'split',
    heroTitle: existingWc.heroTitle || myUmkm.value.name,
    heroCtaText: existingWc.heroCtaText || 'Lihat Produk Kami',
    instagram: existingWc.instagram || `@${myUmkm.value.id.replace(/-/g, '')}.id`,
    openHours: existingWc.openHours || 'Senin - Sabtu, 08:00 - 17:00 WIB',
    storeAddress: existingWc.storeAddress || myUmkm.value.storeAddress || '',
    articleTitle: existingWc.articleTitle || 'Panen Raya & Pengolahan Alami Terbaru',
    articleBody: existingWc.articleBody || 'Produk kami diolah langsung oleh masyarakat lokal dengan menjaga kelestarian hutan.',
    articlesList: existingWc.articlesList ? [...existingWc.articlesList] : [],
    gallery: existingWc.gallery?.length ? [...existingWc.gallery] : [myUmkm.value.bannerImage, '/images/prod-madu.jpg', '/images/prod-bambu.jpg'],
    videoUrl: existingWc.videoUrl || '',
    featuredTestimonial: existingWc.featuredTestimonial || 'Kualitasnya sangat bagus, kemasan rapi dan pengiriman cepat!',
    featuredTestimonialAuthor: existingWc.featuredTestimonialAuthor || 'Ibu Rina, Jakarta',
    highlights: existingWc.highlights?.length
        ? [...existingWc.highlights]
        : ['100% Produk Asli Daerah', 'Kualitas Terjaga & Higienis', 'Pengiriman ke Seluruh Indonesia'],
    sections: existingWc.sections?.length
        ? JSON.parse(JSON.stringify(existingWc.sections))
        : JSON.parse(JSON.stringify(defaultSections)),
});

function moveSection(index, dir) {
    const target = index + dir;
    if (target < 0 || target >= siteDraft.sections.length) return;
    const item = siteDraft.sections.splice(index, 1)[0];
    siteDraft.sections.splice(target, 0, item);
}

async function uploadBrandLogo(e) {
    const file = e.target.files?.[0];
    if (!file) return;
    const fd = new FormData();
    fd.append('image', file);
    try {
        const res = await fetch('/api/upload', { method: 'POST', body: fd });
        if (!res.ok) throw new Error();
        const data = await res.json();
        siteDraft.logoUrl = data.url;
        showToast('Logo merek berhasil diunggah.');
    } catch {
        showToast('Gagal mengunggah logo.', 'error');
    }
}

async function uploadBannerPhoto(e) {
    const file = e.target.files?.[0];
    if (!file) return;
    const fd = new FormData();
    fd.append('image', file);
    try {
        const res = await fetch('/api/upload', { method: 'POST', body: fd });
        if (!res.ok) throw new Error();
        const data = await res.json();
        siteDraft.bannerImage = data.url;
        showToast('Foto banner berhasil diperbarui.');
    } catch {
        showToast('Gagal mengunggah foto banner.', 'error');
    }
}

async function uploadGalleryPhoto(e) {
    const file = e.target.files?.[0];
    if (!file) return;
    const fd = new FormData();
    fd.append('image', file);
    try {
        const res = await fetch('/api/upload', { method: 'POST', body: fd });
        if (!res.ok) throw new Error();
        const data = await res.json();
        siteDraft.gallery.push(data.url);
        showToast('Foto ditambahkan ke galeri website.');
    } catch {
        showToast('Gagal mengunggah foto galeri.', 'error');
    }
}

const newArticle = reactive({
    title: '',
    category: 'Panen & Produksi',
    body: '',
    cover: '',
});

async function uploadArticleCover(e) {
    const file = e.target.files?.[0];
    if (!file) return;
    const fd = new FormData();
    fd.append('image', file);
    try {
        const res = await fetch('/api/upload', { method: 'POST', body: fd });
        if (!res.ok) throw new Error();
        const data = await res.json();
        newArticle.cover = data.url;
        showToast('Foto sampul artikel berhasil diunggah.');
    } catch {
        showToast('Gagal mengunggah sampul artikel.', 'error');
    }
}

async function publishNewArticle() {
    if (!newArticle.title.trim() || !newArticle.body.trim()) {
        showToast('Mohon isi judul dan isi artikel terlebih dahulu.', 'error');
        return;
    }
    siteDraft.articlesList.unshift({
        id: 'art-' + Date.now(),
        title: newArticle.title.trim(),
        category: newArticle.category,
        body: newArticle.body.trim(),
        cover: newArticle.cover || siteDraft.bannerImage,
        date: new Date().toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' }),
    });
    newArticle.title = '';
    newArticle.body = '';
    newArticle.cover = '';
    await saveWebsiteSettings();
    showToast('Artikel berhasil diterbitkan dan tampil di halaman /cerita!');
}

async function removeArticle(idx) {
    siteDraft.articlesList.splice(idx, 1);
    await saveWebsiteSettings();
}

function copyStoreLink() {
    const url = `${window.location.origin}/toko/${myUmkm.value.id}`;
    navigator.clipboard?.writeText(url);
    showToast('Link website disalin! Siap dipasang di bio Instagram.');
}

async function saveWebsiteSettings() {
    try {
        await updateWebsiteApi(myUmkm.value.id, {
            template: siteDraft.template,
            brandColor: siteDraft.brandColor,
            tagline: siteDraft.tagline,
            story: siteDraft.story,
            bannerImage: siteDraft.bannerImage,
            websiteConfig: {
                logoUrl: siteDraft.logoUrl,
                heroStyle: siteDraft.heroStyle,
                heroTitle: siteDraft.heroTitle,
                heroCtaText: siteDraft.heroCtaText,
                instagram: siteDraft.instagram,
                openHours: siteDraft.openHours,
                storeAddress: siteDraft.storeAddress,
                articleTitle: siteDraft.articleTitle,
                articleBody: siteDraft.articleBody,
                articlesList: siteDraft.articlesList,
                gallery: siteDraft.gallery,
                videoUrl: siteDraft.videoUrl,
                featuredTestimonial: siteDraft.featuredTestimonial,
                featuredTestimonialAuthor: siteDraft.featuredTestimonialAuthor,
                highlights: siteDraft.highlights,
                sections: siteDraft.sections,
            },
        });
        showToast('Website berhasil diperbarui & diterbitkan!');
    } catch {
        showToast('Gagal menyimpan perubahan website.', 'error');
    }
}

// Stock & Orders
async function changeStock(prod, delta) {
    const nextStock = Math.max(0, prod.stock + delta);
    try {
        await updateStockApi(prod.id, nextStock);
        showToast(`Stok ${prod.name} diperbarui menjadi ${nextStock}.`);
    } catch {
        showToast('Gagal memperbarui stok.', 'error');
    }
}

async function updateOrderStatus(order, status) {
    try {
        await updateOrderStatusApi(order.id, status);
        showToast(`Status pesanan ${order.id} diubah menjadi "${status}".`);
    } catch {
        showToast('Gagal memperbarui status pesanan.', 'error');
    }
}

function confirmDeleteProduct(prod) {
    askConfirm({
        title: 'Hapus Produk?',
        message: `Apakah Anda yakin ingin menghapus produk "${prod.name}"?`,
        confirmText: 'Ya, Hapus',
        cancelText: 'Kembali',
        danger: true,
        onConfirm: async () => {
            try {
                await deleteProductApi(prod.id);
                showToast('Produk berhasil dihapus dari database.');
            } catch {
                showToast('Gagal menghapus produk.', 'error');
            }
        },
    });
}

// Add Product Wizard
const wizardOpen = ref(false);
const wizardStep = ref(1);
const samplePhotos = [
    { url: 'https://images.unsplash.com/photo-1559056199-641a0ac8b55e?auto=format&fit=crop&w=700&q=80', label: 'Kopi' },
    { url: '/images/prod-madu.jpg', label: 'Madu' },
    { url: '/images/prod-kunyit.jpg', label: 'Rempah' },
    { url: '/images/prod-bambu.jpg', label: 'Bambu' },
];
const newProd = reactive({
    name: '',
    image: '/images/prod-madu.jpg',
    price: 50000,
    stock: 20,
    description: '',
});

function openWizard() {
    wizardStep.value = 1;
    newProd.name = '';
    newProd.price = 50000;
    newProd.stock = 20;
    newProd.description = '';
    wizardOpen.value = true;
}

function nextWizardStep() {
    if (wizardStep.value === 1 && !newProd.name.trim()) {
        showToast('Mohon isi nama produk terlebih dahulu.', 'error');
        return;
    }
    wizardStep.value++;
}

async function uploadProductPhoto(e) {
    const file = e.target.files?.[0];
    if (!file) return;
    const fd = new FormData();
    fd.append('image', file);
    try {
        const res = await fetch('/api/upload', { method: 'POST', body: fd });
        if (!res.ok) throw new Error();
        const data = await res.json();
        newProd.image = data.url;
        showToast('Foto produk berhasil diunggah.');
    } catch {
        showToast('Gagal mengunggah foto.', 'error');
    }
}

async function saveNewProduct(status) {
    try {
        await createProductApi({
            umkmId: myUmkm.value.id,
            name: newProd.name || 'Produk Baru UMKM',
            category: myUmkm.value.category || 'kehutanan',
            price: Number(newProd.price) || 50000,
            stock: Number(newProd.stock) || 10,
            image: newProd.image,
            description: newProd.description || 'Produk unggulan langsung dari UMKM binaan PUSGENRI.',
            region: myUmkm.value.province,
            status,
        });
        wizardOpen.value = false;
        activeTab.value = 'produk';
        showToast(status === 'published' ? 'Produk berhasil disimpan ke database dan langsung tayang!' : 'Produk disimpan sebagai draft.');
    } catch {
        showToast('Gagal menyimpan produk baru.', 'error');
    }
}
</script>
