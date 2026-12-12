<template>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-6 space-y-5">
        <!-- Header & National Stats -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 text-xs font-semibold text-[#2D7A4A]">
                    <MapPin class="w-4 h-4" />
                    <span>PUSGENRI Interactive UMKM Mapping System</span>
                </div>
                <h1 class="font-display font-bold text-2xl sm:text-3xl text-[#202820] mt-1">
                    Peta Persebaran UMKM Binaan PUSGENRI
                </h1>
                <p class="text-sm text-[#69736A] mt-0.5">
                    Eksplorasi berjenjang: Peta Nasional (Heatmap) → Provinsi → Kabupaten/Kota → Titik Lokasi Aktual Toko.
                </p>
            </div>

            <!-- 4 National Stats -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                <div class="bg-[#EBF7EE] border border-[#CBE7D2] rounded-2xl px-4 py-2.5">
                    <div class="text-[11px] font-semibold text-[#164B32]">Total UMKM</div>
                    <div class="font-display font-extrabold text-xl text-[#164B32]">{{ filteredUmkms.length }}</div>
                </div>
                <div class="bg-[#EBF4FC] border border-[#CBE0F5] rounded-2xl px-4 py-2.5">
                    <div class="text-[11px] font-semibold text-sky-900">Provinsi</div>
                    <div class="font-display font-extrabold text-xl text-sky-950">{{ provinceCount }}</div>
                </div>
                <div class="bg-[#FEF5E7] border border-[#F9DFB8] rounded-2xl px-4 py-2.5">
                    <div class="text-[11px] font-semibold text-amber-900">Kabupaten/Kota</div>
                    <div class="font-display font-extrabold text-xl text-amber-950">{{ cityCount }}</div>
                </div>
                <div class="bg-[#F4EEFB] border border-[#E0D1F5] rounded-2xl px-4 py-2.5">
                    <div class="text-[11px] font-semibold text-purple-900">Kategori</div>
                    <div class="font-display font-extrabold text-xl text-purple-950">{{ categoryCount }}</div>
                </div>
            </div>
        </div>

        <!-- Filter Panel -->
        <div class="bg-white rounded-2xl border border-[#E6ECE6] p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <input
                v-model="filters.keyword"
                type="text"
                placeholder="Cari nama usaha, kabupaten..."
                class="px-3.5 py-2 rounded-xl border border-[#D8E2D8] bg-[#F8FAF7] text-sm focus:outline-none focus:border-[#164B32]"
            />

            <select v-model="filters.category" class="px-3.5 py-2 rounded-xl border border-[#D8E2D8] bg-[#F8FAF7] text-sm">
                <option value="semua">Semua Kategori Produk</option>
                <option v-for="cat in CATEGORIES.filter(c => c.id !== 'semua')" :key="cat.id" :value="cat.id">
                    {{ cat.name }}
                </option>
            </select>

            <select v-model="filters.businessType" class="px-3.5 py-2 rounded-xl border border-[#D8E2D8] bg-[#F8FAF7] text-sm">
                <option value="semua">Semua Jenis Usaha</option>
                <option value="Produksi">Produksi</option>
                <option value="Perdagangan">Perdagangan</option>
                <option value="Jasa">Jasa</option>
            </select>

            <select v-model="filters.status" class="px-3.5 py-2 rounded-xl border border-[#D8E2D8] bg-[#F8FAF7] text-sm">
                <option value="semua">Semua Status Binaan</option>
                <option value="Terverifikasi">Terverifikasi</option>
                <option value="Perlu Pendampingan">Perlu Pendampingan</option>
            </select>

            <button
                type="button"
                @click="resetAll"
                class="px-4 py-2 rounded-xl border border-[#D8E2D8] hover:bg-[#E6F0E6] text-xs font-bold text-[#164B32] cursor-pointer"
            >
                Reset Filter & Peta
            </button>
        </div>

        <!-- Breadcrumb & Level Indicator + Heatmap Toggle + Legend -->
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2 text-xs font-semibold">
                <button
                    type="button"
                    @click="goToNational"
                    class="px-3 py-1.5 rounded-xl cursor-pointer transition-colors"
                    :class="!activeProvince ? 'bg-[#164B32] text-white' : 'bg-white border border-[#D8E2D8] text-[#164B32] hover:bg-[#E6F0E6]'"
                >
                    Level 1: Peta Nasional
                </button>
                <template v-if="activeProvince">
                    <span class="text-[#69736A]">→</span>
                    <button
                        type="button"
                        @click="goToProvince(activeProvince)"
                        class="px-3 py-1.5 rounded-xl cursor-pointer transition-colors"
                        :class="activeProvince && !activeCity ? 'bg-[#164B32] text-white' : 'bg-white border border-[#D8E2D8] text-[#164B32] hover:bg-[#E6F0E6]'"
                    >
                        Level 2: {{ activeProvince }}
                    </button>
                </template>
                <template v-if="activeCity">
                    <span class="text-[#69736A]">→</span>
                    <span class="px-3 py-1.5 rounded-xl bg-[#164B32] text-white">
                        Level 3: Kab/Kota {{ activeCity }}
                    </span>
                </template>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <!-- Clickable Heatmap Mode Toggle -->
                <div class="inline-flex rounded-xl bg-white border border-[#E6ECE6] p-1 text-xs font-semibold">
                    <button
                        type="button"
                        @click="setHeatmapMode('choropleth')"
                        class="px-3 py-1 rounded-lg cursor-pointer transition-colors"
                        :class="heatmapMode === 'choropleth' ? 'bg-[#164B32] text-white' : 'text-[#69736A] hover:text-[#202820]'"
                    >
                        Heatmap Wilayah
                    </button>
                    <button
                        type="button"
                        @click="setHeatmapMode('density')"
                        class="px-3 py-1 rounded-lg cursor-pointer transition-colors"
                        :class="heatmapMode === 'density' ? 'bg-[#164B32] text-white' : 'text-[#69736A] hover:text-[#202820]'"
                    >
                        Heatmap Titik
                    </button>
                </div>

                <div class="bg-white px-3.5 py-1.5 rounded-xl border border-[#E6ECE6] flex items-center gap-3 text-[11px]">
                    <span class="font-bold text-[#202820]">Kepadatan:</span>
                    <span class="inline-flex items-center gap-1"><i class="w-2.5 h-2.5 rounded-sm bg-[#7E9674] inline-block"></i> 0</span>
                    <span class="inline-flex items-center gap-1"><i class="w-2.5 h-2.5 rounded-sm bg-[#2D7A4A] inline-block"></i> 1-5</span>
                    <span class="inline-flex items-center gap-1"><i class="w-2.5 h-2.5 rounded-sm bg-[#D97706] inline-block"></i> 6-12</span>
                    <span class="inline-flex items-center gap-1"><i class="w-2.5 h-2.5 rounded-sm bg-[#B91C1C] inline-block"></i> 13+ Padat</span>
                </div>
            </div>
        </div>

        <!-- Clickable Province Quick Selector Bar -->
        <div class="flex flex-wrap items-center gap-2">
            <span class="text-xs font-semibold text-[#69736A]">Pilih Provinsi:</span>
            <button
                v-for="p in activeProvinceSummaries"
                :key="p.name"
                type="button"
                @click="goToProvince(p.name)"
                class="px-3 py-1.5 rounded-xl text-xs font-semibold border transition-colors cursor-pointer"
                :class="
                    activeProvince === p.name
                        ? 'bg-[#164B32] text-white border-[#164B32]'
                        : 'bg-white text-[#202820] border-[#E6ECE6] hover:border-[#164B32]'
                "
            >
                {{ p.name }} ({{ p.count }})
            </button>
        </div>

        <!-- MAIN INTERACTIVE MAPLIBRE CANVAS + FLOATING PANELS -->
        <div class="relative rounded-3xl overflow-hidden border border-[#DCE8DC] shadow-lg bg-[#0F2A1D]">
            <div ref="mapContainer" class="w-full h-[540px] sm:h-[600px]"></div>

            <!-- Hover Tooltip (Level 1) -->
            <div
                v-if="hoveredFeature"
                class="absolute top-4 left-1/2 -translate-x-1/2 z-20 bg-white/95 backdrop-blur-sm px-4 py-2.5 rounded-2xl shadow-xl border border-[#E6ECE6] text-center pointer-events-none"
            >
                <div class="font-display font-bold text-sm text-[#202820]">{{ hoveredFeature.name }}</div>
                <div class="text-xs font-semibold text-[#2D7A4A]">
                    Total: {{ hoveredFeature.count }} UMKM Binaan
                </div>
                <div class="text-[11px] text-[#69736A]">Klik provinsi untuk lihat kabupaten/kota →</div>
            </div>

            <!-- Back to National Button (Top-Right) -->
            <button
                v-if="activeProvince"
                type="button"
                @click="goToNational"
                class="absolute top-4 right-4 z-20 px-4 py-2 rounded-xl bg-white hover:bg-[#E6F0E6] text-[#164B32] font-bold text-xs shadow-lg border border-[#D8E2D8] cursor-pointer"
            >
                ← Peta Nasional
            </button>

            <!-- Floating Left Panel: Region List (Level 2 & 3) -->
            <div
                v-if="activeProvince"
                class="absolute bottom-4 left-4 z-20 w-72 max-h-[340px] bg-[#16221C]/92 backdrop-blur-md text-white rounded-2xl border border-white/15 shadow-2xl overflow-hidden flex flex-col"
            >
                <div class="p-3.5 border-b border-white/10">
                    <div class="text-[10px] uppercase tracking-wider text-emerald-300 font-bold">
                        {{ activeCity ? `Kab/Kota ${activeCity}` : `Provinsi ${activeProvince}` }}
                    </div>
                    <div class="font-display font-bold text-sm mt-0.5">
                        {{ activeCity ? `${cityUmkms.length} Titik Toko Aktual` : `${citiesInActiveProvince.length} Kabupaten/Kota Aktif` }}
                    </div>
                </div>

                <!-- Level 2: Kabupaten List -->
                <div v-if="!activeCity" class="p-2.5 space-y-1.5 overflow-y-auto">
                    <button
                        v-for="c in citiesInActiveProvince"
                        :key="c.name"
                        type="button"
                        @click="goToCity(c.name)"
                        class="w-full px-3 py-2 rounded-xl bg-white/5 hover:bg-white/15 flex items-center justify-between text-xs cursor-pointer transition-colors"
                    >
                        <span class="font-medium">{{ c.name }}</span>
                        <span
                            class="px-2 py-0.5 rounded-full font-bold text-[11px]"
                            :class="c.count >= 3 ? 'bg-rose-500 text-white' : c.count === 2 ? 'bg-amber-500 text-white' : 'bg-emerald-600 text-white'"
                        >
                            {{ c.count }}
                        </span>
                    </button>
                </div>

                <!-- Level 3: Store Points in Selected Kabupaten -->
                <div v-else class="p-2.5 space-y-1.5 overflow-y-auto">
                    <button
                        type="button"
                        @click="goToProvince(activeProvince)"
                        class="w-full px-3 py-1.5 rounded-lg bg-white/10 hover:bg-white/20 text-[11px] font-semibold text-emerald-200 text-left mb-1 cursor-pointer"
                    >
                        ← Semua Kabupaten di {{ activeProvince }}
                    </button>
                    <button
                        v-for="u in cityUmkms"
                        :key="u.id"
                        type="button"
                        @click="focusStore(u)"
                        class="w-full p-2.5 rounded-xl text-left flex items-center gap-2.5 transition-colors cursor-pointer"
                        :class="selectedStore?.id === u.id ? 'bg-[#2D7A4A]' : 'bg-white/5 hover:bg-white/15'"
                    >
                        <img :src="u.storePhoto || u.bannerImage" :alt="u.name" class="w-9 h-9 rounded-lg object-cover shrink-0" />
                        <div class="min-w-0">
                            <div class="font-bold text-xs truncate">{{ u.name }}</div>
                            <div class="text-[10px] text-white/75 truncate">{{ u.storeAddress }}</div>
                        </div>
                    </button>
                </div>
            </div>

            <!-- Floating Right Panel: LEVEL 04 STORE DETAIL CARD -->
            <div
                v-if="selectedStore"
                class="absolute bottom-4 right-4 z-20 w-80 bg-white rounded-2xl shadow-2xl border border-[#E6ECE6] overflow-hidden"
            >
                <div class="relative h-36 bg-[#F4F7F4]">
                    <img :src="selectedStore.storePhoto || selectedStore.bannerImage" :alt="selectedStore.name" class="w-full h-full object-cover" />
                    <button
                        type="button"
                        @click="selectedStore = null"
                        class="absolute top-2.5 right-2.5 w-7 h-7 rounded-full bg-black/55 text-white flex items-center justify-center hover:bg-black/75 cursor-pointer"
                    >
                        <X class="w-4 h-4" />
                    </button>
                    <span class="absolute bottom-2.5 left-2.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-[#164B32] text-white">
                        {{ selectedStore.status }}
                    </span>
                </div>

                <div class="p-4 space-y-2.5">
                    <div>
                        <div class="text-[11px] font-semibold text-[#2D7A4A]">
                            {{ selectedStore.businessType }} • {{ selectedStore.city }}, {{ selectedStore.province }}
                        </div>
                        <h3 class="font-display font-bold text-lg text-[#202820]">{{ selectedStore.name }}</h3>
                        <p class="text-xs text-[#69736A] mt-0.5 line-clamp-2">{{ selectedStore.tagline }}</p>
                    </div>

                    <div class="p-2.5 rounded-xl bg-[#F8FAF7] border border-[#E6ECE6] text-[11px] text-[#202820] space-y-1">
                        <div><strong>Alamat:</strong> {{ selectedStore.storeAddress }}</div>
                        <div class="text-[#2D7A4A]"><strong>GPS:</strong> {{ selectedStore.latitude }}, {{ selectedStore.longitude }}</div>
                    </div>

                    <router-link
                        :to="`/toko/${selectedStore.id}`"
                        class="block w-full py-2.5 rounded-xl bg-[#164B32] hover:bg-[#2D7A4A] text-white text-center text-xs font-semibold transition-colors"
                    >
                        Lihat Profil & Kunjungi Toko →
                    </router-link>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted, onBeforeUnmount, watch } from 'vue';
import { useRoute } from 'vue-router';
import * as maplibregl from 'maplibre-gl';
import 'maplibre-gl/dist/maplibre-gl.css';
import { MapPin, X } from 'lucide-vue-next';
import { store, CATEGORIES } from '../../store/ecosystem';

const route = useRoute();
const mapContainer = ref(null);
const hoveredFeature = ref(null);
const activeProvince = ref(null);
const activeCity = ref(null);
const selectedStore = ref(null);
const heatmapMode = ref('choropleth');

const filters = reactive({
    keyword: '',
    category: 'semua',
    businessType: 'semua',
    status: 'semua',
});

let map = null;
let geojsonCache = null;
let regenciesCache = null;
let activeMarkers = [];

function normalizeProvince(name) {
    if (!name) return '';
    const upper = String(name).toUpperCase().trim();
    if (upper.includes('YOGYAKARTA')) return 'DAERAH ISTIMEWA YOGYAKARTA';
    if (upper.includes('ACEH')) return 'DI. ACEH';
    if (upper.includes('BANTEN')) return 'PROBANTEN';
    if (upper.includes('JAKARTA')) return 'DKI JAKARTA';
    if (upper.includes('NUSA TENGGARA BARAT') || upper.includes('NUSATENGGARA BARAT')) return 'NUSATENGGARA BARAT';
    if (upper === 'PAPUA') return 'IRIAN JAYA TIMUR';
    return upper;
}

function prettyProvinceName(raw) {
    const u = normalizeProvince(raw);
    if (u === 'DAERAH ISTIMEWA YOGYAKARTA') return 'DI Yogyakarta';
    return u
        .toLowerCase()
        .split(' ')
        .map((w) => w.charAt(0).toUpperCase() + w.slice(1))
        .join(' ');
}

const filteredUmkms = computed(() => {
    return store.umkms.filter((u) => {
        if (filters.category !== 'semua' && u.category !== filters.category) return false;
        if (filters.businessType !== 'semua' && (u.businessType || 'Produksi') !== filters.businessType) return false;
        if (filters.status !== 'semua' && u.status !== filters.status) return false;
        if (filters.keyword.trim()) {
            const q = filters.keyword.toLowerCase();
            if (
                !u.name.toLowerCase().includes(q) &&
                !u.city.toLowerCase().includes(q) &&
                !u.province.toLowerCase().includes(q)
            ) {
                return false;
            }
        }
        return true;
    });
});

const provinceCount = computed(() => new Set(filteredUmkms.value.map((u) => u.province)).size);
const cityCount = computed(() => new Set(filteredUmkms.value.map((u) => u.city)).size);
const categoryCount = computed(() => new Set(filteredUmkms.value.map((u) => u.category)).size);

const activeProvinceSummaries = computed(() => {
    const mapCount = {};
    for (const u of filteredUmkms.value) {
        mapCount[u.province] = (mapCount[u.province] || 0) + 1;
    }
    return Object.entries(mapCount).map(([name, count]) => ({ name, count }));
});

const provinceUmkms = computed(() => {
    if (!activeProvince.value) return [];
    const target = normalizeProvince(activeProvince.value);
    return filteredUmkms.value.filter((u) => normalizeProvince(u.province) === target);
});

const citiesInActiveProvince = computed(() => {
    const grouped = {};
    for (const u of provinceUmkms.value) {
        if (!grouped[u.city]) {
            grouped[u.city] = {
                name: u.city,
                count: 0,
                latSum: 0,
                lngSum: 0,
            };
        }
        grouped[u.city].count++;
        grouped[u.city].latSum += Number(u.latitude || -7.2);
        grouped[u.city].lngSum += Number(u.longitude || 107.9);
    }
    return Object.values(grouped).map((c) => ({
        name: c.name,
        count: c.count,
        lat: c.latSum / c.count,
        lng: c.lngSum / c.count,
    }));
});

const cityUmkms = computed(() => {
    if (!activeCity.value) return [];
    return provinceUmkms.value.filter((u) => u.city === activeCity.value);
});

function clearMarkers() {
    for (const m of activeMarkers) m.remove();
    activeMarkers = [];
}

function updateGeoJsonCounts() {
    if (!map || !geojsonCache || !map.getSource('provinces')) return;
    const counts = {};
    for (const u of filteredUmkms.value) {
        const key = normalizeProvince(u.province);
        counts[key] = (counts[key] || 0) + 1;
    }

    const updated = {
        ...geojsonCache,
        features: geojsonCache.features.map((f) => {
            const key = normalizeProvince(f.properties.Propinsi);
            return {
                ...f,
                properties: {
                    ...f.properties,
                    umkm_count: counts[key] || 0,
                },
            };
        }),
    };
    map.getSource('provinces').setData(updated);

    if (map.getSource('umkm-points')) {
        map.getSource('umkm-points').setData({
            type: 'FeatureCollection',
            features: filteredUmkms.value
                .filter((u) => u.latitude && u.longitude)
                .map((u) => ({
                    type: 'Feature',
                    geometry: { type: 'Point', coordinates: [Number(u.longitude), Number(u.latitude)] },
                    properties: { id: u.id, name: u.name },
                })),
        });
    }
}

function setHeatmapMode(mode) {
    heatmapMode.value = mode;
    if (!map) return;
    if (map.getLayer('provinces-fill')) {
        map.setLayoutProperty('provinces-fill', 'visibility', mode === 'choropleth' ? 'visible' : 'none');
    }
    if (map.getLayer('umkm-heatmap')) {
        map.setLayoutProperty('umkm-heatmap', 'visibility', mode === 'density' ? 'visible' : 'none');
    }
}

function normalizeCityName(name) {
    if (!name) return '';
    return String(name)
        .toUpperCase()
        .replace(/^KABUPATEN\s+/i, '')
        .replace(/^KAB\.?\s+/i, '')
        .replace(/^KOTA\s+/i, '')
        .trim();
}

async function ensureRegenciesLoaded() {
    if (regenciesCache) return regenciesCache;
    try {
        const res = await fetch('/geojson/indonesia-regencies.geojson');
        regenciesCache = await res.json();
    } catch {
        regenciesCache = { type: 'FeatureCollection', features: [] };
    }
    return regenciesCache;
}

async function updateRegenciesLayer(provName, selectedCityName = null) {
    if (!map || !map.getSource('regencies')) return;
    if (!provName) {
        map.getSource('regencies').setData({ type: 'FeatureCollection', features: [] });
        return;
    }

    const allRegencies = await ensureRegenciesLoaded();
    const targetProv = normalizeProvince(provName);
    const cityCounts = {};
    for (const u of provinceUmkms.value) {
        const k = normalizeCityName(u.city);
        cityCounts[k] = (cityCounts[k] || 0) + 1;
    }

    const targetCity = selectedCityName ? normalizeCityName(selectedCityName) : null;
    const filtered = allRegencies.features
        .filter((f) => normalizeProvince(f.properties.WADMPR) === targetProv)
        .filter((f) => !targetCity || normalizeCityName(f.properties.WADMKK) === targetCity)
        .map((f) => {
            const cKey = normalizeCityName(f.properties.WADMKK);
            return {
                ...f,
                properties: {
                    ...f.properties,
                    umkm_count: cityCounts[cKey] || 0,
                },
            };
        });

    map.getSource('regencies').setData({
        type: 'FeatureCollection',
        features: filtered,
    });

    return filtered;
}
function getFeatureBounds(feature) {
    const bounds = new maplibregl.LngLatBounds();
    const coords = feature.geometry.coordinates;
    const addRing = (ring) => ring.forEach((pt) => bounds.extend(pt));
    if (feature.geometry.type === 'Polygon') {
        coords.forEach(addRing);
    } else if (feature.geometry.type === 'MultiPolygon') {
        coords.forEach((poly) => poly.forEach(addRing));
    }
    return bounds;
}

function renderProvinceDensityMarkers() {
    clearMarkers();
    if (!map || activeProvince.value) return;

    const grouped = {};
    for (const u of filteredUmkms.value) {
        if (!u.latitude || !u.longitude) continue;
        if (!grouped[u.province]) {
            grouped[u.province] = { name: u.province, count: 0, latSum: 0, lngSum: 0 };
        }
        grouped[u.province].count++;
        grouped[u.province].latSum += Number(u.latitude);
        grouped[u.province].lngSum += Number(u.longitude);
    }

    for (const p of Object.values(grouped)) {
        const el = document.createElement('button');
        el.type = 'button';
        const bg = p.count >= 13 ? '#DC2626' : p.count >= 6 ? '#D97706' : '#16A34A';
        el.style.cssText = `
            min-width: 32px; height: 32px; padding: 0 7px; border-radius: 9999px;
            background: ${bg}; color: white; font-weight: 800; font-size: 12px;
            border: 2.5px solid white; box-shadow: 0 4px 12px rgba(0,0,0,0.4);
            display: flex; align-items: center; justify-content: center; cursor: pointer;
        `;
        el.textContent = String(p.count);
        el.title = `${p.name}: ${p.count} UMKM Binaan (Klik untuk buka provinsi)`;
        el.addEventListener('click', (ev) => {
            ev.stopPropagation();
            goToProvince(p.name);
        });

        const marker = new maplibregl.Marker({ element: el })
            .setLngLat([p.lngSum / p.count, p.latSum / p.count])
            .addTo(map);
        activeMarkers.push(marker);
    }
}

function renderCityDensityMarkers() {
    clearMarkers();
    if (!map) return;

    for (const c of citiesInActiveProvince.value) {
        const el = document.createElement('button');
        el.type = 'button';
        const bg = c.count >= 3 ? '#DC2626' : c.count === 2 ? '#D97706' : '#16A34A';
        el.style.cssText = `
            width: 36px; height: 36px; border-radius: 9999px;
            background: ${bg}; color: white; font-weight: 800; font-size: 13px;
            border: 2.5px solid white; box-shadow: 0 4px 12px rgba(0,0,0,0.35);
            display: flex; align-items: center; justify-content: center; cursor: pointer;
        `;
        el.textContent = String(c.count);
        el.title = `Kab/Kota ${c.name} (${c.count} UMKM)`;
        el.addEventListener('click', (ev) => {
            ev.stopPropagation();
            goToCity(c.name);
        });

        const marker = new maplibregl.Marker({ element: el }).setLngLat([c.lng, c.lat]).addTo(map);
        activeMarkers.push(marker);
    }
}

function renderStoreMarkers() {
    clearMarkers();
    if (!map) return;

    for (const u of cityUmkms.value) {
        if (!u.latitude || !u.longitude) continue;
        const el = document.createElement('button');
        el.type = 'button';
        el.style.cssText = `
            display: inline-flex; align-items: center; gap: 6px;
            padding: 5px 10px 5px 7px; border-radius: 9999px;
            background: #164B32; color: white; font-weight: 700; font-size: 11px;
            border: 2px solid white; box-shadow: 0 4px 12px rgba(0,0,0,0.45);
            cursor: pointer; white-space: nowrap;
        `;
        el.innerHTML = `
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/>
                <circle cx="12" cy="10" r="3"/>
            </svg>
            <span>${u.name}</span>
        `;
        el.addEventListener('click', (ev) => {
            ev.stopPropagation();
            focusStore(u);
        });

        const marker = new maplibregl.Marker({ element: el }).setLngLat([u.longitude, u.latitude]).addTo(map);
        activeMarkers.push(marker);
    }
}

function goToNational() {
    activeProvince.value = null;
    activeCity.value = null;
    selectedStore.value = null;
    if (map) {
        if (map.getSource('regencies')) {
            map.getSource('regencies').setData({ type: 'FeatureCollection', features: [] });
        }
        map.setPaintProperty('provinces-fill', 'fill-opacity', 0.74);
        map.flyTo({ center: [117.5, -2.2], zoom: 4.1, duration: 900 });
    }
    renderProvinceDensityMarkers();
}

async function goToProvince(provName) {
    activeProvince.value = prettyProvinceName(provName);
    activeCity.value = null;
    selectedStore.value = null;

    const target = normalizeProvince(provName);
    const feat = geojsonCache?.features.find((f) => normalizeProvince(f.properties.Propinsi) === target);
    if (feat && map) {
        map.fitBounds(getFeatureBounds(feat), { padding: 60, duration: 900 });
        map.setPaintProperty('provinces-fill', 'fill-opacity', 0.12);
    }
    await updateRegenciesLayer(provName, null);
    renderCityDensityMarkers();
}

async function goToCity(cityName) {
    activeCity.value = cityName;
    selectedStore.value = null;
    const features = await updateRegenciesLayer(activeProvince.value, cityName);
    if (features && features.length > 0 && map) {
        map.fitBounds(getFeatureBounds(features[0]), { padding: 70, duration: 900 });
    } else {
        const list = provinceUmkms.value.filter((u) => u.city === cityName);
        if (list.length > 0 && map) {
            const first = list[0];
            map.flyTo({
                center: [Number(first.longitude || 107.9), Number(first.latitude || -7.2)],
                zoom: 10.2,
                duration: 900,
            });
        }
    }
    renderStoreMarkers();
}

function focusStore(umkm) {
    selectedStore.value = umkm;
    if (map && umkm.latitude && umkm.longitude) {
        map.flyTo({
            center: [Number(umkm.longitude), Number(umkm.latitude)],
            zoom: 12.5,
            duration: 700,
        });
    }
}

function resetAll() {
    filters.keyword = '';
    filters.category = 'semua';
    filters.businessType = 'semua';
    filters.status = 'semua';
    goToNational();
}

async function initMap() {
    if (!mapContainer.value) return;

    map = new maplibregl.Map({
        container: mapContainer.value,
        style: {
            version: 8,
            sources: {
                satellite: {
                    type: 'raster',
                    tiles: [
                        'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}',
                    ],
                    tileSize: 256,
                    attribution: 'Esri World Imagery',
                },
            },
            layers: [
                {
                    id: 'ocean-bg',
                    type: 'background',
                    paint: { 'background-color': '#0D2B3E' },
                },
                {
                    id: 'satellite-layer',
                    type: 'raster',
                    source: 'satellite',
                },
            ],
        },
        center: [117.5, -2.2],
        zoom: 4.1,
    });

    map.addControl(new maplibregl.NavigationControl(), 'top-left');

    let layersInitialized = false;
    const setupLayers = async () => {
        if (layersInitialized) return;
        layersInitialized = true;

        const res = await fetch('/geojson/indonesia-provinces.geojson');
        geojsonCache = await res.json();

        if (!map.getSource('provinces')) {
            map.addSource('provinces', {
                type: 'geojson',
                data: geojsonCache,
            });
        }

        if (!map.getSource('regencies')) {
            map.addSource('regencies', {
                type: 'geojson',
                data: { type: 'FeatureCollection', features: [] },
            });
        }

        if (!map.getSource('umkm-points')) {
            map.addSource('umkm-points', {
                type: 'geojson',
                data: { type: 'FeatureCollection', features: [] },
            });
        }

        map.addLayer({
            id: 'provinces-fill',
            type: 'fill',
            source: 'provinces',
            paint: {
                'fill-color': [
                    'interpolate',
                    ['linear'],
                    ['coalesce', ['get', 'umkm_count'], 0],
                    0, '#7E9674',
                    1, '#2D7A4A',
                    6, '#D97706',
                    13, '#B91C1C',
                ],
                'fill-opacity': 0.74,
            },
        });

        map.addLayer({
            id: 'provinces-outline',
            type: 'line',
            source: 'provinces',
            paint: {
                'line-color': '#FFFFFF',
                'line-width': 1.8,
                'line-opacity': 0.95,
            },
        });

        map.addLayer({
            id: 'regencies-fill',
            type: 'fill',
            source: 'regencies',
            paint: {
                'fill-color': [
                    'interpolate',
                    ['linear'],
                    ['coalesce', ['get', 'umkm_count'], 0],
                    0, '#1F4E37',
                    1, '#2D7A4A',
                    3, '#D97706',
                    6, '#DC2626',
                ],
                'fill-opacity': 0.68,
            },
        });

        map.addLayer({
            id: 'regencies-outline',
            type: 'line',
            source: 'regencies',
            paint: {
                'line-color': '#FDE047',
                'line-width': 2.2,
                'line-opacity': 0.95,
            },
        });

        map.addLayer({
            id: 'umkm-heatmap',
            type: 'heatmap',
            source: 'umkm-points',
            layout: {
                visibility: 'none',
            },
            paint: {
                'heatmap-weight': 1,
                'heatmap-intensity': 1.5,
                'heatmap-radius': 38,
                'heatmap-opacity': 0.85,
                'heatmap-color': [
                    'interpolate',
                    ['linear'],
                    ['heatmap-density'],
                    0, 'rgba(0,0,0,0)',
                    0.2, '#2D7A4A',
                    0.5, '#F59E0B',
                    0.8, '#EA580C',
                    1, '#DC2626',
                ],
            },
        });

        updateGeoJsonCounts();
        renderProvinceDensityMarkers();

        map.on('mousemove', 'provinces-fill', (e) => {
            if (activeProvince.value) return;
            map.getCanvas().style.cursor = 'pointer';
            const f = e.features?.[0];
            if (f) {
                hoveredFeature.value = {
                    name: f.properties.Propinsi,
                    count: f.properties.umkm_count || 0,
                };
            }
        });

        map.on('mouseleave', 'provinces-fill', () => {
            map.getCanvas().style.cursor = '';
            hoveredFeature.value = null;
        });

        map.on('mousemove', 'regencies-fill', (e) => {
            if (activeCity.value) return;
            map.getCanvas().style.cursor = 'pointer';
            const f = e.features?.[0];
            if (f) {
                hoveredFeature.value = {
                    name: `Kab/Kota ${f.properties.WADMKK}`,
                    count: f.properties.umkm_count || 0,
                };
            }
        });

        map.on('mouseleave', 'regencies-fill', () => {
            map.getCanvas().style.cursor = '';
            hoveredFeature.value = null;
        });

        map.on('click', 'regencies-fill', (e) => {
            const f = e.features?.[0];
            if (f && !activeCity.value) {
                hoveredFeature.value = null;
                goToCity(f.properties.WADMKK);
            }
        });

        map.on('click', 'provinces-fill', (e) => {
            if (activeProvince.value) return;
            const f = e.features?.[0];
            if (f) {
                hoveredFeature.value = null;
                goToProvince(f.properties.Propinsi);
            }
        });

        if (route.query.provinsi) {
            goToProvince(String(route.query.provinsi));
        }
    };

    if (map.isStyleLoaded()) {
        setupLayers();
    } else {
        map.once('style.load', setupLayers);
        map.once('load', setupLayers);
    }
}

watch(filteredUmkms, () => {
    updateGeoJsonCounts();
    if (activeCity.value) renderStoreMarkers();
    else if (activeProvince.value) renderCityDensityMarkers();
    else renderProvinceDensityMarkers();
});

onMounted(() => {
    initMap();
});

onBeforeUnmount(() => {
    clearMarkers();
    if (map) map.remove();
});
</script>
