import L from 'leaflet';

// Contact map
window.addEventListener('load', () => {
    const box = document.querySelector('#mapcContainer');
    if (!box) {
        return;
    }
    try {
        const lat = parseFloat(document.querySelector('#mapclat').value);
        const lng = parseFloat(document.querySelector('#mapclng').value);
        const zoom = parseInt(document.querySelector('#mapczoom').value, 10);
        if (Number.isNaN(lat) || Number.isNaN(lng)) {
            return;
        }
        const map = L.map(box, {scrollWheelZoom: false}).setView([lat, lng], Number.isNaN(zoom) ? 14 : zoom);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; openstreetmap',
        }).addTo(map);
        map.attributionControl.setPrefix('xShop');
        const pin = L.divIcon({
            className: 'of-pin',
            html: '<i class="ri-map-pin-2-fill"></i>',
            iconSize: [36, 36],
            iconAnchor: [18, 34],
        });
        L.marker({lat, lng}, {icon: pin}).addTo(map);
        new ResizeObserver(() => map.invalidateSize()).observe(box);
    } catch (e) {
    }
});
