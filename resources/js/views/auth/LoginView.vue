<template>
    <div class="min-h-[calc(100vh-4rem)] bg-gradient-to-br from-[#F3F8F3] via-[#F8FAF7] to-[#EBF4FC] py-8 sm:py-12 px-4 sm:px-6">
        <div class="max-w-5xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
            <!-- Left: Real Login Form -->
            <div class="lg:col-span-5 bg-white rounded-3xl border border-[#E6ECE6] shadow-md p-6 sm:p-8 flex flex-col justify-between">
                <div>
                    <div class="mb-5">
                        <div class="font-display font-extrabold text-[#164B32] text-xl leading-none">UMKM</div>
                        <div class="font-display font-semibold text-[#2D7A4A] text-[10px] tracking-[0.2em] uppercase mt-1">PUSGENRI</div>
                        <h1 class="font-display font-bold text-2xl text-[#202820] mt-4">
                            {{ authTab === 'login' ? 'Masuk ke Ekosistem' : 'Daftar Akun UMKM Binaan' }}
                        </h1>
                        <p class="text-sm text-[#69736A] mt-1">
                            {{
                                authTab === 'login'
                                    ? 'Satu akun (SSO) untuk seluruh layanan UMKM, Pembeli, Mentor, Mitra, dan PUSGENRI.'
                                    : 'Daftarkan usaha Anda, lalu lengkapi formulir verifikasi PUSGENRI untuk mengaktifkan toko.'
                            }}
                        </p>

                        <!-- Auth Mode Tabs -->
                        <div class="grid grid-cols-2 gap-2 p-1 rounded-xl bg-[#F2F6F2] mt-4">
                            <button
                                type="button"
                                @click="authTab = 'login'; errorMessage = ''"
                                class="py-2 rounded-lg text-xs font-bold transition-colors cursor-pointer"
                                :class="authTab === 'login' ? 'bg-white text-[#164B32] shadow-xs' : 'text-[#69736A]'"
                            >
                                Masuk Akun
                            </button>
                            <button
                                type="button"
                                @click="authTab = 'register'; errorMessage = ''"
                                class="py-2 rounded-lg text-xs font-bold transition-colors cursor-pointer"
                                :class="authTab === 'register' ? 'bg-white text-[#164B32] shadow-xs' : 'text-[#69736A]'"
                            >
                                Daftar UMKM Baru
                            </button>
                        </div>
                    </div>

                    <div v-if="errorMessage" class="mb-4 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-medium">
                        {{ errorMessage }}
                    </div>

                    <!-- LOGIN FORM -->
                    <form v-if="authTab === 'login'" @submit.prevent="handleLogin" class="space-y-4">
                        <div>
                            <label class="block text-xs font-semibold text-[#202820] mb-1.5">Email Akun</label>
                            <input
                                v-model="email"
                                type="email"
                                required
                                placeholder="contoh: buyer@pusgenri.id"
                                class="w-full px-4 py-3 rounded-xl border border-[#D8E2D8] bg-[#F8FAF7] focus:bg-white focus:outline-none focus:border-[#164B32] text-sm"
                            />
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-[#202820] mb-1.5">Kata Sandi</label>
                            <div class="relative">
                                <input
                                    v-model="password"
                                    :type="showPassword ? 'text' : 'password'"
                                    required
                                    placeholder="Masukkan kata sandi"
                                    class="w-full pl-4 pr-11 py-3 rounded-xl border border-[#D8E2D8] bg-[#F8FAF7] focus:bg-white focus:outline-none focus:border-[#164B32] text-sm"
                                />
                                <button
                                    type="button"
                                    @click="showPassword = !showPassword"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-[#69736A] hover:text-[#202820] cursor-pointer"
                                    aria-label="Lihat kata sandi"
                                >
                                    <EyeOff v-if="showPassword" class="w-4 h-4" />
                                    <Eye v-else class="w-4 h-4" />
                                </button>
                            </div>
                        </div>

                        <button
                            type="submit"
                            :disabled="submitting"
                            class="w-full py-3.5 rounded-xl bg-[#164B32] hover:bg-[#2D7A4A] disabled:opacity-60 text-white font-semibold text-sm shadow-sm transition-colors cursor-pointer"
                        >
                            {{ submitting ? 'Memeriksa Akun...' : 'Masuk Sekarang' }}
                        </button>
                    </form>

                    <!-- REGISTER UMKM FORM -->
                    <form v-else @submit.prevent="handleRegister" class="space-y-3">
                        <div>
                            <label class="block text-xs font-semibold text-[#202820] mb-1">Nama Pengelola</label>
                            <input v-model="reg.name" required type="text" placeholder="Nama lengkap Anda" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] bg-[#F8FAF7] text-sm" />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#202820] mb-1">Nama Usaha / Kelompok</label>
                            <input v-model="reg.businessName" required type="text" placeholder="Contoh: Madu Rimba Jaya" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] bg-[#F8FAF7] text-sm" />
                        </div>
                        <div class="grid grid-cols-2 gap-2.5">
                            <div>
                                <label class="block text-xs font-semibold text-[#202820] mb-1">Email</label>
                                <input v-model="reg.email" required type="email" placeholder="email@usaha.id" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] bg-[#F8FAF7] text-sm" />
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-[#202820] mb-1">No. WhatsApp</label>
                                <input v-model="reg.phone" required type="text" placeholder="0812..." class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] bg-[#F8FAF7] text-sm" />
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-2.5">
                            <div>
                                <label class="block text-xs font-semibold text-[#202820] mb-1">Kata Sandi (min. 8)</label>
                                <input v-model="reg.password" required minlength="8" type="password" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] bg-[#F8FAF7] text-sm" />
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-[#202820] mb-1">Ulangi Sandi</label>
                                <input v-model="reg.password_confirmation" required minlength="8" type="password" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] bg-[#F8FAF7] text-sm" />
                            </div>
                        </div>
                        <button
                            type="submit"
                            :disabled="submitting"
                            class="w-full py-3.5 rounded-xl bg-[#164B32] hover:bg-[#2D7A4A] disabled:opacity-60 text-white font-semibold text-sm shadow-sm cursor-pointer"
                        >
                            {{ submitting ? 'Mendaftarkan Akun...' : 'Daftar & Lanjut ke Verifikasi →' }}
                        </button>
                    </form>
                </div>

                <div class="mt-6 pt-5 border-t border-[#F0F4F0] text-xs text-[#69736A]">
                    Kata sandi seluruh akun demo: <code class="px-1.5 py-0.5 rounded bg-[#E6F0E6] text-[#164B32] font-bold">password123</code>
                </div>
            </div>

            <!-- Right: 6 Multi-Role Quick Demo Login Cards -->
            <div class="lg:col-span-7 bg-white rounded-3xl border border-[#E6ECE6] shadow-md p-6 sm:p-8">
                <div class="flex items-center justify-between gap-2 mb-4">
                    <div>
                        <h2 class="font-display font-bold text-lg text-[#202820]">Pilih Peran Demo (6 Role)</h2>
                        <p class="text-xs text-[#69736A]">Klik salah satu kartu untuk langsung masuk ke portal peran tersebut.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <button
                        v-for="(u, idx) in demoAccounts"
                        :key="u.email"
                        type="button"
                        @click="quickLogin(u)"
                        class="text-left p-4 rounded-2xl border transition-all cursor-pointer hover:shadow-sm"
                        :class="[
                            roleCardColors[idx % roleCardColors.length],
                            store.currentUser.email === u.email ? 'ring-2 ring-[#164B32]' : ''
                        ]"
                    >
                        <div class="flex items-center justify-between gap-2 mb-1.5">
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-white/90 text-[#164B32]">
                                {{ u.roleLabel }}
                            </span>
                            <span class="w-7 h-7 rounded-full bg-[#164B32] text-white text-[11px] font-bold flex items-center justify-center">
                                {{ u.avatar }}
                            </span>
                        </div>
                        <div class="font-display font-bold text-sm text-[#202820]">{{ u.name }}</div>
                        <div class="text-xs text-[#69736A] mt-0.5">{{ u.title }}</div>
                        <div class="text-[11px] text-[#164B32] font-medium mt-2 truncate">{{ u.email }}</div>
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import { Eye, EyeOff } from 'lucide-vue-next';
import { store, loginWithCredentials, registerUmkmAccount, DEMO_USERS, showToast } from '../../store/ecosystem';

const router = useRouter();
const authTab = ref('login');
const email = ref('umkm@pusgenri.id');
const password = ref('password123');
const showPassword = ref(false);
const submitting = ref(false);
const errorMessage = ref('');
const demoAccounts = ref(DEMO_USERS);

const reg = reactive({
    name: '',
    businessName: '',
    email: '',
    phone: '',
    password: '',
    password_confirmation: '',
});

const roleCardColors = [
    'bg-[#EBF4FC] border-[#CBE0F5]',
    'bg-[#EBF7EE] border-[#CBE7D2]',
    'bg-[#FEF5E7] border-[#F9DFB8]',
    'bg-[#F4EEFB] border-[#E0D1F5]',
    'bg-[#FBEAE9] border-[#F5D2D0]',
    'bg-[#E6F7F1] border-[#BFEAD9]',
    'bg-[#FDF6E2] border-[#F3E2B3]',
];

onMounted(async () => {
    try {
        const res = await fetch('/api/auth/demo-accounts');
        if (res.ok) {
            const data = await res.json();
            if (data.users?.length) demoAccounts.value = data.users;
        }
    } catch {
        // Use fallback DEMO_USERS
    }
});

function navigateByRole(user) {
    if (user.role === 'public') {
        router.push(user.verificationStatus === 'verified' ? '/dasbor-umkm' : '/umkm/verifikasi');
    } else if (user.role === 'admin_wilayah') router.push('/admin-wilayah');
    else if (user.role === 'superadmin') router.push('/command-center');
    else if (user.role === 'mentor') router.push('/mentorship');
    else if (user.role === 'mitra') router.push('/mitra');
    else router.push('/');
}

async function handleRegister() {
    errorMessage.value = '';
    submitting.value = true;
    try {
        const user = await registerUmkmAccount({ ...reg });
        showToast('Akun terdaftar! Silakan lengkapi formulir verifikasi PUSGENRI.');
        navigateByRole(user);
    } catch (err) {
        errorMessage.value = err.message || 'Pendaftaran gagal.';
    } finally {
        submitting.value = false;
    }
}

async function handleLogin() {
    errorMessage.value = '';
    submitting.value = true;
    try {
        const user = await loginWithCredentials(email.value, password.value);
        showToast(`Selamat datang, ${user.name} (${user.roleLabel})`);
        navigateByRole(user);
    } catch (err) {
        errorMessage.value = err.message || 'Email atau kata sandi salah.';
    } finally {
        submitting.value = false;
    }
}

async function quickLogin(u) {
    email.value = u.email;
    password.value = 'password123';
    await handleLogin();
}
</script>
