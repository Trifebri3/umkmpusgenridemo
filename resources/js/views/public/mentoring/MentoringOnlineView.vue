<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">
        <div>
            <span class="px-3 py-1 rounded-full bg-[#E6F0E6] text-[#164B32] text-xs font-bold">Mentorship & Development Center</span>
            <h1 class="font-display font-bold text-2xl text-[#202820] mt-2">Mentoring Online</h1>
            <p class="text-sm text-[#69736A]">Masuk ke ruang konsultasi video tatap muka dengan mentor Anda.</p>
        </div>

        <div class="bg-white rounded-2xl border border-[#E6ECE6] p-6 space-y-3">
            <div v-for="c in myConsultations" :key="c.id" class="p-4 rounded-2xl bg-[#F8FAF7] border border-[#E6ECE6] flex flex-wrap items-center justify-between gap-4">
                <div>
                    <div class="font-bold text-sm text-[#202820]">{{ c.topic }}</div>
                    <div class="text-xs text-[#69736A] mt-0.5">{{ c.date }} • {{ c.mentorName }}</div>
                </div>
                <button type="button" @click="showToast('Membuka ruang video mentoring online...')" class="px-5 py-2.5 rounded-xl bg-[#164B32] text-white text-xs font-semibold cursor-pointer">
                    Gabung Sesi Video →
                </button>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import { store, showToast } from '../../../store/ecosystem';

const myConsultations = computed(() => store.consultations.filter((c) => c.umkmId === store.currentUser.umkmId));
</script>
