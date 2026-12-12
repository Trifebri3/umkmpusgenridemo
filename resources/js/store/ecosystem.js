import { reactive, computed } from 'vue';

const STORAGE_KEY = 'pusgenri_ecosystem_v2';

export const DEMO_USERS = [
    {
        id: 'buyer',
        email: 'buyer@pusgenri.id',
        role: 'buyer',
        roleLabel: 'Buyer',
        name: 'Rina Wijaya',
        title: 'Pembeli Terdaftar',
        avatar: 'RW',
        umkmId: null,
        region: null,
        elderlyMode: false,
        defaultPortal: 'public',
        description: 'Jelajahi produk hutan & UMKM, belanja di marketplace, dan pantau pesanan.',
    },
    {
        id: 'public',
        email: 'umkm@pusgenri.id',
        role: 'public',
        roleLabel: 'Public / UMKM',
        name: 'Pak Budi Santoso',
        title: 'Kopi Lestari • Jawa Barat',
        avatar: 'BS',
        umkmId: 'kopi-lestari',
        region: 'Jawa',
        elderlyMode: false,
        defaultPortal: 'umkm-dashboard',
        description: 'Kelola produk, stok, pesanan, dan atur website toko mandiri Anda.',
    },
    {
        id: 'public_lansia',
        email: 'umkm.lansia@pusgenri.id',
        role: 'public',
        roleLabel: 'Public / UMKM (Ramah Lansia)',
        name: 'Ibu Marni',
        title: 'Madu Hutan Sejahtera • Kalimantan',
        avatar: 'IM',
        umkmId: 'madu-sejahtera',
        region: 'Kalimantan',
        elderlyMode: true,
        defaultPortal: 'umkm-dashboard',
        description: 'Tampilan teks besar, tombol jelas, dan langkah sederhana.',
    },
    {
        id: 'admin_wilayah',
        email: 'wilayah@pusgenri.id',
        role: 'admin_wilayah',
        roleLabel: 'Admin Wilayah PUSGENRI',
        name: 'Bapak Arif Hidayat',
        title: 'Koordinator Wilayah Jawa',
        avatar: 'AH',
        umkmId: null,
        region: 'Jawa',
        elderlyMode: false,
        defaultPortal: 'admin-wilayah',
        description: 'Koordinasi & verifikasi UMKM binaan di tingkat wilayah.',
    },
    {
        id: 'superadmin',
        email: 'pusat@pusgenri.id',
        role: 'superadmin',
        roleLabel: 'Superadmin PUSGENRI Pusat',
        name: 'Ratna Dewi',
        title: 'Kementerian Kehutanan RI',
        avatar: 'RD',
        umkmId: null,
        region: null,
        elderlyMode: false,
        defaultPortal: 'superadmin',
        description: 'Pantau seluruh UMKM nasional, peta persebaran, stok, dan transaksi.',
    },
    {
        id: 'mentor',
        email: 'mentor@pusgenri.id',
        role: 'mentor',
        roleLabel: 'Mentor',
        name: 'Dr. Hendra Kusuma',
        title: 'Pendamping Agroforestri & Pemasaran',
        avatar: 'HK',
        umkmId: null,
        region: null,
        elderlyMode: false,
        defaultPortal: 'mentor',
        description: 'Dampingi UMKM binaan, atur jadwal konsultasi, dan bagikan materi belajar.',
    },
    {
        id: 'mitra',
        email: 'mitra@pusgenri.id',
        role: 'mitra',
        roleLabel: 'Mitra / Investor',
        name: 'Surya Pratama',
        title: 'Nusantara Impact Ventures',
        avatar: 'SP',
        umkmId: null,
        region: null,
        elderlyMode: false,
        defaultPortal: 'mitra',
        description: 'Temukan peluang kemitraan & pendanaan UMKM kehutanan.',
    },
];

export const CATEGORIES = [
    { id: 'semua', name: 'Semua Kategori', icon: 'LayoutGrid' },
    { id: 'pangan', name: 'Pangan & Minuman', icon: 'Utensils' },
    { id: 'kopi', name: 'Kopi & Teh', icon: 'Coffee' },
    { id: 'rempah', name: 'Rempah & Herbal', icon: 'Sprout' },
    { id: 'kriya', name: 'Kriya & Kerajinan', icon: 'ShoppingBag' },
    { id: 'fashion', name: 'Fashion Lokal', icon: 'Shirt' },
    { id: 'perawatan', name: 'Perawatan Alami', icon: 'Sparkles' },
    { id: 'kehutanan', name: 'Produk Kehutanan', icon: 'Trees' },
];

const initialUmkms = [
    {
        id: 'kopi-lestari',
        name: 'Kopi Lestari',
        subdomain: 'kopilestari.pusgenri.id',
        owner: 'Pak Budi Santoso',
        province: 'Jawa Barat',
        city: 'Garut',
        region: 'Jawa',
        category: 'kopi',
        status: 'Terverifikasi',
        mentorshipStage: 'Mandiri & Ekspor',
        mentorshipProgress: 92,
        mapPos: { x: 35, y: 74 },
        template: 'natural',
        brandColor: '#164B32',
        tagline: 'Kopi Arabika Agroforestri dari Lereng Gunung Cikuray',
        story: 'Kopi Lestari lahir dari kelompok tani hutan di Garut yang menanam kopi di bawah naungan pohon pinus dan alpukat. Setiap biji dipetik merah oleh 45 keluarga petani binaan PUSGENRI.',
        phone: '0812-3456-7890',
        bannerImage: '/images/prod-madu.jpg',
        testimonials: [
            { author: 'Andi Pratama', city: 'Jakarta', text: 'Aroma kopinya wangi sekali, terasa bersih dan tidak terlalu asam. Bangga dukung petani hutan!' },
            { author: 'Siti Rahma', city: 'Bandung', text: 'Pengemasan rapi dan pengiriman cepat. Sudah langganan tiap bulan.' },
        ],
        articles: [
            { title: 'Panen Raya Kopi di Bawah Tegakan Hutan Garut', date: '2 hari lalu', excerpt: 'Sistem agroforestri menjaga kesuburan tanah sekaligus meningkatkan pendapatan petani.' },
        ],
    },
    {
        id: 'madu-sejahtera',
        name: 'Madu Hutan Sejahtera',
        subdomain: 'madusejahtera.pusgenri.id',
        owner: 'Ibu Marni',
        province: 'Kalimantan Tengah',
        city: 'Kapuas',
        region: 'Kalimantan',
        category: 'kehutanan',
        status: 'Terverifikasi',
        mentorshipStage: 'Pengembangan Kemasan',
        mentorshipProgress: 78,
        mapPos: { x: 47, y: 47 },
        template: 'artisan',
        brandColor: '#8B5A2B',
        tagline: 'Madu Hutan Murni Panen Lestari dari Rimba Kalimantan',
        story: 'Dipanen secara lestari tanpa merusak sarang lebah liar Apis dorsata oleh masyarakat adat Dayak di Kapuas. Murni 100% tanpa pemanasan atau campuran gula.',
        phone: '0813-9876-5432',
        bannerImage: '/images/prod-madu.jpg',
        testimonials: [
            { author: 'Dr. Wulan', city: 'Surabaya', text: 'Madu hutannya asli, teksturnya alami dan rasanya khas nektar bunga hutan.' },
        ],
        articles: [
            { title: 'Teknik Panen Lestari Menjaga Populasi Lebah Hutan', date: '1 minggu lalu', excerpt: 'Hanya mengambil bagian kepala sarang agar koloni lebah tetap bertahan.' },
        ],
    },
    {
        id: 'bambu-mandiri',
        name: 'Kerajinan Bambu Mandiri',
        subdomain: 'bambumandiri.pusgenri.id',
        owner: 'Pak Slamet',
        province: 'Jawa Tengah',
        city: 'Wonosobo',
        region: 'Jawa',
        category: 'kriya',
        status: 'Terverifikasi',
        mentorshipStage: 'Digitalisasi Katalog',
        mentorshipProgress: 85,
        mapPos: { x: 41, y: 76 },
        template: 'modern',
        brandColor: '#2D7A4A',
        tagline: 'Anyaman Bambu Alami Pengganti Plastik Sekali Pakai',
        story: 'Mengolah bambu apus pilihan dari kebun rakyat Wonosobo menjadi keranjang, tudung saji, dan dekorasi rumah bernilai seni tinggi.',
        phone: '0815-2233-4455',
        bannerImage: '/images/prod-bambu.jpg',
        testimonials: [
            { author: 'Maya Lin', city: 'Bali', text: 'Anyamannya sangat halus dan kokoh, cocok untuk hampers ramah lingkungan.' },
        ],
        articles: [
            { title: 'Mengubah Bambu Rakyat Menjadi Produk Bernilai Ekspor', date: '5 hari lalu', excerpt: 'Pelatihan desain modern membantu pengrajin desa menjangkau pasar kota besar.' },
        ],
    },
    {
        id: 'rotan-nusantara',
        name: 'Rotan Nusantara',
        subdomain: 'rotannusantara.pusgenri.id',
        owner: 'Ibu Hasnah',
        province: 'Sulawesi Tengah',
        city: 'Palu',
        region: 'Sulawesi',
        category: 'kriya',
        status: 'Perlu Pendampingan',
        mentorshipStage: 'Pemasaran Digital',
        mentorshipProgress: 55,
        mapPos: { x: 61, y: 49 },
        template: 'artisan',
        brandColor: '#164B32',
        tagline: 'Tas & Kriya Rotan Asli Hutan Sulawesi',
        story: 'Kelompok pengrajin perempuan di Sulawesi Tengah yang memanfaatkan hasil hutan bukan kayu (rotan) dengan desain tas kekinian.',
        phone: '0821-7788-9900',
        bannerImage: 'https://images.unsplash.com/photo-1590874103328-eac38a683ce7?auto=format&fit=crop&w=900&q=80',
        testimonials: [
            { author: 'Nadia Putri', city: 'Makassar', text: 'Tas rotannya cantik sekali, ringan tapi muat banyak.' },
        ],
        articles: [],
    },
    {
        id: 'herbal-rimba',
        name: 'Produk Herbal Rimba',
        subdomain: 'herbalrimba.pusgenri.id',
        owner: 'Pak Zulkarnaen',
        province: 'Sumatera Barat',
        city: 'Bukittinggi',
        region: 'Sumatera',
        category: 'rempah',
        status: 'Terverifikasi',
        mentorshipStage: 'Sertifikasi PIRT & Halal',
        mentorshipProgress: 80,
        mapPos: { x: 20, y: 46 },
        template: 'natural',
        brandColor: '#164B32',
        tagline: 'Rempah & Kunyit Organik Pegunungan Sumatera',
        story: 'Menyediakan rempah bubuk murni tanpa pengawet dari hasil budidaya tanaman obat di kawasan penyangga hutan Sumatera Barat.',
        phone: '0812-6655-4433',
        bannerImage: '/images/prod-kunyit.jpg',
        testimonials: [
            { author: 'Ibu Dewi', city: 'Medan', text: 'Kunyit bubuknya harum dan warnanya cerah alami, beda dengan produk pabrik.' },
        ],
        articles: [],
    },
    {
        id: 'batik-alam',
        name: 'Batik Alam Nusantara',
        subdomain: 'batikalam.pusgenri.id',
        owner: 'Ibu Sri Wahyuni',
        province: 'DI Yogyakarta',
        city: 'Kulon Progo',
        region: 'Jawa',
        category: 'fashion',
        status: 'Terverifikasi',
        mentorshipStage: 'Mandiri & Ekspor',
        mentorshipProgress: 95,
        mapPos: { x: 43, y: 79 },
        template: 'modern',
        brandColor: '#5C4033',
        tagline: 'Batik Ecoprint Pewarna Daun & Kulit Kayu Alami',
        story: 'Menggunakan daun jati, mahoni, dan secang dari hutan kemasyarakatan untuk menciptakan motif ecoprint yang ramah lingkungan.',
        phone: '0818-9900-1122',
        bannerImage: 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?auto=format&fit=crop&w=900&q=80',
        testimonials: [
            { author: 'Raka Aditya', city: 'Jakarta', text: 'Motifnya eksklusif dan nyaman dipakai karena bahan katun alami.' },
        ],
        articles: [],
    },
];

const initialProducts = [
    {
        id: 'p1',
        umkmId: 'kopi-lestari',
        name: 'Kopi Hutan Arabika Single Origin',
        category: 'kopi',
        price: 85000,
        originalPrice: 105000,
        stock: 42,
        sold: 286,
        rating: 4.9,
        reviewsCount: 286,
        badge: 'Bestseller',
        image: 'https://images.unsplash.com/photo-1559056199-641a0ac8b55e?auto=format&fit=crop&w=700&q=80',
        description: 'Biji kopi Arabika pilihan dari kebun agroforestri Gunung Cikuray (1.400 mdpl). Diolah secara natural process dengan cita rasa karamel, cokelat hitam, dan sedikit jeruk segar. Berat bersih 250g.',
        region: 'Jawa Barat',
        status: 'published',
    },
    {
        id: 'p2',
        umkmId: 'madu-sejahtera',
        name: 'Madu Hutan Murni Asli Nusantara',
        category: 'kehutanan',
        price: 72000,
        originalPrice: 90000,
        stock: 18,
        sold: 193,
        rating: 4.8,
        reviewsCount: 193,
        badge: 'Produk Baru',
        image: '/images/prod-madu.jpg',
        description: 'Madu hutan murni 250 ml hasil panen lestari dari rimba Kalimantan Tengah. Kaya enzim alami, menjaga daya tahan tubuh keluarga tanpa pemanis buatan.',
        region: 'Kalimantan Tengah',
        status: 'published',
    },
    {
        id: 'p3',
        umkmId: 'herbal-rimba',
        name: 'Kunyit Bubuk Organik Kualitas Premium',
        category: 'rempah',
        price: 28000,
        originalPrice: null,
        stock: 64,
        sold: 167,
        rating: 4.9,
        reviewsCount: 167,
        badge: 'UMKM Binaan',
        image: '/images/prod-kunyit.jpg',
        description: '100% kunyit kuning organik yang dikeringkan secara higienis dan digiling halus. Cocok untuk jamu tradisional, bumbu masakan, dan minuman hangat harian. Kemasan 150g.',
        region: 'Sumatera Barat',
        status: 'published',
    },
    {
        id: 'p4',
        umkmId: 'bambu-mandiri',
        name: 'Kerajinan Anyaman Bambu Serbaguna',
        category: 'kriya',
        price: 120000,
        originalPrice: 145000,
        stock: 9,
        sold: 124,
        rating: 4.8,
        reviewsCount: 124,
        badge: 'Ramah Lingkungan',
        image: '/images/prod-bambu.jpg',
        description: 'Tas dan keranjang anyaman tangan dari bambu apus pilihan. Kuat, ringan, dan dilapisi pelindung alami anti-jamur. Ideal untuk belanja harian maupun bingkisan.',
        region: 'Jawa Tengah',
        status: 'published',
    },
    {
        id: 'p5',
        umkmId: 'batik-alam',
        name: 'Batik Alam Nusantara Ecoprint',
        category: 'fashion',
        price: 275000,
        originalPrice: 320000,
        stock: 14,
        sold: 98,
        rating: 4.9,
        reviewsCount: 98,
        badge: 'Terlaris',
        image: 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?auto=format&fit=crop&w=700&q=80',
        description: 'Kain katun primisima ukuran 2x1.15m dengan teknik ecoprint daun jati dan pewarna alami kulit kayu mahoni. Ramah lingkungan dan motif unik satu-satunya.',
        region: 'DI Yogyakarta',
        status: 'published',
    },
    {
        id: 'p6',
        umkmId: 'rotan-nusantara',
        name: 'Tas Rotan Handmade Sulawesi',
        category: 'kriya',
        price: 185000,
        originalPrice: null,
        stock: 4,
        sold: 76,
        rating: 4.7,
        reviewsCount: 76,
        badge: 'UMKM Binaan',
        image: 'https://images.unsplash.com/photo-1590874103328-eac38a683ce7?auto=format&fit=crop&w=700&q=80',
        description: 'Tas selempang rotan bulat hasil anyaman pengrajin Sulawesi Tengah. Dilengkapi kain pelapis dalam dan tali kulit sintetis berkualitas.',
        region: 'Sulawesi Tengah',
        status: 'published',
    },
    {
        id: 'p7',
        umkmId: 'kopi-lestari',
        name: 'Teh Cascara Kulit Kopi Hutan',
        category: 'kopi',
        price: 45000,
        originalPrice: 55000,
        stock: 30,
        sold: 64,
        rating: 4.8,
        reviewsCount: 64,
        badge: 'Ramah Lingkungan',
        image: 'https://images.unsplash.com/photo-1559056199-641a0ac8b55e?auto=format&fit=crop&w=700&q=80',
        description: 'Seduhan kulit buah kopi arabika kering kaya antioksidan dengan aroma buah beri dan madu. Bebas pengawet, nikmat disajikan hangat maupun dingin.',
        region: 'Jawa Barat',
        status: 'published',
    },
    {
        id: 'p8',
        umkmId: 'madu-sejahtera',
        name: 'Propolis & Sabun Madu Alami',
        category: 'perawatan',
        price: 58000,
        originalPrice: null,
        stock: 25,
        sold: 52,
        rating: 4.9,
        reviewsCount: 52,
        badge: 'Produk Baru',
        image: '/images/prod-madu.jpg',
        description: 'Sabun batang alami berbahan madu hutan dan lilin lebah murni untuk melembapkan kulit sensitif tanpa bahan kimia keras.',
        region: 'Kalimantan Tengah',
        status: 'published',
    },
];

const initialOrders = [
    {
        id: 'ORD-2026-0841',
        buyerName: 'Rina Wijaya',
        buyerCity: 'Jakarta Selatan',
        umkmId: 'kopi-lestari',
        items: [
            { productId: 'p1', name: 'Kopi Hutan Arabika Single Origin', qty: 2, price: 85000, image: '/images/prod-kopi.png' },
        ],
        total: 170000,
        paymentMethod: 'QRIS (Demo)',
        status: 'Pesanan Baru',
        createdAt: 'Hari ini, 14:20 WIB',
    },
    {
        id: 'ORD-2026-0839',
        buyerName: 'Bapak Hendro',
        buyerCity: 'Bandung',
        umkmId: 'madu-sejahtera',
        items: [
            { productId: 'p2', name: 'Madu Hutan Murni Asli Nusantara', qty: 1, price: 72000, image: '/images/prod-madu.png' },
        ],
        total: 72000,
        paymentMethod: 'Transfer Bank (Demo)',
        status: 'Dikirim',
        createdAt: 'Kemarin, 09:15 WIB',
    },
    {
        id: 'ORD-2026-0835',
        buyerName: 'Siti Aminah',
        buyerCity: 'Semarang',
        umkmId: 'bambu-mandiri',
        items: [
            { productId: 'p4', name: 'Kerajinan Anyaman Bambu Serbaguna', qty: 1, price: 120000, image: '/images/prod-bambu.png' },
        ],
        total: 120000,
        paymentMethod: 'COD (Demo)',
        status: 'Selesai',
        createdAt: '3 hari lalu',
    },
];

const initialConsultations = [
    {
        id: 'c1',
        umkmId: 'kopi-lestari',
        mentorName: 'Dr. Hendra Kusuma',
        topic: 'Strategi Kemasan Ekspor & Foto Produk',
        date: 'Senin, 16 Des 2026 • 10:00 WIB',
        type: 'Video Call Singkat',
        status: 'Terjadwal',
        note: 'Siapkan contoh kemasan 250g terbaru untuk kita bahas bersama.',
    },
    {
        id: 'c2',
        umkmId: 'madu-sejahtera',
        mentorName: 'Dr. Hendra Kusuma',
        topic: 'Cara Mudah Tambah Produk & Update Stok',
        date: 'Selasa, 17 Des 2026 • 13:30 WIB',
        type: 'Pendampingan WhatsApp',
        status: 'Terjadwal',
        note: 'Ibu Marni sudah lancar foto produk. Pertemuan berikut bahas pencatatan pesanan.',
    },
    {
        id: 'c3',
        umkmId: 'rotan-nusantara',
        mentorName: 'Dr. Hendra Kusuma',
        topic: 'Pembaruan Stok Tas Rotan Menjelang Akhir Tahun',
        date: 'Rabu, 18 Des 2026 • 09:30 WIB',
        type: 'Kunjungan / Daring',
        status: 'Menunggu Konfirmasi',
        note: 'Stok tas rotan tinggal 4 unit, perlu rencana produksi bulan depan.',
    },
];

const initialMaterials = [
    {
        id: 'm1',
        title: 'Panduan Foto Produk Pakai HP di Rumah',
        category: 'Pemasaran',
        duration: '5 menit baca',
        summary: 'Cukup pakai cahaya jendela pagi hari dan alas kayu atau kain polos agar produk terlihat bersih dan menarik.',
    },
    {
        id: 'm2',
        title: 'Cara Menentukan Harga Jual yang Menguntungkan',
        category: 'Keuangan Usaha',
        duration: '7 menit baca',
        summary: 'Hitung biaya bahan, kemasan, dan ongkos kirim agar usaha tetap untung tanpa memberatkan pembeli.',
    },
    {
        id: 'm3',
        title: 'Mengemas Madu & Minuman Agar Aman Dikirim Jauh',
        category: 'Pengemasan',
        duration: '4 menit video',
        summary: 'Langkah sederhana membungkus botol kaca supaya tidak pecah saat dikirim ke luar pulau.',
    },
];

function loadSavedState() {
    try {
        const raw = localStorage.getItem(STORAGE_KEY);
        if (raw) return JSON.parse(raw);
    } catch {
        // Ignore storage errors
    }
    return null;
}

const saved = loadSavedState();

export const store = reactive({
    loading: false,
    isAuthenticated: saved?.isAuthenticated ?? false,
    currentUser: saved?.currentUser || DEMO_USERS[0],
    elderlyMode: saved?.elderlyMode ?? false,
    umkms: saved?.umkms || initialUmkms,
    products: saved?.products || initialProducts,
    cart: saved?.cart || [
        { productId: 'p1', qty: 1 },
        { productId: 'p2', qty: 1 },
    ],
    wishlist: saved?.wishlist || ['p1'],
    orders: saved?.orders || initialOrders,
    consultations: saved?.consultations || initialConsultations,
    materials: saved?.materials || initialMaterials,
    searchQuery: '',
    selectedCategory: 'semua',
    selectedRegion: 'Semua Wilayah',
    cartOpen: false,
    loginModalOpen: false,
    toast: null,
    confirmDialog: null,
});

async function apiRequest(url, options = {}) {
    const res = await fetch(url, {
        headers: {
            'Content-Type': 'application/json',
            Accept: 'application/json',
        },
        ...options,
    });
    if (!res.ok) {
        throw new Error(`HTTP ${res.status}`);
    }
    return res.json();
}

export async function loadEcosystem() {
    store.loading = true;
    try {
        const data = await apiRequest('/api/ecosystem');
        store.umkms = data.umkms;
        store.products = data.products;
        store.orders = data.orders;
        store.consultations = data.consultations;
        store.materials = data.materials;
        persistState();
    } catch {
        // Fallback to local state if API unreachable
    } finally {
        store.loading = false;
    }
}

export function persistState() {
    try {
        localStorage.setItem(
            STORAGE_KEY,
            JSON.stringify({
                isAuthenticated: store.isAuthenticated,
                currentUser: store.currentUser,
                elderlyMode: store.elderlyMode,
                umkms: store.umkms,
                products: store.products,
                cart: store.cart,
                wishlist: store.wishlist,
                orders: store.orders,
                consultations: store.consultations,
                materials: store.materials,
            })
        );
    } catch {
        // Ignore storage errors
    }
}

export async function resetDemoData() {
    localStorage.removeItem(STORAGE_KEY);
    store.isAuthenticated = false;
    store.currentUser = DEMO_USERS[0];
    store.elderlyMode = false;
    store.cart = [{ productId: 'p1', qty: 1 }, { productId: 'p2', qty: 1 }];
    store.wishlist = ['p1'];
    try {
        const data = await apiRequest('/api/demo/reset', { method: 'POST' });
        store.umkms = data.umkms;
        store.products = data.products;
        store.orders = data.orders;
        store.consultations = data.consultations;
        store.materials = data.materials;
    } catch {
        store.umkms = JSON.parse(JSON.stringify(initialUmkms));
        store.products = JSON.parse(JSON.stringify(initialProducts));
        store.orders = JSON.parse(JSON.stringify(initialOrders));
        store.consultations = JSON.parse(JSON.stringify(initialConsultations));
        store.materials = JSON.parse(JSON.stringify(initialMaterials));
    }
    showToast('Data simulasi MySQL dikembalikan ke kondisi awal.');
}

let toastTimer = null;
export function showToast(message, type = 'success') {
    store.toast = { message, type, id: Date.now() };
    if (toastTimer) clearTimeout(toastTimer);
    toastTimer = setTimeout(() => {
        store.toast = null;
    }, 3500);
}

export function askConfirm({ title, message, confirmText = 'Ya, Lanjutkan', cancelText = 'Kembali', danger = false, onConfirm }) {
    store.confirmDialog = { title, message, confirmText, cancelText, danger, onConfirm };
}

export async function loginWithCredentials(email, password) {
    const res = await fetch('/api/auth/login', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify({ email, password }),
    });
    const data = await res.json();
    if (!res.ok) {
        throw new Error(data.message || 'Email atau kata sandi salah.');
    }
    store.isAuthenticated = true;
    store.currentUser = data.user;
    store.elderlyMode = Boolean(data.user.elderlyMode);
    store.loginModalOpen = false;
    persistState();
    return data.user;
}

export async function registerUmkmAccount(payload) {
    const res = await fetch('/api/auth/register', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify(payload),
    });
    const data = await res.json();
    if (!res.ok) {
        const firstErr = data.errors ? Object.values(data.errors).flat()[0] : null;
        throw new Error(firstErr || data.message || 'Pendaftaran gagal. Periksa kembali isian Anda.');
    }
    store.isAuthenticated = true;
    store.currentUser = data.user;
    store.elderlyMode = false;
    await loadEcosystem();
    persistState();
    return data.user;
}

export async function logoutApi() {
    try {
        await fetch('/api/auth/logout', { method: 'POST', headers: { Accept: 'application/json' } });
    } catch {
        // Ignore network errors
    }
    store.isAuthenticated = false;
    store.currentUser = DEMO_USERS[0];
    store.elderlyMode = false;
    persistState();
}

export function switchUser(userId) {
    const found = DEMO_USERS.find((u) => u.id === userId || u.role === userId);
    if (!found) return null;
    store.isAuthenticated = true;
    store.currentUser = found;
    store.elderlyMode = Boolean(found.elderlyMode);
    store.loginModalOpen = false;
    persistState();
    showToast(`Masuk sebagai ${found.name} (${found.roleLabel})`);
    return found;
}

export function formatRupiah(amount) {
    return 'Rp' + Number(amount || 0).toLocaleString('id-ID');
}

export const cartItemsDetailed = computed(() => {
    return store.cart
        .map((item) => {
            const product = store.products.find((p) => p.id === item.productId);
            if (!product) return null;
            const umkm = store.umkms.find((u) => u.id === product.umkmId);
            return {
                ...item,
                product,
                umkm,
                subtotal: product.price * item.qty,
            };
        })
        .filter(Boolean);
});

export const cartCount = computed(() => store.cart.reduce((sum, i) => sum + i.qty, 0));
export const cartTotal = computed(() => cartItemsDetailed.value.reduce((sum, i) => sum + i.subtotal, 0));

export function addToCart(productId, qty = 1) {
    const product = store.products.find((p) => p.id === productId);
    if (!product) return;
    if (product.stock <= 0) {
        showToast('Maaf, stok produk ini sedang habis.', 'error');
        return;
    }
    const existing = store.cart.find((c) => c.productId === productId);
    if (existing) {
        if (existing.qty + qty > product.stock) {
            showToast(`Stok tersisa hanya ${product.stock} unit.`, 'error');
            return;
        }
        existing.qty += qty;
    } else {
        store.cart.push({ productId, qty });
    }
    persistState();
    showToast(`${product.name} ditambahkan ke keranjang.`);
}

export function updateCartQty(productId, delta) {
    const item = store.cart.find((c) => c.productId === productId);
    if (!item) return;
    const product = store.products.find((p) => p.id === productId);
    const nextQty = item.qty + delta;
    if (nextQty <= 0) {
        store.cart = store.cart.filter((c) => c.productId !== productId);
    } else if (product && nextQty <= product.stock) {
        item.qty = nextQty;
    } else {
        showToast('Jumlah melebihi stok yang tersedia.', 'error');
        return;
    }
    persistState();
}

export function toggleWishlist(productId) {
    if (store.wishlist.includes(productId)) {
        store.wishlist = store.wishlist.filter((id) => id !== productId);
        showToast('Dihapus dari daftar suka.');
    } else {
        store.wishlist.push(productId);
        showToast('Disimpan ke daftar suka.');
    }
    persistState();
}

export async function checkoutDemo({ buyerName, buyerCity, paymentMethod }) {
    if (cartItemsDetailed.value.length === 0) return null;

    const payload = {
        buyerName: buyerName || store.currentUser.name,
        buyerCity: buyerCity || 'Jakarta',
        paymentMethod: paymentMethod || 'QRIS (Demo)',
        items: store.cart.map((c) => ({ productId: c.productId, qty: c.qty })),
    };

    try {
        const res = await apiRequest('/api/checkout', {
            method: 'POST',
            body: JSON.stringify(payload),
        });
        store.orders = [...res.orders, ...store.orders];
        store.products = res.products;
        store.cart = [];
        store.cartOpen = false;
        persistState();
        showToast('Pesanan berhasil disimpan ke database! Stok UMKM otomatis diperbarui.');
        return res.orders;
    } catch {
        showToast('Gagal memproses pesanan ke server.', 'error');
        return null;
    }
}

export async function createProductApi(payload) {
    const created = await apiRequest('/api/products', {
        method: 'POST',
        body: JSON.stringify(payload),
    });
    store.products.unshift(created);
    persistState();
    return created;
}

export async function deleteProductApi(productId) {
    await apiRequest(`/api/products/${productId}`, { method: 'DELETE' });
    store.products = store.products.filter((p) => p.id !== productId);
    persistState();
}

export async function updateStockApi(productId, nextStock) {
    const updated = await apiRequest(`/api/products/${productId}/stock`, {
        method: 'PATCH',
        body: JSON.stringify({ stock: nextStock }),
    });
    const idx = store.products.findIndex((p) => p.id === productId);
    if (idx !== -1) store.products[idx] = updated;
    persistState();
}

export async function updateOrderStatusApi(orderId, status) {
    const updated = await apiRequest(`/api/orders/${orderId}/status`, {
        method: 'PATCH',
        body: JSON.stringify({ status }),
    });
    const idx = store.orders.findIndex((o) => o.id === orderId);
    if (idx !== -1) store.orders[idx] = updated;
    persistState();
}

export async function updateWebsiteApi(umkmId, payload) {
    const updated = await apiRequest(`/api/umkms/${umkmId}/website`, {
        method: 'PATCH',
        body: JSON.stringify(payload),
    });
    const idx = store.umkms.findIndex((u) => u.id === umkmId);
    if (idx !== -1) store.umkms[idx] = updated;
    persistState();
}

export async function updateProgressApi(umkmId, progress) {
    const updated = await apiRequest(`/api/umkms/${umkmId}/progress`, {
        method: 'PATCH',
        body: JSON.stringify({ mentorshipProgress: progress }),
    });
    const idx = store.umkms.findIndex((u) => u.id === umkmId);
    if (idx !== -1) store.umkms[idx] = updated;
    persistState();
}

export async function createConsultationApi(payload) {
    const created = await apiRequest('/api/consultations', {
        method: 'POST',
        body: JSON.stringify(payload),
    });
    store.consultations.unshift(created);
    persistState();
    return created;
}
