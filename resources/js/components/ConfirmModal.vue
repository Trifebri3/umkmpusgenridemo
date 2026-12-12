<template>
    <Teleport to="body">
        <div v-if="store.confirmDialog" class="fixed inset-0 z-[60] flex items-center justify-center p-4">
            <div class="fixed inset-0 bg-black/50" @click="store.confirmDialog = null"></div>

            <div class="relative z-10 w-full max-w-md bg-white rounded-3xl shadow-2xl p-6 border border-[#E6ECE6]">
                <div class="flex items-start gap-3.5">
                    <div
                        class="w-11 h-11 rounded-full flex items-center justify-center shrink-0"
                        :class="store.confirmDialog.danger ? 'bg-rose-100 text-rose-700' : 'bg-[#E6F0E6] text-[#164B32]'"
                    >
                        <AlertTriangle class="w-6 h-6" />
                    </div>
                    <div>
                        <h3 class="font-display font-bold text-lg text-[#202820]">
                            {{ store.confirmDialog.title }}
                        </h3>
                        <p class="text-sm text-[#69736A] mt-1.5 leading-relaxed">
                            {{ store.confirmDialog.message }}
                        </p>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 mt-6">
                    <button
                        type="button"
                        @click="store.confirmDialog = null"
                        class="px-5 py-2.5 rounded-xl border border-[#D8E2D8] font-semibold text-sm text-[#202820] hover:bg-[#F8FAF7] cursor-pointer"
                    >
                        {{ store.confirmDialog.cancelText || 'Kembali' }}
                    </button>
                    <button
                        type="button"
                        @click="confirmAction"
                        class="px-5 py-2.5 rounded-xl font-semibold text-sm text-white shadow-sm cursor-pointer"
                        :class="store.confirmDialog.danger ? 'bg-rose-600 hover:bg-rose-700' : 'bg-[#164B32] hover:bg-[#2D7A4A]'"
                    >
                        {{ store.confirmDialog.confirmText || 'Ya, Lanjutkan' }}
                    </button>
                </div>
            </div>
        </div>
    </Teleport>
</template>

<script setup>
import { AlertTriangle } from 'lucide-vue-next';
import { store } from '../store/ecosystem';

function confirmAction() {
    const fn = store.confirmDialog?.onConfirm;
    store.confirmDialog = null;
    if (typeof fn === 'function') fn();
}
</script>
