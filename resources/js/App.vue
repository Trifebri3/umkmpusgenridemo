<template>
    <div>
        <!-- ISOLATED ROLE DASHBOARD LAYOUT (Sidebar + Dedicated Header, No Public Menu) -->
        <DashboardShell v-if="$route.meta?.layout === 'dashboard'">
            <router-view />
        </DashboardShell>

        <!-- PURE WHITE-LABEL UMKM STOREFRONT (No PUSGENRI Navbar/Footer) -->
        <div v-else-if="$route.meta?.layout === 'storefront'" class="min-h-screen bg-white text-[#202820]">
            <router-view />
        </div>

        <!-- PUBLIC & BUYER LAYOUT -->
        <div v-else :class="{ 'elderly-mode': store.elderlyMode }" class="min-h-screen flex flex-col bg-[#F8FAF7] text-[#202820]">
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
                        </div>
                        <p class="text-[#69736A] max-w-md leading-relaxed">
                            Menghubungkan produk unggulan UMKM kehutanan dan masyarakat lokal dari seluruh Indonesia langsung ke rumah Anda.
                        </p>
                        <p class="text-xs text-[#69736A] mt-3">
                            *Prototype Ekosistem Digital UMKM Binaan PUSGENRI — Kementerian Kehutanan (Data Simulasi).
                        </p>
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
                    </div>
                </div>
            </footer>
        </div>

        <CartDrawer />
        <LoginModal />
        <ConfirmModal />
        <ToastNotification />
    </div>
</template>

<script setup>
import { onMounted } from 'vue';
import { store, resetDemoData, loadEcosystem } from './store/ecosystem';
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
