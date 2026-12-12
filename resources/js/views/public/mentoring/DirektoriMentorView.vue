<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">
        <!-- Hero Banner (Benchmark Mentorship Center) -->
        <div class="relative rounded-3xl overflow-hidden bg-[#164B32] text-white min-h-[210px] flex items-center shadow-sm">
            <img
                src="https://images.unsplash.com/photo-1542744173-8e7e53415bb0?auto=format&fit=crop&w=1200&q=80"
                alt="Bersama Mentor Wujudkan UMKM Lebih Maju"
                class="absolute inset-0 w-full h-full object-cover opacity-40"
            />
            <div class="absolute inset-0 bg-gradient-to-r from-[#123D29]/95 via-[#123D29]/75 to-transparent"></div>
            <div class="relative z-10 p-6 sm:p-8 max-w-xl space-y-2.5">
                <span class="inline-block px-3 py-1 rounded-full bg-white/15 text-xs font-bold">
                    Mentorship & Development Center
                </span>
                <h1 class="font-display font-extrabold text-2xl sm:text-3xl leading-tight">
                    Bersama Mentor Wujudkan UMKM Lebih Maju
                </h1>
                <p class="text-sm text-[#E6F0E6]">
                    Akses pelatihan, konsultasi langsung, dan pendampingan dari para ahli PUSGENRI.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div v-for="m in mentors" :key="m.name" class="bg-white rounded-2xl border border-[#E6ECE6] p-6 space-y-3 shadow-xs">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-full bg-[#164B32] text-white font-display font-bold flex items-center justify-center">{{ m.avatar }}</div>
                    <div>
                        <div class="font-display font-bold text-base text-[#202820]">{{ m.name }}</div>
                        <div class="text-xs font-semibold text-[#2D7A4A]">{{ m.specialty }}</div>
                    </div>
                </div>
                <p class="text-xs text-[#69736A] leading-relaxed">{{ m.bio }}</p>
                <button
                    type="button"
                    @click="$router.push({ path: '/dasbor-umkm/mentoring/booking', query: { mentor: m.name } })"
                    class="w-full py-2.5 rounded-xl bg-[#164B32] hover:bg-[#2D7A4A] text-white text-xs font-semibold cursor-pointer"
                >
                    Booking Konsultasi
                </button>
            </div>
        </div>
    </div>
</template>

<script setup>
const mentors = [
    { name: 'Dr. Hendra Kusuma', avatar: 'HK', specialty: 'Agroforestri & Ekspor', bio: 'Mendampingi 30+ KUPS kopi dan hasil hutan bukan kayu menembus pasar ekspor.' },
    { name: 'Ibu Sari Wulandari', avatar: 'SW', specialty: 'Branding & Kemasan', bio: 'Desainer kemasan ramah lingkungan dan strategi foto produk pakai smartphone.' },
    { name: 'Bapak Dimas Prasetyo', avatar: 'DP', specialty: 'Legalitas, PIRT & Halal', bio: 'Membantu pengurusan NIB, PIRT, dan sertifikasi halal gratis untuk UMKM.' },
];
</script>
