/**
 * - `pricingRules` tiene los números que usamos para calcular precios: precio base,
 *   tramos por páginas y los incrementos por página para cada tipo de impresión.
 * - `precioBn150(paginas)` suma la base + lo que toque según los tramos (pageTiers).
 * - Las otras columnas se sacan así (fórmula simple):
 *     bn450 = bn150 + paginas * bn450IncrementPerPage
 *     color150 = bn150 + paginas * color150IncrementPerPage
 *     color450 = bn150 + paginas * color450IncrementPerPage
 * - Luego `crearCuerpo()` hace filas 1..15, calcula fotos = paginas*3 y escribe la tabla.
 */
const pricingRules = {
    // precio base para 1 página (bn, 150-300 dpi)
    baseBn150: 12.00,
    // tramos para incremento por página (a partir de la página 2)
    pageTiers: [
        { from: 2, to: 4, perPage: 2.00 },   // páginas 2-4
        { from: 5, to: 10, perPage: 1.80 },  // páginas 5-10
        { from: 11, to: Infinity, perPage: 1.60 } // páginas 11+
    ],
    // incrementos por página para las otras columnas:
    // - bn450IncrementPerPage: cuánto sumar por página para la columna Blanco/Negro 450-900 dpi
    // - color150IncrementPerPage: cuánto sumar por página para la columna Color 150-300 dpi
    // - color450IncrementPerPage: cuánto sumar por página para la columna Color 450-900 dpi
    // (valores en euros por página)
    bn450IncrementPerPage: 0.6,
    color150IncrementPerPage: 1.5,
    color450IncrementPerPage: 2.1
};

function precioBn150(paginas) {
    const base = pricingRules.baseBn150;
    if (paginas <= 1) return base;

    // calculamos cuántas páginas entran en cada tramo usando las reglas de pricingRules
    let extra = 0;
    for (const tier of pricingRules.pageTiers) {
        const start = tier.from;
        const end = tier.to === Infinity ? Infinity : tier.to;
        if (paginas < start) continue;
        const effectiveEnd = Math.min(paginas, end);
        const count = effectiveEnd - start + 1; // inclusive
        if (count > 0) extra += count * tier.perPage;
    }
    return base + extra;
}

function crearEncabezado() {
    const thead = document.createElement('thead');

    const tr1 = document.createElement('tr');
    ['Número de páginas', 'Número de fotos', 'Blanco y negro', '', 'Color', ''].forEach(txt => {
        const th = document.createElement('th');
        th.textContent = txt;
        tr1.appendChild(th);
    });

    const tr2 = document.createElement('tr');
    ['', '', '150-300 dpi', '450-900 dpi', '150-300 dpi', '450-900 dpi'].forEach(txt => {
        const th = document.createElement('th');
        th.textContent = txt;
        tr2.appendChild(th);
    });

    thead.appendChild(tr1);
    thead.appendChild(tr2);
    return thead;
}

function crearCuerpo() {
    const tbody = document.createElement('tbody');
    for (let paginas = 1; paginas <= 15; paginas++) {
        const tr = document.createElement('tr');
        const fotos = paginas * 3;

        // Número de páginas y fotos
        [paginas, fotos].forEach(v => {
            const td = document.createElement('td');
            td.textContent = v;
            tr.appendChild(td);
        });

        // Calcular precios usando las reglas declaradas en pricingRules
        const bn150 = precioBn150(paginas);
        // Explicación corta (estilo estudiante):
        // - bn450IncrementPerPage es el extra por cada página si la resolución es 450-900 dpi.
        // - color150IncrementPerPage y color450IncrementPerPage son lo mismo pero para color.
        const bn450 = bn150 + paginas * pricingRules.bn450IncrementPerPage;
        const color150 = bn150 + paginas * pricingRules.color150IncrementPerPage;
        const color450 = bn150 + paginas * pricingRules.color450IncrementPerPage;

        [bn150, bn450, color150, color450].forEach(p => {
            const td = document.createElement('td');
            td.textContent = p.toFixed(2) + ' €';
            tr.appendChild(td);
        });

        tbody.appendChild(tr);
    }
    return tbody;
}

function crearTablaCompleta() {
    const table = document.createElement('table');
    table.className = 'tabla-precios';
    table.appendChild(crearEncabezado());
    table.appendChild(crearCuerpo());
    return table;
}

document.addEventListener('DOMContentLoaded', () => {
    const cont = document.getElementById('tabla-precios-container');
    if (!cont) return;

    // botón toggle (requerimiento: poder mostrar/ocultar)
    const btn = document.createElement('button');
    btn.type = 'button';
    btn.textContent = 'Mostrar tabla de precios';
    btn.className = 'btn-toggle-precios';

    const wrapper = document.createElement('div');
    wrapper.style.display = 'none';
    wrapper.appendChild(crearTablaCompleta());

    btn.addEventListener('click', () => {
        const shown = wrapper.style.display === 'block';
        wrapper.style.display = shown ? 'none' : 'block';
        btn.textContent = shown ? 'Mostrar tabla de precios' : 'Ocultar tabla de precios';
    });

    // vaciar contenedor actual y añadir botón + tabla (nodo a nodo)
    while (cont.firstChild) cont.removeChild(cont.firstChild);
    cont.appendChild(btn);
    cont.appendChild(wrapper);
});