const siteFooters = document.querySelectorAll('.SiteFooter');

if (siteFooters.length) {
    const desktop = window.matchMedia('(min-width: 768px)');

    const sync = () => {
        siteFooters.forEach((root) => {
            root.querySelectorAll('details.SiteFooter__col').forEach((item) => {
                item.open = desktop.matches;
                item.querySelector('summary')?.setAttribute('tabindex', desktop.matches ? '-1' : '0');
            });
        });
    };

    siteFooters.forEach((root) => {
        root.querySelectorAll('details.SiteFooter__col > summary').forEach((summary) => {
            summary.addEventListener('click', (event) => {
                if (desktop.matches) {
                    event.preventDefault();
                }
            });
        });
    });

    desktop.addEventListener('change', sync);
    sync();

    const maps = document.querySelectorAll('.SiteFooter__map');

    const mountMaps = async () => {
        const [{default: L}] = await Promise.all([
            import('leaflet'),
            import('leaflet/dist/leaflet.css'),
        ]);
        if (!import.meta.env.DEV) {
            L.Icon.Default.mergeOptions({
                iconRetinaUrl: '/assets/vendor/leaflet/marker-icon-2x.png',
                iconUrl: '/assets/vendor/leaflet/marker-icon.png',
                shadowUrl: '/assets/vendor/leaflet/marker-shadow.png',
            });
        }
        maps.forEach((container) => {
            if (container.dataset.mapReady) {
                return;
            }
            const lat = parseFloat(container.dataset.lat);
            const lng = parseFloat(container.dataset.lng);
            const zoom = parseInt(container.dataset.zoom, 10);
            if (Number.isNaN(lat) || Number.isNaN(lng)) {
                return;
            }
            try {
                const map = L.map(container).setView([lat, lng], Number.isNaN(zoom) ? 13 : zoom);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; openstreetmap',
                }).addTo(map);
                map.attributionControl.setPrefix('xShop');
                L.marker({lat, lng}).addTo(map);
                container.dataset.mapReady = '1';
            } catch {
            }
        });
    };

    if (maps.length) {
        if (document.readyState === 'complete') {
            mountMaps();
        } else {
            window.addEventListener('load', mountMaps);
        }
    }
}
