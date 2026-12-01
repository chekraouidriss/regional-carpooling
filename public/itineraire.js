'use strict';

const button = document.querySelector('[data-routing-url]');
const output = document.querySelector('#routing-status');
const container = document.querySelector('#routing-map');
let map;
let routeLayer;

button.addEventListener('click', async () => {
    const form = button.form;
    const positions = Array.from(form.querySelectorAll('select[data-city]')).filter((select) => select.value);
    const payload = new URLSearchParams();
    payload.set('_csrf_token', form.elements._csrf_token.value);
    positions.forEach((select) => payload.append('cities[]', select.value));
    output.textContent = 'Calcul de l’itinéraire…';
    button.disabled = true;

    try {
        const response = await fetch(button.dataset.routingUrl, {method: 'POST', body: payload});
        const result = await response.json();
        if (!response.ok) {
            output.textContent = result.error ?? 'Le calcul de l’itinéraire a échoué.';
            return;
        }

        result.prices.forEach((price, index) => {
            const input = positions[index].closest('fieldset').querySelector('[data-price]');
            if (input.value === '') {
                input.value = price;
            }
        });
        const distance = (result.distance / 1000).toLocaleString('fr-MA', {maximumFractionDigits: 1});
        output.textContent = distance + ' km. Tarifs suggérés ajoutés aux champs vides.';
        if (typeof L === 'undefined') {
            output.textContent += ' La carte n’a pas pu être chargée.';
            return;
        }

        container.hidden = false;
        if (!map) {
            map = L.map(container);
            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
                maxZoom: 19,
            }).addTo(map);
        }
        if (routeLayer) {
            routeLayer.remove();
        }
        routeLayer = L.geoJSON(result.geometry).addTo(map);
        map.fitBounds(routeLayer.getBounds(), {padding: [15, 15]});
    } catch {
        output.textContent = 'Le service cartographique est indisponible. Vous pouvez saisir vos tarifs.';
    } finally {
        button.disabled = false;
    }
});
