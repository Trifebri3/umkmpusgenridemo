<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">
        <SuperShellHeader title="Dynamic Form Builder (Verifikasi)" />

        <div class="bg-white rounded-3xl border border-[#E6ECE6] p-6 space-y-5">
            <div>
                <h2 class="font-display font-bold text-xl text-[#202820]">Kustomisasi Formulir Verifikasi UMKM (Ala Google Form)</h2>
                <p class="text-sm text-[#69736A] mt-0.5">Pertanyaan di bawah ini wajib diisi oleh setiap UMKM baru sebelum akunnya dapat diaktifkan.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <div class="lg:col-span-7 space-y-2.5">
                    <div v-for="(f, idx) in formFields" :key="f.id" class="p-4 rounded-2xl bg-[#F8FAF7] border border-[#E6ECE6] flex items-center justify-between gap-3">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-bold text-[#164B32]">#{{ idx + 1 }}</span>
                                <span class="font-semibold text-sm text-[#202820]">{{ f.label }}</span>
                                <span v-if="f.required" class="px-2 py-0.5 rounded-full bg-rose-100 text-rose-800 text-[10px] font-bold">Wajib</span>
                            </div>
                            <p class="text-xs text-[#69736A] mt-0.5">Tipe: {{ f.type }}</p>
                        </div>
                        <button type="button" @click="removeField(f.id)" class="px-3 py-1.5 rounded-xl bg-white border border-rose-200 text-rose-700 text-xs font-semibold cursor-pointer">
                            Hapus
                        </button>
                    </div>
                </div>

                <form @submit.prevent="addField" class="lg:col-span-5 bg-[#F8FAF7] rounded-2xl border border-[#E6ECE6] p-5 space-y-3 h-fit">
                    <h3 class="font-display font-bold text-base text-[#164B32]">Tambah Pertanyaan Baru</h3>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Label Pertanyaan</label>
                        <input v-model="newField.label" required type="text" placeholder="Contoh: Nomor NIB / Izin Usaha" class="w-full px-3.5 py-2.5 rounded-xl border border-[#D8E2D8] bg-white text-xs" />
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold mb-1">Tipe Input</label>
                            <select v-model="newField.type" class="w-full px-3 py-2.5 rounded-xl border border-[#D8E2D8] bg-white text-xs">
                                <option value="text">Teks Singkat</option>
                                <option value="textarea">Paragraf</option>
                                <option value="select">Pilihan (Ya/Tidak)</option>
                            </select>
                        </div>
                        <div class="flex items-end pb-2">
                            <label class="flex items-center gap-2 text-xs font-semibold cursor-pointer">
                                <input v-model="newField.required" type="checkbox" class="rounded" />
                                Wajib Diisi
                            </label>
                        </div>
                    </div>
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-[#164B32] text-white text-xs font-semibold cursor-pointer">
                        + Tambahkan ke Formulir
                    </button>
                </form>
            </div>
        </div>
    </div>
</template>

<script setup>
import { reactive, onMounted } from 'vue';
import { showToast } from '../../store/ecosystem';
import { useSuperAdminData } from '../../composables/useSuperAdminData';
import SuperShellHeader from '../../components/superadmin/SuperShellHeader.vue';

const { formFields, loadSuperAdminData } = useSuperAdminData();
const newField = reactive({ label: '', type: 'text', required: true });

async function addField() {
    try {
        const res = await fetch('/api/verification/fields', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
            body: JSON.stringify({
                label: newField.label,
                type: newField.type,
                required: newField.required,
                options: newField.type === 'select' ? ['Ya', 'Tidak'] : null,
            }),
        });
        if (!res.ok) throw new Error();
        const data = await res.json();
        formFields.value.push(data.field);
        newField.label = '';
        showToast('Pertanyaan baru ditambahkan ke formulir verifikasi.');
    } catch {
        showToast('Gagal menambah pertanyaan.', 'error');
    }
}

async function removeField(id) {
    try {
        await fetch(`/api/verification/fields/${id}`, { method: 'DELETE' });
        formFields.value = formFields.value.filter((f) => f.id !== id);
        showToast('Pertanyaan dihapus dari formulir.');
    } catch {
        showToast('Gagal menghapus pertanyaan.', 'error');
    }
}

onMounted(() => {
    loadSuperAdminData();
});
</script>
