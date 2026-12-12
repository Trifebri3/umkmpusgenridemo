<template>
    <Teleport to="body">
        <div v-if="store.loginModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="fixed inset-0 bg-black/50 backdrop-blur-[1px]" @click="store.loginModalOpen = false"></div>

            <div class="relative z-10 w-full max-w-xl bg-white rounded-3xl shadow-2xl overflow-hidden border border-[#E6ECE6]">
                <div class="px-6 py-5 bg-[#164B32] text-white flex items-center justify-between">
                    <div>
                        <span class="text-xs uppercase tracking-wider text-[#E6F0E6]/80 font-semibold">Single Sign-On (SSO) Demo</span>
                        <h2 class="font-display font-bold text-xl mt-0.5">Masuk ke Ekosistem PUSGENRI</h2>
                    </div>
                    <button
                        type="button"
                        @click="store.loginModalOpen = false"
                        class="w-9 h-9 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center"
                    >
                        <X class="w-5 h-5" />
                    </button>
                </div>

                <div class="p-6 space-y-3 max-h-[75vh] overflow-y-auto">
                    <p class="text-sm text-[#69736A] mb-3">
                        Pilih salah satu akun demo di bawah ini untuk mencoba pengalaman tiap pengguna secara langsung tanpa perlu login ulang antarportal:
                    </p>

                    <button
                        v-for="user in DEMO_USERS"
                        :key="user.id"
                        type="button"
                        @click="handleSelect(user.id)"
                        class="w-full text-left p-4 rounded-2xl border transition-all flex items-start gap-4 cursor-pointer"
                        :class="
                            store.currentUser.id === user.id
                                ? 'border-[#164B32] bg-[#E6F0E6]/60 ring-2 ring-[#164B32]/20'
                                : 'border-[#E6ECE6] hover:border-[#2D7A4A]/50 hover:bg-[#F8FAF7]'
                        "
                    >
                        <div class="w-11 h-11 rounded-full bg-[#164B32] text-white font-display font-bold flex items-center justify-center shrink-0">
                            {{ user.avatar }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between gap-2 flex-wrap">
                                <span class="font-display font-bold text-[#202820]">{{ user.name }}</span>
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#E6F0E6] text-[#164B32]">
                                    {{ user.roleLabel }}
                                </span>
                            </div>
                            <p class="text-xs font-medium text-[#2D7A4A] mt-0.5">{{ user.title }}</p>
                            <p class="text-xs text-[#69736A] mt-1">{{ user.description }}</p>
                        </div>
                    </button>
                </div>
            </div>
        </div>
    </Teleport>
</template>

<script setup>
import { useRouter } from 'vue-router';
import { X } from 'lucide-vue-next';
import { store, DEMO_USERS, switchUser } from '../store/ecosystem';

const router = useRouter();

function handleSelect(userId) {
    const user = switchUser(userId);
    if (!user) return;
    if (user.defaultPortal === 'umkm-dashboard') router.push('/dasbor-umkm');
    else if (user.defaultPortal === 'admin-wilayah') router.push('/admin-wilayah');
    else if (user.defaultPortal === 'superadmin') router.push('/command-center');
    else if (user.defaultPortal === 'mentor') router.push('/mentorship');
    else if (user.defaultPortal === 'mitra') router.push('/mitra');
    else router.push('/');
}
</script>
