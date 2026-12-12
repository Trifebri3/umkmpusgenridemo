import { ref, computed } from 'vue';
import { store, showToast, persistState } from '../store/ecosystem';

const selectedRegion = ref(store.currentUser.region || 'Jawa');
const inspectUmkm = ref(null);
const formFields = ref([]);

const mentorOptions = ref([
    { email: 'mentor@pusgenri.id', name: 'Dr. Hendra Kusuma' },
    { email: 'sari.mentor@pusgenri.id', name: 'Ibu Sari Wulandari' },
    { email: 'dimas.mentor@pusgenri.id', name: 'Bapak Dimas Prasetyo' },
]);

let mentorsLoaded = false;

export async function loadWilayahMentors(force = false) {
    if (mentorsLoaded && !force) return;
    try {
        const res = await fetch('/api/admin-wilayah/mentors');
        if (!res.ok) return;
        const data = await res.json();
        const dbMentors = data.mentors || [];
        const merged = [...dbMentors];
        for (const fallback of mentorOptions.value) {
            if (!merged.some((m) => m.email === fallback.email)) merged.push(fallback);
        }
        mentorOptions.value = merged;
        const fRes = await fetch('/api/verification/fields');
        if (fRes.ok) formFields.value = (await fRes.json()).fields || [];
        mentorsLoaded = true;
    } catch {
        // Ignore
    }
}

export function useWilayahData() {
    const regionUmkms = computed(() => store.umkms.filter((u) => u.region === selectedRegion.value));
    const provincesInRegion = computed(() => [...new Set(regionUmkms.value.map((u) => u.province))]);
    const verifiedInRegion = computed(() => regionUmkms.value.filter((u) => u.status === 'Terverifikasi').length);
    const attentionCount = computed(() => regionUmkms.value.length - verifiedInRegion.value);
    const fastGrowingCount = computed(() => regionUmkms.value.filter((u) => u.mentorshipProgress >= 80).length);
    const stableGrowingCount = computed(() => regionUmkms.value.filter((u) => u.mentorshipProgress >= 60 && u.mentorshipProgress < 80).length);
    const slowGrowingCount = computed(() => regionUmkms.value.filter((u) => u.mentorshipProgress < 60).length);

    const regionUmkmIds = computed(() => new Set(regionUmkms.value.map((u) => u.id)));
    const regionProducts = computed(() => store.products.filter((p) => regionUmkmIds.value.has(p.umkmId)));
    const regionOrders = computed(() => store.orders.filter((o) => regionUmkmIds.value.has(o.umkmId)));
    const regionGmv = computed(() => regionOrders.value.reduce((s, o) => s + o.total, 0));

    const mentorStats = computed(() =>
        mentorOptions.value.map((m) => {
            const list = regionUmkms.value.filter((u) => u.assignedMentorEmail === m.email);
            const avg = list.length ? Math.round(list.reduce((s, u) => s + u.mentorshipProgress, 0) / list.length) : 0;
            return { ...m, count: list.length, avgProgress: avg };
        })
    );

    async function assignMentor(umkm, mentorEmail) {
        const m = mentorOptions.value.find((x) => x.email === mentorEmail);
        if (!m) return;
        try {
            const res = await fetch(`/api/admin-wilayah/umkms/${umkm.id}/assign-mentor`, {
                method: 'PATCH',
                headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
                body: JSON.stringify({ mentorEmail: m.email, mentorName: m.name }),
            });
            if (!res.ok) throw new Error();
            umkm.assignedMentorEmail = m.email;
            umkm.assignedMentorName = m.name;
            persistState();
            showToast(`${m.name} ditugaskan mendampingi ${umkm.name}.`);
        } catch {
            showToast('Gagal menugaskan mentor.', 'error');
        }
    }

    async function setVerification(umkm, status) {
        try {
            const res = await fetch(`/api/admin-wilayah/umkms/${umkm.id}/verify`, {
                method: 'PATCH',
                headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
                body: JSON.stringify({ status }),
            });
            if (!res.ok) throw new Error();
            umkm.status = status;
            umkm.verificationStatus = status === 'Terverifikasi' ? 'verified' : 'pending_verification';
            persistState();
            showToast(`Status ${umkm.name} diperbarui menjadi "${status}".`);
        } catch {
            showToast('Gagal memperbarui status verifikasi.', 'error');
        }
    }

    function exportRegionalCsv() {
        const rows = [
            ['Nama UMKM', 'Pengelola', 'Kota', 'Provinsi', 'Status', 'Mentor', 'Progres'],
            ...regionUmkms.value.map((u) => [u.name, u.owner, u.city, u.province, u.status, u.assignedMentorName || '-', u.mentorshipProgress + '%']),
        ];
        const csv = rows.map((r) => r.join(',')).join('\n');
        const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = `laporan-wilayah-${selectedRegion.value.toLowerCase()}.csv`;
        a.click();
        URL.revokeObjectURL(url);
        showToast(`Laporan Wilayah ${selectedRegion.value} berhasil diunduh!`);
    }

    function resolveFieldLabel(key) {
        const match = formFields.value.find((f) => f.field_key === key);
        return match ? match.label : key;
    }

    return {
        selectedRegion,
        inspectUmkm,
        mentorOptions,
        formFields,
        resolveFieldLabel,
        regionUmkms,
        provincesInRegion,
        verifiedInRegion,
        attentionCount,
        fastGrowingCount,
        stableGrowingCount,
        slowGrowingCount,
        regionProducts,
        regionOrders,
        regionGmv,
        mentorStats,
        loadWilayahMentors,
        assignMentor,
        setVerification,
        exportRegionalCsv,
    };
}
