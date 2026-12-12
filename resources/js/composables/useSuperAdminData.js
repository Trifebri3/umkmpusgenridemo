import { ref, computed } from 'vue';
import { store, DEMO_USERS, showToast, loadEcosystem } from '../store/ecosystem';

const periodFilter = ref('Bulanan');
const selectedUmkm = ref(null);
const formFields = ref([]);
const fieldLabels = ref({});
const systemUsers = ref(DEMO_USERS);

let loaded = false;

export async function loadSuperAdminData(force = false) {
    if (loaded && !force) return;
    try {
        const [fRes, uRes] = await Promise.all([
            fetch('/api/verification/fields'),
            fetch('/api/superadmin/users'),
        ]);
        if (fRes.ok) formFields.value = (await fRes.json()).fields || [];
        if (uRes.ok) {
            const uData = await uRes.json();
            if (uData.users?.length) systemUsers.value = uData.users;
            if (uData.fieldLabels) fieldLabels.value = uData.fieldLabels;
        }
        loaded = true;
    } catch {
        // Ignore
    }
}

export function useSuperAdminData() {
    const provinceCount = computed(() => new Set(store.umkms.map((u) => u.province)).size);
    const verifiedCount = computed(() => store.umkms.filter((u) => u.status === 'Terverifikasi').length);
    const pendingCount = computed(() => store.umkms.length - verifiedCount.value);
    const lowStockCount = computed(() => store.products.filter((p) => p.stock <= 5).length);
    const nationalGmv = computed(() => store.orders.reduce((s, o) => s + o.total, 0));

    const attentionList = computed(() => {
        const list = [];
        for (const u of store.umkms) {
            const low = store.products.find((p) => p.umkmId === u.id && p.stock <= 5);
            if (u.status !== 'Terverifikasi') list.push({ umkm: u, reason: u.status });
            else if (low) list.push({ umkm: u, reason: `Stok ${low.name} tersisa ${low.stock} unit` });
        }
        return list;
    });

    function resolveFieldLabel(key) {
        if (fieldLabels.value[key]) return fieldLabels.value[key];
        const match = formFields.value.find((f) => f.field_key === key);
        return match ? match.label : key;
    }

    async function verifyUmkm(umkm) {
        try {
            const res = await fetch(`/api/admin-wilayah/umkms/${umkm.id}/verify`, {
                method: 'PATCH',
                headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
                body: JSON.stringify({ status: 'Terverifikasi' }),
            });
            if (!res.ok) throw new Error();
            await loadEcosystem();
            selectedUmkm.value = store.umkms.find((u) => u.id === umkm.id) || null;
            showToast(`${umkm.name} berhasil diverifikasi! Akun UMKM kini aktif.`);
        } catch {
            showToast('Gagal memverifikasi UMKM.', 'error');
        }
    }

    function exportNationalCsv() {
        const rows = [
            ['Nama UMKM', 'Pengelola', 'Kabupaten/Kota', 'Provinsi', 'Wilayah', 'Mentor', 'Progres', 'Status'],
            ...store.umkms.map((u) => [u.name, u.owner, u.city, u.province, u.region, u.assignedMentorName || '-', u.mentorshipProgress + '%', u.status]),
        ];
        const csv = rows.map((r) => r.join(',')).join('\n');
        const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'laporan-nasional-umkm-pusgenri.csv';
        a.click();
        URL.revokeObjectURL(url);
        showToast('Laporan Nasional UMKM (CSV) berhasil diunduh!');
    }

    return {
        periodFilter,
        selectedUmkm,
        formFields,
        fieldLabels,
        systemUsers,
        provinceCount,
        verifiedCount,
        pendingCount,
        lowStockCount,
        nationalGmv,
        attentionList,
        loadSuperAdminData,
        resolveFieldLabel,
        verifyUmkm,
        exportNationalCsv,
    };
}
