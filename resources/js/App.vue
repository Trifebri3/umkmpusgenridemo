<template>
    <div>
        <!-- ISOLATED ROLE DASHBOARD LAYOUT (Sidebar + Dedicated Header, No Public Menu) -->
        <DashboardShell v-if="$route.meta?.layout === 'dashboard'">
            <router-view />
        </DashboardShell>

        <!-- PURE WHITE-LABEL UMKM STOREFRONT (No PUSGENRI Navbar/Footer) -->
        <div v-else-if="$route.meta?.layout === 'storefront'" class="min-h-screen bg-white text-[#202820]">
            <router-view />
            <!-- Mobile Bottom Navigation Bar (Native App Feel) -->
            <nav class="lg:hidden fixed bottom-0 inset-x-0 z-40 bg-white/95 backdrop-blur-md border-t border-[#E6ECE6] px-2 py-1.5 grid grid-cols-5 gap-1">
                <router-link
                    to="/"
                    class="flex flex-col items-center justify-center py-1 rounded-xl text-[10px] font-semibold"
                    :class="$route.path === '/' ? 'text-[#164B32]' : 'text-[#69736A]'"
                >
                    <Home class="w-5 h-5 mb-0.5" />
                    <span>Beranda</span>
                </router-link>
                <router-link
                    to="/katalog"
                    class="flex flex-col items-center justify-center py-1 rounded-xl text-[10px] font-semibold"
                    :class="$route.path === '/katalog' ? 'text-[#164B32]' : 'text-[#69736A]'"
                >
                    <LayoutGrid class="w-5 h-5 mb-0.5" />
                    <span>Katalog</span>
                </router-link>
                <router-link
                    to="/peta"
                    class="flex flex-col items-center justify-center py-1 rounded-xl text-[10px] font-semibold"
                    :class="$route.path === '/peta' ? 'text-[#164B32]' : 'text-[#69736A]'"
                >
                    <MapPin class="w-5 h-5 mb-0.5" />
                    <span>Peta</span>
                </router-link>
                <button
                    type="button"
                    @click="store.cartOpen = true"
                    class="relative flex flex-col items-center justify-center py-1 rounded-xl text-[10px] font-semibold text-[#69736A]"
                >
                    <ShoppingCart class="w-5 h-5 mb-0.5" />
                    <span>Keranjang</span>
                    <span
                        v-if="cartCount > 0"
                        class="absolute top-0.5 right-3 min-w-[16px] h-4 px-1 rounded-full bg-[#164B32] text-white text-[9px] font-bold flex items-center justify-center"
                    >
                        {{ cartCount }}
                    </span>
                </button>
                <router-link
                    to="/login"
                    class="flex flex-col items-center justify-center py-1 rounded-xl text-[10px] font-semibold"
                    :class="$route.path === '/login' ? 'text-[#164B32]' : 'text-[#69736A]'"
                >
                    <User class="w-5 h-5 mb-0.5" />
                    <span>{{ store.isAuthenticated ? 'Akun' : 'Masuk' }}</span>
                </router-link>
            </nav>
        </div>

        <!-- PUBLIC & BUYER LAYOUT -->
        <div v-else :class="{ 'elderly-mode': store.elderlyMode }" class="min-h-screen flex flex-col bg-[#F8FAF7] text-[#202820] pb-16 lg:pb-0">
            <Navbar />

            <main class="flex-1">
                <router-view />
            </main>

            <!-- Clean Public Footer -->
            <footer class="bg-white border-t border-[#E6ECE6] mt-16">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 py-10 grid grid-cols-1 md:grid-cols-4 gap-8 text-sm">
                    <div class="md:col-span-2">
                        <div class="flex flex-col leading-none mb-3">
                            <span class="font-display font-extrabold text-[#164B32] text-lg">UMKM</span>
                            <span class="font-display font-semibold text-[#2D7A4A] text-[10px] tracking-[0.18em] uppercase mt-0.5">PUSGENRI</span>
                            <!-- Mobile Bottom Navigation Bar (Native App Feel) -->
            <nav class="lg:hidden fixed bottom-0 inset-x-0 z-40 bg-white/95 backdrop-blur-md border-t border-[#E6ECE6] px-2 py-1.5 grid grid-cols-5 gap-1">
                <router-link
                    to="/"
                    class="flex flex-col items-center justify-center py-1 rounded-xl text-[10px] font-semibold"
                    :class="$route.path === '/' ? 'text-[#164B32]' : 'text-[#69736A]'"
                >
                    <Home class="w-5 h-5 mb-0.5" />
                    <span>Beranda</span>
                </router-link>
                <router-link
                    to="/katalog"
                    class="flex flex-col items-center justify-center py-1 rounded-xl text-[10px] font-semibold"
                    :class="$route.path === '/katalog' ? 'text-[#164B32]' : 'text-[#69736A]'"
                >
                    <LayoutGrid class="w-5 h-5 mb-0.5" />
                    <span>Katalog</span>
                </router-link>
                <router-link
                    to="/peta"
                    class="flex flex-col items-center justify-center py-1 rounded-xl text-[10px] font-semibold"
                    :class="$route.path === '/peta' ? 'text-[#164B32]' : 'text-[#69736A]'"
                >
                    <MapPin class="w-5 h-5 mb-0.5" />
                    <span>Peta</span>
                </router-link>
                <button
                    type="button"
                    @click="store.cartOpen = true"
                    class="relative flex flex-col items-center justify-center py-1 rounded-xl text-[10px] font-semibold text-[#69736A]"
                >
                    <ShoppingCart class="w-5 h-5 mb-0.5" />
                    <span>Keranjang</span>
                    <span
                        v-if="cartCount > 0"
                        class="absolute top-0.5 right-3 min-w-[16px] h-4 px-1 rounded-full bg-[#164B32] text-white text-[9px] font-bold flex items-center justify-center"
                    >
                        {{ cartCount }}
                    </span>
                </button>
                <router-link
                    to="/login"
                    class="flex flex-col items-center justify-center py-1 rounded-xl text-[10px] font-semibold"
                    :class="$route.path === '/login' ? 'text-[#164B32]' : 'text-[#69736A]'"
                >
                    <User class="w-5 h-5 mb-0.5" />
                    <span>{{ store.isAuthenticated ? 'Akun' : 'Masuk' }}</span>
                </router-link>
            </nav>
        </div>
                        <p class="text-[#69736A] max-w-md leading-relaxed">
                            Menghubungkan produk unggulan UMKM kehutanan dan masyarakat lokal dari seluruh Indonesia langsung ke rumah Anda.
                        </p>
                        <p class="text-xs text-[#69736A] mt-3">
                            *Prototype Ekosistem Digital UMKM Binaan PUSGENRI — Kementerian Kehutanan (Data Simulasi).
                        </p>
                        <!-- Mobile Bottom Navigation Bar (Native App Feel) -->
            <nav class="lg:hidden fixed bottom-0 inset-x-0 z-40 bg-white/95 backdrop-blur-md border-t border-[#E6ECE6] px-2 py-1.5 grid grid-cols-5 gap-1">
                <router-link
                    to="/"
                    class="flex flex-col items-center justify-center py-1 rounded-xl text-[10px] font-semibold"
                    :class="$route.path === '/' ? 'text-[#164B32]' : 'text-[#69736A]'"
                >
                    <Home class="w-5 h-5 mb-0.5" />
                    <span>Beranda</span>
                </router-link>
                <router-link
                    to="/katalog"
                    class="flex flex-col items-center justify-center py-1 rounded-xl text-[10px] font-semibold"
                    :class="$route.path === '/katalog' ? 'text-[#164B32]' : 'text-[#69736A]'"
                >
                    <LayoutGrid class="w-5 h-5 mb-0.5" />
                    <span>Katalog</span>
                </router-link>
                <router-link
                    to="/peta"
                    class="flex flex-col items-center justify-center py-1 rounded-xl text-[10px] font-semibold"
                    :class="$route.path === '/peta' ? 'text-[#164B32]' : 'text-[#69736A]'"
                >
                    <MapPin class="w-5 h-5 mb-0.5" />
                    <span>Peta</span>
                </router-link>
                <button
                    type="button"
                    @click="store.cartOpen = true"
                    class="relative flex flex-col items-center justify-center py-1 rounded-xl text-[10px] font-semibold text-[#69736A]"
                >
                    <ShoppingCart class="w-5 h-5 mb-0.5" />
                    <span>Keranjang</span>
                    <span
                        v-if="cartCount > 0"
                        class="absolute top-0.5 right-3 min-w-[16px] h-4 px-1 rounded-full bg-[#164B32] text-white text-[9px] font-bold flex items-center justify-center"
                    >
                        {{ cartCount }}
                    </span>
                </button>
                <router-link
                    to="/login"
                    class="flex flex-col items-center justify-center py-1 rounded-xl text-[10px] font-semibold"
                    :class="$route.path === '/login' ? 'text-[#164B32]' : 'text-[#69736A]'"
                >
                    <User class="w-5 h-5 mb-0.5" />
                    <span>{{ store.isAuthenticated ? 'Akun' : 'Masuk' }}</span>
                </router-link>
            </nav>
        </div>

                    <div>
                        <h4 class="font-display font-bold text-[#202820] mb-3">Jelajahi</h4>
                        <ul class="space-y-2 text-[#69736A]">
                            <li><router-link to="/katalog" class="hover:text-[#164B32]">Katalog Produk</router-link></li>
                            <li><router-link to="/promo" class="hover:text-[#164B32]">Promo Spesial</router-link></li>
                            <li><router-link to="/umkm" class="hover:text-[#164B32]">UMKM Terkurasi</router-link></li>
                            <li><router-link to="/peta" class="hover:text-[#164B32]">Peta UMKM</router-link></li>
                            <li><router-link to="/cerita" class="hover:text-[#164B32]">Cerita Produk</router-link></li>
                        </ul>
                        <!-- Mobile Bottom Navigation Bar (Native App Feel) -->
            <nav class="lg:hidden fixed bottom-0 inset-x-0 z-40 bg-white/95 backdrop-blur-md border-t border-[#E6ECE6] px-2 py-1.5 grid grid-cols-5 gap-1">
                <router-link
                    to="/"
                    class="flex flex-col items-center justify-center py-1 rounded-xl text-[10px] font-semibold"
                    :class="$route.path === '/' ? 'text-[#164B32]' : 'text-[#69736A]'"
                >
                    <Home class="w-5 h-5 mb-0.5" />
                    <span>Beranda</span>
                </router-link>
                <router-link
                    to="/katalog"
                    class="flex flex-col items-center justify-center py-1 rounded-xl text-[10px] font-semibold"
                    :class="$route.path === '/katalog' ? 'text-[#164B32]' : 'text-[#69736A]'"
                >
                    <LayoutGrid class="w-5 h-5 mb-0.5" />
                    <span>Katalog</span>
                </router-link>
                <router-link
                    to="/peta"
                    class="flex flex-col items-center justify-center py-1 rounded-xl text-[10px] font-semibold"
                    :class="$route.path === '/peta' ? 'text-[#164B32]' : 'text-[#69736A]'"
                >
                    <MapPin class="w-5 h-5 mb-0.5" />
                    <span>Peta</span>
                </router-link>
                <button
                    type="button"
                    @click="store.cartOpen = true"
                    class="relative flex flex-col items-center justify-center py-1 rounded-xl text-[10px] font-semibold text-[#69736A]"
                >
                    <ShoppingCart class="w-5 h-5 mb-0.5" />
                    <span>Keranjang</span>
                    <span
                        v-if="cartCount > 0"
                        class="absolute top-0.5 right-3 min-w-[16px] h-4 px-1 rounded-full bg-[#164B32] text-white text-[9px] font-bold flex items-center justify-center"
                    >
                        {{ cartCount }}
                    </span>
                </button>
                <router-link
                    to="/login"
                    class="flex flex-col items-center justify-center py-1 rounded-xl text-[10px] font-semibold"
                    :class="$route.path === '/login' ? 'text-[#164B32]' : 'text-[#69736A]'"
                >
                    <User class="w-5 h-5 mb-0.5" />
                    <span>{{ store.isAuthenticated ? 'Akun' : 'Masuk' }}</span>
                </router-link>
            </nav>
        </div>

                    <div>
                        <h4 class="font-display font-bold text-[#202820] mb-3">Akses Akun</h4>
                        <ul class="space-y-2 text-[#69736A]">
                            <li>
                                <router-link to="/login" class="hover:text-[#164B32]">Masuk / Daftar UMKM</router-link>
                            </li>
                            <li><router-link to="/pesanan" class="hover:text-[#164B32]">Lacak Pesanan Demo</router-link></li>
                            <li>
                                <button type="button" @click="resetDemoData" class="hover:text-rose-700 cursor-pointer">
                                    Reset Data Simulasi
                                </button>
                            </li>
                        </ul>
                        <!-- Mobile Bottom Navigation Bar (Native App Feel) -->
            <nav class="lg:hidden fixed bottom-0 inset-x-0 z-40 bg-white/95 backdrop-blur-md border-t border-[#E6ECE6] px-2 py-1.5 grid grid-cols-5 gap-1">
                <router-link
                    to="/"
                    class="flex flex-col items-center justify-center py-1 rounded-xl text-[10px] font-semibold"
                    :class="$route.path === '/' ? 'text-[#164B32]' : 'text-[#69736A]'"
                >
                    <Home class="w-5 h-5 mb-0.5" />
                    <span>Beranda</span>
                </router-link>
                <router-link
                    to="/katalog"
                    class="flex flex-col items-center justify-center py-1 rounded-xl text-[10px] font-semibold"
                    :class="$route.path === '/katalog' ? 'text-[#164B32]' : 'text-[#69736A]'"
                >
                    <LayoutGrid class="w-5 h-5 mb-0.5" />
                    <span>Katalog</span>
                </router-link>
                <router-link
                    to="/peta"
                    class="flex flex-col items-center justify-center py-1 rounded-xl text-[10px] font-semibold"
                    :class="$route.path === '/peta' ? 'text-[#164B32]' : 'text-[#69736A]'"
                >
                    <MapPin class="w-5 h-5 mb-0.5" />
                    <span>Peta</span>
                </router-link>
                <button
                    type="button"
                    @click="store.cartOpen = true"
                    class="relative flex flex-col items-center justify-center py-1 rounded-xl text-[10px] font-semibold text-[#69736A]"
                >
                    <ShoppingCart class="w-5 h-5 mb-0.5" />
                    <span>Keranjang</span>
                    <span
                        v-if="cartCount > 0"
                        class="absolute top-0.5 right-3 min-w-[16px] h-4 px-1 rounded-full bg-[#164B32] text-white text-[9px] font-bold flex items-center justify-center"
                    >
                        {{ cartCount }}
                    </span>
                </button>
                <router-link
                    to="/login"
                    class="flex flex-col items-center justify-center py-1 rounded-xl text-[10px] font-semibold"
                    :class="$route.path === '/login' ? 'text-[#164B32]' : 'text-[#69736A]'"
                >
                    <User class="w-5 h-5 mb-0.5" />
                    <span>{{ store.isAuthenticated ? 'Akun' : 'Masuk' }}</span>
                </router-link>
            </nav>
        </div>
                    <!-- Mobile Bottom Navigation Bar (Native App Feel) -->
            <nav class="lg:hidden fixed bottom-0 inset-x-0 z-40 bg-white/95 backdrop-blur-md border-t border-[#E6ECE6] px-2 py-1.5 grid grid-cols-5 gap-1">
                <router-link
                    to="/"
                    class="flex flex-col items-center justify-center py-1 rounded-xl text-[10px] font-semibold"
                    :class="$route.path === '/' ? 'text-[#164B32]' : 'text-[#69736A]'"
                >
                    <Home class="w-5 h-5 mb-0.5" />
                    <span>Beranda</span>
                </router-link>
                <router-link
                    to="/katalog"
                    class="flex flex-col items-center justify-center py-1 rounded-xl text-[10px] font-semibold"
                    :class="$route.path === '/katalog' ? 'text-[#164B32]' : 'text-[#69736A]'"
                >
                    <LayoutGrid class="w-5 h-5 mb-0.5" />
                    <span>Katalog</span>
                </router-link>
                <router-link
                    to="/peta"
                    class="flex flex-col items-center justify-center py-1 rounded-xl text-[10px] font-semibold"
                    :class="$route.path === '/peta' ? 'text-[#164B32]' : 'text-[#69736A]'"
                >
                    <MapPin class="w-5 h-5 mb-0.5" />
                    <span>Peta</span>
                </router-link>
                <button
                    type="button"
                    @click="store.cartOpen = true"
                    class="relative flex flex-col items-center justify-center py-1 rounded-xl text-[10px] font-semibold text-[#69736A]"
                >
                    <ShoppingCart class="w-5 h-5 mb-0.5" />
                    <span>Keranjang</span>
                    <span
                        v-if="cartCount > 0"
                        class="absolute top-0.5 right-3 min-w-[16px] h-4 px-1 rounded-full bg-[#164B32] text-white text-[9px] font-bold flex items-center justify-center"
                    >
                        {{ cartCount }}
                    </span>
                </button>
                <router-link
                    to="/login"
                    class="flex flex-col items-center justify-center py-1 rounded-xl text-[10px] font-semibold"
                    :class="$route.path === '/login' ? 'text-[#164B32]' : 'text-[#69736A]'"
                >
                    <User class="w-5 h-5 mb-0.5" />
                    <span>{{ store.isAuthenticated ? 'Akun' : 'Masuk' }}</span>
                </router-link>
            </nav>
        </div>
            </footer>
            <!-- Mobile Bottom Navigation Bar (Native App Feel) -->
            <nav class="lg:hidden fixed bottom-0 inset-x-0 z-40 bg-white/95 backdrop-blur-md border-t border-[#E6ECE6] px-2 py-1.5 grid grid-cols-5 gap-1">
                <router-link
                    to="/"
                    class="flex flex-col items-center justify-center py-1 rounded-xl text-[10px] font-semibold"
                    :class="$route.path === '/' ? 'text-[#164B32]' : 'text-[#69736A]'"
                >
                    <Home class="w-5 h-5 mb-0.5" />
                    <span>Beranda</span>
                </router-link>
                <router-link
                    to="/katalog"
                    class="flex flex-col items-center justify-center py-1 rounded-xl text-[10px] font-semibold"
                    :class="$route.path === '/katalog' ? 'text-[#164B32]' : 'text-[#69736A]'"
                >
                    <LayoutGrid class="w-5 h-5 mb-0.5" />
                    <span>Katalog</span>
                </router-link>
                <router-link
                    to="/peta"
                    class="flex flex-col items-center justify-center py-1 rounded-xl text-[10px] font-semibold"
                    :class="$route.path === '/peta' ? 'text-[#164B32]' : 'text-[#69736A]'"
                >
                    <MapPin class="w-5 h-5 mb-0.5" />
                    <span>Peta</span>
                </router-link>
                <button
                    type="button"
                    @click="store.cartOpen = true"
                    class="relative flex flex-col items-center justify-center py-1 rounded-xl text-[10px] font-semibold text-[#69736A]"
                >
                    <ShoppingCart class="w-5 h-5 mb-0.5" />
                    <span>Keranjang</span>
                    <span
                        v-if="cartCount > 0"
                        class="absolute top-0.5 right-3 min-w-[16px] h-4 px-1 rounded-full bg-[#164B32] text-white text-[9px] font-bold flex items-center justify-center"
                    >
                        {{ cartCount }}
                    </span>
                </button>
                <router-link
                    to="/login"
                    class="flex flex-col items-center justify-center py-1 rounded-xl text-[10px] font-semibold"
                    :class="$route.path === '/login' ? 'text-[#164B32]' : 'text-[#69736A]'"
                >
                    <User class="w-5 h-5 mb-0.5" />
                    <span>{{ store.isAuthenticated ? 'Akun' : 'Masuk' }}</span>
                </router-link>
            </nav>
        </div>

        <CartDrawer />
        <LoginModal />
        <ConfirmModal />
        <ToastNotification />
    </div>
</template>

<script setup>
import { onMounted } from 'vue';
import { Home, LayoutGrid, MapPin, ShoppingCart, User } from 'lucide-vue-next';
import { store, cartCount, resetDemoData, loadEcosystem } from './store/ecosystem';
import Navbar from './components/Navbar.vue';
import DashboardShell from './components/DashboardShell.vue';
import CartDrawer from './components/CartDrawer.vue';
import LoginModal from './components/LoginModal.vue';
import ConfirmModal from './components/ConfirmModal.vue';
import ToastNotification from './components/ToastNotification.vue';

onMounted(() => {
    loadEcosystem();
});
</script>
