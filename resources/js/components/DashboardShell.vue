<template>
    <div :class="{ 'elderly-mode': store.elderlyMode }" class="min-h-screen flex bg-[#F4F7F4] text-[#202820]">
        <!-- Mobile Sidebar Backdrop -->
        <div
            v-if="sidebarOpen"
            class="fixed inset-0 z-40 bg-black/40 lg:hidden"
            @click="sidebarOpen = false"
        ></div>

        <!-- ISOLATED ROLE SIDEBAR -->
        <aside
            class="fixed lg:static inset-y-0 left-0 z-50 w-72 lg:w-68 bg-[#123D29] text-white flex flex-col justify-between transition-transform duration-200 lg:translate-x-0 shrink-0 overflow-y-auto"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        >
            <div class="p-5 space-y-6">
                <!-- Brand + Role Portal Title -->
                <div class="flex items-center justify-between">
                    <div>
                        <div class="font-display font-extrabold text-xl tracking-tight leading-none text-white">UMKM</div>
                        <div class="font-display font-semibold text-[10px] tracking-[0.2em] uppercase text-emerald-300 mt-1">
                            PUSGENRI • {{ portalShortName }}
                        </div>
                    </div>
                    <button
                        type="button"
                        @click="sidebarOpen = false"
                        class="lg:hidden p-1.5 rounded-lg bg-white/10 text-white"
                    >
                        <X class="w-4 h-4" />
                    </button>
                </div>

                <!-- Role Profile Card -->
                <div class="p-3.5 rounded-2xl bg-white/10 border border-white/10 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-[#D5A85A] text-[#202820] font-display font-bold flex items-center justify-center shrink-0">
                        {{ store.currentUser.avatar }}
                    </div>
                    <div class="min-w-0">
                        <div class="font-display font-bold text-sm truncate">{{ store.currentUser.name }}</div>
                        <div class="text-[11px] text-emerald-200 truncate">{{ store.currentUser.roleLabel || store.currentUser.role }}</div>
                    </div>
                </div>

                <!-- 4 MODE WORKSPACE SWITCHER (UMKM) -->
                <div v-if="store.currentUser.role === 'public'" class="space-y-2">
                    <div class="text-[10px] font-bold uppercase tracking-wider text-emerald-300/80 px-1">
                        Mode Kerja
                    </div>
                    <div class="grid grid-cols-2 gap-1.5">
                        <button
                            v-for="m in umkmModes"
                            :key="m.id"
                            type="button"
                            @click="switchUmkmMode(m)"
                            class="px-2.5 py-2 rounded-xl text-[11px] font-bold text-left transition-colors cursor-pointer flex items-center gap-1.5"
                            :class="
                                activeUmkmMode === m.id
                                    ? 'bg-[#D5A85A] text-[#202820] shadow-xs'
                                    : 'bg-white/10 text-emerald-100 hover:bg-white/15'
                            "
                        >
                            <component :is="m.icon" class="w-3.5 h-3.5 shrink-0" />
                            <span class="truncate">{{ m.label }}</span>
                        </button>
                    </div>
                </div>

                <!-- Role-Specific Navigation Menu (Strictly Isolated) -->
                <nav class="space-y-1">
                    <router-link
                        v-for="item in roleMenuItems"
                        :key="item.to"
                        :to="item.to"
                        @click="sidebarOpen = false"
                        class="flex items-center justify-between gap-3 px-3.5 py-2 rounded-xl text-sm font-semibold transition-colors"
                        :class="
                            isMenuActive(item.to)
                                ? 'bg-white text-[#164B32] shadow-sm'
                                : 'text-emerald-100 hover:bg-white/10 hover:text-white'
                        "
                    >
                        <span class="flex items-center gap-3">
                            <component :is="item.icon" class="w-4 h-4 shrink-0" />
                            <span>{{ item.label }}</span>
                        </span>
                        <span
                            v-if="item.badge"
                            class="px-2 py-0.5 rounded-full text-[11px] font-bold"
                            :class="isMenuActive(item.to) ? 'bg-[#164B32] text-white' : 'bg-[#D5A85A] text-[#202820]'"
                        >
                            {{ item.badge }}
                        </span>
                    </router-link>

                    <!-- FITUR KECERDASAN (AI) -->
                    <div v-if="store.currentUser.role === 'public'" class="pt-3 mt-3 border-t border-white/10 space-y-1">
                        <div class="text-[10px] font-bold uppercase tracking-wider text-emerald-300/80 px-2 pb-1">
                            Fitur Kecerdasan (AI)
                        </div>
                        <router-link
                            v-for="ai in aiMenuItems"
                            :key="ai.to"
                            :to="ai.to"
                            @click="sidebarOpen = false"
                            class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition-colors"
                            :class="
                                isMenuActive(ai.to)
                                    ? 'bg-white text-[#164B32] shadow-sm'
                                    : 'text-emerald-100 hover:bg-white/10 hover:text-white'
                            "
                        >
                            <component :is="ai.icon" class="w-4 h-4 shrink-0" />
                            <span class="truncate">{{ ai.label }}</span>
                        </router-link>
                    </div>

                    <a
                        v-if="store.currentUser.role === 'public' && store.currentUser.umkmId"
                        :href="`/toko/${store.currentUser.umkmId}`"
                        target="_blank"
                        class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-semibold text-emerald-100 hover:bg-white/10 hover:text-white transition-colors"
                    >
                        <span class="flex items-center gap-3">
                            <Globe class="w-4 h-4 shrink-0" />
                            <span>Buka Website Toko</span>
                        </span>
                        <ExternalLink class="w-3.5 h-3.5 opacity-75" />
                    </a>
                </nav>
            </div>

            <!-- Sidebar Bottom Actions -->
            <div class="p-5 border-t border-white/10 space-y-2">
                <button
                    v-if="store.currentUser.role === 'public'"
                    type="button"
                    @click="toggleElderlyMode"
                    class="w-full px-3.5 py-2.5 rounded-xl text-xs font-semibold flex items-center gap-2.5 transition-colors cursor-pointer"
                    :class="store.elderlyMode ? 'bg-[#D5A85A] text-[#202820]' : 'bg-white/10 text-emerald-100 hover:bg-white/15'"
                >
                    <Eye class="w-4 h-4 shrink-0" />
                    <span>{{ store.elderlyMode ? 'Teks Besar: Aktif' : 'Mode Ramah Lansia' }}</span>
                </button>

                <button
                    type="button"
                    @click="handleLogout"
                    class="w-full px-3.5 py-2.5 rounded-xl bg-rose-500/20 hover:bg-rose-500/30 text-rose-100 text-xs font-semibold flex items-center gap-2.5 transition-colors cursor-pointer"
                >
                    <LogOut class="w-4 h-4 shrink-0" />
                    <span>Keluar dari Akun</span>
                </button>
            </div>
        </aside>

        <!-- RIGHT MAIN AREA -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Isolated Role Header -->
            <header class="sticky top-0 z-30 h-16 bg-white border-b border-[#E6ECE6] px-4 sm:px-6 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <button
                        type="button"
                        @click="sidebarOpen = true"
                        class="lg:hidden p-2 rounded-xl border border-[#E6ECE6] text-[#202820]"
                        aria-label="Buka menu"
                    >
                        <Menu class="w-5 h-5" />
                    </button>
                    <div>
                        <div class="text-[11px] font-semibold text-[#2D7A4A] uppercase tracking-wider">
                            {{ portalTitle }}
                        </div>
                        <div class="font-display font-bold text-base text-[#202820] leading-tight">
                            {{ $route.meta?.pageTitle || 'Dashboard' }}
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#E6F0E6] text-[#164B32] text-xs font-semibold">
                        <ShieldCheck class="w-3.5 h-3.5" />
                        <span>{{ store.currentUser.roleLabel || store.currentUser.role }}</span>
                    </span>
                    <button
                        type="button"
                        @click="$router.push('/login')"
                        class="px-3.5 py-1.5 rounded-xl border border-[#D8E2D8] hover:bg-[#F8FAF7] text-xs font-semibold text-[#202820] cursor-pointer"
                    >
                        Ganti Akun
                    </button>
                </div>
            </header>

            <!-- Isolated Page Content -->
            <main class="flex-1">
                <slot />
            </main>
        </div>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { useRouter, useRoute } from 'vue-router';
import {
    Home,
    Package,
    ClipboardList,
    Boxes,
    Factory,
    Users,
    Wallet,
    BarChart3,
    Palette,
    Bot,
    MessageSquare,
    Sparkles,
    FileSpreadsheet,
    Handshake,
    HelpCircle,
    FileCheck2,
    MapPin,
    Building2,
    GraduationCap,
    Briefcase,
    Globe,
    ExternalLink,
    Eye,
    LogOut,
    Menu,
    X,
    ShieldCheck,
    BookOpen,
    Video,
    CalendarPlus,
    Scale,
    Megaphone,
    Award,
    TrendingUp,
    BadgeCheck,
    ShieldAlert,
    Activity,
    Layers,
    Compass,
    UserCheck,
    Sliders,
} from 'lucide-vue-next';
import { store, logoutApi, persistState, showToast } from '../store/ecosystem';

const router = useRouter();
const route = useRoute();
const sidebarOpen = ref(false);

const newOrdersCount = computed(() =>
    store.orders.filter((o) => o.umkmId === store.currentUser.umkmId && o.status === 'Pesanan Baru').length
);

const lowStockCount = computed(() =>
    store.products.filter((p) => p.umkmId === store.currentUser.umkmId && p.stock <= 5).length
);

function isMenuActive(to) {
    if (to.includes('?tab=')) {
        const [path, queryPart] = to.split('?tab=');
        const [tabVal, rest] = queryPart.split('&');
        const defaultTab = path === '/dasbor-umkm' ? 'beranda' : 'overview';
        const currentTab = route.query.tab || defaultTab;
        if (rest) {
            const [k, v] = rest.split('=');
            return route.path === path && currentTab === tabVal && route.query[k] === v;
        }
        return route.path === path && currentTab === tabVal;
    }
    return route.path === to;
}

const umkmModes = [
    { id: 'marketplace', label: 'Marketplace', icon: Home, to: '/dasbor-umkm?tab=beranda' },
    { id: 'web', label: 'Mode Web', icon: Globe, to: '/dasbor-umkm?tab=website' },
    { id: 'mentoring', label: 'Mentoring', icon: GraduationCap, to: '/dasbor-umkm/mentoring/direktori' },
    { id: 'bisnis', label: 'Mode Bisnis', icon: Handshake, to: '/dasbor-umkm/bisnis' },
];

const activeUmkmMode = computed(() => {
    if (route.path.startsWith('/dasbor-umkm/mentoring')) return 'mentoring';
    if (route.path.startsWith('/dasbor-umkm/bisnis')) return 'bisnis';
    const t = route.query.tab || 'beranda';
    if (t === 'website') return 'web';
    return 'marketplace';
});

function switchUmkmMode(m) {
    sidebarOpen.value = false;
    router.push(m.to);
}

const aiMenuItems = [
    { to: '/dasbor-umkm/ai/wa-chatbot', label: 'Set Up WA Chatbot', icon: MessageSquare },
    { to: '/dasbor-umkm/ai/chatbot', label: 'Set Up Chatbot AI', icon: Bot },
    { to: '/dasbor-umkm/ai/buddy', label: 'Set Up Buddy AI', icon: Sparkles },
    { to: '/dasbor-umkm/ai/laporan-smart', label: 'AI Laporan Smart & Auto', icon: FileSpreadsheet },
];

const portalShortName = computed(() => {
    switch (store.currentUser.role) {
        case 'public': return 'UMKM BINAAN';
        case 'admin_wilayah': return 'ADMIN WILAYAH';
        case 'superadmin': return 'PUSAT';
        case 'mentor': return 'MENTOR';
        case 'mitra': return 'MITRA';
        default: return 'PORTAL';
    }
});

const portalTitle = computed(() => {
    switch (store.currentUser.role) {
        case 'public': return 'Portal Pelaku UMKM Binaan';
        case 'admin_wilayah': return 'Portal Koordinator Wilayah PUSGENRI';
        case 'superadmin': return 'PUSGENRI Command Center Pusat';
        case 'mentor': return 'Pusat Pendampingan & Mentorship';
        case 'mitra': return 'Portal Kemitraan & Investor';
        default: return 'Dashboard';
    }
});

const roleMenuItems = computed(() => {
    switch (store.currentUser.role) {
        case 'public':
            if (activeUmkmMode.value === 'mentoring') {
                return [
                    { to: '/dasbor-umkm/mentoring/direktori', label: 'Direktori Mentor', icon: Users },
                    { to: '/dasbor-umkm/mentoring/booking', label: 'Booking Konsultasi', icon: CalendarPlus },
                    { to: '/dasbor-umkm/mentoring/online', label: 'Mentoring Online', icon: Video },
                    { to: '/dasbor-umkm/mentoring/kelas', label: 'Kelas & Webinar', icon: GraduationCap },
                    { to: '/dasbor-umkm/mentoring/modul', label: 'Modul Pembelajaran', icon: BookOpen },
                    { to: '/dasbor-umkm/mentoring/legalitas', label: 'Konsultasi Legalitas', icon: Scale },
                    { to: '/dasbor-umkm/mentoring/branding', label: 'Branding & Pemasaran', icon: Megaphone },
                    { to: '/dasbor-umkm/mentoring/kualitas', label: 'Kualitas Produk', icon: BadgeCheck },
                    { to: '/dasbor-umkm/mentoring/evaluasi', label: 'Evaluasi UMKM', icon: TrendingUp },
                    { to: '/dasbor-umkm/mentoring/sertifikat', label: 'Sertifikat Pelatihan', icon: Award },
                ];
            }
            if (activeUmkmMode.value === 'web') {
                return [
                    { to: '/dasbor-umkm?tab=website', label: 'Layout Website Saya', icon: Palette },
                    { to: '/dasbor-umkm/artikel', label: 'Tulis Artikel', icon: BookOpen },
                    { to: '/umkm/verifikasi', label: 'Status Verifikasi', icon: FileCheck2 },
                ];
            }
            if (activeUmkmMode.value === 'bisnis') {
                return [
                    { to: '/dasbor-umkm/bisnis', label: 'Peluang Investor & B2B', icon: Handshake },
                    { to: '/dasbor-umkm?tab=laporan', label: 'Laporan Usaha', icon: BarChart3 },
                ];
            }
            return [
                { to: '/dasbor-umkm?tab=beranda', label: 'Dashboard', icon: Home },
                { to: '/dasbor-umkm?tab=produk', label: 'Produk', icon: Package },
                { to: '/dasbor-umkm?tab=stok', label: 'Inventaris', icon: Boxes, badge: lowStockCount.value || null },
                { to: '/dasbor-umkm?tab=pesanan', label: 'Pesanan', icon: ClipboardList, badge: newOrdersCount.value || null },
                { to: '/dasbor-umkm?tab=produksi', label: 'Produksi', icon: Factory },
                { to: '/dasbor-umkm?tab=pelanggan', label: 'Pelanggan', icon: Users },
                { to: '/dasbor-umkm?tab=keuangan', label: 'Keuangan', icon: Wallet },
                { to: '/dasbor-umkm?tab=laporan', label: 'Laporan', icon: BarChart3 },
                { to: '/dasbor-umkm/artikel', label: 'Tulis Artikel', icon: BookOpen },
                { to: '/dasbor-umkm?tab=bantuan', label: 'Bantuan', icon: HelpCircle },
                { to: '/umkm/verifikasi', label: 'Status Verifikasi', icon: FileCheck2 },
            ];
        case 'admin_wilayah':
            return [
                { to: '/admin-wilayah', label: 'Dashboard Wilayah', icon: Home },
                { to: '/admin-wilayah/umkm', label: 'Manajemen & Verifikasi', icon: MapPin },
                { to: '/admin-wilayah/pertumbuhan', label: 'Pertumbuhan & Tindakan', icon: TrendingUp },
                { to: '/admin-wilayah/mentor', label: 'Manajemen Mentor', icon: Users },
                { to: '/admin-wilayah/program', label: 'Program Wilayah', icon: CalendarPlus },
                { to: '/admin-wilayah/laporan', label: 'Stok & Pelaporan', icon: BarChart3 },
            ];
        case 'superadmin':
            return [
                { to: '/command-center', label: 'National Overview', icon: Building2 },
                { to: '/command-center/pertumbuhan', label: 'Analisis Pertumbuhan', icon: TrendingUp },
                { to: '/command-center/rekomendasi', label: 'Analisis & Rekomendasi', icon: Sparkles },
                { to: '/command-center/tindakan', label: 'Action Center', icon: ShieldAlert },
                { to: '/command-center/registry', label: 'UMKM Registry', icon: Layers },
                { to: '/command-center/wilayah', label: 'Regional Comparison', icon: Compass },
                { to: '/command-center/mentor', label: 'Mentor Performance', icon: Users },
                { to: '/command-center/program', label: 'National Programs', icon: Award },
                { to: '/command-center/commerce', label: 'Commerce & Website', icon: Globe },
                { to: '/command-center/pengguna', label: 'User, Role & Audit', icon: UserCheck },
                { to: '/command-center/formulir', label: 'Form Builder', icon: Sliders },
            ];
        case 'mentor':
            return [
                { to: '/mentorship', label: 'Beranda Mentor', icon: Home },
                { to: '/mentorship/binaan', label: 'UMKM Binaan Saya', icon: Users },
                { to: '/mentorship/konsultasi', label: 'Jadwal & Konsultasi', icon: CalendarPlus },
                { to: '/mentorship/materi', label: 'Materi Belajar', icon: GraduationCap },
                { to: '/mentorship/evaluasi', label: 'Evaluasi & Log', icon: TrendingUp },
            ];
        case 'mitra':
            return [
                { to: '/mitra', label: 'Peluang Kemitraan', icon: Briefcase },
            ];
        default:
            return [];
    }
});

function toggleElderlyMode() {
    store.elderlyMode = !store.elderlyMode;
    persistState();
    showToast(store.elderlyMode ? 'Mode Ramah Lansia (teks & tombol besar) diaktifkan.' : 'Mode tampilan standar diaktifkan.');
}

async function handleLogout() {
    await logoutApi();
    showToast('Anda telah keluar dari akun.');
    router.push('/login');
}
</script>
