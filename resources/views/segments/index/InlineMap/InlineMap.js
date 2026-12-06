import L from 'leaflet';

// Store map
window.addEventListener('load', () => {
    const box = document.querySelector('#mapContainer');
    if (!box) {
        return;
    }
    try {
        const lat = parseFloat(document.querySelector('#maplat').value);
        const lng = parseFloat(document.querySelector('#maplng').value);
        const zoom = parseInt(document.querySelector('#mapzoom').value, 10);
        if (Number.isNaN(lat) || Number.isNaN(lng)) {
            return;
        }
        const map = L.map(box, {scrollWheelZoom: false}).setView([lat, lng], Number.isNaN(zoom) ? 14 : zoom);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; openstreetmap',
        }).addTo(map);
        map.attributionControl.setPrefix('xShop');
        const pin = L.divIcon({
            className: 'ilm-pin',
            html: '<i class="ri-map-pin-2-fill"></i>',
            iconSize: [36, 36],
            iconAnchor: [18, 34],
        });
        L.marker({lat, lng}, {icon: pin}).addTo(map);
        new ResizeObserver(() => map.invalidateSize()).observe(box);
    } catch (e) {
    }
});
