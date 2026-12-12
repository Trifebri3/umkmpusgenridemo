import { ref, computed } from 'vue';
import { store, showToast, updateProgressApi } from '../store/ecosystem';

const mentoringLogs = ref([
    {
        id: 'log-1',
        umkmId: 'kopi-lestari',
        umkmName: 'Kopi Lestari',
        stage: 'Pengemasan & Foto Produk',
        note: 'Sudah dilakukan review kemasan standing pouch 250g dan foto produk pakai cahaya alami.',
        date: '10 Des 2026',
        mentorName: 'Dr. Hendra Kusuma',
    },
    {
        id: 'log-2',
        umkmId: 'madu-rimba',
        umkmName: 'Madu Hutan Sejahtera',
        stage: 'Legalitas PIRT & Halal',
        note: 'Berkas NIB sudah terbit, lanjut pendampingan izin edar PIRT di dinas terkait.',
        date: '08 Des 2026',
        mentorName: 'Dr. Hendra Kusuma',
    },
]);

export function useMentorData() {
    const myAssignedUmkms = computed(() => {
        const email = store.currentUser.email || 'mentor@pusgenri.id';
        const assigned = store.umkms.filter((u) => !u.assignedMentorEmail || u.assignedMentorEmail === email);
        return assigned.length > 0 ? assigned : store.umkms;
    });

    const assignedProvinces = computed(() => [...new Set(myAssignedUmkms.value.map((u) => u.province))]);

    const avgProgress = computed(() => {
        if (!myAssignedUmkms.value.length) return 0;
        const sum = myAssignedUmkms.value.reduce((s, u) => s + u.mentorshipProgress, 0);
        return Math.round(sum / myAssignedUmkms.value.length);
    });

    async function advanceProgress(umkm) {
        const nextProgress = Math.min(100, umkm.mentorshipProgress + 5);
        try {
            await updateProgressApi(umkm.id, nextProgress);
            showToast(`Progres pembinaan ${umkm.name} diperbarui menjadi ${nextProgress}%.`);
        } catch {
            showToast('Gagal memperbarui progres.', 'error');
        }
    }

    function addMentoringLog({ umkmId, stage, note }) {
        const umkm = store.umkms.find((u) => u.id === umkmId);
        mentoringLogs.value.unshift({
            id: 'log-' + Date.now(),
            umkmId,
            umkmName: umkm?.name || umkmId,
            stage,
            note,
            date: new Date().toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' }),
            mentorName: store.currentUser.name,
        });
        showToast('Catatan pendampingan berhasil direkam ke riwayat!');
    }

    return {
        myAssignedUmkms,
        assignedProvinces,
        avgProgress,
        mentoringLogs,
        advanceProgress,
        addMentoringLog,
    };
}
