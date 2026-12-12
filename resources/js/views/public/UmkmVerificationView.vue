<template>
    <div class="max-w-3xl mx-auto px-4 sm:px-6 py-8">
        <!-- Header Banner (Google Form Style) -->
        <div class="bg-[#164B32] text-white rounded-t-3xl p-6 sm:p-8 border-b-4 border-[#D5A85A]">
            <span class="px-3 py-1 rounded-full bg-white/15 text-xs font-semibold">
                Wajib Dilengkapi • Verifikasi UMKM Binaan PUSGENRI
            </span>
            <h1 class="font-display font-bold text-2xl sm:text-3xl mt-3">
                Formulir Pendaftaran & Verifikasi Usaha
            </h1>
            <p class="text-sm text-[#E6F0E6] mt-1.5 leading-relaxed">
                Lengkapi data usaha, titik lokasi toko, dan foto lokasi Anda. Setelah diverifikasi oleh tim PUSGENRI, menu Kelola Usaha & Website Toko akan langsung aktif.
            </p>
        </div>

        <!-- STATE 1: PENDING VERIFICATION -->
        <div
            v-if="currentUmkm?.verificationStatus === 'pending_verification'"
            class="bg-white rounded-b-3xl border border-t-0 border-[#E6ECE6] p-6 sm:p-8 space-y-6 shadow-sm"
        >
            <div class="p-5 rounded-2xl bg-amber-50 border border-amber-200 flex items-start gap-4">
                <Clock class="w-8 h-8 text-amber-600 shrink-0 mt-0.5" />
                <div>
                    <h2 class="font-display font-bold text-lg text-amber-950">
                        Menunggu Verifikasi Tim PUSGENRI
                    </h2>
                    <p class="text-sm text-amber-900 mt-1 leading-relaxed">
                        Terima kasih, <strong>{{ currentUmkm.owner }}</strong>! Formulir verifikasi untuk <strong>{{ currentUmkm.name }}</strong> sudah kami terima dan sedang diperiksa oleh Admin Wilayah / PUSGENRI Pusat.
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div class="p-4 rounded-2xl bg-[#F8FAF7] border border-[#E6ECE6]">
                    <div class="text-xs text-[#69736A]">Lokasi Usaha</div>
                    <div class="font-bold text-[#202820] mt-0.5">{{ currentUmkm.city }}, {{ currentUmkm.province }}</div>
                    <div class="text-xs text-[#2D7A4A] mt-1">
                        Titik: {{ currentUmkm.latitude }}, {{ currentUmkm.longitude }}
                    </div>
                </div>
                <div class="p-4 rounded-2xl bg-[#F8FAF7] border border-[#E6ECE6] flex items-center gap-3">
                    <img :src="currentUmkm.storePhoto" alt="Foto Toko" class="w-14 h-14 rounded-xl object-cover shrink-0" />
                    <div>
                        <div class="text-xs text-[#69736A]">Foto Lokasi Toko</div>
                        <div class="font-semibold text-[#164B32] text-xs mt-0.5">Sudah diunggah</div>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-[#F0F4F0]">
                <button
                    type="button"
                    @click="refreshStatus"
                    class="px-5 py-3 rounded-xl bg-[#164B32] hover:bg-[#2D7A4A] text-white font-semibold text-sm inline-flex items-center gap-2 cursor-pointer"
                >
                    <RefreshCw class="w-4 h-4" />
                    <span>Periksa Status Verifikasi</span>
                </button>
                <span class="text-xs text-[#69736A]">
                    *Untuk demo, Admin Wilayah / Pusat dapat memverifikasi akun ini di menu Admin.
                </span>
            </div>
        </div>

        <!-- STATE 2: VERIFIED -->
        <div
            v-else-if="currentUmkm?.verificationStatus === 'verified'"
            class="bg-white rounded-b-3xl border border-t-0 border-[#E6ECE6] p-8 text-center space-y-4 shadow-sm"
        >
            <div class="w-16 h-16 rounded-full bg-[#E6F0E6] text-[#164B32] flex items-center justify-center mx-auto">
                <CheckCircle2 class="w-9 h-9" />
            </div>
            <h2 class="font-display font-bold text-2xl text-[#202820]">Akun Usaha Anda Sudah Aktif!</h2>
            <p class="text-sm text-[#69736A] max-w-md mx-auto">
                UMKM <strong>{{ currentUmkm.name }}</strong> telah terverifikasi oleh PUSGENRI. Anda sekarang dapat mengelola website toko, produk, dan stok.
            </p>
            <button
                type="button"
                @click="$router.push('/dasbor-umkm')"
                class="px-6 py-3 rounded-xl bg-[#164B32] text-white font-semibold text-sm cursor-pointer"
            >
                Buka Menu Kelola Usaha →
            </button>
        </div>

        <!-- STATE 3: GOOGLE FORM STYLE VERIFICATION FORM -->
        <form
            v-else
            @submit.prevent="submitForm"
            class="bg-white rounded-b-3xl border border-t-0 border-[#E6ECE6] p-6 sm:p-8 space-y-6 shadow-sm"
        >
            <!-- Section 1: Identitas Usaha -->
            <div class="p-5 rounded-2xl bg-[#F8FAF7] border border-[#E6ECE6] space-y-4">
                <h2 class="font-display font-bold text-base text-[#164B32]">1. Identitas Usaha & Pengelola</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-[#202820] mb-1">Nama Usaha / KUPS <span class="text-rose-600">*</span></label>
                        <input v-model="form.name" required type="text" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] bg-white text-sm" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#202820] mb-1">Nama Pengelola <span class="text-rose-600">*</span></label>
                        <input v-model="form.owner" required type="text" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] bg-white text-sm" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#202820] mb-1">Nomor WhatsApp Aktif <span class="text-rose-600">*</span></label>
                        <input v-model="form.phone" required type="text" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] bg-white text-sm" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#202820] mb-1">Kategori Utama <span class="text-rose-600">*</span></label>
                        <select v-model="form.category" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] bg-white text-sm">
                            <option value="kopi">Kopi & Teh</option>
                            <option value="kehutanan">Madu & Produk Kehutanan</option>
                            <option value="rempah">Rempah & Herbal</option>
                            <option value="kriya">Kriya Bambu & Rotan</option>
                            <option value="fashion">Fashion / Batik Alam</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#202820] mb-1">Slogan Singkat Usaha <span class="text-rose-600">*</span></label>
                    <input v-model="form.tagline" required type="text" placeholder="Contoh: Kopi Arabika Asli Lereng Gunung" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] bg-white text-sm" />
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#202820] mb-1">Cerita Singkat Usaha <span class="text-rose-600">*</span></label>
                    <textarea v-model="form.story" required rows="2" placeholder="Ceritakan asal bahan baku dan kelompok usaha Anda..." class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] bg-white text-sm"></textarea>
                </div>
            </div>

            <!-- Section 2: Provinsi, Kabupaten/Kota & Titik Lokasi -->
            <div class="p-5 rounded-2xl bg-[#F8FAF7] border border-[#E6ECE6] space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 class="font-display font-bold text-base text-[#164B32]">2. Lokasi Provinsi, Kabupaten & Titik Toko (Wajib)</h2>
                    <button
                        type="button"
                        @click="useCurrentLocation"
                        class="px-3 py-1.5 rounded-lg bg-[#E6F0E6] text-[#164B32] text-xs font-semibold inline-flex items-center gap-1.5 cursor-pointer"
                    >
                        <MapPin class="w-3.5 h-3.5" />
                        <span>Deteksi Titik Lokasi</span>
                    </button>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-[#202820] mb-1">Provinsi <span class="text-rose-600">*</span></label>
                        <select v-model="form.province" @change="onProvinceChange" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] bg-white text-sm">
                            <option v-for="p in provinceOptions" :key="p.name" :value="p.name">{{ p.name }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#202820] mb-1">Kabupaten / Kota <span class="text-rose-600">*</span></label>
                        <select v-model="form.city" @change="onCityChange" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] bg-white text-sm">
                            <option v-for="c in availableCities" :key="c.name" :value="c.name">{{ c.name }}</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-[#202820] mb-1">Latitude (Titik Peta) <span class="text-rose-600">*</span></label>
                        <input v-model.number="form.latitude" required step="0.0001" type="number" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] bg-white text-sm" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-[#202820] mb-1">Longitude (Titik Peta) <span class="text-rose-600">*</span></label>
                        <input v-model.number="form.longitude" required step="0.0001" type="number" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] bg-white text-sm" />
                    </div>
                </div>
            </div>

            <!-- Section 3: Foto Toko (Wajib) -->
            <div class="p-5 rounded-2xl bg-[#F8FAF7] border border-[#E6ECE6] space-y-3">
                <h2 class="font-display font-bold text-base text-[#164B32]">3. Foto Toko / Lokasi Usaha (Wajib)</h2>
                <p class="text-xs text-[#69736A]">Unggah foto tempat usaha, gudang, atau produk utama agar tim PUSGENRI dapat memverifikasi.</p>

                <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
                    <img
                        :src="photoPreview || '/images/prod-madu.jpg'"
                        alt="Preview Foto Toko"
                        class="w-28 h-28 rounded-2xl object-cover border border-[#D8E2D8] bg-white shrink-0"
                    />
                    <div class="space-y-2">
                        <input
                            type="file"
                            accept="image/*"
                            @change="onFileChange"
                            class="block text-xs text-[#69736A] file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#164B32] file:text-white hover:file:bg-[#2D7A4A] cursor-pointer"
                        />
                        <p class="text-[11px] text-[#69736A]">Format JPG/PNG, maksimal 5 MB.</p>
                    </div>
                </div>
            </div>

            <!-- Section 4: Dynamic Google Form Fields from PUSGENRI -->
            <div v-if="customFields.length > 0" class="p-5 rounded-2xl bg-[#F8FAF7] border border-[#E6ECE6] space-y-4">
                <h2 class="font-display font-bold text-base text-[#164B32]">4. Pertanyaan Verifikasi PUSGENRI</h2>

                <div v-for="field in customFields" :key="field.id">
                    <label class="block text-xs font-semibold text-[#202820] mb-1">
                        {{ field.label }}
                        <span v-if="field.required" class="text-rose-600">*</span>
                    </label>

                    <select
                        v-if="field.type === 'select'"
                        v-model="customAnswers[field.field_key]"
                        :required="field.required"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] bg-white text-sm"
                    >
                        <option value="" disabled>{{ field.placeholder || 'Pilih salah satu' }}</option>
                        <option v-for="opt in field.options || []" :key="opt" :value="opt">{{ opt }}</option>
                    </select>

                    <textarea
                        v-else-if="field.type === 'textarea'"
                        v-model="customAnswers[field.field_key]"
                        :required="field.required"
                        :placeholder="field.placeholder"
                        rows="2"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] bg-white text-sm"
                    ></textarea>

                    <input
                        v-else
                        v-model="customAnswers[field.field_key]"
                        :required="field.required"
                        :placeholder="field.placeholder"
                        type="text"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] bg-white text-sm"
                    />
                </div>
            </div>

            <button
                type="submit"
                :disabled="submitting"
                class="w-full py-3.5 rounded-xl bg-[#164B32] hover:bg-[#2D7A4A] disabled:opacity-60 text-white font-semibold text-sm shadow-sm cursor-pointer"
            >
                {{ submitting ? 'Mengirim Formulir...' : 'Kirim Formulir & Ajukan Verifikasi PUSGENRI' }}
            </button>
        </form>
    </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted } from 'vue';
import { Clock, RefreshCw, CheckCircle2, MapPin } from 'lucide-vue-next';
import { store, loadEcosystem, showToast, persistState } from '../../store/ecosystem';

const currentUmkm = computed(() => store.umkms.find((u) => u.id === store.currentUser.umkmId));

const provinceOptions = [
    {
        name: 'Jawa Barat',
        region: 'Jawa',
        cities: [
            { name: 'Garut', lat: -7.2279, lng: 107.9087 },
            { name: 'Bandung', lat: -6.9175, lng: 107.6191 },
            { name: 'Tasikmalaya', lat: -7.3274, lng: 108.2207 },
        ],
    },
    {
        name: 'Jawa Tengah',
        region: 'Jawa',
        cities: [
            { name: 'Wonosobo', lat: -7.3631, lng: 109.9002 },
            { name: 'Banyumas', lat: -7.4243, lng: 109.2396 },
        ],
    },
    {
        name: 'DI Yogyakarta',
        region: 'Jawa',
        cities: [
            { name: 'Kulon Progo', lat: -7.8266, lng: 110.1641 },
            { name: 'Gunungkidul', lat: -7.9666, lng: 110.6025 },
        ],
    },
    {
        name: 'Sumatera Barat',
        region: 'Sumatera',
        cities: [
            { name: 'Bukittinggi', lat: -0.3055, lng: 100.3692 },
            { name: 'Padang', lat: -0.9471, lng: 100.4172 },
        ],
    },
    {
        name: 'Kalimantan Tengah',
        region: 'Kalimantan',
        cities: [
            { name: 'Kapuas', lat: -2.9999, lng: 114.3833 },
            { name: 'Palangka Raya', lat: -2.2136, lng: 113.9108 },
        ],
    },
    {
        name: 'Sulawesi Tengah',
        region: 'Sulawesi',
        cities: [
            { name: 'Palu', lat: -0.8917, lng: 119.8707 },
            { name: 'Poso', lat: -1.3959, lng: 120.7524 },
        ],
    },
];

const form = reactive({
    name: currentUmkm.value?.name || '',
    owner: store.currentUser.name || '',
    phone: currentUmkm.value?.phone || '',
    province: 'Jawa Barat',
    city: 'Garut',
    region: 'Jawa',
    category: 'kopi',
    latitude: -7.2279,
    longitude: 107.9087,
    tagline: currentUmkm.value?.tagline || '',
    story: currentUmkm.value?.story || '',
});

const availableCities = computed(() => {
    return provinceOptions.find((p) => p.name === form.province)?.cities || [];
});

function onProvinceChange() {
    const prov = provinceOptions.find((p) => p.name === form.province);
    if (prov) {
        form.region = prov.region;
        if (prov.cities[0]) {
            form.city = prov.cities[0].name;
            form.latitude = prov.cities[0].lat;
            form.longitude = prov.cities[0].lng;
        }
    }
}

function onCityChange() {
    const c = availableCities.value.find((x) => x.name === form.city);
    if (c) {
        form.latitude = c.lat;
        form.longitude = c.lng;
    }
}

function useCurrentLocation() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            (pos) => {
                form.latitude = Number(pos.coords.latitude.toFixed(6));
                form.longitude = Number(pos.coords.longitude.toFixed(6));
                showToast('Titik koordinat lokasi berhasil diambil.');
            },
            () => {
                showToast('Menggunakan koordinat kota terpilih.');
            }
        );
    }
}

const photoFile = ref(null);
const photoPreview = ref('');
const customFields = ref([]);
const customAnswers = reactive({});
const submitting = ref(false);

function onFileChange(e) {
    const file = e.target.files?.[0];
    if (!file) return;
    photoFile.value = file;
    photoPreview.value = URL.createObjectURL(file);
}

onMounted(async () => {
    try {
        const res = await fetch('/api/verification/fields');
        if (res.ok) {
            const data = await res.json();
            customFields.value = data.fields || [];
            for (const f of customFields.value) {
                if (!(f.field_key in customAnswers)) customAnswers[f.field_key] = '';
            }
        }
    } catch {
        // Ignore
    }
});

async function submitForm() {
    if (!currentUmkm.value) return;
    submitting.value = true;
    try {
        const fd = new FormData();
        fd.append('name', form.name);
        fd.append('owner', form.owner);
        fd.append('phone', form.phone);
        fd.append('province', form.province);
        fd.append('city', form.city);
        fd.append('region', form.region);
        fd.append('category', form.category);
        fd.append('latitude', String(form.latitude));
        fd.append('longitude', String(form.longitude));
        fd.append('tagline', form.tagline);
        fd.append('story', form.story);
        if (photoFile.value) {
            fd.append('storePhoto', photoFile.value);
        } else {
            fd.append('storePhotoUrl', '/images/prod-madu.jpg');
        }
        for (const [k, v] of Object.entries(customAnswers)) {
            fd.append(`customAnswers[${k}]`, String(v || ''));
        }

        const res = await fetch(`/api/public/verification/submit/${currentUmkm.value.id}`, {
            method: 'POST',
            headers: { Accept: 'application/json' },
            body: fd,
        });
        if (!res.ok) throw new Error();
        await loadEcosystem();
        store.currentUser.verificationStatus = 'pending_verification';
        persistState();
        showToast('Formulir verifikasi berhasil dikirim ke PUSGENRI!');
    } catch {
        showToast('Gagal mengirim formulir. Periksa kembali isian Anda.', 'error');
    } finally {
        submitting.value = false;
    }
}

async function refreshStatus() {
    await loadEcosystem();
    const updated = store.umkms.find((u) => u.id === store.currentUser.umkmId);
    if (updated) {
        store.currentUser.verificationStatus = updated.verificationStatus;
        persistState();
        if (updated.verificationStatus === 'verified') {
            showToast('Selamat! Akun usaha Anda sudah diverifikasi PUSGENRI.');
        } else {
            showToast('Masih dalam proses pemeriksaan PUSGENRI.');
        }
    }
}
</script>
