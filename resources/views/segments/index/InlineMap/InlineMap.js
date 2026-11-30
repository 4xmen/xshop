import L from 'leaflet';

const mount = (root) => {
    const container = root.querySelector('#mapContainer');
    if (!container || container.dataset.mapMounted === '1') {
        return;
    }
    const lat = parseFloat(root.querySelector('#maplat')?.value);
    const lng = parseFloat(root.querySelector('#maplng')?.value);
    const zoom = parseInt(root.querySelector('#mapzoom')?.value, 10);
    if (Number.isNaN(lat) || Number.isNaN(lng)) {
        return;
    }
    container.dataset.mapMounted = '1';

    const map = L.map(container).setView([lat, lng], Number.isNaN(zoom) ? 13 : zoom);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; openstreetmap',
    }).addTo(map);
    map.attributionControl.setPrefix('xShop');
    L.marker({lat, lng}).addTo(map);
};

window.addEventListener('load', () => {
    if (!import.meta.env.DEV) {
        L.Icon.Default.mergeOptions({
            iconRetinaUrl: '/assets/vendor/leaflet/marker-icon-2x.png',
            iconUrl: '/assets/vendor/leaflet/marker-icon.png',
            shadowUrl: '/assets/vendor/leaflet/marker-shadow.png',
        });
    }
    document.querySelectorAll('.InlineMap').forEach((root) => {
        try {
            mount(root);
        } catch (e) {
            root.querySelector('#mapContainer')?.removeAttribute('data-map-mounted');
        }
    });
});
