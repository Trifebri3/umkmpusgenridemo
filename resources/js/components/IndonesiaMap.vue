<template>
    <div class="relative w-full rounded-3xl overflow-hidden border border-[#DCE8DC] shadow-sm bg-[#0F2A1D]">
        <!-- MapLibre Container -->
        <div ref="mapContainer" class="w-full h-[320px] sm:h-[380px]"></div>

        <!-- Top Left Legend Pill -->
        <div class="absolute top-3 left-3 z-10 bg-white/95 backdrop-blur-sm px-3.5 py-2 rounded-2xl shadow-md border border-[#E6ECE6] flex flex-wrap items-center gap-3 text-[11px]">
            <span class="font-bold text-[#164B32]">Heatmap UMKM:</span>
            <span class="inline-flex items-center gap-1"><i class="w-2.5 h-2.5 rounded-sm bg-[#7E9674] inline-block"></i> 0</span>
            <span class="inline-flex items-center gap-1"><i class="w-2.5 h-2.5 rounded-sm bg-[#2D7A4A] inline-block"></i> 1-5</span>
            <span class="inline-flex items-center gap-1"><i class="w-2.5 h-2.5 rounded-sm bg-[#D97706] inline-block"></i> 6-12</span>
            <span class="inline-flex items-center gap-1"><i class="w-2.5 h-2.5 rounded-sm bg-[#B91C1C] inline-block"></i> 13+ Padat</span>
        </div>

        <!-- Hover Tooltip -->
        <div
            v-if="hoveredProvince"
            class="absolute top-3 right-3 z-10 bg-white/95 backdrop-blur-sm px-3.5 py-2 rounded-xl shadow-md border border-[#E6ECE6] text-xs"
        >
            <div class="font-display font-bold text-[#202820]">{{ hoveredProvince.name }}</div>
            <div class="text-[#2D7A4A] font-semibold">{{ hoveredProvince.count }} UMKM Binaan • Klik untuk zoom →</div>
        </div>

        <!-- Bottom CTA Overlay -->
        <button
            type="button"
            @click="$emit('open-explorer')"
            class="absolute bottom-3 right-3 z-10 px-4 py-2.5 rounded-xl bg-[#164B32] hover:bg-[#2D7A4A] text-white text-xs font-semibold shadow-lg flex items-center gap-2 cursor-pointer transition-colors"
        >
            <Maximize2 class="w-3.5 h-3.5" />
            <span>Buka Peta Besar & Heatmap →</span>
        </button>
    </div>
</template>

<script setup>
import { ref, onMounted, onBeforeUnmount, watch } from 'vue';
import * as maplibregl from 'maplibre-gl';
import 'maplibre-gl/dist/maplibre-gl.css';
import { Maximize2 } from 'lucide-vue-next';

const props = defineProps({
    umkms: { type: Array, required: true },
});

const emit = defineEmits(['open-explorer', 'open-umkm']);

const mapContainer = ref(null);
const hoveredProvince = ref(null);
let map = null;
let geojsonCache = null;
let previewMarkers = [];

function clearPreviewMarkers() {
    for (const m of previewMarkers) m.remove();
    previewMarkers = [];
}

function renderProvincePreviewMarkers() {
    clearPreviewMarkers();
    if (!map) return;

    const grouped = {};
    for (const u of props.umkms) {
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
            min-width: 26px; height: 26px; padding: 0 5px; border-radius: 9999px;
            background: ${bg}; color: white; font-weight: 800; font-size: 11px;
            border: 2px solid white; box-shadow: 0 3px 8px rgba(0,0,0,0.4);
            display: flex; align-items: center; justify-content: center; cursor: pointer;
        `;
        el.textContent = String(p.count);
        el.title = `${p.name}: ${p.count} UMKM`;
        el.addEventListener('click', (ev) => {
            ev.stopPropagation();
            emit('open-explorer', p.name);
        });
        previewMarkers.push(
            new maplibregl.Marker({ element: el })
                .setLngLat([p.lngSum / p.count, p.latSum / p.count])
                .addTo(map)
        );
    }
}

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

function buildProvinceCounts() {
    const counts = {};
    for (const u of props.umkms) {
        const key = normalizeProvince(u.province);
        counts[key] = (counts[key] || 0) + 1;
    }
    return counts;
}

function refreshSourceData() {
    if (!map || !geojsonCache || !map.getSource('provinces')) return;
    const counts = buildProvinceCounts();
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
        zoom: 3.6,
        attributionControl: false,
    });

    map.addControl(new maplibregl.NavigationControl({ showCompass: false }), 'bottom-left');

    let layersInitialized = false;
    const setupLayers = async () => {
        if (layersInitialized) return;
        layersInitialized = true;
        try {
            const res = await fetch('/geojson/indonesia-provinces.geojson');
            geojsonCache = await res.json();

            if (!map.getSource('provinces')) {
                map.addSource('provinces', {
                    type: 'geojson',
                    data: geojsonCache,
                });
            }

            if (!map.getLayer('provinces-fill')) {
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
                        'fill-opacity': 0.76,
                    },
                });
            }

            if (!map.getLayer('provinces-outline')) {
                map.addLayer({
                    id: 'provinces-outline',
                    type: 'line',
                    source: 'provinces',
                    paint: {
                        'line-color': '#FFFFFF',
                        'line-width': 1.6,
                        'line-opacity': 0.95,
                    },
                });
            }

            refreshSourceData();
            renderProvincePreviewMarkers();

            map.on('mousemove', 'provinces-fill', (e) => {
                map.getCanvas().style.cursor = 'pointer';
                const f = e.features?.[0];
                if (f) {
                    hoveredProvince.value = {
                        name: f.properties.Propinsi,
                        count: f.properties.umkm_count || 0,
                    };
                }
            });

            map.on('mouseleave', 'provinces-fill', () => {
                map.getCanvas().style.cursor = '';
                hoveredProvince.value = null;
            });

            map.on('click', 'provinces-fill', (e) => {
                const f = e.features?.[0];
                emit('open-explorer', f?.properties?.Propinsi || null);
            });
        } catch {
            // Ignore GeoJSON load error
        }
    };

    if (map.isStyleLoaded()) {
        setupLayers();
    } else {
        map.once('style.load', setupLayers);
        map.once('load', setupLayers);
    }
}

onMounted(() => {
    initMap();
});

watch(
    () => props.umkms,
    () => {
        refreshSourceData();
        renderProvincePreviewMarkers();
    },
    { deep: true }
);

onBeforeUnmount(() => {
    clearPreviewMarkers();
    if (map) map.remove();
});
</script>
