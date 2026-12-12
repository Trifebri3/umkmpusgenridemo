<template>
    <header class="sticky top-0 z-40 bg-white border-b border-[#E6ECE6]">
        <!-- Main Public Navbar (Benchmark Style) -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
            <!-- Left: Brand + Nav Links -->
            <div class="flex items-center gap-6 shrink-0">
                <router-link to="/" class="flex flex-col leading-none shrink-0">
                    <span class="font-display font-extrabold text-[#164B32] text-lg tracking-tight">
                        UMKM
                    </span>
                    <span class="font-display font-semibold text-[#2D7A4A] text-[10px] tracking-[0.18em] uppercase mt-0.5">
                        PUSGENRI
                    </span>
                </router-link>

                <nav class="hidden lg:flex items-center gap-5 text-sm font-medium whitespace-nowrap">
                    <router-link
                        to="/"
                        class="py-5 border-b-2 transition-colors"
                        :class="$route.path === '/' ? 'border-[#164B32] text-[#164B32] font-semibold' : 'border-transparent text-[#69736A] hover:text-[#202820]'"
                    >
                        Beranda
                    </router-link>
                    <router-link
                        to="/katalog"
                        class="py-5 border-b-2 transition-colors"
                        :class="$route.path === '/katalog' ? 'border-[#164B32] text-[#164B32] font-semibold' : 'border-transparent text-[#69736A] hover:text-[#202820]'"
                    >
                        Katalog
                    </router-link>
                    <router-link
                        to="/promo"
                        class="py-5 border-b-2 transition-colors"
                        :class="$route.path === '/promo' ? 'border-[#164B32] text-[#164B32] font-semibold' : 'border-transparent text-[#69736A] hover:text-[#202820]'"
                    >
                        Promo
                    </router-link>
                    <router-link
                        to="/umkm"
                        class="py-5 border-b-2 transition-colors"
                        :class="$route.path === '/umkm' ? 'border-[#164B32] text-[#164B32] font-semibold' : 'border-transparent text-[#69736A] hover:text-[#202820]'"
                    >
                        UMKM Terkurasi
                    </router-link>
                    <router-link
                        to="/peta"
                        class="py-5 border-b-2 transition-colors"
                        :class="$route.path === '/peta' ? 'border-[#164B32] text-[#164B32] font-semibold' : 'border-transparent text-[#69736A] hover:text-[#202820]'"
                    >
                        Peta UMKM
                    </router-link>
                    <router-link
                        to="/cerita"
                        class="py-5 border-b-2 transition-colors"
                        :class="$route.path === '/cerita' ? 'border-[#164B32] text-[#164B32] font-semibold' : 'border-transparent text-[#69736A] hover:text-[#202820]'"
                    >
                        Cerita Produk
                    </router-link>
                </nav>
            </div>

            <!-- Center-right: Search Bar -->
            <form @submit.prevent="submitSearch" class="flex-1 max-w-sm hidden md:block">
                <div class="relative">
                    <input
                        v-model="store.searchQuery"
                        type="text"
                        placeholder="Cari produk, UMKM, atau kategori..."
                        class="w-full pl-4 pr-10 py-2 rounded-full bg-[#F8FAF7] border border-[#E0E7E0] text-sm text-[#202820] placeholder-[#69736A] focus:outline-none focus:border-[#164B32] focus:bg-white transition-colors"
                    />
                    <button
                        type="submit"
                        aria-label="Cari produk"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-[#69736A] hover:text-[#164B32]"
                    >
                        <Search class="w-4 h-4" />
                    </button>
                </div>
            </form>

            <!-- Right Icons -->
            <div class="flex items-center gap-2 sm:gap-3">
                <button
                    type="button"
                    @click="$router.push('/pesanan')"
                    title="Pesanan Saya"
                    class="hidden sm:flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-medium text-[#69736A] hover:text-[#164B32] hover:bg-[#F8FAF7] transition-colors cursor-pointer"
                >
                    <Package class="w-4 h-4" />
                    <span class="hidden xl:inline">Pesanan</span>
                </button>

                <button
                    type="button"
                    @click="$router.push('/katalog?favorit=1')"
                    aria-label="Produk Disukai"
                    class="relative w-9 h-9 rounded-full hover:bg-[#F8FAF7] flex items-center justify-center text-[#202820] cursor-pointer"
                >
                    <Heart class="w-5 h-5" />
                    <span
                        v-if="store.wishlist.length > 0"
                        class="absolute -top-0.5 -right-0.5 w-4 h-4 rounded-full bg-rose-500 text-white text-[10px] font-bold flex items-center justify-center"
                    >
                        {{ store.wishlist.length }}
                    </span>
                </button>

                <button
                    type="button"
                    @click="store.cartOpen = true"
                    aria-label="Keranjang Belanja"
                    class="relative w-9 h-9 rounded-full hover:bg-[#F8FAF7] flex items-center justify-center text-[#202820] cursor-pointer"
                >
                    <ShoppingCart class="w-5 h-5" />
                    <span
                        v-if="cartCount > 0"
                        class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1 rounded-full bg-[#164B32] text-white text-[10px] font-bold flex items-center justify-center"
                    >
                        {{ cartCount }}
                    </span>
                </button>

                <!-- Account / Login Page Button -->
                <button
                    v-if="!store.isAuthenticated"
                    type="button"
                    @click="$router.push('/login')"
                    class="px-4 py-2 rounded-full bg-[#164B32] hover:bg-[#2D7A4A] text-white text-xs font-semibold transition-colors cursor-pointer shrink-0"
                >
                    Masuk / Daftar
                </button>

                <div v-else class="flex items-center gap-1.5 shrink-0">
                    <button
                        type="button"
                        @click="$router.push('/login')"
                        class="flex items-center gap-2 pl-1.5 pr-3 py-1 rounded-full border border-[#E0E7E0] hover:border-[#164B32] bg-[#F8FAF7] transition-colors cursor-pointer"
                    >
                        <div class="w-7 h-7 rounded-full bg-[#164B32] text-white text-xs font-bold flex items-center justify-center shrink-0">
                            {{ store.currentUser.avatar }}
                        </div>
                        <div class="hidden sm:block text-left leading-tight">
                            <div class="text-xs font-semibold text-[#202820] max-w-[110px] truncate">
                                {{ store.currentUser.name }}
                            </div>
                            <div class="text-[10px] text-[#2D7A4A] font-medium max-w-[110px] truncate">
                                {{ store.currentUser.roleLabel || store.currentUser.role }}
                            </div>
                        </div>
                    </button>
                    <button
                        type="button"
                        @click="handleLogout"
                        title="Keluar"
                        class="px-2.5 py-1.5 rounded-full border border-[#E0E7E0] hover:bg-rose-50 hover:text-rose-700 hover:border-rose-200 text-[11px] font-semibold text-[#69736A] transition-colors cursor-pointer"
                    >
                        Keluar
                    </button>
                </div>

                <!-- Mobile Menu Toggle -->
                <button
                    type="button"
                    @click="mobileMenuOpen = !mobileMenuOpen"
                    class="lg:hidden w-9 h-9 rounded-full hover:bg-[#F8FAF7] flex items-center justify-center text-[#202820]"
                    aria-label="Menu"
                >
                    <Menu class="w-5 h-5" />
                </button>
            </div>
        </div>

        <!-- Mobile Search & Menu -->
        <div v-if="mobileMenuOpen" class="lg:hidden border-t border-[#E6ECE6] bg-white px-4 py-3 space-y-3">
            <form @submit.prevent="submitSearch" class="relative">
                <input
                    v-model="store.searchQuery"
                    type="text"
                    placeholder="Cari produk, UMKM, atau kategori..."
                    class="w-full pl-4 pr-10 py-2.5 rounded-xl bg-[#F8FAF7] border border-[#E0E7E0] text-sm"
                />
                <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 text-[#69736A]">
                    <Search class="w-4 h-4" />
                </button>
            </form>
            <div class="grid grid-cols-2 gap-2 text-sm font-medium">
                <router-link @click="mobileMenuOpen = false" to="/" class="px-3 py-2 rounded-xl bg-[#F8FAF7]">Beranda</router-link>
                <router-link @click="mobileMenuOpen = false" to="/katalog" class="px-3 py-2 rounded-xl bg-[#F8FAF7]">Katalog</router-link>
                <router-link @click="mobileMenuOpen = false" to="/promo" class="px-3 py-2 rounded-xl bg-[#F8FAF7]">Promo</router-link>
                <router-link @click="mobileMenuOpen = false" to="/umkm" class="px-3 py-2 rounded-xl bg-[#F8FAF7]">UMKM Terkurasi</router-link>
                <router-link @click="mobileMenuOpen = false" to="/cerita" class="px-3 py-2 rounded-xl bg-[#F8FAF7]">Cerita Produk</router-link>
                <router-link @click="mobileMenuOpen = false" to="/pesanan" class="px-3 py-2 rounded-xl bg-[#F8FAF7]">Pesanan Saya</router-link>
            </div>
        </div>

        <!-- Ecosystem Portal Bar (Visible only when logged in as non-buyer role) -->
        <div
            v-if="store.isAuthenticated && store.currentUser.role !== 'buyer'"
            class="bg-[#E6F0E6]/80 border-t border-[#D3E3D3] px-4 sm:px-6 py-2"
        >
            <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-2 text-xs">
                <div class="flex flex-wrap items-center gap-1.5">
                    <span class="font-semibold text-[#164B32] mr-1 hidden sm:inline">Portal Ekosistem:</span>
                    <router-link
                        to="/"
                        class="px-3 py-1.5 rounded-lg font-medium transition-colors"
                        :class="$route.path === '/' || $route.path === '/katalog' ? 'bg-[#164B32] text-white' : 'bg-white text-[#164B32] hover:bg-white/80'"
                    >
                        Marketplace Publik
                    </router-link>

                    <router-link
                        v-if="store.currentUser.role === 'public' && store.currentUser.umkmId"
                        :to="`/toko/${store.currentUser.umkmId}`"
                        class="px-3 py-1.5 rounded-lg font-medium transition-colors"
                        :class="$route.path.startsWith('/toko') ? 'bg-[#164B32] text-white' : 'bg-white text-[#164B32] hover:bg-white/80'"
                    >
                        Website Toko Saya
                    </router-link>

                    <router-link
                        v-if="store.currentUser.role === 'public'"
                        to="/dasbor-umkm"
                        class="px-3 py-1.5 rounded-lg font-medium transition-colors"
                        :class="$route.path === '/dasbor-umkm' || $route.path === '/umkm/verifikasi' ? 'bg-[#164B32] text-white' : 'bg-white text-[#164B32] hover:bg-white/80'"
                    >
                        Dasbor UMKM Binaan
                    </router-link>

                    <router-link
                        v-if="store.currentUser.role === 'admin_wilayah'"
                        to="/admin-wilayah"
                        class="px-3 py-1.5 rounded-lg font-medium transition-colors"
                        :class="$route.path === '/admin-wilayah' ? 'bg-[#164B32] text-white' : 'bg-white text-[#164B32] hover:bg-white/80'"
                    >
                        Dasbor Admin Wilayah
                    </router-link>

                    <router-link
                        v-if="store.currentUser.role === 'mentor'"
                        to="/mentorship"
                        class="px-3 py-1.5 rounded-lg font-medium transition-colors"
                        :class="$route.path === '/mentorship' ? 'bg-[#164B32] text-white' : 'bg-white text-[#164B32] hover:bg-white/80'"
                    >
                        Dasbor Mentor
                    </router-link>

                    <router-link
                        v-if="store.currentUser.role === 'mitra'"
                        to="/mitra"
                        class="px-3 py-1.5 rounded-lg font-medium transition-colors"
                        :class="$route.path === '/mitra' ? 'bg-[#164B32] text-white' : 'bg-white text-[#164B32] hover:bg-white/80'"
                    >
                        Dasbor Mitra / Investor
                    </router-link>

                    <router-link
                        v-if="store.currentUser.role === 'superadmin'"
                        to="/command-center"
                        class="px-3 py-1.5 rounded-lg font-medium transition-colors"
                        :class="$route.path === '/command-center' ? 'bg-[#164B32] text-white' : 'bg-white text-[#164B32] hover:bg-white/80'"
                    >
                        Command Center Pusat
                    </router-link>
                </div>

                <div class="flex items-center gap-2">
                    <button
                        type="button"
                        @click="toggleElderlyMode"
                        class="px-3 py-1.5 rounded-lg font-semibold border transition-colors cursor-pointer flex items-center gap-1.5"
                        :class="store.elderlyMode ? 'bg-[#164B32] text-white border-[#164B32]' : 'bg-white text-[#202820] border-[#D3E3D3]'"
                    >
                        <Eye class="w-3.5 h-3.5" />
                        <span>{{ store.elderlyMode ? 'Teks Besar: Aktif' : 'Mode Ramah Lansia' }}</span>
                    </button>
                </div>
            </div>
        </div>
    </header>
</template>

<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import { Search, Heart, ShoppingCart, Package, Menu, Eye } from 'lucide-vue-next';
import { store, cartCount, persistState, showToast, logoutApi } from '../store/ecosystem';

const router = useRouter();
const mobileMenuOpen = ref(false);

async function handleLogout() {
    await logoutApi();
    showToast('Anda telah keluar dari akun.');
    router.push('/');
}

function submitSearch() {
    mobileMenuOpen.value = false;
    router.push('/katalog');
}

function toggleElderlyMode() {
    store.elderlyMode = !store.elderlyMode;
    persistState();
    showToast(store.elderlyMode ? 'Mode Ramah Lansia (teks & tombol besar) diaktifkan.' : 'Mode tampilan standar diaktifkan.');
}
</script>
