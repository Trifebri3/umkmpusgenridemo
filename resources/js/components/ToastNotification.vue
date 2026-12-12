<template>
    <Teleport to="body">
        <Transition
            enter-active-class="transition duration-200 ease-out"
            enter-from-class="translate-y-4 opacity-0"
            enter-to-class="translate-y-0 opacity-100"
            leave-active-class="transition duration-150 ease-in"
            leave-from-class="translate-y-0 opacity-100"
            leave-to-class="translate-y-4 opacity-0"
        >
            <div
                v-if="store.toast"
                class="fixed bottom-5 right-5 z-[70] max-w-sm px-4 py-3.5 rounded-2xl shadow-lg border flex items-center gap-3"
                :class="
                    store.toast.type === 'error'
                        ? 'bg-rose-50 border-rose-200 text-rose-900'
                        : 'bg-[#164B32] border-[#2D7A4A] text-white'
                "
            >
                <CheckCircle2 v-if="store.toast.type !== 'error'" class="w-5 h-5 text-emerald-300 shrink-0" />
                <AlertCircle v-else class="w-5 h-5 text-rose-600 shrink-0" />
                <span class="text-sm font-medium">{{ store.toast.message }}</span>
            </div>
        </Transition>
    </Teleport>
</template>

<script setup>
import { CheckCircle2, AlertCircle } from 'lucide-vue-next';
import { store } from '../store/ecosystem';
</script>
