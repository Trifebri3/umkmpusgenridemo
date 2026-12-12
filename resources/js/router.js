import { createRouter, createWebHistory } from 'vue-router';
import { store, showToast } from './store/ecosystem';

import PublicHome from './views/public/PublicHome.vue';

const LoginView = () => import('./views/auth/LoginView.vue');
const StorefrontView = () => import('./views/public/StorefrontView.vue');
const UmkmDashboardView = () => import('./views/public/UmkmDashboardView.vue');
const UmkmArticlesView = () => import('./views/public/UmkmArticlesView.vue');
const UmkmVerificationView = () => import('./views/public/UmkmVerificationView.vue');

// Dedicated Mode Mentoring Views
const DirektoriMentorView = () => import('./views/public/mentoring/DirektoriMentorView.vue');
const BookingKonsultasiView = () => import('./views/public/mentoring/BookingKonsultasiView.vue');
const MentoringOnlineView = () => import('./views/public/mentoring/MentoringOnlineView.vue');
const KelasWebinarView = () => import('./views/public/mentoring/KelasWebinarView.vue');
const ModulPembelajaranView = () => import('./views/public/mentoring/ModulPembelajaranView.vue');
const KonsultasiLegalitasView = () => import('./views/public/mentoring/KonsultasiLegalitasView.vue');
const BrandingPemasaranView = () => import('./views/public/mentoring/BrandingPemasaranView.vue');
const KualitasProdukView = () => import('./views/public/mentoring/KualitasProdukView.vue');
const EvaluasiUmkmView = () => import('./views/public/mentoring/EvaluasiUmkmView.vue');
const SertifikatPelatihanView = () => import('./views/public/mentoring/SertifikatPelatihanView.vue');

// Dedicated Mode Bisnis & AI Views
const BisnisInvestorView = () => import('./views/public/bisnis/BisnisInvestorView.vue');
const PublicBusinessProfileView = () => import('./views/public/bisnis/PublicBusinessProfileView.vue');
const WaChatbotView = () => import('./views/public/ai/WaChatbotView.vue');
const ChatbotAiView = () => import('./views/public/ai/ChatbotAiView.vue');
const BuddyAiView = () => import('./views/public/ai/BuddyAiView.vue');
const LaporanAiView = () => import('./views/public/ai/LaporanAiView.vue');
const MapExplorerView = () => import('./views/public/MapExplorerView.vue');
const StoriesView = () => import('./views/public/StoriesView.vue');
const ArticleDetailView = () => import('./views/public/ArticleDetailView.vue');
// Dedicated Admin Wilayah Views
const WilayahOverviewView = () => import('./views/admin-wilayah/WilayahOverviewView.vue');
const WilayahUmkmView = () => import('./views/admin-wilayah/WilayahUmkmView.vue');
const WilayahGrowthView = () => import('./views/admin-wilayah/WilayahGrowthView.vue');
const WilayahMentorsView = () => import('./views/admin-wilayah/WilayahMentorsView.vue');
const WilayahProgramsView = () => import('./views/admin-wilayah/WilayahProgramsView.vue');
const WilayahReportsView = () => import('./views/admin-wilayah/WilayahReportsView.vue');

// Dedicated Super Admin Views
const SuperOverviewView = () => import('./views/superadmin/SuperOverviewView.vue');
const SuperIntelligenceView = () => import('./views/superadmin/SuperIntelligenceView.vue');
const SuperRecommendationView = () => import('./views/superadmin/SuperRecommendationView.vue');
const SuperActionsView = () => import('./views/superadmin/SuperActionsView.vue');
const SuperRegistryView = () => import('./views/superadmin/SuperRegistryView.vue');
const SuperRegionsView = () => import('./views/superadmin/SuperRegionsView.vue');
const SuperMentorsView = () => import('./views/superadmin/SuperMentorsView.vue');
const SuperProgramsView = () => import('./views/superadmin/SuperProgramsView.vue');
const SuperCommerceView = () => import('./views/superadmin/SuperCommerceView.vue');
const SuperUsersView = () => import('./views/superadmin/SuperUsersView.vue');
const SuperFormBuilderView = () => import('./views/superadmin/SuperFormBuilderView.vue');
// Dedicated Mentor Views
const MentorOverviewView = () => import('./views/mentor/MentorOverviewView.vue');
const MentorUmkmView = () => import('./views/mentor/MentorUmkmView.vue');
const MentorConsultationsView = () => import('./views/mentor/MentorConsultationsView.vue');
const MentorMaterialsView = () => import('./views/mentor/MentorMaterialsView.vue');
const MentorEvaluationsView = () => import('./views/mentor/MentorEvaluationsView.vue');
const MitraDashboardView = () => import('./views/mitra/MitraDashboardView.vue');
const MarketplaceView = () => import('./views/buyer/MarketplaceView.vue');
const ProductDetailView = () => import('./views/buyer/ProductDetailView.vue');
const OrdersView = () => import('./views/buyer/OrdersView.vue');

export function getHomeRouteForUser(user) {
    if (!user || !store.isAuthenticated) return '/';
    if (user.role === 'public') {
        const myUmkm = store.umkms.find((u) => u.id === user.umkmId);
        const status = myUmkm?.verificationStatus || user.verificationStatus;
        return status === 'verified' ? '/dasbor-umkm' : '/umkm/verifikasi';
    }
    if (user.role === 'admin_wilayah') return '/admin-wilayah';
    if (user.role === 'superadmin') return '/command-center';
    if (user.role === 'mentor') return '/mentorship';
    if (user.role === 'mitra') return '/mitra';
    return '/';
}

const routes = [
    { path: '/login', name: 'login', component: LoginView },

    // Public & Buyer Routes (open to public/buyer & store preview)
    { path: '/', name: 'public', component: PublicHome },
    { path: '/umkm', name: 'umkm-list', component: PublicHome, props: { scrollTo: 'umkm' } },
    { path: '/toko/:id', name: 'storefront', component: StorefrontView, meta: { layout: 'storefront' } },
    { path: '/cerita', name: 'stories', component: StoriesView },
    { path: '/cerita/:id', name: 'article-detail', component: ArticleDetailView },
    { path: '/peta', name: 'map-explorer', component: MapExplorerView },
    { path: '/katalog', name: 'katalog', component: MarketplaceView },
    { path: '/promo', name: 'promo', component: MarketplaceView, props: { promoOnly: true } },
    { path: '/produk/:id', name: 'product-detail', component: ProductDetailView },
    { path: '/pesanan', name: 'orders', component: OrdersView },

    // 1. Role: Public / UMKM Binaan (Isolated Dashboard Layout)
    {
        path: '/umkm/verifikasi',
        name: 'umkm-verification',
        component: UmkmVerificationView,
        meta: { requiresAuth: true, allowedRoles: ['public'], layout: 'dashboard', pageTitle: 'Formulir Verifikasi Usaha' },
    },
    {
        path: '/dasbor-umkm',
        name: 'umkm-dashboard',
        component: UmkmDashboardView,
        meta: { requiresAuth: true, allowedRoles: ['public'], layout: 'dashboard', pageTitle: 'Kelola Usaha & Produk' },
    },
    {
        path: '/dasbor-umkm/artikel',
        name: 'umkm-articles',
        component: UmkmArticlesView,
        meta: { requiresAuth: true, allowedRoles: ['public'], layout: 'dashboard', pageTitle: 'Tulis Artikel & Cerita' },
    },

    // Mode Mentoring Routes (Dedicated Files)
    { path: '/dasbor-umkm/mentoring/direktori', component: DirektoriMentorView, meta: { requiresAuth: true, allowedRoles: ['public'], layout: 'dashboard', pageTitle: 'Direktori Mentor' } },
    { path: '/dasbor-umkm/mentoring/booking', component: BookingKonsultasiView, meta: { requiresAuth: true, allowedRoles: ['public'], layout: 'dashboard', pageTitle: 'Booking Konsultasi' } },
    { path: '/dasbor-umkm/mentoring/online', component: MentoringOnlineView, meta: { requiresAuth: true, allowedRoles: ['public'], layout: 'dashboard', pageTitle: 'Mentoring Online' } },
    { path: '/dasbor-umkm/mentoring/kelas', component: KelasWebinarView, meta: { requiresAuth: true, allowedRoles: ['public'], layout: 'dashboard', pageTitle: 'Kelas & Webinar' } },
    { path: '/dasbor-umkm/mentoring/modul', component: ModulPembelajaranView, meta: { requiresAuth: true, allowedRoles: ['public'], layout: 'dashboard', pageTitle: 'Modul Pembelajaran' } },
    { path: '/dasbor-umkm/mentoring/legalitas', component: KonsultasiLegalitasView, meta: { requiresAuth: true, allowedRoles: ['public'], layout: 'dashboard', pageTitle: 'Konsultasi Legalitas' } },
    { path: '/dasbor-umkm/mentoring/branding', component: BrandingPemasaranView, meta: { requiresAuth: true, allowedRoles: ['public'], layout: 'dashboard', pageTitle: 'Branding & Pemasaran' } },
    { path: '/dasbor-umkm/mentoring/kualitas', component: KualitasProdukView, meta: { requiresAuth: true, allowedRoles: ['public'], layout: 'dashboard', pageTitle: 'Kualitas Produk' } },
    { path: '/dasbor-umkm/mentoring/evaluasi', component: EvaluasiUmkmView, meta: { requiresAuth: true, allowedRoles: ['public'], layout: 'dashboard', pageTitle: 'Evaluasi UMKM' } },
    { path: '/dasbor-umkm/mentoring/sertifikat', component: SertifikatPelatihanView, meta: { requiresAuth: true, allowedRoles: ['public'], layout: 'dashboard', pageTitle: 'Sertifikat Pelatihan' } },

    // Mode Bisnis & Fitur Kecerdasan AI Routes (Dedicated Files)
    { path: '/profil-bisnis/:id', name: 'public-business-profile', component: PublicBusinessProfileView, meta: { layout: 'storefront' } },
    { path: '/dasbor-umkm/bisnis', component: BisnisInvestorView, meta: { requiresAuth: true, allowedRoles: ['public'], layout: 'dashboard', pageTitle: 'Mode Bisnis & Investor' } },
    { path: '/dasbor-umkm/ai/wa-chatbot', component: WaChatbotView, meta: { requiresAuth: true, allowedRoles: ['public'], layout: 'dashboard', pageTitle: 'Set Up WA Chatbot' } },
    { path: '/dasbor-umkm/ai/chatbot', component: ChatbotAiView, meta: { requiresAuth: true, allowedRoles: ['public'], layout: 'dashboard', pageTitle: 'Set Up Chatbot AI' } },
    { path: '/dasbor-umkm/ai/buddy', component: BuddyAiView, meta: { requiresAuth: true, allowedRoles: ['public'], layout: 'dashboard', pageTitle: 'Set Up Buddy AI' } },
    { path: '/dasbor-umkm/ai/laporan-smart', component: LaporanAiView, meta: { requiresAuth: true, allowedRoles: ['public'], layout: 'dashboard', pageTitle: 'AI Laporan Smart & Auto' } },

    // 2. Role: Admin Wilayah PUSGENRI (Dedicated Files per Menu)
    { path: '/admin-wilayah', name: 'admin-wilayah', component: WilayahOverviewView, meta: { requiresAuth: true, allowedRoles: ['admin_wilayah'], layout: 'dashboard', pageTitle: 'Dashboard Wilayah' } },
    { path: '/admin-wilayah/umkm', component: WilayahUmkmView, meta: { requiresAuth: true, allowedRoles: ['admin_wilayah'], layout: 'dashboard', pageTitle: 'Manajemen & Verifikasi UMKM' } },
    { path: '/admin-wilayah/pertumbuhan', component: WilayahGrowthView, meta: { requiresAuth: true, allowedRoles: ['admin_wilayah'], layout: 'dashboard', pageTitle: 'Pertumbuhan & Tindakan' } },
    { path: '/admin-wilayah/mentor', component: WilayahMentorsView, meta: { requiresAuth: true, allowedRoles: ['admin_wilayah'], layout: 'dashboard', pageTitle: 'Manajemen Mentor Wilayah' } },
    { path: '/admin-wilayah/program', component: WilayahProgramsView, meta: { requiresAuth: true, allowedRoles: ['admin_wilayah'], layout: 'dashboard', pageTitle: 'Program Wilayah' } },
    { path: '/admin-wilayah/laporan', component: WilayahReportsView, meta: { requiresAuth: true, allowedRoles: ['admin_wilayah'], layout: 'dashboard', pageTitle: 'Stok & Pelaporan Wilayah' } },

    // 3. Role: Superadmin PUSGENRI Pusat (Dedicated Files per Menu)
    { path: '/command-center', name: 'admin-center', component: SuperOverviewView, meta: { requiresAuth: true, allowedRoles: ['superadmin'], layout: 'dashboard', pageTitle: 'National Overview' } },
    { path: '/command-center/pertumbuhan', component: SuperIntelligenceView, meta: { requiresAuth: true, allowedRoles: ['superadmin'], layout: 'dashboard', pageTitle: 'Analisis Pertumbuhan' } },
    { path: '/command-center/rekomendasi', component: SuperRecommendationView, meta: { requiresAuth: true, allowedRoles: ['superadmin'], layout: 'dashboard', pageTitle: 'Analisis & Rekomendasi' } },
    { path: '/command-center/tindakan', component: SuperActionsView, meta: { requiresAuth: true, allowedRoles: ['superadmin'], layout: 'dashboard', pageTitle: 'Action Center' } },
    { path: '/command-center/registry', component: SuperRegistryView, meta: { requiresAuth: true, allowedRoles: ['superadmin'], layout: 'dashboard', pageTitle: 'UMKM Registry' } },
    { path: '/command-center/wilayah', component: SuperRegionsView, meta: { requiresAuth: true, allowedRoles: ['superadmin'], layout: 'dashboard', pageTitle: 'Regional Comparison' } },
    { path: '/command-center/mentor', component: SuperMentorsView, meta: { requiresAuth: true, allowedRoles: ['superadmin'], layout: 'dashboard', pageTitle: 'Mentor Performance' } },
    { path: '/command-center/program', component: SuperProgramsView, meta: { requiresAuth: true, allowedRoles: ['superadmin'], layout: 'dashboard', pageTitle: 'National Programs' } },
    { path: '/command-center/commerce', component: SuperCommerceView, meta: { requiresAuth: true, allowedRoles: ['superadmin'], layout: 'dashboard', pageTitle: 'Commerce & Website' } },
    { path: '/command-center/pengguna', component: SuperUsersView, meta: { requiresAuth: true, allowedRoles: ['superadmin'], layout: 'dashboard', pageTitle: 'User, Role & Audit' } },
    { path: '/command-center/formulir', component: SuperFormBuilderView, meta: { requiresAuth: true, allowedRoles: ['superadmin'], layout: 'dashboard', pageTitle: 'Form Builder' } },

    // 4. Role: Mentor (Dedicated Files per Menu)
    { path: '/mentorship', name: 'mentor-center', component: MentorOverviewView, meta: { requiresAuth: true, allowedRoles: ['mentor'], layout: 'dashboard', pageTitle: 'Beranda Mentor' } },
    { path: '/mentorship/binaan', component: MentorUmkmView, meta: { requiresAuth: true, allowedRoles: ['mentor'], layout: 'dashboard', pageTitle: 'UMKM Binaan Saya' } },
    { path: '/mentorship/konsultasi', component: MentorConsultationsView, meta: { requiresAuth: true, allowedRoles: ['mentor'], layout: 'dashboard', pageTitle: 'Jadwal & Konsultasi' } },
    { path: '/mentorship/materi', component: MentorMaterialsView, meta: { requiresAuth: true, allowedRoles: ['mentor'], layout: 'dashboard', pageTitle: 'Materi Pembelajaran' } },
    { path: '/mentorship/evaluasi', component: MentorEvaluationsView, meta: { requiresAuth: true, allowedRoles: ['mentor'], layout: 'dashboard', pageTitle: 'Evaluasi & Log Progres' } },

    // 5. Role: Mitra / Investor (Isolated Dashboard Layout)
    {
        path: '/mitra',
        name: 'mitra',
        component: MitraDashboardView,
        meta: { requiresAuth: true, allowedRoles: ['mitra'], layout: 'dashboard', pageTitle: 'Peluang Kemitraan & Dampak' },
    },

    { path: '/:pathMatch(.*)*', redirect: '/' },
];

export const router = createRouter({
    history: createWebHistory(),
    routes,
    scrollBehavior(to) {
        if (to.hash) {
            return { el: to.hash, behavior: 'smooth' };
        }
        return { top: 0, behavior: 'smooth' };
    },
});

router.beforeEach((to) => {
    const { requiresAuth, allowedRoles } = to.meta || {};

    if (requiresAuth && !store.isAuthenticated) {
        showToast('Silakan masuk terlebih dahulu untuk mengakses dashboard ini.', 'error');
        return '/login';
    }

    if (allowedRoles && !allowedRoles.includes(store.currentUser.role)) {
        showToast('Akses dibatasi. Anda diarahkan ke dashboard sesuai peran Anda.', 'error');
        return getHomeRouteForUser(store.currentUser);
    }

    // Verification gate for UMKM Binaan
    if (to.path === '/dasbor-umkm' && store.currentUser.role === 'public') {
        const myUmkm = store.umkms.find((u) => u.id === store.currentUser.umkmId);
        const status = myUmkm?.verificationStatus || store.currentUser.verificationStatus;
        if (status && status !== 'verified') {
            showToast('Lengkapi & selesaikan verifikasi PUSGENRI terlebih dahulu sebelum mengelola usaha.', 'error');
            return '/umkm/verifikasi';
        }
    }

    return true;
});

export default router;
